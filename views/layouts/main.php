<?php
use yii\helpers\Html;
use yii\bootstrap5\BootstrapAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\web\YiiAsset;
/** @var \yii\web\View $this */
/** @var string $content */
BootstrapAsset::register($this);
YiiAsset::register($this);
$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
	<meta charset="<?= Html::encode(Yii::$app->charset) ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php $this->registerCsrfMetaTags() ?>
	<title><?= Html::encode($this->title) ?></title>
	<?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<nav class="navbar navbar-dark bg-dark mb-4">
	<div class="container">
		<?= Html::a(Html::encode(Yii::$app->name), ['/site/index'], ['class' => 'navbar-brand']) ?>
		<?= Html::a(Yii::t('p2m/cts', 'Contacts'), ['/contacts/index'], ['class' => 'btn btn-outline-light']) ?>
	</div>
</nav>
<main class="container pb-5">
	<p class="text-muted"><?= Html::encode(Yii::t('p2m/cts', 'Development preview — not a production contact-management interface.')) ?></p>
	<?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? []]) ?>
	<?= $content ?>
</main>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
