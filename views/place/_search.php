<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsPlaceSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-place-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'id') ?>

	<?= $form->field($model, 'name') ?>

	<?= $form->field($model, 'kind') ?>

	<?= $form->field($model, 'parent_id') ?>

	<?= $form->field($model, 'country_code') ?>

	<?php // echo $form->field($model, 'notes') ?>

	<?php // echo $form->field($model, 'is_active') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/cts', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
