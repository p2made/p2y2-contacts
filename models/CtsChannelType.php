<?php
/**
 * models/CtsChannelType.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_channel_type}}".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $value_kind
 * @property int $is_active
 * @property int $sort_order
 *
 * @property CtsContactChannel[] $ctsContactChannels
 */
class CtsChannelType extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_channel_type}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['value_kind'], 'default', 'value' => 'url'],
			[['is_active'], 'default', 'value' => 1],
			[['sort_order'], 'default', 'value' => 0],
			[['code', 'name'], 'required'],
			[['is_active', 'sort_order'], 'integer'],
			[['code'], 'string', 'max' => 64],
			[['name'], 'string', 'max' => 128],
			[['value_kind'], 'string', 'max' => 16],
			[['code'], 'unique'],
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
			'value_kind' => Yii::t('p2m/cts', 'Value Kind'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
			'sort_order' => Yii::t('p2m/cts', 'Sort Order'),
		];
	}

	/**
	 * Gets query for [[CtsContactChannels]].
	 *
	 * @return \yii\db\ActiveQuery|CtsContactChannelQuery
	 */
	public function getCtsContactChannels()
	{
		return $this->hasMany(CtsContactChannel::class, ['channel_type_id' => 'id']);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsChannelTypeQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new CtsChannelTypeQuery(get_called_class());
	}
}
