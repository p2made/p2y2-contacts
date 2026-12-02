<?php
/**
 * models/CtsRelationshipType.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_relationship_type}}".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $inverse_name
 * @property string|null $description
 * @property int $is_active
 * @property int $sort_order
 *
 * @property CtsContactRelationship[] $ctsContactRelationships
 */
class CtsRelationshipType extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_relationship_type}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['description'], 'default', 'value' => null],
			[['is_active'], 'default', 'value' => 1],
			[['sort_order'], 'default', 'value' => 0],
			[['code', 'name', 'inverse_name'], 'required'],
			[['description'], 'string'],
			[['is_active', 'sort_order'], 'integer'],
			[['code'], 'string', 'max' => 64],
			[['name', 'inverse_name'], 'string', 'max' => 128],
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
			'inverse_name' => Yii::t('p2m/cts', 'Inverse Name'),
			'description' => Yii::t('p2m/cts', 'Description'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
			'sort_order' => Yii::t('p2m/cts', 'Sort Order'),
		];
	}

	/**
	 * Gets query for [[CtsContactRelationships]].
	 *
	 * @return \yii\db\ActiveQuery|CtsContactRelationshipQuery
	 */
	public function getCtsContactRelationships()
	{
		return $this->hasMany(CtsContactRelationship::class, ['relationship_type_id' => 'id']);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsRelationshipTypeQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new CtsRelationshipTypeQuery(get_called_class());
	}
}
