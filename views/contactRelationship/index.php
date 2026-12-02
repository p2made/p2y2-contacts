<?php

use p2m\contacts\models\CtsContactRelationship;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CtsContactRelationshipSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/cts', 'Cts Contact Relationships');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-relationship-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Create Cts Contact Relationship'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'id',
			'contact_id',
			'related_contact_id',
			'relationship_type_id',
			'role_title',
			//'started_on',
			//'ended_on',
			//'notes:ntext',
			//'created_at',
			//'updated_at',
			//'created_by',
			//'updated_by',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, CtsContactRelationship $model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				 }
			],
		],
	]); ?>

</div>
