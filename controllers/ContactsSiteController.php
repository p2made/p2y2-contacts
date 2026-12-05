<?php
/**
 * controllers/ContactsSiteController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 * @class \p2m\contacts\controllers\ContactsSiteController
 */

namespace p2m\contacts\controllers;

class ContactsSiteController extends ContactsPreviewController
{
	public function actions()
	{
		return ['error' => ['class' => \yii\web\ErrorAction::class]];
	}

	public function actionIndex($id = null)
	{
		return $this->render('index');
	}
}
