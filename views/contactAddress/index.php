<?php

use p2m\contacts\models\CtsContactAddress;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CtsContactAddressSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/cts', 'Cts Contact Addresses');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-address-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Create Cts Contact Address'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'id',
			'contact_id',
			'label',
			'address:ntext',
			'place_id',
			//'postal_code',
			//'is_active',
			//'sort_order',
			//'created_at',
			//'updated_at',
			//'created_by',
			//'updated_by',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, CtsContactAddress $model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				 }
			],
		],
	]); ?>

</div>
