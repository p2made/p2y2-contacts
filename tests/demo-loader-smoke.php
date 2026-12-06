<?php
/** Real loader/console tests; fresh in-memory databases only. */
define('YII_ENV', in_array('--production', $argv, true) ? 'prod' : 'dev');
define('YII_ENABLE_ERROR_HANDLER', false);
$autoload = getenv('CTS_TEST_AUTOLOAD');
if (!$autoload || !is_file($autoload)) {
	fwrite(STDERR, "Set CTS_TEST_AUTOLOAD to an application's vendor/autoload.php.\n");
	exit(1);
}
$composer = require $autoload;
require dirname($autoload) . '/yiisoft/yii2/Yii.php';
$composer->addPsr4('p2m\\contacts\\', dirname(__DIR__));
require dirname(__DIR__) . '/migrations/m261202_120000_create_contacts_tables.php';

use p2m\contacts\demo\DemoDataLoader;
use p2m\contacts\demo\commands\DemoController;
use yii\db\Query;

function verify(bool $condition, string $message): void
{
	if (!$condition) {
		throw new \RuntimeException($message);
	}
}

function refuses(callable $action, string $message): void
{
	try {
		$action();
	} catch (\Throwable $exception) {
		verify(str_contains($exception->getMessage(), $message), 'Unexpected refusal: ' . $exception->getMessage());
		return;
	}
	throw new \RuntimeException('Expected refusal: ' . $message);
}

function emptyContacts($db): void
{
	foreach (DemoDataLoader::groups() as [$table]) {
		verify(!(new Query())->from('{{%' . $table . '}}')->exists($db), 'Table not empty: ' . $table);
	}
}

class DemoTestController extends DemoController
{
	public string $output = '';
	public string $errors = '';
	public bool $answer = false;
	public function stdout($string) { $this->output .= $string; }
	public function stderr($string) { $this->errors .= $string; }
	public function confirm($message, $default = false) { return $this->answer; }
}

$data = require dirname(__DIR__) . '/demo/data/contacts.php';
foreach (['', 'demo_'] as $prefix) {
	$config = require dirname(__DIR__) . '/config/console-demo.php';
	$app = new \yii\console\Application(\yii\helpers\ArrayHelper::merge([
		'id' => 'cts-loader-test', 'basePath' => __DIR__,
		'components' => ['cache' => ['class' => \yii\caching\ArrayCache::class],
			'db' => ['class' => \yii\db\Connection::class, 'dsn' => 'sqlite::memory:', 'tablePrefix' => $prefix]],
	], $config));
	$db = $app->db;
	$loader = new DemoDataLoader($db);
	$command = new DemoTestController('contacts-demo', $app);
	if (!YII_ENV_DEV) {
		refuses(fn () => $loader->load($data), 'development console');
		verify($command->actionCheck() !== 0 && $command->actionLoad() !== 0, 'Production command allowed.');
		verify($db->isActive === false, 'Production command opened a connection.');
		continue;
	}
	$db->open();
	$db->createCommand('PRAGMA foreign_keys=ON')->execute();
	refuses(fn () => $loader->check($data), 'missing table');
	$db->createCommand()->createTable('{{%iso_country}}', ['alpha_2' => 'char(2) PRIMARY KEY'])->execute();
	$db->createCommand()->createTable('{{%iso_language}}', ['iso639_3' => 'char(3) PRIMARY KEY'])->execute();
	foreach (array_unique(array_filter(array_column($data['languages'], 'iso639_3'))) as $code) {
		$db->createCommand()->insert('{{%iso_language}}', ['iso639_3' => $code])->execute();
	}
	foreach (array_unique(array_filter(array_column($data['places'], 'country_code'))) as $code) {
		$db->createCommand()->insert('{{%iso_country}}', ['alpha_2' => $code])->execute();
	}
	ob_start();
	(new m261202_120000_create_contacts_tables(['db' => $db]))->safeUp();
	ob_end_clean();
	$mapped = $app->createController('contacts-demo/check');
	verify($mapped !== false && $mapped[0] instanceof DemoController, 'Console mapping failed.');
	verify($command->actionCheck() === 0, 'Check failed: ' . $command->errors);
	emptyContacts($db);
	verify($command->actionLoad() === 0, 'Cancellation failed.');
	emptyContacts($db);
	$command->interactive = false;
	verify($command->actionLoad() !== 0, 'Noninteractive load allowed.');
	emptyContacts($db);
	$command->interactive = true;

	$outer = $db->beginTransaction();
	refuses(fn () => $loader->load($data), 'existing transaction');
	$outer->rollBack();
	$db->createCommand('PRAGMA foreign_keys=OFF')->execute();
	refuses(fn () => $loader->load($data), 'foreign-key enforcement');
	$db->createCommand('PRAGMA foreign_keys=ON')->execute();

	$bad = $data;
	$bad['contacts']['sarah-example']['place'] = 'missing-place';
	refuses(fn () => $loader->load($bad), 'unresolved fixture reference');
	emptyContacts($db);
	$bad = $data;
	$bad['contacts']['sarah-example']['created_by'] = 'untrusted';
	refuses(fn () => $loader->load($bad), 'loader-managed audit');
	$bad = $data;
	$bad['names']['kenji-native']['kind'] = 'invalid';
	// Failure is late, after several table sections have already been inserted.
	refuses(fn () => $loader->load($bad), 'CHECK constraint failed');
	emptyContacts($db);
	verify($db->getTransaction() === null, 'Failed load left a transaction open.');

	$db->createCommand()->delete('{{%iso_language}}', ['iso639_3' => 'jpn'])->execute();
	refuses(fn () => $loader->load($data), 'Missing ISO reference data');
	$db->createCommand()->insert('{{%iso_language}}', ['iso639_3' => 'jpn'])->execute();
	$db->createCommand()->insert('{{%cts_category}}', ['code' => 'existing', 'name' => 'Existing'])->execute();
	refuses(fn () => $loader->load($data), 'not empty');
	verify((new Query())->from('{{%cts_category}}')->count('*', $db) == 1, 'Existing data changed.');
	$db->createCommand()->delete('{{%cts_category}}', ['code' => 'existing'])->execute();
	$before = time();
	$command->answer = true;
	verify($command->actionLoad() === 0, 'Confirmed load failed: ' . $command->errors);
	$after = time();
	foreach (DemoDataLoader::groups() as $group => [$table]) {
		verify((int) (new Query())->from('{{%' . $table . '}}')->count('*', $db) === count($data[$group]), 'Count mismatch: ' . $group);
		if (isset($db->getTableSchema('{{%' . $table . '}}')->columns['created_at'])) {
			foreach ((new Query())->from('{{%' . $table . '}}')->all($db) as $row) {
				verify($row['created_at'] >= $before && $row['created_at'] <= $after, 'Wrong timestamp.');
				verify($row['created_at'] === $row['updated_at'], 'Different initial audit times.');
				verify($row['created_by'] === null && $row['updated_by'] === null, 'Demo assigned an actor.');
			}
		}
	}
	verify($db->createCommand('PRAGMA foreign_key_check')->queryAll() === [], 'Foreign key violations.');
	refuses(fn () => $loader->load($data), 'not empty');
	verify((int) (new Query())->from('{{%cts_contact}}')->count('*', $db) === 25, 'Repeat load changed contacts.');
	$db->close();
}
echo YII_ENV_DEV
	? "PASS: demo preflight, command confirmation, refusal safeguards, atomic rollback, audit fields and loading (two prefixes).\n"
	: "PASS: production rejects the demo command and loader without opening the database.\n";
