<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsContactRelationship $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-contact-relationship-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'contact_id')->textInput() ?>

	<?= $form->field($model, 'related_contact_id')->textInput() ?>

	<?= $form->field($model, 'relationship_type_id')->textInput() ?>

	<?= $form->field($model, 'role_title')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'started_on')->textInput() ?>

	<?= $form->field($model, 'ended_on')->textInput() ?>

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
