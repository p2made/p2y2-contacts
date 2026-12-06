<?php
/**
 * models/ContactsCategory.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsCategory
 */

namespace p2m\contacts\models;

use Yii;

/**
 * This is the model class for table "{{%cts_category}}".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $description
 * @property int $is_active
 * @property int $sort_order
 *
 * @property ContactsContact[] $contacts
 * @property ContactsContactCategory[] $ctsContactCategories
 */
class ContactsCategory extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%cts_category}}';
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
			[['code', 'name'], 'required'],
			[['description'], 'string'],
			[['is_active', 'sort_order'], 'integer'],
			[['code'], 'string', 'max' => 64],
			[['name'], 'string', 'max' => 128],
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
			'description' => Yii::t('p2m/cts', 'Description'),
			'is_active' => Yii::t('p2m/cts', 'Is Active'),
			'sort_order' => Yii::t('p2m/cts', 'Sort Order'),
		];
	}

	/**
	 * Gets query for [[Contacts]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactQuery
	 */
	public function getContacts()
	{
		return $this->hasMany(ContactsContact::class, ['id' => 'contact_id'])->viaTable('{{%cts_contact_category}}', ['category_id' => 'id']);
	}

	/**
	 * Gets query for [[CtsContactCategories]].
	 *
	 * @return \yii\db\ActiveQuery|ContactsContactCategoryQuery
	 */
	public function getCtsContactCategories()
	{
		return $this->hasMany(ContactsContactCategory::class, ['category_id' => 'id']);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsCategoryQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new ContactsCategoryQuery(get_called_class());
	}
}
