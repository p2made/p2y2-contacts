<?php
/**
 * models/CtsContactNote.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_contact_note}}".
 *
 * @property int $id
 * @property int $contact_id
 * @property string $body
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property CtsContact $contact
 */
class CtsContactNote extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_contact_note}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['created_at', 'updated_at', 'created_by', 'updated_by'], 'default', 'value' => null],
			[['contact_id', 'body'], 'required'],
			[['contact_id', 'created_at', 'updated_at'], 'integer'],
			[['body'], 'string'],
			[['created_by', 'updated_by'], 'string', 'max' => 128],
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => CtsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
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
			'body' => Yii::t('p2m/cts', 'Body'),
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
	 * {@inheritdoc}
	 * @return CtsContactNoteQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new CtsContactNoteQuery(get_called_class());
	}
}
