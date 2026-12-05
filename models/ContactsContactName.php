<?php
/**
 * models/ContactsContactName.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsContactName
 */

namespace p2m\contacts\models;

use Yii;
use p2m\iso\models\IsoLanguage;
use p2m\contacts\components\IsoCodeValidator;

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
 * @property ContactsContact $contact
 * @property IsoLanguage $languageCode
 */
class ContactsContactName extends \yii\db\ActiveRecord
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
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
			[['language_code'], IsoCodeValidator::class, 'referenceClass' => IsoLanguage::class],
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
	 * @return \yii\db\ActiveQuery|ContactsContactQuery
	 */
	public function getContact()
	{
		return $this->hasOne(ContactsContact::class, ['id' => 'contact_id']);
	}

	/**
	 * Gets query for [[LanguageCode]].
	 *
	 * @return IsoLanguage|null Read-only ISO record; not an ActiveRecord relation.
	 */
	public function getLanguageCode()
	{
		return $this->language_code === null ? null : IsoLanguage::findOne($this->language_code);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsContactNameQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new ContactsContactNameQuery(get_called_class());
	}
}
