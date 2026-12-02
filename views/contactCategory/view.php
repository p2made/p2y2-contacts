<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\CtsContactCategory $model */

$this->title = $model->contact_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="cts-contact-category-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Update'), ['update', 'contact_id' => $model->contact_id, 'category_id' => $model->category_id], ['class' => 'btn btn-primary']) ?>
		<?= Html::a(Yii::t('p2m/cts', 'Delete'), ['delete', 'contact_id' => $model->contact_id, 'category_id' => $model->category_id], [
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
			'contact_id',
			'category_id',
		],
	]) ?>

</div>
