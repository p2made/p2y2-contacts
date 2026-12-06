<?php

/** Optional console configuration only; never merge into the web application. */
return [
	'controllerMap' => [
		'contacts-demo' => ['class' => \p2m\contacts\demo\commands\DemoController::class],
	],
	'components' => [
		'i18n' => ['translations' => [
			'p2m/cts' => [
				'class' => \yii\i18n\PhpMessageSource::class,
				'basePath' => dirname(__DIR__) . '/i18n',
				'sourceLanguage' => 'en',
				'fileMap' => ['p2m/cts' => 'cts.php'],
			],
		]],
	],
];
