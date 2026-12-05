<?php
/**
 * models/ContactsRelationshipTypeQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\models\ContactsRelationshipTypeQuery
 */

namespace p2m\contacts\models;

/**
 * This is the ActiveQuery class for [[ContactsRelationshipType]].
 *
 * @see ContactsRelationshipType
 */
class ContactsRelationshipTypeQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return ContactsRelationshipType[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return ContactsRelationshipType|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
