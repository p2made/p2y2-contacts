<?php

namespace p2m\contacts\components;

use Yii;
use yii\db\ActiveRecord;
use p2m\contacts\models\ContactsChannelType;
use p2m\contacts\models\ContactsLanguage;
use p2m\contacts\models\ContactsPlace;
use p2m\contacts\models\ContactsContact;
use p2m\contacts\models\ContactsContactAddress;
use p2m\contacts\models\ContactsContactChannel;

/** Validation-list writes; table and column names are never supplied by clients. */
class LookupEditor
{
	public static function definition(string $list): array
	{
		$definitions = [
			'channel-types' => [ContactsChannelType::class, 'channelTypes', 'Channel types',
				['code', 'name', 'value_kind', 'is_active', 'sort_order']],
			'languages' => [ContactsLanguage::class, 'languages', 'Languages',
				['code', 'name', 'kind', 'iso639_3', 'description', 'is_active', 'sort_order']],
			'places' => [ContactsPlace::class, 'places', 'Places',
				['name', 'kind', 'parent_id', 'country_code', 'notes', 'is_active']],
		];
		if (!isset($definitions[$list])) {
			throw new \yii\web\NotFoundHttpException();
		}
		return $definitions[$list];
	}

	public static function revision(ActiveRecord $model): string
	{
		$values = $model->attributes;
		$values['is_active'] = (int) $values['is_active'];
		ksort($values);
		foreach ($values as &$value) {
			$value = $value === null ? null : (string) $value;
		}
		return hash('sha256', json_encode($values));
	}

	public static function write(string $list, ActiveRecord $model, array $input, bool $delete = false): bool
	{
		[$class, , , $fields] = self::definition($list);
		if (!$model instanceof $class) {
			throw new \InvalidArgumentException('Wrong lookup model.');
		}
		$db = $class::getDb();
		$transaction = $db->beginTransaction();
		try {
			// Serialise hierarchy edits, including concurrent edits of different parents.
			if ($db->driverName === 'mysql') {
				$sql = 'SELECT id FROM ' . $db->quoteSql($class::tableName());
				if ($list === 'places') {
					$db->createCommand($sql . ' ORDER BY id FOR UPDATE')->queryColumn();
				} elseif (!$model->isNewRecord) {
					$db->createCommand($sql . ' WHERE id=:id FOR UPDATE', [':id' => $model->id])->queryScalar();
				}
			}
			if (!$model->isNewRecord) {
				$current = $class::findOne($model->id);
				if (!$current || !is_string($input['revision'] ?? null)
					|| !hash_equals(self::revision($current), $input['revision'])) {
					$model->addError('name', Yii::t('p2m/cts', 'This record changed. Reload before trying again.'));
					$transaction->rollBack();
					return false;
				}
			}
			if ($delete) {
				if (self::inUse($list, $model->id)) {
					$model->addError('name', Yii::t('p2m/cts', 'This record is in use. Deactivate it instead.'));
				} elseif (!$model->isNewRecord && $model->delete() !== false) {
					$transaction->commit();
					return true;
				}
			} else {
				foreach ($fields as $field) {
					if (array_key_exists($field, $input) && !is_scalar($input[$field]) && $input[$field] !== null) {
						$model->addError($field, Yii::t('p2m/cts', 'Invalid value.'));
					}
				}
				if (!$model->hasErrors()) {
					$model->setAttributes(array_intersect_key($input, array_flip($fields)));
					$model->is_active = is_bool($model->is_active) ? (int) $model->is_active : $model->is_active;
					$model->validate();
					if (!in_array((string) $model->is_active, ['0', '1'], true)) {
						$model->addError('is_active', Yii::t('p2m/cts', 'Choose Active or Inactive.'));
					}
					self::validateMeaning($list, $model);
					if (!$model->hasErrors() && $model->save(false)) {
						$transaction->commit();
						return true;
					}
				}
			}
			$transaction->rollBack();
			return false;
		} catch (\yii\db\IntegrityException $error) {
			if ($transaction->isActive) {
				$transaction->rollBack();
			}
			Yii::warning($error, 'p2m/cts');
			$model->addError('name', Yii::t('p2m/cts', 'The database rejected this change. The record may now be in use or a unique value may already exist. Reload and try again.'));
			return false;
		} catch (\Throwable $error) {
			$transaction->rollBack();
			throw $error;
		}
	}

	private static function inUse(string $list, $id): bool
	{
		if ($list === 'channel-types') {
			return ContactsContactChannel::find()->where(['channel_type_id' => $id])->exists();
		}
		if ($list === 'languages') {
			return ContactsContact::find()->where(['primary_language_id' => $id])->exists();
		}
		return ContactsPlace::find()->where(['parent_id' => $id])->exists()
			|| ContactsContact::find()->where(['place_id' => $id])->exists()
			|| ContactsContactAddress::find()->where(['place_id' => $id])->exists();
	}

	private static function validateMeaning(string $list, ActiveRecord $model): void
	{
		$field = $list === 'channel-types' ? 'value_kind' : 'kind';
		$allowed = $list === 'channel-types' ? ['url', 'email', 'phone', 'handle', 'text']
			: ($list === 'languages' ? ['language', 'family', 'unresolved'] : ['country', 'region', 'locality', 'other']);
		if (!in_array($model->$field, $allowed, true)) {
			$model->addError($field, Yii::t('p2m/cts', 'Select a valid kind.'));
		}
		if ($list === 'languages' && $model->kind !== 'language' && $model->iso639_3 !== null) {
			$model->addError('iso639_3', Yii::t('p2m/cts', 'Only a specific language may have an ISO language code.'));
		}
		if ($list === 'channel-types' && !$model->isNewRecord && $model->isAttributeChanged('value_kind')) {
			$validator = match ($model->value_kind) {
				'url' => new \yii\validators\UrlValidator(['validSchemes' => ['http', 'https']]),
				'email' => new \yii\validators\EmailValidator(),
				'phone' => new \yii\validators\RegularExpressionValidator(['pattern' => '/^\+[1-9][0-9]{5,14}$/D']),
				default => null,
			};
			foreach (ContactsContactChannel::find()->where(['channel_type_id' => $model->id])->each() as $channel) {
				if ($validator && !$validator->validate($channel->value)) {
					$model->addError('value_kind', Yii::t('p2m/cts', 'Existing contact methods do not all match this kind.'));
					break;
				}
			}
		}
		if ($list !== 'places' || $model->hasErrors()) {
			return;
		}
		$places = ContactsPlace::find()->indexBy('id')->all();
		$key = $model->isNewRecord ? 'new' : $model->id;
		$places[$key] = $model;
		// Validate descendants too: changing an ancestor's country can invalidate them.
		foreach ($places as $start => $place) {
			$seen = []; $countries = []; $cursor = $start;
			while ($cursor !== null && isset($places[$cursor])) {
				if (isset($seen[$cursor])) {
					$model->addError('parent_id', Yii::t('p2m/cts', 'Places cannot form a circular hierarchy.'));
					return;
				}
				$seen[$cursor] = true;
				$node = $places[$cursor];
				if ($node->country_code) {
					$countries[$node->country_code] = true;
				}
				$cursor = $node->parent_id;
			}
			if (count($countries) > 1) {
				$model->addError('country_code', Yii::t('p2m/cts', 'Country codes must agree throughout a place hierarchy.'));
				return;
			}
		}
	}
}
