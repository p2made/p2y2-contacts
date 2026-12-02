<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsContactRelationship $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Contact Relationship');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Contact Relationships'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-contact-relationship-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
