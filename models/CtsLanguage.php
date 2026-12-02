<?php
/**
 * models/CtsLanguage.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use Yii;
use p2m\iso\models\IsoLanguage;
use p2m\contacts\components\IsoCodeValidator;

/**
 * This is the model class for table "{{%cts_language}}".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $kind
 * @property string|null $iso639_3
 * @property string|null $description
 * @property int $is_active
 * @property int $sort_order
 *
 * @property CtsContact[] $ctsContacts
 * @property IsoLanguage $iso6393
 */
class CtsLanguage extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_language}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['iso639_3', 'description'], 'default', 'value' => null],
			[['kind'], 'default', 'value' => 'language'],
			[['is_active'], 'default', 'value' => 1],
			[['sort_order'], 'default', 'value' => 0],
			[['code', 'name'], 'required'],
			[['description'], 'string'],
			[['is_active', 'sort_order'], 'integer'],
			[['code'], 'string', 'max' => 64],
			[['name'], 'string', 'max' => 128],
			[['kind'], 'string', 'max' => 16],
			[['iso639_3'], 'string', 'max' => 3],
			[['code'], 'unique'],
			[['iso639_3'], 'unique'],
			[['iso639_3'], IsoCodeValidator::class, 'referenceClass' => IsoLanguage::class],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'id' => Yii::t('p2m/cts', 'ID'),
			'code' => Yii::t('p2m/cts', 'Code'),
			'name' => Yii::t('p2m/cts', 'Name'),
			'kind' => Yii::t('p2m/cts', 'Kind'),
			'iso639_3' => Yii::t('p2m/cts', 'Iso639 3'),
			'description' => Yii::t('p2m/cts', 'Description'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
			'sort_order' => Yii::t('p2m/cts', 'Sort Order'),
		];
	}

	/**
	 * Gets query for [[CtsContacts]].
	 *
	 * @return \yii\db\ActiveQuery|CtsContactQuery
	 */
	public function getCtsContacts()
	{
		return $this->hasMany(CtsContact::class, ['primary_language_id' => 'id']);
	}

	/**
	 * Gets query for [[Iso6393]].
	 *
	 * @return IsoLanguage|null Read-only ISO record; not an ActiveRecord relation.
	 */
	public function getIso6393()
	{
		return $this->iso639_3 === null ? null : IsoLanguage::findOne($this->iso639_3);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsLanguageQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new CtsLanguageQuery(get_called_class());
	}
}
