<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactChannel $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Contact Channel');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Channels'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-channel-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
