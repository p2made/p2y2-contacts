<?php
/**
 * models/ContactsContact.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsContact
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_contact}}".
 *
 * @property int $id
 * @property string $kind
 * @property string $display_name
 * @property string|null $raw_name
 * @property int|null $primary_language_id
 * @property int|null $place_id
 * @property int $is_active
 * @property string|null $notes
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property ContactsCategory[] $categories
 * @property ContactsContactAddress[] $ctsContactAddresses
 * @property ContactsContactCategory[] $ctsContactCategories
 * @property ContactsContactChannel[] $ctsContactChannels
 * @property ContactsContactName[] $ctsContactNames
 * @property ContactsContactNote[] $ctsContactNotes
 * @property ContactsContactRelationship[] $ctsContactRelationships
 * @property ContactsContactRelationship[] $ctsContactRelationships0
 * @property ContactsPlace $place
 * @property ContactsLanguage $primaryLanguage
 */
class ContactsContact extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_contact}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['raw_name', 'primary_language_id', 'place_id', 'notes', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
			[['kind'], 'default', 'value' => 'unknown'],
			[['is_active'], 'default', 'value' => 1],
			[['display_name'], 'required'],
			[['primary_language_id', 'place_id', 'is_active', 'created_at', 'updated_at'], 'integer'],
			[['notes'], 'string'],
			[['kind'], 'string', 'max' => 16],
			[['display_name', 'raw_name'], 'string', 'max' => 255],
			[['created_by', 'updated_by'], 'string', 'max' => 128],
			[['primary_language_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsLanguage::class, 'targetAttribute' => ['primary_language_id' => 'id']],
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
			'kind' => Yii::t('p2m/cts', 'Kind'),
			'display_name' => Yii::t('p2m/cts', 'Display Name'),
			'raw_name' => Yii::t('p2m/cts', 'Raw Name'),
			'primary_language_id' => Yii::t('p2m/cts', 'Primary Language ID'),
			'place_id' => Yii::t('p2m/cts', 'Place ID'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
			'notes' => Yii::t('p2m/cts', 'Notes'),
			'created_at' => Yii::t('p2m/cts', 'Created At'),
			'updated_at' => Yii::t('p2m/cts', 'Updated At'),
			'created_by' => Yii::t('p2m/cts', 'Created By'),
			'updated_by' => Yii::t('p2m/cts', 'Updated By'),
		];
	}

	/**
	 * Gets query for [[Categories]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsCategoryQuery
	 */
	public function getCategories()
	{
		return $this->hasMany(ContactsCategory::class, ['id' => 'category_id'])->viaTable('{{%cts_contact_category}}', ['contact_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactAddresses]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactAddressQuery
	 */
	public function getContactAddresses()
	{
		return $this->hasMany(ContactsContactAddress::class, ['contact_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactCategories]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactCategoryQuery
	 */
	public function getCtsContactCategories()
	{
		return $this->hasMany(ContactsContactCategory::class, ['contact_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactChannels]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactChannelQuery
	 */
	public function getCtsContactChannels()
	{
		return $this->hasMany(ContactsContactChannel::class, ['contact_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactNames]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactNameQuery
	 */
	public function getCtsContactNames()
	{
		return $this->hasMany(ContactsContactName::class, ['contact_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactNotes]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactNoteQuery
	 */
	public function getCtsContactNotes()
	{
		return $this->hasMany(ContactsContactNote::class, ['contact_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactRelationships]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactRelationshipQuery
	 */
	public function getOutgoingRelationships()
	{
		return $this->hasMany(ContactsContactRelationship::class, ['contact_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactRelationships0]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactRelationshipQuery
	 */
	public function getIncomingRelationships()
	{
		return $this->hasMany(ContactsContactRelationship::class, ['related_contact_id' => 'id']);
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
	 * Gets query for [[PrimaryLanguage]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsLanguageQuery
	 */
	public function getPrimaryLanguage()
	{
		return $this->hasOne(ContactsLanguage::class, ['id' => 'primary_language_id']);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsContactQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new ContactsContactQuery(get_called_class());
	}
}
