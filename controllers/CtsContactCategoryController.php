<?php
/**
 * controllers/CtsContactCategoryController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\controllers;

use p2m\contacts\models\CtsContactCategory;
use p2m\contacts\models\CtsContactCategorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * CtsContactCategoryController implements the CRUD actions for CtsContactCategory model.
 */
class CtsContactCategoryController extends Controller
{
	/**
	 * @inheritDoc
	 */
	public function behaviors()
	{
		return array_merge(
			parent::behaviors(),
			[
				'verbs' => [
					'class' => VerbFilter::className(),
					'actions' => [
						'delete' => ['POST'],
					],
				],
			]
		);
	}

	/**
	 * Lists all CtsContactCategory models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new CtsContactCategorySearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single CtsContactCategory model.
	 * @param int $contact_id Contact ID
	 * @param int $category_id Category ID
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($contact_id, $category_id)
	{
		return $this->render('view', [
			'model' => $this->findModel($contact_id, $category_id),
		]);
	}

	/**
	 * Creates a new CtsContactCategory model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new CtsContactCategory();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'contact_id' => $model->contact_id, 'category_id' => $model->category_id]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing CtsContactCategory model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param int $contact_id Contact ID
	 * @param int $category_id Category ID
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($contact_id, $category_id)
	{
		$model = $this->findModel($contact_id, $category_id);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'contact_id' => $model->contact_id, 'category_id' => $model->category_id]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing CtsContactCategory model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param int $contact_id Contact ID
	 * @param int $category_id Category ID
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($contact_id, $category_id)
	{
		$this->findModel($contact_id, $category_id)->delete();

		return $this->redirect(['index']);
	}

	/**
	 * Finds the CtsContactCategory model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param int $contact_id Contact ID
	 * @param int $category_id Category ID
	 * @return CtsContactCategory the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($contact_id, $category_id)
	{
		if (($model = CtsContactCategory::findOne(['contact_id' => $contact_id, 'category_id' => $category_id])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('p2m/cts', 'The requested page does not exist.'));
	}
}
