<?php

namespace p2m\contacts\components;

use p2m\contacts\models\ContactsCategory;
use p2m\contacts\models\ContactsContactCategory;
use Yii;

/** Whitelisted, revision-checked writes for the category validation list. */
class CategoryEditor
{
	public static function revision(ContactsCategory $model): string
	{
		$attributes = $model->attributes;
		if ($attributes['is_active'] !== null) {
			$attributes['is_active'] = (int) $attributes['is_active'];
		}
		ksort($attributes);
		foreach ($attributes as &$value) {
			$value = $value === null ? null : (string) $value;
		}
		return hash('sha256', json_encode($attributes));
	}

	public static function write(ContactsCategory $model, array $input, bool $delete = false): bool
	{
		$db = ContactsCategory::getDb();
		$transaction = $db->beginTransaction();
		try {
			if (!$model->isNewRecord) {
				if ($db->driverName === 'mysql') {
					$db->createCommand('SELECT id FROM ' . $db->quoteSql('{{%cts_category}}')
						. ' WHERE id=:id FOR UPDATE', [':id' => $model->id])->queryScalar();
				}
				$current = ContactsCategory::findOne($model->id);
				if (!$current || !is_string($input['revision'] ?? null)
					|| !hash_equals(self::revision($current), $input['revision'])) {
					$model->addError('name', Yii::t('p2m/cts', 'This category changed. Reload before trying again.'));
					$transaction->rollBack();
					return false;
				}
			}
			if ($delete) {
				if (ContactsContactCategory::find()->where(['category_id' => $model->id])->exists()) {
					$model->addError('name', Yii::t('p2m/cts', 'This category is in use. Deactivate it instead.'));
				} elseif ($model->delete() !== false) {
					$transaction->commit();
					return true;
				}
			} else {
				foreach (['code', 'name', 'description', 'is_active', 'sort_order'] as $field) {
					if (array_key_exists($field, $input) && !is_scalar($input[$field]) && $input[$field] !== null) {
						$model->addError($field, Yii::t('p2m/cts', 'Invalid value.'));
					}
				}
				if (!$model->hasErrors()) {
					$model->setAttributes(array_intersect_key($input,
						array_flip(['code', 'name', 'description', 'is_active', 'sort_order'])));
					if (is_bool($model->is_active)) {
						$model->is_active = (int) $model->is_active;
					}
					$model->validate();
					if (!in_array((string) $model->is_active, ['0', '1'], true)) {
						$model->addError('is_active', Yii::t('p2m/cts', 'Choose Active or Inactive.'));
					}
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
			$model->addError('name', Yii::t('p2m/cts', 'The database rejected this change. The record may now be in use or its code may already exist. Reload and try again.'));
			return false;
		} catch (\Throwable $error) {
			$transaction->rollBack();
			throw $error;
		}
	}
}
