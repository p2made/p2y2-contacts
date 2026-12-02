<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsContactName $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-contact-name-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'contact_id')->textInput() ?>

	<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'kind')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'language_code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'sort_order')->textInput() ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
