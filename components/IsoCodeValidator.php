<?php
namespace p2m\contacts\components;

use Yii;
use yii\validators\Validator;

/** Uses the ISO package's public API, not its internal ActiveRecord backend. */
class IsoCodeValidator extends Validator
{
	public $referenceClass;

	public function validateAttribute($model, $attribute)
	{
		if (($this->referenceClass)::findOne($model->$attribute) === null) {
			$this->addError($model, $attribute, Yii::t('p2m/cts', 'Select a valid ISO code.'));
		}
	}
}
