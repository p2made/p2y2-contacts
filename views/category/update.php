<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsCategory $model */

$this->title = Yii::t('p2m/cts', 'Update Cts Category: {name}', [
	'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('p2m/cts', 'Update');
?>
<div class="cts-category-update">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
