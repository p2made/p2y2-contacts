<?php

use p2m\contacts\models\CtsRelationshipType;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CtsRelationshipTypeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/cts', 'Cts Relationship Types');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-relationship-type-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Create Cts Relationship Type'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'id',
			'code',
			'name',
			'inverse_name',
			'description:ntext',
			//'is_active',
			//'sort_order',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, CtsRelationshipType $model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				 }
			],
		],
	]); ?>

</div>
