<?php
namespace p2m\contacts\controllers;

class CtsSiteController extends CtsPreviewController
{
	public function actions()
	{
		return ['error' => ['class' => \yii\web\ErrorAction::class]];
	}

	public function actionIndex()
	{
		return $this->render('index');
	}
}
