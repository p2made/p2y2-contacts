<?php
/**
 * models/CtsContactCategoryQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

/**
 * This is the ActiveQuery class for [[CtsContactCategory]].
 *
 * @see CtsContactCategory
 */
class CtsContactCategoryQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return CtsContactCategory[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsContactCategory|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
