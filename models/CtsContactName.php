<?php
/**
 * models/CtsContactName.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_contact_name}}".
 *
 * @property int $id
 * @property int $contact_id
 * @property string $name
 * @property string $kind
 * @property string|null $language_code
 * @property int $sort_order
 *
 * @property CtsContact $contact
 * @property IsoLanguage $languageCode
 */
class CtsContactName extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_contact_name}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['language_code'], 'default', 'value' => null],
			[['kind'], 'default', 'value' => 'alias'],
			[['sort_order'], 'default', 'value' => 0],
			[['contact_id', 'name'], 'required'],
			[['contact_id', 'sort_order'], 'integer'],
			[['name'], 'string', 'max' => 255],
			[['kind'], 'string', 'max' => 24],
			[['language_code'], 'string', 'max' => 3],
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => CtsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
			[['language_code'], 'exist', 'skipOnError' => true, 'targetClass' => IsoLanguage::class, 'targetAttribute' => ['language_code' => 'iso639_3']],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'id' => Yii::t('p2m/cts', 'ID'),
			'contact_id' => Yii::t('p2m/cts', 'Contact ID'),
			'name' => Yii::t('p2m/cts', 'Name'),
			'kind' => Yii::t('p2m/cts', 'Kind'),
			'language_code' => Yii::t('p2m/cts', 'Language Code'),
			'sort_order' => Yii::t('p2m/cts', 'Sort Order'),
		];
	}

	/**
	 * Gets query for [[Contact]].
	 *
	 * @return \yii\db\ActiveQuery|CtsContactQuery
	 */
	public function getContact()
	{
		return $this->hasOne(CtsContact::class, ['id' => 'contact_id']);
	}

	/**
	 * Gets query for [[LanguageCode]].
	 *
	 * @return \yii\db\ActiveQuery|IsoLanguageQuery
	 */
	public function getLanguageCode()
	{
		return $this->hasOne(IsoLanguage::class, ['iso639_3' => 'language_code']);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsContactNameQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new CtsContactNameQuery(get_called_class());
	}
}
