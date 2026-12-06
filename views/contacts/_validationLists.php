<?php
/**
 * views/_validationLists.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

use yii\helpers\Html;
?>
<nav class="border-top mt-4 pt-3" aria-label="<?= Html::encode(Yii::t('p2m/cts', 'Validation Lists')) ?>">
	<h2 class="h5"><?= Html::encode(Yii::t('p2m/cts', 'Validation Lists')) ?></h2>
	<div class="d-flex flex-wrap gap-2">
		<?= Html::a(Yii::t('p2m/cts', 'Categories'), ['categories'], ['class' => 'btn btn-outline-secondary']) ?>
		<?php foreach (['channel-types' => 'Channel Types', 'languages' => 'Languages', 'places' => 'Places'] as $route => $label): ?>
			<?= Html::a(Yii::t('p2m/cts', $label), [$route], ['class' => 'btn btn-outline-secondary']) ?>
		<?php endforeach ?>
	</div>
</nav>
