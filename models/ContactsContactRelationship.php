<?php
/**
 * models/ContactsContactRelationship.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsContactRelationship
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_contact_relationship}}".
 *
 * @property int $id
 * @property int $contact_id
 * @property int $related_contact_id
 * @property int $relationship_type_id
 * @property string|null $role_title
 * @property string|null $started_on
 * @property string|null $ended_on
 * @property string|null $notes
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property ContactsContact $contact
 * @property ContactsContact $relatedContact
 * @property ContactsRelationshipType $relationshipType
 */
class ContactsContactRelationship extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_contact_relationship}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['role_title', 'started_on', 'ended_on', 'notes', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
			[['contact_id', 'related_contact_id', 'relationship_type_id'], 'required'],
			[['contact_id', 'related_contact_id', 'relationship_type_id', 'created_at', 'updated_at'], 'integer'],
			[['started_on', 'ended_on'], 'safe'],
			[['notes'], 'string'],
			[['role_title'], 'string', 'max' => 255],
			[['created_by', 'updated_by'], 'string', 'max' => 128],
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
			[['related_contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsContact::class, 'targetAttribute' => ['related_contact_id' => 'id']],
			[['relationship_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsRelationshipType::class, 'targetAttribute' => ['relationship_type_id' => 'id']],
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
			'related_contact_id' => Yii::t('p2m/cts', 'Related Contact ID'),
			'relationship_type_id' => Yii::t('p2m/cts', 'Relationship Type ID'),
			'role_title' => Yii::t('p2m/cts', 'Role Title'),
			'started_on' => Yii::t('p2m/cts', 'Started On'),
			'ended_on' => Yii::t('p2m/cts', 'Ended On'),
			'notes' => Yii::t('p2m/cts', 'Notes'),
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
	 * Gets query for [[RelatedContact]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactQuery
	 */
	public function getRelatedContact()
	{
		return $this->hasOne(ContactsContact::class, ['id' => 'related_contact_id']);
	}

	/**
	 * Gets query for [[RelationshipType]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsRelationshipTypeQuery
	 */
	public function getRelationshipType()
	{
		return $this->hasOne(ContactsRelationshipType::class, ['id' => 'relationship_type_id']);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsContactRelationshipQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new ContactsContactRelationshipQuery(get_called_class());
	}
}
