<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsContactChannelSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-contact-channel-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'id') ?>

	<?= $form->field($model, 'contact_id') ?>

	<?= $form->field($model, 'channel_type_id') ?>

	<?= $form->field($model, 'value') ?>

	<?= $form->field($model, 'display_value') ?>

	<?php // echo $form->field($model, 'label') ?>

	<?php // echo $form->field($model, 'is_active') ?>

	<?php // echo $form->field($model, 'sort_order') ?>

	<?php // echo $form->field($model, 'last_verified_at') ?>

	<?php // echo $form->field($model, 'notes') ?>

	<?php // echo $form->field($model, 'created_at') ?>

	<?php // echo $form->field($model, 'updated_at') ?>

	<?php // echo $form->field($model, 'created_by') ?>

	<?php // echo $form->field($model, 'updated_by') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/cts', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
