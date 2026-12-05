<?php
/**
 * models/ContactsContactChannel.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsContactChannel
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_contact_channel}}".
 *
 * @property int $id
 * @property int $contact_id
 * @property int $channel_type_id
 * @property string $value
 * @property string|null $display_value
 * @property string|null $label
 * @property int $is_active
 * @property int $sort_order
 * @property int|null $last_verified_at
 * @property string|null $notes
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property ContactsChannelType $channelType
 * @property ContactsContact $contact
 */
class ContactsContactChannel extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_contact_channel}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['display_value', 'label', 'last_verified_at', 'notes', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
			[['is_active'], 'default', 'value' => 1],
			[['sort_order'], 'default', 'value' => 0],
			[['contact_id', 'channel_type_id', 'value'], 'required'],
			[['contact_id', 'channel_type_id', 'is_active', 'sort_order', 'last_verified_at', 'created_at', 'updated_at'], 'integer'],
			[['notes'], 'string'],
			[['value'], 'string', 'max' => 2048],
			[['display_value'], 'string', 'max' => 255],
			[['label', 'created_by', 'updated_by'], 'string', 'max' => 128],
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
			[['channel_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => ContactsChannelType::class, 'targetAttribute' => ['channel_type_id' => 'id']],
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
			'channel_type_id' => Yii::t('p2m/cts', 'Channel Type ID'),
			'value' => Yii::t('p2m/cts', 'Value'),
			'display_value' => Yii::t('p2m/cts', 'Display Value'),
			'label' => Yii::t('p2m/cts', 'Label'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
			'sort_order' => Yii::t('p2m/cts', 'Sort Order'),
			'last_verified_at' => Yii::t('p2m/cts', 'Last Verified At'),
			'notes' => Yii::t('p2m/cts', 'Notes'),
			'created_at' => Yii::t('p2m/cts', 'Created At'),
			'updated_at' => Yii::t('p2m/cts', 'Updated At'),
			'created_by' => Yii::t('p2m/cts', 'Created By'),
			'updated_by' => Yii::t('p2m/cts', 'Updated By'),
		];
	}

	/**
	 * Gets query for [[ChannelType]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsChannelTypeQuery
	 */
	public function getChannelType()
	{
		return $this->hasOne(ContactsChannelType::class, ['id' => 'channel_type_id']);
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
	 * {@inheritdoc}
	 * @return ContactsContactChannelQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new ContactsContactChannelQuery(get_called_class());
	}
}
