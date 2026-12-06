<?php
/** Optional development preview. Merge only when the contacts preview is selected. */
$root = dirname(__DIR__);
$controllerMap = ['site' => [
	'class' => \p2m\contacts\controllers\ContactsSiteController::class,
	'viewPath' => $root . '/views/site',
]];
$controllerMap['contacts'] = [
	'class' => \p2m\contacts\controllers\ContactsPreviewController::class,
	'viewPath' => $root . '/views/contacts',
];
return [
	'name' => 'P2 Contacts',
	'aliases' => ['@p2mCts' => $root],
	'defaultRoute' => 'site/index',
	'controllerMap' => $controllerMap,
	'components' => [
		'urlManager' => [
			'class' => \yii\web\UrlManager::class,
			'enablePrettyUrl' => true, 'showScriptName' => false,
			'enableStrictParsing' => false,
			'rules' => ['contacts' => 'contacts/index'],
		],
		'view' => ['theme' => null],
		'i18n' => ['translations' => [
			'p2m/cts' => [
				'class' => \yii\i18n\PhpMessageSource::class,
				'basePath' => '@p2mCts/i18n', 'sourceLanguage' => 'en',
				'fileMap' => ['p2m/cts' => 'cts.php'],
			],
		]],
	],
];
