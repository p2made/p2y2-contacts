<?php
/**
 * views/_row.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

use yii\helpers\Html;

$e = static fn ($value) => Html::encode(is_scalar($value) ? (string) $value : '');
$prefix = 'ContactEditor[' . $group . '][' . $key . ']';
$deleted = ($row['_delete'] ?? '') === '1';
$field = static function ($name, $label, $choices = null, $type = 'text', $default = '') use ($row, $prefix, $group, $key) {
	$value = $row[$name] ?? $default;
	if (!is_scalar($value) && $value !== null) { $value = ''; }
	$id = 'cts-' . preg_replace('/[^A-Za-z0-9_-]/', '-', $group . '-' . $key . '-' . $name);
	$options = ['id' => $id, 'class' => $choices === null ? 'form-control form-control-sm' : 'form-select form-select-sm'];
	$input = $choices !== null ? Html::dropDownList($prefix . '[' . $name . ']', $value, $choices, $options)
		: ($type === 'textarea' ? Html::textarea($prefix . '[' . $name . ']', $value, $options + ['rows' => 2]) : Html::input($type, $prefix . '[' . $name . ']', $value, $options));
	$width = in_array($name, ['name', 'value', 'address', 'notes', 'body'], true) ? 'col-12' : 'col-sm-6';
	return '<div class="' . $width . '">' . Html::label(Html::encode($label), $id, ['class' => 'form-label small mb-1']) . $input . '</div>';
};
?>
<div class="border rounded p-3 mb-3" data-repeat-row>
	<?= Html::hiddenInput($prefix . '[id]', is_scalar($row['id'] ?? '') ? ($row['id'] ?? '') : '') ?>
	<?= Html::hiddenInput($prefix . '[_delete]', $deleted ? '1' : '0', ['data-delete-flag' => true]) ?>
	<div data-row-fields<?= $deleted ? ' hidden' : '' ?>><div class="row g-2">
	<?php if ($group === 'names'): ?>
		<?= $field('name', Yii::t('p2m/cts', 'Name')) ?>
		<?= $field('kind', Yii::t('p2m/cts', 'Name kind'), ['alias' => Yii::t('p2m/cts', 'Alias'), 'native' => Yii::t('p2m/cts', 'Native'), 'translation' => Yii::t('p2m/cts', 'Translation'), 'transliteration' => Yii::t('p2m/cts', 'Transliteration'), 'former' => Yii::t('p2m/cts', 'Former')], 'text', 'alias') ?>
		<?= $field('language_code', Yii::t('p2m/cts', 'ISO language code (optional, e.g. jpn)')) ?>
	<?php elseif ($group === 'channels'): ?>
		<?= $field('channel_type_id', Yii::t('p2m/cts', 'Type'), ['' => Yii::t('p2m/cts', 'Select…')] + $items['channel-types']) ?>
		<?= $field('value', Yii::t('p2m/cts', 'Address, URL or identifier')) ?>
		<?= $field('display_value', Yii::t('p2m/cts', 'Display text (optional)')) ?>
		<?= $field('label', Yii::t('p2m/cts', 'Label (e.g. Work)')) ?>
		<?= $field('notes', Yii::t('p2m/cts', 'Notes'), null, 'textarea') ?>
	<?php elseif ($group === 'addresses'): ?>
		<?= $field('label', Yii::t('p2m/cts', 'Label')) ?>
		<?= $field('address', Yii::t('p2m/cts', 'Address'), null, 'textarea') ?>
		<?= $field('place_id', Yii::t('p2m/cts', 'Place'), ['' => Yii::t('p2m/cts', 'Not recorded')] + $items['places']) ?>
		<?= $field('postal_code', Yii::t('p2m/cts', 'Postal code')) ?>
	<?php elseif ($group === 'relationships'): ?>
		<?= $field('relationship_type_id', Yii::t('p2m/cts', 'Relationship'), ['' => Yii::t('p2m/cts', 'Select…')] + $items['relationshipTypes']) ?>
		<?= $field('related_contact_id', Yii::t('p2m/cts', 'Other contact'), ['' => Yii::t('p2m/cts', 'Select…')] + $items['contacts']) ?>
		<?= $field('role_title', Yii::t('p2m/cts', 'Role or title')) ?>
		<?= $field('started_on', Yii::t('p2m/cts', 'Start date'), null, 'date') ?>
		<?= $field('ended_on', Yii::t('p2m/cts', 'End date'), null, 'date') ?>
		<?= $field('notes', Yii::t('p2m/cts', 'Notes'), null, 'textarea') ?>
	<?php else: ?><?= $field('body', Yii::t('p2m/cts', 'Note'), null, 'textarea') ?><?php endif ?>
	<?php if (in_array($group, ['names', 'channels', 'addresses'], true)): ?><?= $field('sort_order', Yii::t('p2m/cts', 'Order'), null, 'number', 0) ?><?php endif ?>
	<?php if (in_array($group, ['channels', 'addresses'], true)): ?><?= $field('is_active', Yii::t('p2m/cts', 'Status'), ['1' => Yii::t('p2m/cts', 'Active'), '0' => Yii::t('p2m/cts', 'Inactive')], 'text', 1) ?><?php endif ?>
	</div></div>
	<p class="small text-muted mb-2" data-deleted-label<?= $deleted ? '' : ' hidden' ?>><?= $e(Yii::t('p2m/cts', 'Will be removed when you save.')) ?></p>
	<div class="text-end mt-2"><?= Html::button($deleted ? Yii::t('p2m/cts', 'Undo removal') : Yii::t('p2m/cts', 'Remove'), [
		'type' => 'button', 'class' => 'btn btn-sm btn-outline-secondary', 'data-remove-row' => true,
		'data-remove-label' => Yii::t('p2m/cts', 'Remove'), 'data-undo-label' => Yii::t('p2m/cts', 'Undo removal'),
	]) ?></div>
</div>
