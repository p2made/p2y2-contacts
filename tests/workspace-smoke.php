<?php
/** Contacts workspace integration checks. No site configuration/database is used. */
define('YII_ENV', 'dev');
define('YII_ENABLE_ERROR_HANDLER', false);
$autoload = getenv('CTS_TEST_AUTOLOAD');
if (!$autoload || !is_file($autoload)) { fwrite(STDERR, "Set CTS_TEST_AUTOLOAD.\n"); exit(1); }
$composer = require $autoload;
require dirname($autoload) . '/yiisoft/yii2/Yii.php';
$composer->addPsr4('p2m\\contacts\\', dirname(__DIR__));
require dirname(__DIR__) . '/migrations/m261202_120000_create_contacts_tables.php';

use p2m\contacts\components\ContactEditor;
use p2m\contacts\models\ContactsContact;
use p2m\contacts\models\ContactsContactNote;
use p2m\contacts\models\ContactsContactChannel;
use p2m\contacts\demo\DemoDataLoader;

function expect(bool $condition, string $message): void {
	if (!$condition) {
		foreach (Yii::getLogger()->messages as $entry) { if ($entry[2] === 'p2m/cts') { fwrite(STDERR, (string) $entry[0] . "\n"); } }
		throw new \RuntimeException($message);
	}
}
function payload(ContactEditor $editor): array {
	return ['contact' => array_intersect_key($editor->contact->attributes, array_flip(['display_name', 'raw_name', 'kind', 'primary_language_id', 'place_id', 'is_active', 'notes'])),
		'revision' => $editor->revision, 'categories' => $editor->categories] + $editor->rows;
}
class WorkspaceGuest extends \yii\base\Component {
	public bool $isGuest = true;
	public $id = null;
	public function can($permission): bool { return false; }
}
$temp = sys_get_temp_dir() . '/cts-workspace-' . bin2hex(random_bytes(6));
mkdir($temp, 0700);
$app = new \yii\web\Application(\yii\helpers\ArrayHelper::merge([
	'id' => 'cts-workspace-test', 'basePath' => dirname(__DIR__), 'runtimePath' => $temp,
	'vendorPath' => dirname($autoload),
	'aliases' => ['@bower' => dirname($autoload) . '/bower-asset', '@npm' => dirname($autoload) . '/npm-asset'],
	'components' => [
		'user' => ['class' => WorkspaceGuest::class],
		'request' => ['cookieValidationKey' => 'isolated-test-only', 'url' => '/contacts', 'scriptFile' => __FILE__, 'scriptUrl' => '/index.php', 'hostInfo' => 'http://example.test'],
		'cache' => ['class' => \yii\caching\ArrayCache::class],
		'db' => ['class' => \yii\db\Connection::class, 'dsn' => 'sqlite::memory:', 'tablePrefix' => 'test_'],
		'assetManager' => ['basePath' => $temp, 'baseUrl' => '/assets'],
	],
], require dirname(__DIR__) . '/config/contacts.php'));
$db = $app->db; $db->open(); $db->createCommand('PRAGMA foreign_keys=ON')->execute();
$db->createCommand()->createTable('{{%iso_country}}', ['alpha_2' => 'char(2) PRIMARY KEY'])->execute();
$db->createCommand()->createTable('{{%iso_language}}', ['iso639_3' => 'char(3) PRIMARY KEY'])->execute();
ob_start(); (new m261202_120000_create_contacts_tables(['db' => $db]))->safeUp(); ob_end_clean();
expect(str_contains($app->runAction('contacts/index'), 'No contacts yet'), 'Empty workspace did not render.');
expect(str_contains($app->runAction('contacts/create'), 'data-contact-editor'), 'Create form did not render.');
// Use the independent fixture conversion test to seed this memory database: a
// console application is deliberately required by DemoDataLoader, not this web app.
$data = require dirname(__DIR__) . '/demo/data/contacts.php';
foreach (['AU', 'US', 'GB', 'DE', 'JP'] as $code) { $db->createCommand()->insert('{{%iso_country}}', ['alpha_2' => $code])->execute(); }
foreach (['eng', 'spa', 'fra', 'deu', 'jpn'] as $code) { $db->createCommand()->insert('{{%iso_language}}', ['iso639_3' => $code])->execute(); }
$ids = [];
foreach (DemoDataLoader::groups() as $group => [$table, $refs]) {
	foreach ($data[$group] as $key => $row) {
		foreach ($refs as $field => [$target, $column]) { $row[$column] = $row[$field] === null ? null : $ids[$target][$row[$field]]; unset($row[$field]); }
		$db->createCommand()->insert('{{%' . $table . '}}', $row)->execute();
		$ids[$group][$key] = $group === 'contact_categories' ? true : (int) $db->getLastInsertID();
	}
}
foreach ($ids['contacts'] as $id) {
	$card = $app->runAction('contacts/view', ['id' => $id]);
	expect(str_contains($card, '<article class="card">') && !str_contains($card, 'data-contacts-table'), 'Standalone card failed.');
	$edit = $app->runAction('contacts/edit', ['id' => $id]);
	expect(str_contains($edit, 'data-contact-editor') && !str_contains($edit, 'data-contacts-table'), 'Standalone edit form failed.');
	expect(substr_count($card, '<h1') === 1 && substr_count($edit, '<h1') === 1, 'Expected one page heading.');
}
$categoryPage = $app->runAction('contacts/categories');
expect(str_contains($categoryPage, 'data-contacts-table'), 'Category listing failed.');
expect(str_contains($app->runAction('contacts/categories', ['new' => 1]), 'category-editor'), 'Category create row failed.');
$categoryClass = \p2m\contacts\models\ContactsCategory::class;
$categoryEditor = \p2m\contacts\components\CategoryEditor::class;
$category = new $categoryClass();
$category->loadDefaultValues();
expect($categoryEditor::write($category, ['code' => 'test-category', 'name' => 'Test Category', 'is_active' => 1]), 'Category create failed.');
$categoryId = $category->id;
$revision = $categoryEditor::revision($category);
expect(!$categoryEditor::write($category, ['revision' => $revision, 'name' => '', 'is_active' => 7]), 'Invalid category accepted.');
$category = $categoryClass::findOne($categoryId);
$savedCategory = $categoryEditor::write($category, ['revision' => $revision, 'name' => 'Updated category', 'id' => 999]);
expect($savedCategory, 'Category edit failed: ' . json_encode($category->errors));
expect($category->id === $categoryId, 'Category ID was mass assigned.');
expect(!$categoryEditor::write($category, ['revision' => $revision, 'name' => 'Stale']), 'Stale category accepted.');
$category = $categoryClass::findOne($categoryId);
expect($categoryEditor::write($category, ['revision' => $categoryEditor::revision($category)], true), 'Unused category delete failed.');
$inactive = new $categoryClass(); $inactive->loadDefaultValues();
expect($categoryEditor::write($inactive, ['code' => 'inactive-test', 'name' => 'Inactive', 'is_active' => 0]), 'Inactive create failed.');
$inactiveRevision = $categoryEditor::revision($inactive);
$inactive = $categoryClass::findOne($inactive->id);
expect($categoryEditor::write($inactive, ['revision' => $inactiveRevision, 'name' => 'Still inactive']), 'Inactive revision failed.');
$used = $categoryClass::findOne($ids['categories']['client']);
expect(!$categoryEditor::write($used, ['revision' => $categoryEditor::revision($used)], true), 'Used category deleted.');
$duplicate = new $categoryClass(); $duplicate->loadDefaultValues();
expect(!$categoryEditor::write($duplicate, ['code' => $used->code, 'name' => 'Duplicate']), 'Duplicate category code accepted.');
foreach (['category-save', 'category-delete'] as $action) {
	try { $app->runAction('contacts/' . $action, ['id' => $used->id]); throw new \RuntimeException('GET category write allowed.'); }
	catch (\yii\web\MethodNotAllowedHttpException $expected) {}
}
$directory = $app->runAction('contacts/index');
expect(str_contains($directory, 'contacts/view') && !str_contains($directory, '<article class="card">'), 'Directory links/card separation failed.');
$redirect = $app->runAction('contacts/index', ['id' => $ids['contacts']['sarah-example']]);
expect($redirect instanceof \yii\web\Response && $redirect->statusCode === 302, 'Legacy link did not redirect.');
expect(str_contains($redirect->headers->get('Location'), 'contacts/view'), 'Wrong legacy redirect target.');
try { $app->runAction('contacts/view', ['id' => 99999]); throw new \RuntimeException('Missing contact accepted.'); }
catch (\yii\web\NotFoundHttpException $expected) {}
$contact = ContactsContact::findOne($ids['contacts']['sarah-example']);
$editor = new ContactEditor($contact); $input = payload($editor);
$input['contact']['display_name'] = 'Sarah Example Updated';
$input['notes']['new-note'] = ['body' => 'A fictitious test note.'];
expect($editor->save($input), 'Save failed: ' . implode('; ', $editor->errors));
expect(ContactsContact::findOne($contact->id)->display_name === 'Sarah Example Updated', 'Contact was not saved.');
expect(ContactsContactNote::find()->where(['contact_id' => $contact->id])->andWhere(['body' => 'A fictitious test note.'])->exists(), 'Note not added.');
$editor = new ContactEditor(ContactsContact::findOne($contact->id)); $input = payload($editor);
$input['notes'][0]['_delete'] = '1';
expect($editor->save($input), 'Explicit removal failed.');
$stale = new ContactEditor(ContactsContact::findOne($contact->id));
$newer = new ContactEditor(ContactsContact::findOne($contact->id)); $input = payload($newer);
$input['contact']['notes'] = 'Newer edit'; expect($newer->save($input), 'Newer save failed.');
expect(!$stale->save(payload($stale)), 'Stale edit was accepted.');
$editor = new ContactEditor(ContactsContact::findOne($contact->id)); $input = payload($editor);
$input['contact']['display_name'] = 'Should roll back';
$input['channels']['bad'] = ['channel_type_id' => $ids['channel_types']['website'], 'value' => 'javascript:alert(1)'];
expect(!$editor->save($input), 'Invalid URL accepted.');
expect(ContactsContact::findOne($contact->id)->display_name === 'Sarah Example Updated', 'Failed save did not roll back contact.');
$editor = new ContactEditor(ContactsContact::findOne($contact->id)); $input = payload($editor);
$alien = ContactsContactChannel::find()->where(['<>', 'contact_id', $contact->id])->one();
$input['channels'] = [['id' => $alien->id, '_delete' => '1']];
expect(!$editor->save($input), 'Another contact’s child could be removed.');
expect(ContactsContactChannel::findOne($alien->id) !== null, 'Another contact’s child was deleted.');
$new = new ContactsContact(); $new->loadDefaultValues(); $editor = new ContactEditor($new);
expect($editor->save(['contact' => ['display_name' => 'New Example', 'kind' => 'person', 'is_active' => '1'], 'channels' => [['channel_type_id' => $ids['channel_types']['email'], 'value' => 'new@example.test']]]), 'New aggregate failed: ' . implode('; ', $editor->errors));
expect(!$new->isNewRecord && $new->created_at !== null, 'New contact/audit missing.');
try { $app->runAction('contacts/save', ['id' => $contact->id]); throw new \RuntimeException('GET save allowed.'); }
catch (\yii\web\MethodNotAllowedHttpException $expected) {}
$productionController = new \p2m\contacts\controllers\ContactsController('production-contacts', $app);
try { $productionController->runAction('index'); throw new \RuntimeException('Guest production access allowed.'); }
catch (\yii\web\ForbiddenHttpException $expected) {}
try { $productionController->runAction('categories'); throw new \RuntimeException('Guest category access allowed.'); }
catch (\yii\web\ForbiddenHttpException $expected) {}
expect($db->createCommand('PRAGMA foreign_key_check')->queryAll() === [], 'Foreign key violation.');
echo "PASS: empty/new workspace, 50 populated pages, aggregate edits, explicit removal, ownership, rollback, stale edits, audit and access/verb safeguards.\n";
