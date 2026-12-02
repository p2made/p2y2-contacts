<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\CtsContactChannel $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Channels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="cts-contact-channel-view">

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
			'contact_id',
			'channel_type_id',
			'value',
			'display_value',
			'label',
			'is_active',
			'sort_order',
			'last_verified_at',
			'notes:ntext',
			'created_at',
			'updated_at',
			'created_by',
			'updated_by',
		],
	]) ?>

</div>
