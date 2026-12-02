<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsRelationshipType $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Relationship Type');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Relationship Types'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-relationship-type-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
