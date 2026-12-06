<?php
/**
 * models/ContactsChannelTypeQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsChannelTypeQuery
 */

namespace p2m\contacts\models;

/**
 * This is the ActiveQuery class for [[ContactsChannelType]].
 *
 * @see ContactsChannelType
 */
class ContactsChannelTypeQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return ContactsChannelType[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsChannelType|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
