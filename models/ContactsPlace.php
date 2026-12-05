<?php
/**
 * models/ContactsPlace.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsPlace
 */

namespace p2m\contacts\models;

use Yii;
use p2m\iso\models\IsoCountry;
use p2m\contacts\components\IsoCodeValidator;

/**
 * This is the model class for table "{{%cts_place}}".
 *
 * @property int $id
 * @property string $name
 * @property string $kind
 * @property int|null $parent_id
 * @property string|null $country_code
 * @property string|null $notes
 * @property int $is_active
 *
 * @property IsoCountry $countryCode
 * @property ContactsContactAddress[] $ctsContactAddresses
 * @property ContactsContact[] $ctsContacts
 * @property ContactsPlace[] $ctsPlaces
 * @property ContactsPlace $parent
 */
class ContactsPlace extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_place}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['parent_id', 'country_code', 'notes'], 'default', 'value' => null],
			[['kind'], 'default', 'value' => 'locality'],
			[['is_active'], 'default', 'value' => 1],
			[['name'], 'required'],
			[['parent_id', 'is_active'], 'integer'],
			[['notes'], 'string'],
			[['name'], 'string', 'max' => 255],
			[['kind'], 'string', 'max' => 16],
			[['country_code'], 'string', 'max' => 2],
			[['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsPlace::class, 'targetAttribute' => ['parent_id' => 'id']],
			[['country_code'], IsoCodeValidator::class, 'referenceClass' => IsoCountry::class],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'id' => Yii::t('p2m/cts', 'ID'),
			'name' => Yii::t('p2m/cts', 'Name'),
			'kind' => Yii::t('p2m/cts', 'Kind'),
			'parent_id' => Yii::t('p2m/cts', 'Parent ID'),
			'country_code' => Yii::t('p2m/cts', 'Country Code'),
			'notes' => Yii::t('p2m/cts', 'Notes'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
		];
	}

	/**
	 * Gets query for [[CountryCode]].
	 *
	 * @return IsoCountry|null Read-only ISO record; not an ActiveRecord relation.
	 */
	public function getCountryCode()
	{
		return $this->country_code === null ? null : IsoCountry::findOne($this->country_code);
	}

	/**
	 * Gets query for [[CtsContactAddresses]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactAddressQuery
	 */
	public function getContactAddresses()
	{
		return $this->hasMany(ContactsContactAddress::class, ['place_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContacts]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactQuery
	 */
	public function getContacts()
	{
		return $this->hasMany(ContactsContact::class, ['place_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsPlaces]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsPlaceQuery
	 */
	public function getChildPlaces()
	{
		return $this->hasMany(ContactsPlace::class, ['parent_id' => 'id']);
	}

	/**
	 * Gets query for [[Parent]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsPlaceQuery
	 */
	public function getParent()
	{
		return $this->hasOne(ContactsPlace::class, ['id' => 'parent_id']);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsPlaceQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new ContactsPlaceQuery(get_called_class());
	}
}
