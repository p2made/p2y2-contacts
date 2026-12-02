<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactName $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Contact Name');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Names'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-name-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
