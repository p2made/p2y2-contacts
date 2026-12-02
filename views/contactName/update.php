<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactName $model */

$this->title = Yii::t('p2m/cts', 'Update Cts Contact Name: {name}', [
	'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Names'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('p2m/cts', 'Update');
?>
<div class="cts-contact-name-update">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
