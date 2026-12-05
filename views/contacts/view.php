<?php
/**
 * views/contacts/view.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

use yii\helpers\Html;
use p2m\contacts\assets\ContactsAsset;

/** @var \yii\web\View $this */
/** @var \p2m\contacts\components\ContactEditor $editor */
/** @var bool $editing */

ContactsAsset::register($this);
$contact = $editor->contact;
$this->title = $contact->isNewRecord
	? Yii::t('p2m/cts', 'New contact')
	: $contact->display_name;
$this->params['breadcrumbs'][] = [
	'label' => Yii::t('p2m/cts', 'Contacts'),
	'url' => [$routes['index']],
];
$this->params['breadcrumbs'][] = $this->title;
$kinds = [
	'person' => Yii::t('p2m/cts', 'Person'),
	'organisation' => Yii::t('p2m/cts', 'Organisation'),
	'unknown' => Yii::t('p2m/cts', 'Unclassified'),
];
?>
<div data-contacts-workspace>
	<div class="mb-4">
		<?= Html::a(
			Yii::t('p2m/cts', 'Back to contacts'),
			[$routes['index']],
			['class' => 'btn btn-outline-secondary']
		) ?>
	</div>
	<div class="row justify-content-center">
		<div class="col-12 col-lg-10 col-xl-9">
			<?= $this->render(
				$editing ? '_edit' : '_card',
				compact('editor', 'lookups', 'incoming', 'routes', 'kinds')
					+ ['headingTag' => 'h1']
			) ?>
		</div>
	</div>
</div>
<?= $this->render('_validationLists') ?>
