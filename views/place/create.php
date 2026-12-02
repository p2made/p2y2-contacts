<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsPlace $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Place');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Places'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-place-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
