<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactNote $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Contact Note');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Notes'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-note-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
