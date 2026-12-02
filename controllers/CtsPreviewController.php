<?php
namespace p2m\contacts\controllers;

use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

/** Development preview only. Production hosts must provide authorization. */
abstract class CtsPreviewController extends Controller
{
	public $layout = '@p2mCts/views/layouts/main';

	public function beforeAction($action)
	{
		if (!defined('YII_ENV_DEV') || !YII_ENV_DEV) {
			throw new ForbiddenHttpException(Yii::t('p2m/cts', 'The contacts preview is available only in development.'));
		}
		return parent::beforeAction($action);
	}
}
