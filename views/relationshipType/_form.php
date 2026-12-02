<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsRelationshipType $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-relationship-type-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'inverse_name')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

	<?= $form->field($model, 'is_active')->textInput() ?>

	<?= $form->field($model, 'sort_order')->textInput() ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
