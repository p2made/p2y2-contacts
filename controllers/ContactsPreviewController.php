<?php
/**
 * controllers/ContactsPreviewController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\controllers\ContactsPreviewController
 */

namespace p2m\contacts\controllers;

/** Development-only wrapper; never use this class for a production route. */
class ContactsPreviewController extends ContactsController
{
	public $layout = '@p2mCts/views/layouts/main';

	protected function canManageContacts(): bool
	{
		return defined('YII_ENV_DEV') && YII_ENV_DEV;
	}
}
