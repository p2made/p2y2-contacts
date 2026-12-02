<?php

/** Isolated schema checks. Never connects to the application's database. */
$autoload = getenv('CTS_TEST_AUTOLOAD');
if (!$autoload || !is_file($autoload)) {
	fwrite(STDERR, "Set CTS_TEST_AUTOLOAD to a Yii application's vendor/autoload.php.\n");
	exit(1);
}
require $autoload;
require dirname($autoload) . '/yiisoft/yii2/Yii.php';
require dirname(__DIR__) . '/migrations/m261202_120000_create_contacts_tables.php';
new \yii\console\Application([
	'id' => 'cts-schema-test',
	'basePath' => __DIR__,
	'components' => ['cache' => ['class' => \yii\caching\ArrayCache::class]],
]);

function expectFailure(callable $action, string $message): void
{
	try {
		$action();
	} catch (\Exception $exception) {
		return;
	}
	throw new \RuntimeException($message);
}

foreach (['', 'test_'] as $prefix) {
	$db = new \yii\db\Connection(['dsn' => 'sqlite::memory:', 'tablePrefix' => $prefix]);
	$db->open();
	$db->createCommand('PRAGMA foreign_keys = ON')->execute();
	$migration = new m261202_120000_create_contacts_tables(['db' => $db]);
	expectFailure(fn () => $migration->safeUp(), 'Missing prerequisites were accepted.');
	// Minimal ISO parent schemas: the contacts migration must not create/alter them.
	$db->createCommand()->createTable('{{%iso_country}}', ['alpha_2' => 'char(2) PRIMARY KEY'])->execute();
	$db->createCommand()->createTable('{{%iso_language}}', ['iso639_3' => 'char(3) PRIMARY KEY'])->execute();
	$db->createCommand()->insert('{{%iso_country}}', ['alpha_2' => 'AU'])->execute();
	$db->createCommand()->insert('{{%iso_language}}', ['iso639_3' => 'eng'])->execute();
	$migration->safeUp();
	expectFailure(fn () => $migration->safeUp(), 'Existing tables were accepted.');
	$insert = fn ($table, $values) => $db->createCommand()->insert('{{%' . $table . '}}', $values)->execute();
	$insert('cts_language', ['id' => 1, 'code' => 'english', 'name' => 'English', 'iso639_3' => 'eng']);
	$insert('cts_language', ['id' => 2, 'code' => 'sample-family', 'name' => 'Sample family', 'kind' => 'family']);
	expectFailure(fn () => $insert('cts_language', ['code' => 'bad', 'name' => 'Bad', 'kind' => 'family', 'iso639_3' => 'eng']), 'Family accepted an ISO language.');
	$insert('cts_place', ['id' => 1, 'name' => 'Australia', 'kind' => 'country', 'country_code' => 'AU']);
	$insert('cts_place', ['id' => 2, 'name' => 'Example Bay', 'parent_id' => 1]);
	expectFailure(fn () => $insert('cts_place', ['name' => 'Invalid', 'country_code' => 'ZZ']), 'Invalid country accepted.');
	$insert('cts_contact', ['id' => 1, 'display_name' => 'Alex Example', 'kind' => 'person', 'primary_language_id' => 1, 'place_id' => 2]);
	$insert('cts_contact', ['id' => 2, 'display_name' => 'Example Workshop', 'kind' => 'organisation']);
	$insert('cts_channel_type', ['id' => 1, 'code' => 'email', 'name' => 'Email', 'value_kind' => 'email']);
	$insert('cts_contact_channel', ['contact_id' => 1, 'channel_type_id' => 1, 'value' => 'alex@example.test']);
	expectFailure(fn () => $insert('cts_contact_channel', ['contact_id' => 999, 'channel_type_id' => 1, 'value' => 'nobody@example.test']), 'Orphan channel accepted.');
	$insert('cts_category', ['id' => 1, 'code' => 'demo', 'name' => 'Demonstration']);
	$insert('cts_contact_category', ['contact_id' => 1, 'category_id' => 1]);
	expectFailure(fn () => $insert('cts_contact_category', ['contact_id' => 1, 'category_id' => 1]), 'Duplicate category accepted.');
	$insert('cts_relationship_type', ['id' => 1, 'code' => 'works-for', 'name' => 'Works for', 'inverse_name' => 'Employs']);
	$insert('cts_contact_relationship', ['contact_id' => 1, 'related_contact_id' => 2, 'relationship_type_id' => 1]);
	expectFailure(fn () => $insert('cts_contact_relationship', ['contact_id' => 1, 'related_contact_id' => 1, 'relationship_type_id' => 1]), 'Self relationship accepted.');
	expectFailure(fn () => $db->createCommand()->delete('{{%cts_contact}}', ['id' => 1])->execute(), 'Referenced contact deletion accepted.');
	$db->createCommand()->delete('{{%cts_contact_relationship}}')->execute();
	$db->createCommand()->delete('{{%cts_contact}}', ['id' => 1])->execute();
	if ((int) $db->createCommand('SELECT COUNT(*) FROM {{%cts_contact_channel}}')->queryScalar() !== 0) {
		throw new \RuntimeException('Channel deletion did not cascade.');
	}
	$migration->safeDown();
	$migration->safeUp();
	$migration->safeDown();
	if (count($db->schema->getTableNames()) !== 2) {
		throw new \RuntimeException('Rollback removed ISO tables or left contacts tables.');
	}
	$db->close();
}
echo "PASS: SQLite schema, prefixes, references, constraints, deletion and re-application.\n";
