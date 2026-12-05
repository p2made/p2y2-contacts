<?php

namespace p2m\contacts\controllers;

use Yii;
use p2m\contacts\components\ContactEditor;
use p2m\contacts\models\CtsContact;
use p2m\contacts\models\CtsLanguage;
use p2m\contacts\models\CtsPlace;
use p2m\contacts\models\CtsCategory;
use p2m\contacts\models\CtsChannelType;
use p2m\contacts\models\CtsRelationshipType;
use p2m\contacts\models\CtsContactRelationship;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use yii\filters\VerbFilter;

/** Host integration must grant the configured permission; never guest-accessible by default. */
class ContactsController extends Controller
{
	public string $permission = 'manageContacts';

	public function behaviors()
	{
		return array_merge(parent::behaviors(), ['verbs' => [
			'class' => VerbFilter::class, 'actions' => ['save' => ['POST']],
		]]);
	}

	protected function canManageContacts(): bool
	{
		return Yii::$app->has('user') && !Yii::$app->user->isGuest && Yii::$app->user->can($this->permission);
	}

	public function beforeAction($action)
	{
		if (!$this->canManageContacts()) {
			throw new ForbiddenHttpException(Yii::t('p2m/cts', 'You do not have permission to manage contacts.'));
		}
		return parent::beforeAction($action);
	}

	public function actionIndex($id = null)
	{
		// Retain old bookmarked directory?id links while using a distinct card URL.
		if ($id !== null) {
			$contact = $this->findContact($id);
			return $this->redirect(['view', 'id' => $contact->id]);
		}
		return $this->workspace(null, false);
	}

	public function actionView($id)
	{
		return $this->workspace(new ContactEditor($this->findContact($id)), false);
	}

	public function actionEdit($id)
	{
		return $this->workspace(new ContactEditor($this->findContact($id)), true);
	}

	public function actionCreate()
	{
		$contact = new CtsContact();
		$contact->loadDefaultValues();
		return $this->workspace(new ContactEditor($contact), true);
	}

	public function actionSave($id = null)
	{
		$contact = $id === null ? new CtsContact() : $this->findContact($id);
		if ($contact->isNewRecord) {
			$contact->loadDefaultValues();
		}
		$input = $this->request->post('ContactEditor', []);
		if (!is_array($input)) {
			throw new BadRequestHttpException();
		}
		$editor = new ContactEditor($contact);
		if ($editor->save($input)) {
			return $this->redirect(['view', 'id' => $contact->id, 'saved' => 1]);
		}
		Yii::$app->response->statusCode = 422;
		return $this->workspace($editor, true);
	}

	private function findContact($id): CtsContact
	{
		$contact = is_scalar($id) && ctype_digit((string) $id) ? CtsContact::findOne($id) : null;
		if (!$contact) {
			throw new NotFoundHttpException(Yii::t('p2m/cts', 'The requested contact does not exist.'));
		}
		return $contact;
	}

	private function workspace(?ContactEditor $editor, bool $editing): string
	{
		$contacts = CtsContact::find()->with(['primaryLanguage', 'place', 'categories'])->orderBy(['display_name' => SORT_ASC, 'id' => SORT_ASC])->all();
		$lookups = [
			'languages' => CtsLanguage::find()->orderBy(['name' => SORT_ASC])->all(),
			'places' => CtsPlace::find()->orderBy(['name' => SORT_ASC])->all(),
			'categories' => CtsCategory::find()->orderBy(['name' => SORT_ASC])->all(),
			'channelTypes' => CtsChannelType::find()->orderBy(['sort_order' => SORT_ASC, 'name' => SORT_ASC])->all(),
			'relationshipTypes' => CtsRelationshipType::find()->orderBy(['name' => SORT_ASC])->all(),
			'contacts' => $contacts,
		];
		$incoming = $editor && !$editor->contact->isNewRecord ? CtsContactRelationship::find()
			->where(['related_contact_id' => $editor->contact->id])->with(['contact', 'relationshipType'])->all() : [];
		$routes = [];
		foreach (['index', 'view', 'edit', 'create', 'save'] as $action) {
			$routes[$action] = '/' . $this->uniqueId . '/' . $action;
		}
		return $this->render(
			$editor === null ? 'index' : 'view',
			compact('contacts', 'editor', 'editing', 'lookups', 'incoming', 'routes')
		);
	}
}
