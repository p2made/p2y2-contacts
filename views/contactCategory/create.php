<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactCategory $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Contact Category');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-category-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
