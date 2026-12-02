<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactAddress $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Contact Address');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Addresses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-address-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
