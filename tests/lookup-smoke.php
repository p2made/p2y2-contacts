<?php
/** Uses only the workspace test's isolated SQLite database. */
require __DIR__ . '/workspace-smoke.php';

use p2m\contacts\components\LookupEditor;
use p2m\contacts\models\ContactsChannelType;
use p2m\contacts\models\ContactsLanguage;
use p2m\contacts\models\ContactsPlace;

expect($app->urlManager->createUrl(['contacts/channel-types']) === '/contacts/channel-types', 'Wrong channel-types URL.');
$channelPage = $app->runAction('contacts/channel-types');
expect(str_contains($channelPage, '/contacts/channel-types?new=1'), 'Add link uses the wrong route.');
expect(!str_contains($channelPage, '/contacts/channelTypes'), 'CamelCase URL remains.');
[$channelClass, $channelView] = LookupEditor::definition('channel-types');
expect($channelView === 'channelTypes', 'View name should remain independent of the route.');

foreach (['channel-types', 'languages', 'places'] as $list) {
	[$class] = LookupEditor::definition($list);
	expect(str_contains($app->runAction('contacts/' . $list), 'data-contacts-table'), 'Lookup directory failed: ' . $list);
	expect(str_contains($app->runAction('contacts/' . $list, ['new' => 1]), 'lookup-editor'), 'Lookup create failed: ' . $list);
	$existing = $class::find()->one();
	$page = $app->runAction('contacts/' . $list, ['id' => $existing->id]);
	expect(str_contains($page, 'lookup-editor') && !str_contains($page, 'data-contacts-table'), 'Lookup edit failed.');
	expect(!str_contains($page, 'yii-grid-view'), 'GridView remains.');
	$input = ['name' => 'Demo test', 'code' => 'demo-test', 'is_active' => '1', 'kind' => 'other', 'value_kind' => 'text'];
	if ($list === 'languages') { $input['kind'] = 'unresolved'; }
	$model = new $class(); $model->loadDefaultValues();
	expect(LookupEditor::write($list, $model, $input), 'Create failed: ' . json_encode($model->errors));
	$id = $model->id; $revision = LookupEditor::revision($model);
	$model = $class::findOne($id);
	expect(LookupEditor::write($list, $model, ['revision' => $revision, 'name' => 'Updated', 'id' => 999]), 'Edit failed.');
	expect($model->id === $id, 'ID was mass assigned.');
	$model = $class::findOne($id);
	expect(!LookupEditor::write($list, $model, ['revision' => $revision, 'name' => 'Stale']), 'Stale lookup edit accepted.');
	$model = $class::findOne($id);
	expect(!LookupEditor::write($list, $model, ['revision' => LookupEditor::revision($model), 'name' => ['bad']]), 'Array input accepted.');
	$model = $class::findOne($id);
	expect(LookupEditor::write($list, $model, ['revision' => LookupEditor::revision($model)], true), 'Unused delete failed.');
	expect($class::findOne($id) === null, 'Delete did not persist.');
	try { $app->runAction('contacts/' . $list, ['id' => 99999]); throw new \RuntimeException('Missing lookup accepted.'); }
	catch (\yii\web\NotFoundHttpException $expected) {}
	try { $productionController->runAction($list); throw new \RuntimeException('Guest lookup allowed.'); }
	catch (\yii\web\ForbiddenHttpException $expected) {}
}
foreach (['lookup-save', 'lookup-delete'] as $action) {
	try { $app->runAction('contacts/' . $action, ['list' => 'languages', 'id' => 1]); throw new \RuntimeException('GET lookup write allowed.'); }
	catch (\yii\web\MethodNotAllowedHttpException $expected) {}
}
try { LookupEditor::definition('contact'); throw new \RuntimeException('Arbitrary table accepted.'); }
catch (\yii\web\NotFoundHttpException $expected) {}
foreach ([['languages', ContactsLanguage::class], ['places', ContactsPlace::class], ['channel-types', ContactsChannelType::class]] as [$list, $class]) {
	$model = $class::findOne(1);
	expect(!LookupEditor::write($list, $model, ['revision' => LookupEditor::revision($model)], true), 'Referenced lookup deleted: ' . $list);
}
$language = new ContactsLanguage(); $language->loadDefaultValues();
expect(!LookupEditor::write('languages', $language, ['name' => 'Bad family', 'code' => 'bad-family', 'kind' => 'family', 'iso639_3' => 'eng']), 'Family ISO accepted.');
$language = new ContactsLanguage(); $language->loadDefaultValues();
expect(!LookupEditor::write('languages', $language, ['name' => 'Bad kind', 'code' => 'bad-kind', 'kind' => 'invalid']), 'Invalid language kind accepted.');
$language = new ContactsLanguage(); $language->loadDefaultValues();
expect(!LookupEditor::write('languages', $language, ['name' => 'Bad ISO', 'code' => 'bad-iso', 'kind' => 'language', 'iso639_3' => 'xxx']), 'Invalid ISO accepted.');
$type = ContactsChannelType::findOne($ids['channel_types']['website']);
expect(!LookupEditor::write('channel-types', $type, ['revision' => LookupEditor::revision($type), 'value_kind' => 'email']), 'Incompatible channel kind change accepted.');

function editPlace(int $id, array $changes): bool {
	$place = ContactsPlace::findOne($id);
	return LookupEditor::write('places', $place, ['revision' => LookupEditor::revision($place)] + $changes);
}
$country = new ContactsPlace(); $country->loadDefaultValues();
expect(LookupEditor::write('places', $country, ['name' => 'Test country', 'kind' => 'country', 'country_code' => 'AU']), 'Country create failed.');
$child = new ContactsPlace(); $child->loadDefaultValues();
expect(LookupEditor::write('places', $child, ['name' => 'Test child', 'kind' => 'locality', 'parent_id' => $country->id, 'country_code' => 'AU']), 'Child create failed.');
expect(!editPlace($country->id, ['parent_id' => $country->id]), 'Self parent accepted.');
expect(!editPlace($country->id, ['parent_id' => $child->id]), 'Descendant cycle accepted.');
expect(!editPlace($country->id, ['country_code' => 'US']), 'Conflicting descendant country accepted.');
expect(!editPlace($child->id, ['country_code' => 'US']), 'Conflicting parent country accepted.');
expect(!editPlace($child->id, ['parent_id' => 99999]), 'Missing parent accepted.');
expect(editPlace($child->id, ['country_code' => '', 'is_active' => 0]), 'Country inheritance/deactivation failed.');
$country = ContactsPlace::findOne($country->id);
expect(!LookupEditor::write('places', $country, ['revision' => LookupEditor::revision($country)], true), 'Place with child deleted.');

// Real controller POST round trip and failed-value/revision redisplay, in memory only.
$_SERVER['REQUEST_METHOD'] = 'POST';
$app->request->enableCsrfValidation = false;
$app->request->setBodyParams(['Lookup' => ['code' => 'route-test', 'name' => 'Route test', 'value_kind' => 'text', 'is_active' => 1]]);
$channelResponse = $app->runAction('contacts/lookup-save', ['list' => 'channel-types']);
expect($channelResponse instanceof \yii\web\Response
	&& parse_url($channelResponse->headers->get('Location'), PHP_URL_PATH) === '/contacts/channel-types', 'Channel save redirect is wrong.');
$app->request->setBodyParams(['Lookup' => ['code' => 'web-test', 'name' => 'Web test', 'kind' => 'unresolved', 'is_active' => 1]]);
$response = $app->runAction('contacts/lookup-save', ['list' => 'languages']);
expect($response instanceof \yii\web\Response && $response->statusCode === 302, 'Controller create failed.');
$saved = ContactsLanguage::find()->where(['code' => 'web-test'])->one();
$revision = LookupEditor::revision($saved);
$app->request->setBodyParams(['Lookup' => ['revision' => $revision, 'name' => 'Retain this', 'code' => '']]);
$failed = $app->runAction('contacts/lookup-save', ['list' => 'languages', 'id' => $saved->id]);
expect($app->response->statusCode === 422 && str_contains($failed, 'Retain this') && str_contains($failed, $revision), 'Failed form values/revision lost.');
$app->request->setBodyParams(['Lookup' => ['revision' => $revision, 'name' => 'Corrected', 'code' => 'web-test']]);
expect($app->runAction('contacts/lookup-save', ['list' => 'languages', 'id' => $saved->id]) instanceof \yii\web\Response, 'Corrected retry failed.');
expect(ContactsLanguage::findOne($saved->id)->name === 'Corrected', 'Corrected values not saved.');
echo "PASS: three lookup editors, CRUD, revisions, ISO/kind constraints, ownership of references, channel compatibility, hierarchy cycles/countries and controller round trips.\n";
