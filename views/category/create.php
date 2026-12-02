<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsCategory $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Category');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-category-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
