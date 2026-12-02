<?php

use yii\db\Migration;

/** Creates the reusable contacts foundation, not an application's CRM workflow. */
class m261202_120000_create_contacts_tables extends Migration
{
	public function safeUp()
	{
		// Check prerequisites and collisions before issuing any DDL. MySQL DDL
		// commits implicitly, even inside safeUp(). Never replace existing tables.
		foreach (['iso_country', 'iso_language'] as $name) {
			if ($this->db->getTableSchema('{{%' . $name . '}}', true) === null) {
				throw new \RuntimeException('Apply the p2y2-iso-tables migrations first: missing ' . $name);
			}
		}
		foreach ($this->tables() as $name) {
			if ($this->db->getTableSchema('{{%' . $name . '}}', true) !== null) {
				throw new \RuntimeException('Contacts migration will not replace existing table: ' . $name);
			}
		}

		$this->table('cts_language', [
			'id' => $this->primaryKey(),
			'code' => $this->string(64)->notNull()->unique(),
			'name' => $this->string(128)->notNull(),
			'kind' => $this->string(16)->notNull()->defaultValue('language'),
			'iso639_3' => $this->char(3)->unique(),
			'description' => $this->text(),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			'sort_order' => $this->integer()->notNull()->defaultValue(0),
			"CHECK (kind IN ('language', 'family', 'unresolved'))",
			"CHECK (kind = 'language' OR iso639_3 IS NULL)",
			$this->fk('iso639_3', 'iso_language', 'iso639_3'),
		]);

		$this->table('cts_place', [
			'id' => $this->primaryKey(),
			'name' => $this->string(255)->notNull(),
			'kind' => $this->string(16)->notNull()->defaultValue('locality'),
			'parent_id' => $this->integer(),
			'country_code' => $this->char(2),
			'notes' => $this->text(),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			"CHECK (kind IN ('country', 'region', 'locality', 'other'))",
			$this->fk('parent_id', 'cts_place'),
			$this->fk('country_code', 'iso_country', 'alpha_2'),
		]);

		$this->table('cts_contact', array_merge([
			'id' => $this->primaryKey(),
			'kind' => $this->string(16)->notNull()->defaultValue('unknown'),
			'display_name' => $this->string(255)->notNull(),
			'raw_name' => $this->string(255),
			'primary_language_id' => $this->integer(),
			'place_id' => $this->integer(),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			'notes' => $this->text(),
			"CHECK (kind IN ('person', 'organisation', 'unknown'))",
			$this->fk('primary_language_id', 'cts_language'),
			$this->fk('place_id', 'cts_place'),
		], $this->audit()));

		$this->table('cts_contact_name', [
			'id' => $this->primaryKey(),
			'contact_id' => $this->integer()->notNull(),
			'name' => $this->string(255)->notNull(),
			'kind' => $this->string(24)->notNull()->defaultValue('alias'),
			'language_code' => $this->char(3),
			'sort_order' => $this->integer()->notNull()->defaultValue(0),
			"CHECK (kind IN ('alias', 'native', 'translation', 'transliteration', 'former'))",
			$this->fk('contact_id', 'cts_contact', 'id', 'CASCADE'),
			$this->fk('language_code', 'iso_language', 'iso639_3'),
		]);

		$this->table('cts_channel_type', [
			'id' => $this->primaryKey(),
			'code' => $this->string(64)->notNull()->unique(),
			'name' => $this->string(128)->notNull(),
			'value_kind' => $this->string(16)->notNull()->defaultValue('url'),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			'sort_order' => $this->integer()->notNull()->defaultValue(0),
			"CHECK (value_kind IN ('url', 'email', 'phone', 'handle', 'text'))",
		]);

		$this->table('cts_contact_channel', array_merge([
			'id' => $this->primaryKey(),
			'contact_id' => $this->integer()->notNull(),
			'channel_type_id' => $this->integer()->notNull(),
			'value' => $this->string(2048)->notNull(),
			'display_value' => $this->string(255),
			'label' => $this->string(128),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			'sort_order' => $this->integer()->notNull()->defaultValue(0),
			'last_verified_at' => $this->integer(),
			'notes' => $this->text(),
			$this->fk('contact_id', 'cts_contact', 'id', 'CASCADE'),
			$this->fk('channel_type_id', 'cts_channel_type'),
		], $this->audit()));

		$this->table('cts_contact_address', array_merge([
			'id' => $this->primaryKey(),
			'contact_id' => $this->integer()->notNull(),
			'label' => $this->string(128),
			'address' => $this->text()->notNull(),
			'place_id' => $this->integer(),
			'postal_code' => $this->string(32),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			'sort_order' => $this->integer()->notNull()->defaultValue(0),
			$this->fk('contact_id', 'cts_contact', 'id', 'CASCADE'),
			$this->fk('place_id', 'cts_place'),
		], $this->audit()));

		$this->table('cts_category', [
			'id' => $this->primaryKey(),
			'code' => $this->string(64)->notNull()->unique(),
			'name' => $this->string(128)->notNull(),
			'description' => $this->text(),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			'sort_order' => $this->integer()->notNull()->defaultValue(0),
		]);
		$this->table('cts_contact_category', [
			'contact_id' => $this->integer()->notNull(),
			'category_id' => $this->integer()->notNull(),
			'PRIMARY KEY ([[contact_id]], [[category_id]])',
			$this->fk('contact_id', 'cts_contact', 'id', 'CASCADE'),
			$this->fk('category_id', 'cts_category'),
		]);

		$this->table('cts_relationship_type', [
			'id' => $this->primaryKey(),
			'code' => $this->string(64)->notNull()->unique(),
			'name' => $this->string(128)->notNull(),
			'inverse_name' => $this->string(128)->notNull(),
			'description' => $this->text(),
			'is_active' => $this->boolean()->notNull()->defaultValue(true),
			'sort_order' => $this->integer()->notNull()->defaultValue(0),
		]);
		$this->table('cts_contact_relationship', array_merge([
			'id' => $this->primaryKey(),
			'contact_id' => $this->integer()->notNull(),
			'related_contact_id' => $this->integer()->notNull(),
			'relationship_type_id' => $this->integer()->notNull(),
			'role_title' => $this->string(255),
			'started_on' => $this->date(),
			'ended_on' => $this->date(),
			'notes' => $this->text(),
			'CHECK (contact_id <> related_contact_id)',
			'CHECK (started_on IS NULL OR ended_on IS NULL OR ended_on >= started_on)',
			$this->fk('contact_id', 'cts_contact'),
			$this->fk('related_contact_id', 'cts_contact'),
			$this->fk('relationship_type_id', 'cts_relationship_type'),
		], $this->audit()));

		$this->table('cts_contact_note', array_merge([
			'id' => $this->primaryKey(),
			'contact_id' => $this->integer()->notNull(),
			'body' => $this->text()->notNull(),
			$this->fk('contact_id', 'cts_contact', 'id', 'CASCADE'),
		], $this->audit()));

		foreach ([
			'cts_place' => ['parent_id', 'country_code', 'name'],
			'cts_contact' => ['display_name', 'primary_language_id', 'place_id'],
			'cts_contact_name' => ['contact_id', 'language_code'],
			'cts_contact_channel' => ['contact_id', 'channel_type_id'],
			'cts_contact_address' => ['contact_id', 'place_id'],
			'cts_contact_category' => ['category_id'],
			'cts_contact_relationship' => ['contact_id', 'related_contact_id', 'relationship_type_id'],
			'cts_contact_note' => ['contact_id'],
		] as $table => $columns) {
			foreach ($columns as $column) {
				$this->createIndex('ix_' . $table . '_' . $column, '{{%' . $table . '}}', $column);
			}
		}
	}

	public function safeDown()
	{
		foreach (array_reverse($this->tables()) as $name) {
			if ($name === 'cts_place') {
				// SQLite DROP TABLE performs implicit deletes and enforces RESTRICT.
				$this->update('{{%cts_place}}', ['parent_id' => null]);
			}
			$this->dropTable('{{%' . $name . '}}');
		}
	}

	private function tables(): array
	{
		return ['cts_language', 'cts_place', 'cts_contact', 'cts_contact_name',
			'cts_channel_type', 'cts_contact_channel', 'cts_contact_address',
			'cts_category', 'cts_contact_category', 'cts_relationship_type',
			'cts_contact_relationship', 'cts_contact_note'];
	}

	private function audit(): array
	{
		// Filled by application/model behaviours, not by running a schema migration.
		// No dependency on the host's user table or its primary-key type.
		return ['created_at' => $this->integer(), 'updated_at' => $this->integer(),
			'created_by' => $this->string(128), 'updated_by' => $this->string(128)];
	}

	private function table(string $name, array $columns): void
	{
		// Table-level constraints must follow every column (including audit fields).
		$definitions = [];
		$constraints = [];
		foreach ($columns as $key => $definition) {
			if (is_int($key)) {
				$constraints[] = $definition;
			} else {
				$definitions[$key] = $definition;
			}
		}
		$options = $this->db->driverName === 'mysql'
			? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB' : null;
		$this->createTable('{{%' . $name . '}}', array_merge($definitions, $constraints), $options);
	}

	private function fk(string $column, string $table, string $target = 'id', string $delete = 'RESTRICT'): string
	{
		// Inline foreign keys work in both MySQL and SQLite CREATE TABLE statements.
		return 'FOREIGN KEY ([[' . $column . ']]) REFERENCES {{%' . $table . '}} ([[' . $target . ']])'
			. ' ON DELETE ' . $delete . ' ON UPDATE RESTRICT';
	}
}
