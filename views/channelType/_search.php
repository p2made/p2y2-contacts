<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsChannelTypeSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-channel-type-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'id') ?>

	<?= $form->field($model, 'code') ?>

	<?= $form->field($model, 'name') ?>

	<?= $form->field($model, 'value_kind') ?>

	<?= $form->field($model, 'is_active') ?>

	<?php // echo $form->field($model, 'sort_order') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/cts', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
