<?php
/**
 * models/CtsContactRelationship.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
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
 * @property CtsContact $contact
 * @property CtsContact $relatedContact
 * @property CtsRelationshipType $relationshipType
 */
class CtsContactRelationship extends \yii\db\ActiveRecord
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
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => CtsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
			[['related_contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => CtsContact::class, 'targetAttribute' => ['related_contact_id' => 'id']],
			[['relationship_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => CtsRelationshipType::class, 'targetAttribute' => ['relationship_type_id' => 'id']],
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
	 * @return \yii\db\ActiveQuery|CtsContactQuery
	 */
	public function getContact()
	{
		return $this->hasOne(CtsContact::class, ['id' => 'contact_id']);
	}

	/**
	 * Gets query for [[RelatedContact]].
	 *
	 * @return \yii\db\ActiveQuery|CtsContactQuery
	 */
	public function getRelatedContact()
	{
		return $this->hasOne(CtsContact::class, ['id' => 'related_contact_id']);
	}

	/**
	 * Gets query for [[RelationshipType]].
	 *
	 * @return \yii\db\ActiveQuery|CtsRelationshipTypeQuery
	 */
	public function getRelationshipType()
	{
		return $this->hasOne(CtsRelationshipType::class, ['id' => 'relationship_type_id']);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsContactRelationshipQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new CtsContactRelationshipQuery(get_called_class());
	}
}
