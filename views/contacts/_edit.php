<?php
/**
 * views/_edit.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

use yii\helpers\Html;
use yii\helpers\ArrayHelper;

$contact = $editor->contact;
$sectionHeadingTag = ($headingTag ?? 'h2') === 'h1' ? 'h2' : 'h3';
$e = static fn ($value) => Html::encode((string) $value);
$placeItems = [];
$placeRecords = ArrayHelper::index($lookups['places'], 'id');
foreach ($lookups['places'] as $place) {
	$parts = [$place->name];
	$seen = [$place->id => true];
	$parent = $place->parent_id;
	while ($parent && isset($placeRecords[$parent]) && !isset($seen[$parent])) {
		$seen[$parent] = true;
		$parts[] = $placeRecords[$parent]->name;
		$parent = $placeRecords[$parent]->parent_id;
	}
	$placeItems[$place->id] = implode(', ', $parts);
}
$items = [
	'languages' => ArrayHelper::map($lookups['languages'], 'id', 'name'),
	'places' => $placeItems,
	'categories' => ArrayHelper::map($lookups['categories'], 'id', 'name'),
	'channel-types' => ArrayHelper::map($lookups['channel-types'], 'id', 'name'),
	'relationshipTypes' => ArrayHelper::map($lookups['relationshipTypes'], 'id', 'name'),
	'contacts' => ArrayHelper::map(
		array_filter($lookups['contacts'],
		fn ($c) => $c->id != $contact->id),
		'id', 'display_name'
	),
];
$field = static function ($attribute, $label, $choices = null, $textarea = false) use ($contact) {
	$name = 'ContactEditor[contact][' . $attribute . ']';
	$id = 'cts-contact-' . $attribute;
	$options = ['id' => $id, 'class' => $choices === null ? 'form-control' : 'form-select'];
	if ($choices !== null) {
		$control = Html::dropDownList($name, $contact->$attribute, $choices, $options);
	} elseif ($textarea) {
		$control = Html::textarea($name, $contact->$attribute, $options + ['rows' => 3]);
	} else {
		$control = Html::textInput($name, $contact->$attribute, $options);
	}
	return Html::label(Html::encode($label), $id, ['class' => 'form-label']) . $control;
};
$sections = [
	'channels' => Yii::t('p2m/cts', 'Contact methods'),
	'names' => Yii::t('p2m/cts', 'Names'),
	'addresses' => Yii::t('p2m/cts', 'Addresses'),
	'relationships' => Yii::t('p2m/cts', 'Relationships'),
	'notes' => Yii::t('p2m/cts', 'Notes')];
?>
<?= Html::beginForm(
	[$routes['save'],
	'id' => $contact->isNewRecord ? null : $contact->id],
	'post',
	['data-contact-editor' => true, 'data-initial-dirty' => $editor->errors ? '1' : '0']
) ?>
<?= Html::hiddenInput('ContactEditor[revision]', $editor->revision) ?>
<div class="card">
	<div class="card-body p-4">
		<div class="d-flex justify-content-between align-items-center gap-2 mb-4">
			<div>
				<?= Html::tag(
					$headingTag ?? 'h2',
					$e($contact->isNewRecord
						? Yii::t('p2m/cts', 'New contact')
						: Yii::t('p2m/cts', 'Edit contact')),
					['class' => 'h4 mb-0']
				) ?>
			</div>
			<div class="d-flex gap-2">
				<?= Html::a(
					Yii::t('p2m/cts', 'Cancel'),
					[$contact->isNewRecord ? $routes['index'] : $routes['view'],
					'id' => $contact->isNewRecord ? null : $contact->id],
					['class' => 'btn btn-outline-secondary']
				) ?>
				<?= Html::submitButton(
					Yii::t('p2m/cts', 'Save'),
					['class' => 'btn btn-primary']
				) ?>
			</div>
		</div>
		<?php if ($editor->errors): ?>
		<div class="alert alert-danger" role="alert" tabindex="-1">
			<h3 class="h6">
				<?= $e(Yii::t('p2m/cts', 'Please correct the following. No changes were saved.')) ?>
			</h3>
			<ul class="mb-0">
				<?php foreach ($editor->errors as $message): ?>
				<li><?= $e($message) ?></li>
				<?php endforeach ?>
			</ul>
		</div>
		<?php endif ?>
		<div class="row g-3">
			<div class="col-12"><?= $field('display_name', Yii::t('p2m/cts', 'Display name')) ?></div>
			<div class="col-sm-6"><?= $field('kind', Yii::t('p2m/cts', 'Kind'), $kinds) ?></div>
			<div class="col-sm-6">
				<?= $field(
					'is_active',
					Yii::t('p2m/cts', 'Status'),
					['1' => Yii::t('p2m/cts', 'Active'), '0' => Yii::t('p2m/cts', 'Inactive')]
				) ?>
			</div>
			<div class="col-12">
				<?= $field('raw_name', Yii::t('p2m/cts', 'Original name')) ?>
			</div>
			<div class="col-sm-6">
				<?= $field(
					'primary_language_id',
					Yii::t('p2m/cts',
					'Primary language'),
					['' => Yii::t('p2m/cts', 'Not recorded')] + $items['languages']
				) ?>
			</div>
			<div class="col-sm-6">
				<?= $field(
					'place_id',
					Yii::t('p2m/cts', 'Based in'),
					['' => Yii::t('p2m/cts', 'Not recorded')] + $items['places']
				) ?>
			</div>
			<div class="col-12">
				<label class="form-label" for="cts-categories">
					<?= $e(Yii::t('p2m/cts', 'Categories')) ?>
				</label>
				<?= Html::hiddenInput('ContactEditor[categories][]', '') ?>
				<?= Html::dropDownList(
					'ContactEditor[categories][]',
					$editor->categories, $items['categories'],
					[
						'id' => 'cts-categories',
						'class' => 'form-select',
						'multiple' => true,
						'size' => min(5, max(2, count($items['categories'])))
					]
				) ?>
				<div class="form-text">
					<?= $e(Yii::t('p2m/cts', 'Select all applicable categories. Use Command or Control to select more than one.')) ?>
				</div>
			</div>
			<div class="col-12">
				<?= $field('notes', Yii::t('p2m/cts', 'Summary'), null, true) ?>
			</div>
		</div>
		<?php foreach ($sections as $group => $heading): ?>
		<section class="border-top pt-4 mt-4" aria-label="<?= $e($heading) ?>">
			<div class="d-flex justify-content-between align-items-center gap-2 mb-3">
				<?= Html::tag($sectionHeadingTag, $e($heading), ['class' => 'h6 mb-0']) ?>
				<?= Html::button(Yii::t('p2m/cts', 'Add'), [
					'type' => 'button',
					'class' => 'btn btn-sm btn-outline-primary',
					'data-add-row' => $group,
					'aria-label' => Yii::t('p2m/cts',
					'Add: {section}', ['section' => $heading])
				]) ?>
			</div>
			<div data-rows="<?= $e($group) ?>">
					<?php foreach ($editor->rows[$group] as $key => $row): ?>
					<?php if (!is_array($row)) { continue; } ?>
				<?= $this->render('_row', compact('group', 'key', 'row', 'items')) ?>
				<?php endforeach ?>
			</div>
			<template data-row-template="<?= $e($group) ?>">
				<?= $this->render('_row', ['group' => $group, 'key' => '__key__', 'row' => [], 'items' => $items])?>
			</template>
			<?php if ($group === 'relationships'): ?>
			<p class="form-text mb-0">
				<?= $e(Yii::t('p2m/cts', 'Direction: this contact → relationship → selected contact. Incoming relationships are edited on the other contact’s card.')) ?>
			</p>
			<?php endif ?>
		</section>
		<?php endforeach ?>
		<div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
			<?= Html::submitButton(Yii::t(
				'p2m/cts', 'Save contact'),
				['class' => 'btn btn-primary']
			) ?>
		</div>
		<p class="form-text mb-0 mt-2">
			<?= $e(Yii::t('p2m/cts', 'Additions and removals take effect only when you save.')) ?>
		</p>
	</div>
</div>
<?= Html::endForm() ?>
