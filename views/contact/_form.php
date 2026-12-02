<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsContact $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-contact-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'kind')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'display_name')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'raw_name')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'primary_language_id')->textInput() ?>

	<?= $form->field($model, 'place_id')->textInput() ?>

	<?= $form->field($model, 'is_active')->textInput() ?>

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
