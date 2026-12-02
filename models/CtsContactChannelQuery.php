<?php
/**
 * models/CtsContactChannelQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

/**
 * This is the ActiveQuery class for [[CtsContactChannel]].
 *
 * @see CtsContactChannel
 */
class CtsContactChannelQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return CtsContactChannel[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return CtsContactChannel|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
