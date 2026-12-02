<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsContactRelationshipSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-contact-relationship-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'id') ?>

	<?= $form->field($model, 'contact_id') ?>

	<?= $form->field($model, 'related_contact_id') ?>

	<?= $form->field($model, 'relationship_type_id') ?>

	<?= $form->field($model, 'role_title') ?>

	<?php // echo $form->field($model, 'started_on') ?>

	<?php // echo $form->field($model, 'ended_on') ?>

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
