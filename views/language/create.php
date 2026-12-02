<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\CtsLanguage $model */

$this->title = Yii::t('p2m/cts', 'Create Cts Language');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Cts Languages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-language-create">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
	]) ?>

</div>
