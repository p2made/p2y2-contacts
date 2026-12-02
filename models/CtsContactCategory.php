<?php
/**
 * models/CtsContactCategory.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_contact_category}}".
 *
 * @property int $contact_id
 * @property int $category_id
 *
 * @property CtsCategory $category
 * @property CtsContact $contact
 */
class CtsContactCategory extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_contact_category}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['contact_id', 'category_id'], 'required'],
			[['contact_id', 'category_id'], 'integer'],
			[['contact_id', 'category_id'], 'unique', 'targetAttribute' => ['contact_id', 'category_id']],
			[['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => CtsContact::class, 'targetAttribute' => ['contact_id' => 'id']],
			[['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => CtsCategory::class, 'targetAttribute' => ['category_id' => 'id']],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'contact_id' => Yii::t('p2m/cts', 'Contact ID'),
			'category_id' => Yii::t('p2m/cts', 'Category ID'),
		];
	}

	/**
	 * Gets query for [[Category]].
	 *
	 * @return \yii\db\ActiveQuery|CtsCategoryQuery
	 */
	public function getCategory()
	{
		return $this->hasOne(CtsCategory::class, ['id' => 'category_id']);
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
	 * @return CtsContactCategoryQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new CtsContactCategoryQuery(get_called_class());
	}
}
