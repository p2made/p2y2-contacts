<?php
/** Exercise preview routes with an isolated SQLite database, not site config. */
define('YII_ENV', in_array('--production', $argv, true) ? 'prod' : 'dev');
define('YII_ENABLE_ERROR_HANDLER', false);
$autoload = getenv('CTS_TEST_AUTOLOAD');
if (!$autoload || !is_file($autoload)) {
	fwrite(STDERR, "Set CTS_TEST_AUTOLOAD to an application's vendor/autoload.php.\n");
	exit(1);
}
$loader = require $autoload;
$loader->addPsr4('p2m\\contacts\\', dirname(__DIR__));
require dirname($autoload) . '/yiisoft/yii2/Yii.php';
$temp = sys_get_temp_dir() . '/cts-preview-' . bin2hex(random_bytes(6));
mkdir($temp, 0700);
$config = require dirname(__DIR__) . '/config/contacts.php';
$app = new \yii\web\Application(\yii\helpers\ArrayHelper::merge([
	'id' => 'cts-preview-test', 'basePath' => dirname(__DIR__),
	'vendorPath' => dirname($autoload),
	'aliases' => ['@bower' => dirname($autoload) . '/bower-asset', '@npm' => dirname($autoload) . '/npm-asset'],
	'runtimePath' => $temp,
	'components' => [
		'request' => ['cookieValidationKey' => 'isolated-test-only',
			'url' => '/contacts',
			'scriptFile' => __FILE__, 'scriptUrl' => '/index.php', 'hostInfo' => 'http://example.test'],
		'cache' => ['class' => \yii\caching\ArrayCache::class],
		'db' => ['class' => \yii\db\Connection::class, 'dsn' => 'sqlite::memory:', 'tablePrefix' => 'test_'],
		'assetManager' => ['basePath' => $temp, 'baseUrl' => '/assets'],
	],
], $config));
if (!YII_ENV_DEV) {
	foreach (array_keys($config['controllerMap']) as $id) {
		try {
			$app->runAction($id . '/index');
			throw new \RuntimeException('Preview allowed in production: ' . $id);
		} catch (\yii\web\ForbiddenHttpException $exception) {
			// Every mapped preview controller must deny access.
		}
	}
	echo "PASS: production denies every preview controller.\n";
	exit;
}
$app->db->createCommand('PRAGMA foreign_keys=ON')->execute();
$app->db->createCommand()->createTable('{{%iso_country}}', ['alpha_2' => 'char(2) PRIMARY KEY'])->execute();
$app->db->createCommand()->createTable('{{%iso_language}}', ['iso639_3' => 'char(3) PRIMARY KEY'])->execute();
require dirname(__DIR__) . '/migrations/m261202_120000_create_contacts_tables.php';
ob_start();
(new m261202_120000_create_contacts_tables(['db' => $app->db]))->safeUp();
ob_end_clean();
$routes = ['site/index', 'contacts/index', 'contacts/create'];
foreach (['categories', 'channel-types', 'languages', 'places'] as $list) {
	$routes[] = 'contacts/' . $list;
	$routes[] = ['contacts/' . $list, ['new' => 1]];
}
foreach ($routes as $route) {
	[$action, $params] = is_array($route) ? $route : [$route, []];
	$output = $app->runAction($action, $params);
	if (!is_string($output) || !str_contains($output, '<html')) {
		throw new \RuntimeException('Failed to render ' . $action);
	}
}
foreach (['view', 'edit', 'categories', 'channel-types', 'languages', 'places'] as $action) {
	try {
		$app->runAction('contacts/' . $action, ['id' => 999]);
		throw new \RuntimeException('Missing record accepted: ' . $action);
	} catch (\yii\web\NotFoundHttpException $exception) {
		// Each current record route must reject a missing ID.
	}
}
$language = new \p2m\contacts\models\ContactsLanguage(['code' => 'demo', 'name' => 'Demo', 'iso639_3' => 'eng']);
if (!$language->validate(['iso639_3']) || $language->iso6393->iso639_3 !== 'eng') {
	throw new \RuntimeException('Valid ISO language lookup failed.');
}
$language->iso639_3 = 'zzz';
if ($language->validate(['iso639_3'])) {
	throw new \RuntimeException('Invalid ISO language accepted.');
}
$place = new \p2m\contacts\models\ContactsPlace(['name' => 'Demo', 'country_code' => 'AU']);
if (!$place->validate(['country_code']) || $place->countryCode->alpha_2 !== 'AU') {
	throw new \RuntimeException('Valid ISO country lookup failed.');
}
$place->country_code = 'ZZ';
if ($place->validate(['country_code'])) {
	throw new \RuntimeException('Invalid ISO country accepted.');
}
echo "PASS: 11 rendered pages, 6 missing-record paths and public ISO lookups.\n";
