<?php

namespace p2m\contacts\controllers;

/** Development-only wrapper; never use this class for a production route. */
class CtsContactsPreviewController extends ContactsController
{
	public $layout = '@p2mCts/views/layouts/main';

	protected function canManageContacts(): bool
	{
		return defined('YII_ENV_DEV') && YII_ENV_DEV;
	}
}
