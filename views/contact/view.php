<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\CtsContact $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contacts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="cts-contact-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
		<?= Html::a(Yii::t('p2m/cts', 'Delete'), ['delete', 'id' => $model->id], [
			'class' => 'btn btn-danger',
			'data' => [
				'confirm' => Yii::t('p2m/cts', 'Are you sure you want to delete this item?'),
				'method' => 'post',
			],
		]) ?>
	</p>

	<?= DetailView::widget([
		'model' => $model,
		'attributes' => [
			'id',
			'kind',
			'display_name',
			'raw_name',
			'primary_language_id',
			'place_id',
			'is_active',
			'notes:ntext',
			'created_at',
			'updated_at',
			'created_by',
			'updated_by',
		],
	]) ?>

</div>
