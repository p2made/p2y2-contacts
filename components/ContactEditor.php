<?php

namespace p2m\contacts\components;

use Yii;
use p2m\contacts\models\ContactsContact;
use p2m\contacts\models\ContactsContactName;
use p2m\contacts\models\ContactsContactChannel;
use p2m\contacts\models\ContactsContactAddress;
use p2m\contacts\models\ContactsContactNote;
use p2m\contacts\models\ContactsContactRelationship;
use p2m\contacts\models\ContactsContactCategory;
use p2m\contacts\models\ContactsCategory;
use p2m\contacts\models\ContactsChannelType;

/** Transactional editor for a contact and its owned repeatable records. */
class ContactEditor
{
	public ContactsContact $contact;
	public array $rows = [];
	public array $categories = [];
	public array $errors = [];
	public string $revision;
	private bool $new;

	public static function sections(): array
	{
		return [
			'names' => [ContactsContactName::class, ['name', 'kind', 'language_code', 'sort_order']],
			'channels' => [ContactsContactChannel::class, ['channel_type_id', 'value', 'display_value', 'label', 'is_active', 'sort_order', 'notes']],
			'addresses' => [ContactsContactAddress::class, ['label', 'address', 'place_id', 'postal_code', 'is_active', 'sort_order']],
			'notes' => [ContactsContactNote::class, ['body']],
			'relationships' => [ContactsContactRelationship::class, ['related_contact_id', 'relationship_type_id', 'role_title', 'started_on', 'ended_on', 'notes']],
		];
	}

	public function __construct(ContactsContact $contact)
	{
		$this->contact = $contact;
		$this->new = $contact->isNewRecord;
		foreach (self::sections() as $group => [$class, $fields]) {
			$order = in_array('sort_order', $fields, true) ? ['sort_order' => SORT_ASC, 'id' => SORT_ASC] : ['id' => SORT_ASC];
			$this->rows[$group] = $this->new ? [] : $class::find()->where(['contact_id' => $contact->id])->orderBy($order)->asArray()->all();
		}
		$this->categories = $this->new ? [] : ContactsContactCategory::find()->select('category_id')->where(['contact_id' => $contact->id])->column();
		$this->revision = $this->fingerprint();
	}

	/** A deterministic token covers contact fields, outgoing children and categories. */
	private function fingerprint(): string
	{
		if ($this->new) {
			return '';
		}
		$contact = ContactsContact::findOne($this->contact->id);
		$state = [$contact ? $contact->attributes : null];
		foreach (self::sections() as [$class]) {
			$state[] = $class::find()->where(['contact_id' => $this->contact->id])->orderBy(['id' => SORT_ASC])->asArray()->all();
		}
		$state[] = ContactsContactCategory::find()->where(['contact_id' => $this->contact->id])->orderBy(['category_id' => SORT_ASC])->asArray()->all();
		return hash('sha256', json_encode($state, JSON_THROW_ON_ERROR));
	}

	private function error(string $message): void
	{
		$this->errors[] = $message;
	}

	private function modelErrors($model, string $context): void
	{
		foreach ($model->getFirstErrors() as $message) {
			$this->error($context . ': ' . $message);
		}
	}

	/** Explicit deletion only. Missing rows are never implicitly deleted. */
	public function save(array $input): bool
	{
		$this->errors = [];
		$allowed = ['kind', 'display_name', 'raw_name', 'primary_language_id', 'place_id', 'is_active', 'notes'];
		if (!isset($input['contact']) || !is_array($input['contact'])) {
			$this->error(Yii::t('p2m/cts', 'Missing contact fields.'));
			return false;
		}
		foreach ($allowed as $field) {
			if (array_key_exists($field, $input['contact'])) {
				$value = $input['contact'][$field];
				if (!is_scalar($value) && $value !== null) {
					$this->error(Yii::t('p2m/cts', 'Invalid contact field: {field}', ['field' => $field]));
					continue;
				}
				$this->contact->$field = is_string($value) ? trim($value) : $value;
			}
		}
		foreach (self::sections() as $group => $_) {
			if (isset($input[$group])) {
				if (!is_array($input[$group]) || count($input[$group]) > 200) {
					$this->error(Yii::t('p2m/cts', 'Invalid or excessive repeatable rows.'));
				} else {
					$this->rows[$group] = $input[$group];
				}
			}
		}
		if (isset($input['categories'])) {
			if (!is_array($input['categories'])) {
				$this->error(Yii::t('p2m/cts', 'Invalid category selection.'));
			} else {
				foreach ($input['categories'] as $value) {
					if (!is_scalar($value) || ($value !== '' && !ctype_digit((string) $value))) {
						$this->error(Yii::t('p2m/cts', 'Invalid category selection.'));
					}
				}
				$this->categories = array_values(array_unique(array_filter($input['categories'], fn ($v) => is_scalar($v) && $v !== '')));
			}
		}
		if (is_bool($this->contact->is_active)) { $this->contact->is_active = (int) $this->contact->is_active; }
		if (!$this->contact->validate()) {
			$this->modelErrors($this->contact, Yii::t('p2m/cts', 'Contact'));
		}
		if (!in_array($this->contact->kind, ['person', 'organisation', 'unknown'], true)) {
			$this->error(Yii::t('p2m/cts', 'Select a valid contact kind.'));
		}
		if (!in_array((string) $this->contact->is_active, ['0', '1'], true)) {
			$this->error(Yii::t('p2m/cts', 'Select a valid active status.'));
		}
		if (count(ContactsCategory::find()->where(['id' => $this->categories])->column()) !== count($this->categories)) {
			$this->error(Yii::t('p2m/cts', 'A selected category no longer exists.'));
		}
		if ($this->errors) {
			return false;
		}
		$db = ContactsContact::getDb();
		$transaction = $db->beginTransaction();
		$oldAttributes = $this->contact->oldAttributes;
		try {
			if (!$this->new) {
				if ($db->driverName === 'mysql') {
					$db->createCommand('SELECT [[id]] FROM {{%cts_contact}} WHERE [[id]]=:id FOR UPDATE', [':id' => $this->contact->id])->queryScalar();
				}
				if (!isset($input['revision']) || !is_string($input['revision']) || !hash_equals($this->fingerprint(), $input['revision'])) {
					$this->error(Yii::t('p2m/cts', 'This contact changed since you opened it. Reload the page before saving again; your edits have not been saved.'));
					$transaction->rollBack();
					return false;
				}
			}
			$now = time();
			$actor = Yii::$app->has('user') && !Yii::$app->user->isGuest ? (string) Yii::$app->user->id : null;
			$this->stamp($this->contact, $now, $actor);
			$this->contact->save(false);
			foreach (self::sections() as $group => [$class, $fields]) {
				$seen = [];
				foreach ($this->rows[$group] as $index => $row) {
					$context = Yii::t('p2m/cts', '{section}, row {row}', ['section' => $group, 'row' => (string) $index]);
					if (!is_array($row)) {
						$this->error(Yii::t('p2m/cts', 'Invalid repeatable row.'));
						continue;
					}
					$id = $row['id'] ?? '';
					if (!is_scalar($id) || ($id !== '' && (!ctype_digit((string) $id) || isset($seen[(string) $id])))) {
						$this->error(Yii::t('p2m/cts', 'Invalid or repeated child record ID.'));
						continue;
					}
					$model = $id === '' ? new $class() : $class::findOne(['id' => $id, 'contact_id' => $this->contact->id]);
					$seen[(string) $id] = true;
					if ($model === null) {
						$this->error(Yii::t('p2m/cts', 'A child record does not belong to this contact.'));
						continue;
					}
					if (($row['_delete'] ?? '') === '1') {
						if (!$model->isNewRecord) {
							$model->delete();
						}
						continue;
					}
					$model->loadDefaultValues();
					foreach ($fields as $field) {
						if (array_key_exists($field, $row)) {
							$value = $row[$field];
							if (!is_scalar($value) && $value !== null) {
								$this->error($context . ': ' . Yii::t('p2m/cts', 'Invalid field value.'));
								continue;
							}
							$model->$field = is_string($value) ? trim($value) : $value;
						}
					}
					$model->contact_id = $this->contact->id;
					if ($model->hasAttribute('is_active') && is_bool($model->is_active)) { $model->is_active = (int) $model->is_active; }
					$valid = $model->validate();
					$this->validateChild($group, $model);
					if (!$valid || $model->hasErrors()) {
						$this->modelErrors($model, $context);
						continue;
					}
					$this->stamp($model, $now, $actor);
					$model->save(false);
				}
			}
			if ($this->errors) {
				$transaction->rollBack();
				$this->restore($oldAttributes);
				return false;
			}
			ContactsContactCategory::deleteAll(['contact_id' => $this->contact->id]);
			foreach ($this->categories as $id) {
				$db->createCommand()->insert('{{%cts_contact_category}}', ['contact_id' => $this->contact->id, 'category_id' => $id])->execute();
			}
			$transaction->commit();
			return true;
		} catch (\Throwable $exception) {
			if ($transaction->isActive) {
				$transaction->rollBack();
			}
			$this->restore($oldAttributes);
			Yii::error($exception, 'p2m/cts');
			$this->error(Yii::t('p2m/cts', 'The contact could not be saved. No changes were committed. Check the application log for details.'));
			return false;
		}
	}

	private function restore($oldAttributes): void
	{
		$this->contact->setOldAttributes($oldAttributes);
		if ($this->new) {
			$this->contact->id = null;
		}
	}

	private function stamp($model, int $now, ?string $actor): void
	{
		if (!$model->hasAttribute('updated_at')) {
			return;
		}
		if ($model->isNewRecord) {
			$model->created_at = $now;
			$model->created_by = $actor;
		}
		$model->updated_at = $now;
		$model->updated_by = $actor;
	}

	private function validateChild(string $group, $model): void
	{
		if ($group === 'names' && !in_array($model->kind, ['alias', 'native', 'translation', 'transliteration', 'former'], true)) {
			$model->addError('kind', Yii::t('p2m/cts', 'Select a valid name kind.'));
		}
		if ($model->hasAttribute('is_active') && !in_array((string) $model->is_active, ['0', '1'], true)) {
			$model->addError('is_active', Yii::t('p2m/cts', 'Select a valid active status.'));
		}
		if ($group === 'channels' && !$model->hasErrors('channel_type_id')) {
			$type = ContactsChannelType::findOne($model->channel_type_id);
			if ($type && $type->value_kind === 'url' && !(new \yii\validators\UrlValidator(['validSchemes' => ['http', 'https']]))->validate($model->value)) {
				$model->addError('value', Yii::t('p2m/cts', 'Enter a full http or https URL.'));
			}
			if ($type && $type->value_kind === 'email' && !(new \yii\validators\EmailValidator())->validate($model->value)) {
				$model->addError('value', Yii::t('p2m/cts', 'Enter a valid email address.'));
			}
			if ($type && $type->value_kind === 'phone' && !preg_match('/^\+[1-9][0-9]{5,14}$/D', (string) $model->value)) {
				$model->addError('value', Yii::t('p2m/cts', 'Use an international number beginning with +, without spaces.'));
			}
		}
		if ($group === 'relationships') {
			if ((string) $model->related_contact_id === (string) $this->contact->id) {
				$model->addError('related_contact_id', Yii::t('p2m/cts', 'A contact cannot be related to itself.'));
			}
			foreach (['started_on', 'ended_on'] as $field) {
				if ($model->$field !== null && $model->$field !== '') {
					$date = \DateTimeImmutable::createFromFormat('!Y-m-d', $model->$field);
					if (!$date || $date->format('Y-m-d') !== $model->$field) {
						$model->addError($field, Yii::t('p2m/cts', 'Enter a valid date.'));
					}
				}
			}
			if ($model->started_on && $model->ended_on && $model->ended_on < $model->started_on) {
				$model->addError('ended_on', Yii::t('p2m/cts', 'End date must not precede start date.'));
			}
		}
	}
}
