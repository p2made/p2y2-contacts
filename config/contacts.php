<?php
/** Optional development preview. Merge only when the contacts preview is selected. */
$root = dirname(__DIR__);
$controllerMap = ['site' => [
	'class' => \p2m\contacts\controllers\CtsSiteController::class,
	'viewPath' => $root . '/views/site',
]];
$controllerMap['contacts'] = [
	'class' => \p2m\contacts\controllers\CtsContactsPreviewController::class,
	'viewPath' => $root . '/views/contacts',
];
foreach ([
	'contact' => 'Contact', 'language' => 'Language', 'place' => 'Place',
	'channel-type' => 'ChannelType', 'contact-channel' => 'ContactChannel',
	'contact-name' => 'ContactName', 'contact-address' => 'ContactAddress',
	'category' => 'Category', 'contact-category' => 'ContactCategory',
	'relationship-type' => 'RelationshipType',
	'contact-relationship' => 'ContactRelationship', 'contact-note' => 'ContactNote',
] as $id => $suffix) {
	$controllerMap[$id] = [
		'class' => 'p2m\\contacts\\controllers\\Cts' . $suffix . 'Controller',
		'viewPath' => $root . '/views/' . lcfirst($suffix),
	];
}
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
