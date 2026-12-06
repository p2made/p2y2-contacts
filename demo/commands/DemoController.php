<?php

namespace p2m\contacts\demo\commands;

use Yii;
use p2m\contacts\demo\DemoDataLoader;
use yii\console\Controller;
use yii\console\ExitCode;

/** Explicitly registered development-only console command. */
class DemoController extends Controller
{
	/** Check the target and fixture without inserting records. */
	public function actionCheck(): int
	{
		return $this->execute(false);
	}

	/** Confirm the target and load the bundled fixture into empty contacts tables. */
	public function actionLoad(): int
	{
		return $this->execute(true);
	}

	private function execute(bool $load): int
	{
		try {
			if (!defined('YII_ENV_DEV') || !YII_ENV_DEV) {
				throw new \RuntimeException(Yii::t('p2m/cts', 'The demo command is available only in development.'));
			}
			$db = Yii::$app->db;
			$loader = new DemoDataLoader($db);
			$data = require dirname(__DIR__) . '/data/contacts.php';
			$counts = $loader->check($data);
			// Never print a DSN: unusual DSNs can contain credentials.
			$database = $db->driverName === 'mysql'
				? $db->createCommand('SELECT DATABASE()')->queryScalar()
				: $db->createCommand('PRAGMA database_list')->queryAll()[0]['file'];
			$this->stdout(Yii::t('p2m/cts', 'Configured database: {driver} / {name}; table prefix: {prefix}', [
				'driver' => $db->driverName, 'name' => $database ?: ':memory:', 'prefix' => $db->tablePrefix ?: '(none)',
			]) . "\n");
			foreach ($counts as $group => $count) {
				$this->stdout($group . ': ' . $count . "\n");
			}
			if (!$load) {
				$this->stdout(Yii::t('p2m/cts', 'Preflight passed. No records were inserted. This is not a full model-validation test.') . "\n");
				return ExitCode::OK;
			}
			if (!$this->interactive) {
				throw new \RuntimeException(Yii::t('p2m/cts', 'Demo loading requires interactive confirmation. Run without --interactive=0.'));
			}
			if (!$this->confirm(Yii::t('p2m/cts', 'Load fictitious demo data into this database? Keep other writers stopped until loading finishes.'), false)) {
				$this->stdout(Yii::t('p2m/cts', 'Cancelled. No records were inserted.') . "\n");
				return ExitCode::OK;
			}
			$loader->load($data);
			$this->stdout(Yii::t('p2m/cts', 'Demo data loaded successfully in one transaction.') . "\n");
			return ExitCode::OK;
		} catch (\Throwable $exception) {
			$this->stderr(Yii::t('p2m/cts', 'Demo command failed: {message}', ['message' => $exception->getMessage()]) . "\n");
			return ExitCode::UNSPECIFIED_ERROR;
		}
	}
}
