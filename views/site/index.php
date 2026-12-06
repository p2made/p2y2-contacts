<?php
use yii\helpers\Html;
/** @var \yii\web\View $this */
$this->title = Yii::t('p2m/cts', 'Contacts development preview');
$sections = [
	'contacts/index' => Yii::t('p2m/cts', 'Contacts workspace'),
	'contacts/categories' => Yii::t('p2m/cts', 'Categories'),
	'contacts/channel-types' => Yii::t('p2m/cts', 'Channel types'),
	'contacts/languages' => Yii::t('p2m/cts', 'Language identifications'),
	'contacts/places' => Yii::t('p2m/cts', 'Places'),
];
?>
<h1><?= Html::encode($this->title) ?></h1>
<p><?= Html::encode(Yii::t('p2m/cts', 'Browse and edit contacts and their validation lists. This preview is available only in development.')) ?></p>

<div class="row g-3">
	<?php foreach ($sections as $route => $label): ?>
		<div class="col-md-6 col-lg-4 d-grid gap-2">
			<?= Html::a(
				$label, ['/' . $route],
				['class' => 'btn btn-outline-primary']
			) ?>
		</div>
	<?php endforeach; ?>
</div>
