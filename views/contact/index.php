<?php

use p2m\contacts\models\CtsContact;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CtsContactSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/cts', 'Cts Contacts');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Create Cts Contact'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'id',
			'kind',
			'display_name',
			'raw_name',
			'primary_language_id',
			//'place_id',
			//'is_active',
			//'notes:ntext',
			//'created_at',
			//'updated_at',
			//'created_by',
			//'updated_by',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, CtsContact $model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				 }
			],
		],
	]); ?>

</div>
