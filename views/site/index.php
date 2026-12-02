<?php
use yii\helpers\Html;
/** @var \yii\web\View $this */
$this->title = Yii::t('p2m/cts', 'Contacts development preview');
$sections = [
	'contact' => Yii::t('p2m/cts', 'Contacts'),
	'contact-channel' => Yii::t('p2m/cts', 'Contact channels'),
	'contact-name' => Yii::t('p2m/cts', 'Contact names'),
	'contact-address' => Yii::t('p2m/cts', 'Contact addresses'),
	'contact-note' => Yii::t('p2m/cts', 'Contact notes'),
	'contact-relationship' => Yii::t('p2m/cts', 'Contact relationships'),
	'contact-category' => Yii::t('p2m/cts', 'Contact categories'),
	'category' => Yii::t('p2m/cts', 'Categories'),
	'channel-type' => Yii::t('p2m/cts', 'Channel types'),
	'relationship-type' => Yii::t('p2m/cts', 'Relationship types'),
	'language' => Yii::t('p2m/cts', 'Language identifications'),
	'place' => Yii::t('p2m/cts', 'Places'),
];
?>
<h1><?= Html::encode($this->title) ?></h1>
<p><?= Html::encode(Yii::t('p2m/cts', 'Starter CRUD screens for testing the data structure. Foreign-key fields currently accept IDs; friendly selectors and complete business validation are still to come.')) ?></p>
<div class="list-group">
	<?php foreach ($sections as $route => $label): ?>
		<?= Html::a(Html::encode($label), ['/' . $route . '/index'], ['class' => 'list-group-item list-group-item-action']) ?>
	<?php endforeach ?>
</div>
