<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsPlace $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-place-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'kind')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'parent_id')->textInput() ?>

	<?= $form->field($model, 'country_code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'notes')->textarea(['rows' => 6]) ?>

	<?= $form->field($model, 'is_active')->textInput() ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
