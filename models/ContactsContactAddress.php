<?php
/**
 * models/ContactsContactAddress.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsContactAddress
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_contact_address}}".
 *
 * @property int $id
 * @property int $contact_id
 * @property string|null $label
 * @property string $address
 * @property int|null $place_id
 * @property string|null $postal_code
 * @property int $is_active
 * @property int $sort_order
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property ContactsContact $contact
 * @property ContactsPlace $place
 */
class ContactsContactAddress extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_contact_address}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['label', 'place_id', 'postal_code', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
			[['is_active'], 'default', 'value' => 1],
			[['sort_order'], 'default', 'value' => 0],
			[['contact_id', 'address'], 'required'],
			[['contact_id', 'place_id', 'is_active', 'sort_order', 'created_at', 'updated_at'], 'integer'],
			[['address'], 'string'],
			[['label', 'created_by', 'updated_by'], 'string', 'max' => 128],
			[['postal_code'], 'string', 'max' => 32],
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
			[['place_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsPlace::class, 'targetAttribute' => ['place_id' => 'id']],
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
			'label' => Yii::t('p2m/cts', 'Label'),
			'address' => Yii::t('p2m/cts', 'Address'),
			'place_id' => Yii::t('p2m/cts', 'Place ID'),
			'postal_code' => Yii::t('p2m/cts', 'Postal Code'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
			'sort_order' => Yii::t('p2m/cts', 'Sort Order'),
			'created_at' => Yii::t('p2m/cts', 'Created At'),
			'updated_at' => Yii::t('p2m/cts', 'Updated At'),
			'created_by' => Yii::t('p2m/cts', 'Created By'),
			'updated_by' => Yii::t('p2m/cts', 'Updated By'),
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
	 * Gets query for [[Place]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsPlaceQuery
	 */
	public function getPlace()
	{
		return $this->hasOne(ContactsPlace::class, ['id' => 'place_id']);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsContactAddressQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new ContactsContactAddressQuery(get_called_class());
	}
}
