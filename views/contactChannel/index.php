<?php

use p2m\contacts\models\CtsContactChannel;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CtsContactChannelSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/cts', 'Cts Contact Channels');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-channel-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Create Cts Contact Channel'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'id',
			'contact_id',
			'channel_type_id',
			'value',
			'display_value',
			//'label',
			//'is_active',
			//'sort_order',
			//'last_verified_at',
			//'notes:ntext',
			//'created_at',
			//'updated_at',
			//'created_by',
			//'updated_by',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, CtsContactChannel $model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				 }
			],
		],
	]); ?>

</div>
