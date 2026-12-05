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
			'class' => VerbFilter::class, 'actions' => [
				'save' => ['POST'], 'category-save' => ['POST'], 'category-delete' => ['POST'],
				'lookup-save' => ['POST'], 'lookup-delete' => ['POST'],
			],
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

	public function actionCategories($id = null, $new = false)
	{
		$model = $id === null ? new CtsCategory() : $this->findCategory($id);
		if ($model->isNewRecord) {
			$model->loadDefaultValues();
		}
		return $this->categoryList($model, $id !== null || (bool) $new);
	}

	public function actionChannelTypes($id = null, $new = false)
	{
		return $this->lookupPage('channel-types', $id, $new);
	}

	public function actionLanguages($id = null, $new = false)
	{
		return $this->lookupPage('languages', $id, $new);
	}

	public function actionPlaces($id = null, $new = false)
	{
		return $this->lookupPage('places', $id, $new);
	}

	public function actionLookupSave($list, $id = null)
	{
		return $this->lookupPage($list, $id, true, false);
	}

	public function actionLookupDelete($list, $id)
	{
		return $this->lookupPage($list, $id, true, true);
	}

	private function lookupPage($list, $id, $new, ?bool $delete = null)
	{
		$editorClass = \p2m\contacts\components\LookupEditor::class;
		[$class, $view, $title, $fields] = $editorClass::definition($list);
		$model = $id === null ? new $class() : (
			is_scalar($id) && ctype_digit((string) $id) ? $class::findOne($id) : null
		);
		if (!$model) {
			throw new NotFoundHttpException();
		}
		if ($model->isNewRecord) {
			$model->loadDefaultValues();
		}
		$revision = $editorClass::revision($model);
		if ($delete !== null) {
			$input = $this->request->post('Lookup', []);
			if (!is_array($input)) {
				throw new BadRequestHttpException();
			}
			if ($editorClass::write($list, $model, $input, $delete)) {
				return $this->redirect([$list]);
			}
			$revision = is_string($input['revision'] ?? null) ? $input['revision'] : '';
			Yii::$app->response->statusCode = 422;
		}
		$editing = $id !== null || (bool) $new;
		$rows = $class::find()->orderBy(['name' => SORT_ASC, 'id' => SORT_ASC])->all();
		$choices = [
			'is_active' => [1 => Yii::t('p2m/cts', 'Active'), 0 => Yii::t('p2m/cts', 'Inactive')],
		];
		if ($list === 'channel-types') {
			$choices['value_kind'] = array_combine(
				['url', 'email', 'phone', 'handle', 'text'],
				array_map(fn ($label) => Yii::t('p2m/cts', $label), ['URL', 'Email', 'Phone', 'Handle', 'Text'])
			);
		} elseif ($list === 'languages') {
			$choices['kind'] = [
				'language' => Yii::t('p2m/cts', 'Language'), 'family' => Yii::t('p2m/cts', 'Language family'),
				'unresolved' => Yii::t('p2m/cts', 'Unresolved'),
			];
			$choices['iso639_3'] = ['' => Yii::t('p2m/cts', 'Not recorded')];
			if ($editing) {
				foreach (\p2m\iso\models\IsoLanguage::find()->all() as $language) {
					$choices['iso639_3'][$language->iso639_3] = ($language->ref_name ?? $language->iso639_3)
						. ' (' . $language->iso639_3 . ')';
				}
			}
		} else {
			$choices['kind'] = [
				'country' => Yii::t('p2m/cts', 'Country'), 'region' => Yii::t('p2m/cts', 'Region'),
				'locality' => Yii::t('p2m/cts', 'Locality'), 'other' => Yii::t('p2m/cts', 'Other'),
			];
			$choices['parent_id'] = ['' => Yii::t('p2m/cts', 'No parent')];
			$byId = array_column($rows, null, 'id');
			foreach ($rows as $place) {
				$names = []; $seen = []; $cursor = $place;
				while ($cursor && !isset($seen[$cursor->id])) {
					$names[] = $cursor->name; $seen[$cursor->id] = true;
					$cursor = $cursor->parent_id === null ? null : ($byId[$cursor->parent_id] ?? null);
				}
				$choices['parent_id'][$place->id] = implode(', ', $names);
			}
			$choices['country_code'] = ['' => Yii::t('p2m/cts', 'Inherited / not recorded')];
			if ($editing) {
				foreach (\p2m\iso\models\IsoCountry::find()->all() as $country) {
					$choices['country_code'][$country->alpha_2] = ($country->name_en ?? $country->alpha_2)
						. ' (' . $country->alpha_2 . ')';
				}
			}
		}
		return $this->render($view, compact(
			'list', 'title', 'fields', 'model', 'revision', 'editing', 'rows', 'choices'
		));
	}

	public function actionCategorySave($id = null)
	{
		$model = $id === null ? new CtsCategory() : $this->findCategory($id);
		if ($model->isNewRecord) {
			$model->loadDefaultValues();
		}
		return $this->writeCategory($model, false);
	}

	public function actionCategoryDelete($id)
	{
		return $this->writeCategory($this->findCategory($id), true);
	}

	private function findCategory($id): CtsCategory
	{
		$model = is_scalar($id) && ctype_digit((string) $id) ? CtsCategory::findOne($id) : null;
		if (!$model) {
			throw new NotFoundHttpException();
		}
		return $model;
	}

	private function writeCategory(CtsCategory $model, bool $delete)
	{
		$input = $this->request->post('Category', []);
		if (!is_array($input)) {
			throw new BadRequestHttpException();
		}
		if (\p2m\contacts\components\CategoryEditor::write($model, $input, $delete)) {
			return $this->redirect(['categories']);
		}
		Yii::$app->response->statusCode = 422;
		return $this->categoryList($model, true);
	}

	private function categoryList(CtsCategory $model, bool $editing): string
	{
		$categories = CtsCategory::find()->orderBy(['sort_order' => SORT_ASC, 'name' => SORT_ASC])->all();
		$revision = \p2m\contacts\components\CategoryEditor::revision($model);
		if ($this->request->isPost) {
			$posted = $this->request->post('Category', []);
			$revision = is_string($posted['revision'] ?? null) ? $posted['revision'] : '';
		}
		return $this->render('categories', compact('model', 'editing', 'categories', 'revision'));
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
