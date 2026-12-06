<?php
/** Host-controller checks, using only the workspace test's in-memory database. */
require __DIR__ . '/workspace-smoke.php';

class HostPermissionUser extends WorkspaceGuest
{
	public bool $isGuest = false;
	public $id = 10;
	public bool $granted = false;

	public function can($permission): bool
	{
		return $this->granted && $permission === 'manageContacts';
	}
}

// Simulate a developer's copied views and layout, not a vendor-file override.
$hostViews = $temp . '/host-views';
mkdir($hostViews, 0700);
foreach (glob(dirname(__DIR__) . '/views/contacts/*.php') as $file) {
	copy($file, $hostViews . '/' . basename($file));
}
file_put_contents($hostViews . '/index.php', "<!-- host-copy -->\n" . file_get_contents($hostViews . '/index.php'));
file_put_contents($hostViews . '/layout.php', '<main data-host-layout><?= $content ?></main>');
Yii::setAlias('@hostContacts', $hostViews);
$app->controllerMap['host-contacts'] = [
	'class' => \p2m\contacts\controllers\ContactsController::class,
	'viewPath' => '@hostContacts',
	'layout' => '@hostContacts/layout',
	'permission' => 'manageContacts',
];
$user = new HostPermissionUser();
$app->set('user', $user);
try {
	$app->runAction('host-contacts/index');
	throw new \RuntimeException('Authenticated user without permission was admitted.');
} catch (\yii\web\ForbiddenHttpException $expected) {}
$user->granted = true;
$html = $app->runAction('host-contacts/index');
expect(str_contains($html, 'host-copy') && str_contains($html, 'data-host-layout'), 'Host viewPath/layout not honoured.');
expect(str_contains($html, '/host-contacts/create'), 'Host route ID was hard-coded.');

// Normal controller CSRF validation must remain active for production writes.
$_SERVER['REQUEST_METHOD'] = 'POST';
$app->request->setBodyParams(['Category' => ['code' => 'host-test', 'name' => 'Host test']]);
try {
	$app->runAction('host-contacts/category-save');
	throw new \RuntimeException('Missing CSRF token was accepted.');
} catch (\yii\web\BadRequestHttpException $expected) {}
$token = $app->request->getCsrfToken();
$app->request->setBodyParams([
	$app->request->csrfParam => $token,
	'Category' => ['code' => 'host-test', 'name' => 'Host test', 'is_active' => '1'],
]);
$response = $app->runAction('host-contacts/category-save');
expect($response instanceof \yii\web\Response && $response->statusCode === 302, 'Valid host POST failed.');
expect(\p2m\contacts\models\ContactsCategory::find()->where(['code' => 'host-test'])->exists(), 'Host POST was not saved.');

// Simulate constraint races that application-level preflight cannot rule out.
$category = new class extends \p2m\contacts\models\ContactsCategory {
	public function save($runValidation = true, $attributeNames = null) {
		throw new \yii\db\IntegrityException('Simulated concurrent unique constraint.');
	}
};
$category->loadDefaultValues();
expect(!\p2m\contacts\components\CategoryEditor::write($category, ['code' => 'race-category', 'name' => 'Race']), 'Category integrity exception escaped.');
expect($category->hasErrors() && $db->getTransaction() === null, 'Category constraint failure did not cleanly roll back.');
$language = new class extends \p2m\contacts\models\ContactsLanguage {
	public function save($runValidation = true, $attributeNames = null) {
		throw new \yii\db\IntegrityException('Simulated concurrent unique constraint.');
	}
};
$language->loadDefaultValues();
expect(!\p2m\contacts\components\LookupEditor::write('languages', $language,
	['code' => 'race-language', 'name' => 'Race', 'kind' => 'unresolved']), 'Lookup integrity exception escaped.');
expect($language->hasErrors() && $db->getTransaction() === null, 'Lookup constraint failure did not cleanly roll back.');
echo "PASS: host-copied views/layout, permission denial/grant, custom routes, CSRF rejection/acceptance and constraint-error rollback.\n";
