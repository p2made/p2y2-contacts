<?php
use yii\helpers\Html;
/** @var \yii\web\View $this */
$this->title = Yii::t('p2m/cts', 'Contacts development preview');
$sections = [
	'contacts' => Yii::t('p2m/cts', 'Contacts workspace'),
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

<div class="row g-3">
	<?php foreach ($sections as $route => $label): ?>
		<div class="col-md-6 col-lg-4 d-grid gap-2">
			<?= Html::a(
				$label, ['/' . $route . '/index'],
				['class' => 'btn btn-outline-primary']
			) ?>
		</div>
	<?php endforeach; ?>
</div>
