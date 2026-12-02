<?php
/**
 * models/CtsContactRelationshipQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

/**
 * This is the ActiveQuery class for [[CtsContactRelationship]].
 *
 * @see CtsContactRelationship
 */
class CtsContactRelationshipQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return CtsContactRelationship[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsContactRelationship|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
