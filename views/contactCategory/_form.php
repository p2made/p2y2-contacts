<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\CtsContactCategory $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cts-contact-category-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->field($model, 'contact_id')->textInput() ?>

	<?= $form->field($model, 'category_id')->textInput() ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/cts', 'Save'), ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
