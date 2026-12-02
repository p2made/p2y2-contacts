<?php

use p2m\contacts\models\CtsContactCategory;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CtsContactCategorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/cts', 'Cts Contact Categories');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-category-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Create Cts Contact Category'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'contact_id',
			'category_id',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, CtsContactCategory $model, $key, $index, $column) {
					return Url::toRoute([$action, 'contact_id' => $model->contact_id, 'category_id' => $model->category_id]);
				 }
			],
		],
	]); ?>

</div>
