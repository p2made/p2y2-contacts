<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactCategory $model */

$this->title = Yii::t('p2m/cts', 'Update Cts Contact Category: {name}', [
	'name' => $model->contact_id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->contact_id, 'url' => ['view', 'contact_id' => $model->contact_id, 'category_id' => $model->category_id]];
$this->params['breadcrumbs'][] = Yii::t('p2m/cts', 'Update');
?>
<div class="cts-contact-category-update">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
