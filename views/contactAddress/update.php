<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactAddress $model */

$this->title = Yii::t('p2m/cts', 'Update Cts Contact Address: {name}', [
	'name' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Addresses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('p2m/cts', 'Update');
?>
<div class="cts-contact-address-update">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
