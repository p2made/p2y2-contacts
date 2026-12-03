<?php

namespace p2m\contacts\demo;

use Yii;
use yii\db\Connection;
use yii\db\Query;

/** Optional development utility. Never registered or invoked during installation. */
class DemoDataLoader
{
	private Connection $db;

	public function __construct(Connection $db)
	{
		$this->db = $db;
	}

	/** Insertion order and symbolic-reference mapping, shared with dataset tests. */
	public static function groups(): array
	{
		return [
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
	}

	/** Read-only checks; throws before loading if the target is unsuitable. */
	public function check(array $data): array
	{
		if (!defined('YII_ENV_DEV') || !YII_ENV_DEV || !(Yii::$app instanceof \yii\console\Application)) {
			throw new \RuntimeException(Yii::t('p2m/cts', 'The demo loader requires a development console application.'));
		}
		if (!in_array($this->db->driverName, ['mysql', 'sqlite'], true)) {
			throw new \RuntimeException(Yii::t('p2m/cts', 'The demo loader currently supports MySQL and SQLite only.'));
		}
		if ($this->db->getTransaction() !== null) {
			throw new \RuntimeException(Yii::t('p2m/cts', 'Run the demo loader outside an existing transaction.'));
		}
		$foreignKeys = $this->db->driverName === 'mysql'
			? $this->db->createCommand('SELECT @@FOREIGN_KEY_CHECKS')->queryScalar()
			: $this->db->createCommand('PRAGMA foreign_keys')->queryScalar();
		if ((int) $foreignKeys !== 1) {
			throw new \RuntimeException(Yii::t('p2m/cts', 'Enable foreign-key enforcement on the connection before loading demo data.'));
		}
		$groups = self::groups();
		if (array_keys($data) !== array_keys($groups)) {
			throw new \RuntimeException(Yii::t('p2m/cts', 'Unexpected demo sections or insertion order.'));
		}
		foreach (['iso_country', 'iso_language'] as $table) {
			$this->schema($table);
		}
		$counts = [];
		foreach ($groups as $group => [$table, $references]) {
			$schema = $this->schema($table);
			if (!is_array($data[$group]) || $data[$group] === []) {
				throw new \RuntimeException(Yii::t('p2m/cts', 'Missing demo records: {detail}', ['detail' => $group]));
			}
			foreach ($data[$group] as $key => $row) {
				if (!is_string($key) || $key === '' || !is_array($row)) {
					throw new \RuntimeException(Yii::t('p2m/cts', 'Invalid fixture key or row in {detail}', ['detail' => $group]));
				}
				foreach ($row as $column => $value) {
					if ($column === 'id' || str_ends_with($column, '_id')
						|| in_array($column, ['created_at', 'updated_at', 'created_by', 'updated_by'], true)) {
						throw new \RuntimeException(Yii::t('p2m/cts', 'Use symbolic references and loader-managed audit values: {detail}', ['detail' => $group . '/' . $key . '/' . $column]));
					}
					if (!isset($references[$column]) && !isset($schema->columns[$column])) {
						throw new \RuntimeException(Yii::t('p2m/cts', 'Unknown fixture field: {detail}', ['detail' => $group . '/' . $key . '/' . $column]));
					}
				}
				foreach ($references as $field => [$target]) {
					if (!array_key_exists($field, $row)
						|| ($row[$field] !== null && (!is_string($row[$field]) || !isset($data[$target][$row[$field]])))) {
						throw new \RuntimeException(Yii::t('p2m/cts', 'Missing or unresolved fixture reference: {detail}', ['detail' => $group . '/' . $key . '/' . $field]));
					}
				}
				foreach (['iso639_3' => ['iso_language', 'iso639_3'],
					'language_code' => ['iso_language', 'iso639_3'],
					'country_code' => ['iso_country', 'alpha_2']] as $field => [$isoTable, $isoColumn]) {
					if (isset($row[$field]) && !(new Query())->from('{{%' . $isoTable . '}}')
						->where([$isoColumn => $row[$field]])->exists($this->db)) {
						throw new \RuntimeException(Yii::t('p2m/cts', 'Missing ISO reference data: {detail}', ['detail' => $field . '=' . $row[$field]]));
					}
				}
			}
			$counts[$group] = count($data[$group]);
		}
		// Atomic rollback requires transactional MySQL tables, including on a host
		// whose schema has been changed since our migrations were installed.
		if ($this->db->driverName === 'mysql') {
			foreach ($groups as [$table]) {
				$name = $this->db->tablePrefix . $table;
				$engine = $this->db->createCommand('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :name', [':name' => $name])->queryScalar();
				if (strtoupper((string) $engine) !== 'INNODB') {
					throw new \RuntimeException(Yii::t('p2m/cts', 'Demo loading requires InnoDB: {detail}', ['detail' => $name]));
				}
			}
		}
		$this->assertEmpty();
		return $counts;
	}

	/** Insert the complete dataset in one transaction; no deletes or schema writes. */
	public function load(array $data): array
	{
		$counts = $this->check($data);
		$lock = null;
		if ($this->db->driverName === 'mysql') {
			$database = $this->db->createCommand('SELECT DATABASE()')->queryScalar();
			$lock = 'cts-demo-' . substr(hash('sha256', $database . ':' . $this->db->tablePrefix), 0, 48);
			if ((int) $this->db->createCommand('SELECT GET_LOCK(:name, 0)', [':name' => $lock])->queryScalar() !== 1) {
				throw new \RuntimeException(Yii::t('p2m/cts', 'Another demo load is running, or the database lock is unavailable.'));
			}
		}
		$transaction = null;
		try {
			$transaction = $this->db->beginTransaction();
			$this->assertEmpty();
			$ids = [];
			$now = time();
			foreach (self::groups() as $group => [$table, $references]) {
				$schema = $this->schema($table);
				foreach ($data[$group] as $key => $row) {
					foreach ($references as $field => [$targetGroup, $column]) {
						$value = $row[$field];
						if ($value !== null && !isset($ids[$targetGroup][$value])) {
							throw new \RuntimeException(Yii::t('p2m/cts', 'Reference must be inserted first: {detail}', ['detail' => $group . '/' . $key . '/' . $field]));
						}
						$row[$column] = $value === null ? null : $ids[$targetGroup][$value];
						unset($row[$field]);
					}
					foreach (['created_at' => $now, 'updated_at' => $now, 'created_by' => null, 'updated_by' => null] as $field => $value) {
						if (isset($schema->columns[$field])) {
							$row[$field] = $value;
						}
					}
					$this->db->createCommand()->insert('{{%' . $table . '}}', $row)->execute();
					$ids[$group][$key] = $group === 'contact_categories' ? true : (int) $this->db->getLastInsertID();
				}
			}
			$transaction->commit();
			return $counts;
		} catch (\Throwable $exception) {
			if ($transaction !== null && $transaction->isActive) {
				$transaction->rollBack();
			}
			throw $exception;
		} finally {
			if ($lock !== null) {
				$this->db->createCommand('SELECT RELEASE_LOCK(:name)', [':name' => $lock])->queryScalar();
			}
		}
	}

	private function schema(string $table): \yii\db\TableSchema
	{
		$schema = $this->db->getTableSchema('{{%' . $table . '}}', true);
		if ($schema === null) {
			throw new \RuntimeException(Yii::t('p2m/cts', 'Apply the required migrations first; missing table: {detail}', ['detail' => $this->db->tablePrefix . $table]));
		}
		return $schema;
	}

	private function assertEmpty(): void
	{
		foreach (self::groups() as [$table]) {
			if ((new Query())->from('{{%' . $table . '}}')->exists($this->db)) {
				throw new \RuntimeException(Yii::t('p2m/cts', 'Refusing to mix demo and existing data; table is not empty: {detail}', ['detail' => $this->db->tablePrefix . $table]));
			}
		}
	}
}
