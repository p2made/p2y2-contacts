<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsContactChannel $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-contact-channel-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'contact_id')->textInput() ?>

	<?= $form->field($model, 'channel_type_id')->textInput() ?>

	<?= $form->field($model, 'value')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'display_value')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'label')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'is_active')->textInput() ?>

	<?= $form->field($model, 'sort_order')->textInput() ?>

	<?= $form->field($model, 'last_verified_at')->textInput() ?>

	<?= $form->field($model, 'notes')->textarea(['rows' => 6]) ?>

	<?= $form->field($model, 'created_at')->textInput() ?>

	<?= $form->field($model, 'updated_at')->textInput() ?>

	<?= $form->field($model, 'created_by')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'updated_by')->textInput(['maxlength' => true]) ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
