<?php
/** Dataset/schema check only. Never loads site configuration or a site database. */
$autoload = getenv('CTS_TEST_AUTOLOAD');
if (!$autoload || !is_file($autoload)) {
	fwrite(STDERR, "Set CTS_TEST_AUTOLOAD to an application's vendor/autoload.php.\n");
	exit(1);
}
$loader = require $autoload;
require dirname($autoload) . '/yiisoft/yii2/Yii.php';
$loader->addPsr4('p2m\\contacts\\', dirname(__DIR__));
require dirname(__DIR__) . '/migrations/m261202_120000_create_contacts_tables.php';
$data = require dirname(__DIR__) . '/demo/data/contacts.php';
$groups = [
	'languages' => ['cts_language', []],
	'places' => ['cts_place', ['parent' => ['places', 'parent_id']]],
	'channel_types' => ['cts_channel_type', []],
	'categories' => ['cts_category', []],
	'relationship_types' => ['cts_relationship_type', []],
	'contacts' => ['cts_contact', ['primary_language' => ['languages', 'primary_language_id'], 'place' => ['places', 'place_id']]],
	'contact_categories' => ['cts_contact_category', ['contact' => ['contacts', 'contact_id'], 'category' => ['categories', 'category_id']]],
	'addresses' => ['cts_contact_address', ['contact' => ['contacts', 'contact_id'], 'place' => ['places', 'place_id']]],
	'channels' => ['cts_contact_channel', ['contact' => ['contacts', 'contact_id'], 'type' => ['channel_types', 'channel_type_id']]],
	'names' => ['cts_contact_name', ['contact' => ['contacts', 'contact_id']]],
	'relationships' => ['cts_contact_relationship', ['contact' => ['contacts', 'contact_id'], 'related_contact' => ['contacts', 'related_contact_id'], 'type' => ['relationship_types', 'relationship_type_id']]],
	'notes' => ['cts_contact_note', ['contact' => ['contacts', 'contact_id']]],
];
if (array_keys($data) !== array_keys($groups)) {
	throw new \RuntimeException('Unexpected dataset sections or order.');
}
foreach (['', 'demo_'] as $prefix) {
	$app = new \yii\console\Application([
		'id' => 'cts-demo-data-test', 'basePath' => __DIR__,
		'components' => ['cache' => ['class' => \yii\caching\ArrayCache::class],
			'db' => ['class' => \yii\db\Connection::class, 'dsn' => 'sqlite::memory:', 'tablePrefix' => $prefix]],
	]);
	$db = $app->db;
	$db->open();
	$db->createCommand('PRAGMA foreign_keys=ON')->execute();
	$db->createCommand()->createTable('{{%iso_country}}', ['alpha_2' => 'char(2) PRIMARY KEY'])->execute();
	$db->createCommand()->createTable('{{%iso_language}}', ['iso639_3' => 'char(3) PRIMARY KEY'])->execute();
	// Validate the fixture's ISO choices against the dependency's public dataset,
	// then supply the corresponding parent keys to this disposable schema.
	foreach (array_unique(array_filter(array_column($data['languages'], 'iso639_3'))) as $code) {
		if (\p2m\iso\models\IsoLanguage::findOne($code) === null) {
			throw new \RuntimeException('Unknown language code: ' . $code);
		}
		$db->createCommand()->insert('{{%iso_language}}', ['iso639_3' => $code])->execute();
	}
	foreach (array_unique(array_filter(array_column($data['places'], 'country_code'))) as $code) {
		if (\p2m\iso\models\IsoCountry::findOne($code) === null) {
			throw new \RuntimeException('Unknown country code: ' . $code);
		}
		$db->createCommand()->insert('{{%iso_country}}', ['alpha_2' => $code])->execute();
	}
	ob_start();
	(new m261202_120000_create_contacts_tables(['db' => $db]))->safeUp();
	ob_end_clean();
	$transaction = $db->beginTransaction();
	try {
		$ids = [];
		foreach ($groups as $group => [$table, $references]) {
			foreach ($data[$group] as $key => $row) {
				if (!is_string($key) || isset($row['id'])) {
					throw new \RuntimeException('Expected symbolic fixture key: ' . $group);
				}
				foreach ($references as $field => [$targetGroup, $column]) {
					if (!array_key_exists($field, $row)) {
						throw new \RuntimeException('Missing reference: ' . $group . '/' . $key . '/' . $field);
					}
					if ($row[$field] !== null && !isset($ids[$targetGroup][$row[$field]])) {
						throw new \RuntimeException('Unresolved fixture reference: ' . $group . '/' . $key . '/' . $field);
					}
					$row[$column] = $row[$field] === null ? null : $ids[$targetGroup][$row[$field]];
					unset($row[$field]);
				}
				$db->createCommand()->insert('{{%' . $table . '}}', $row)->execute();
				$ids[$group][$key] = $group === 'contact_categories' ? true : (int) $db->getLastInsertID();
			}
			$count = (int) $db->createCommand('SELECT COUNT(*) FROM {{%' . $table . '}}')->queryScalar();
			if ($count !== count($data[$group])) {
				throw new \RuntimeException('Count mismatch: ' . $group);
			}
		}
		if ($db->createCommand('PRAGMA foreign_key_check')->queryAll() !== []) {
			throw new \RuntimeException('Foreign key violations.');
		}
		// The test never persists a dataset, even to a disk-based test database.
		$transaction->rollBack();
	} catch (\Throwable $exception) {
		if ($transaction->isActive) {
			$transaction->rollBack();
		}
		throw $exception;
	}
	$db->close();
}
echo "PASS: all twelve demo sections, symbolic references, ISO choices and schema constraints (two prefixes).\n";
