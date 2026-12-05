<?php
/**
 * views/_card.php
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
$maps = [];
foreach ($lookups as $key => $records) {
	$maps[$key] = ArrayHelper::map(
		$records, 'id',
		$key === 'contacts' ? 'display_name' : 'name'
	);
}
$headings = [
	'names' => Yii::t('p2m/cts', 'Names'),
	'channels' => Yii::t('p2m/cts', 'Contact methods'),
	'addresses' => Yii::t('p2m/cts', 'Addresses'),
	'relationships' => Yii::t('p2m/cts', 'Relationships'),
	'notes' => Yii::t('p2m/cts', 'Notes')
];
$nameKinds = [
	'alias' => Yii::t('p2m/cts', 'Alias'),
	'native' => Yii::t('p2m/cts', 'Native'),
	'translation' => Yii::t('p2m/cts', 'Translation'),
	'transliteration' => Yii::t('p2m/cts', 'Transliteration'),
	'former' => Yii::t('p2m/cts', 'Former')
];
?>
<article class="card">
	<div class="card-body p-4">
		<div class="d-flex justify-content-between align-items-start gap-3 mb-3">
			<div>
				<div class="text-muted small mb-1"><?= $e($kinds[$contact->kind] ?? $contact->kind) ?></div>
				<?= Html::tag(
					$headingTag ?? 'h2',
					$e($contact->display_name),
					['class' => 'h3 mb-1']
				) ?>
				<?php if ( $contact->raw_name && $contact->raw_name !== $contact->display_name ): ?>
				<p class="text-muted mb-1"><?= $e($contact->raw_name) ?></p>
				<?php endif ?>
		<?php if (!$contact->is_active): ?>
				<span class="badge bg-secondary"> <?= $e(Yii::t('p2m/cts', 'Inactive')) ?> </span>
				<?php endif ?>
			</div>
			<?= Html::a(
				Yii::t('p2m/cts', 'Edit'),
				[$routes['edit'], 'id' => $contact->id],
				['class' => 'btn btn-outline-primary']
			) ?>
		</div>
		<?php if (Yii::$app->request->get('saved') === '1'): ?>
		<div class="alert alert-success" role="status"><?= $e(Yii::t('p2m/cts', 'Contact saved.')) ?></div>
		<?php endif ?>
		<?php foreach ($editor->categories as $id): ?>
		<span class="badge bg-light text-dark border me-1 mb-2"> <?= $e($maps['categories'][$id] ?? $id) ?> </span>
		<?php endforeach ?>
		<dl class="row mb-0 mt-2">
			<dt class="col-sm-4 text-muted fw-normal"><?= $e(Yii::t('p2m/cts', 'Primary language')) ?></dt>
			<dd class="col-sm-8">
				<?= $e($maps['languages'][$contact->primary_language_id] ?? Yii::t('p2m/cts', 'Not recorded')) ?>
			</dd>
			<dt class="col-sm-4 text-muted fw-normal"><?= $e(Yii::t('p2m/cts', 'Based in')) ?></dt>
			<dd class="col-sm-8">
				<?= $e($maps['places'][$contact->place_id] ?? Yii::t('p2m/cts', 'Not recorded')) ?>
			</dd>
		</dl>
		<?php if ($contact->notes): ?>
		<p class="mt-3 mb-0"><?= nl2br($e($contact->notes)) ?></p>
		<?php endif ?>
		<?php foreach ($headings as $group => $heading): ?>
		<section class="border-top pt-3 mt-4">
			<?= Html::tag($sectionHeadingTag, $e($heading), ['class' => 'h6 text-muted mb-3']) ?>
			<?php if (!$editor->rows[$group] && !($group === 'relationships' && $incoming)): ?>
			<p class="small text-muted mb-0">
				<?= $e(Yii::t('p2m/cts', 'Nothing recorded.')) ?>
			</p>
			<?php endif ?>
		<?php foreach ($editor->rows[$group] as $row): ?>
			<div class="mb-3 text-break">
				<?php if ($group === 'channels'):
					$url = null;
					$type = null;
					foreach ($lookups['channel-types'] as $candidate) {
						if ($candidate->id == $row['channel_type_id']) {
							$type = $candidate;
							break;
						}
					}
					if ($type && $type->value_kind === 'url'
						&& preg_match('~^https?://~i', $row['value'])) {
						$url = $row['value'];
					}
					if ($type && $type->value_kind === 'email'
						&& filter_var($row['value'], FILTER_VALIDATE_EMAIL)) {
						$url = 'mailto:' . $row['value'];
					}
					if ($type && $type->value_kind === 'phone'
						&& preg_match('/^\\+[0-9]+$/D', $row['value'])) {
						$url = 'tel:' . $row['value'];
					}
				?>
				<div class="small text-muted">
					<?= $e(($maps['channel-types'][$row['channel_type_id']] ?? '') . ($row['label'] ? ' · ' . $row['label'] : '')) ?>
				</div>
				<?php $linkText = $e($row['display_value'] ?: $row['value']); ?>
				<?= $url
					? Html::a($linkText, $url, ['rel' => 'noopener noreferrer'])
					: $linkText
				?>
				<?php if (!$row['is_active']): ?>
				<span class="badge bg-secondary">
					<?= $e(Yii::t('p2m/cts', 'Inactive')) ?>
				</span>
				<?php endif ?>
				<?php elseif ($group === 'names'): ?>
				<div><?= $e($row['name']) ?></div>
				<div class="small text-muted">
					<?= $e($nameKinds[$row['kind']] ?? $row['kind']) ?>
					<?= $row['language_code'] ? ' · ' . $e($row['language_code']) : '' ?>
				</div>
				<?php elseif ($group === 'addresses'): ?>
				<div class="small text-muted">
					<?= $e($row['label']) ?>
				</div>
				<div><?= nl2br($e($row['address'])) ?></div>
				<div>
					<?= $e(($maps['places'][$row['place_id']] ?? '') . ' ' . ($row['postal_code'] ?? '')) ?>
				</div>
				<?php if (!$row['is_active']): ?>
				<span class="badge bg-secondary">
					<?= $e(Yii::t('p2m/cts', 'Inactive')) ?>
				</span>
				<?php endif ?>
				<?php elseif ($group === 'relationships'): ?>
				<div class="small text-muted">
					<?= $e($maps['relationshipTypes'][$row['relationship_type_id']] ?? '') ?>
				</div>
				<?= Html::a(
					$e($maps['contacts'][$row['related_contact_id']] ?? ''),
					[$routes['view'],
					'id' => $row['related_contact_id']]
				) ?>
				<?php if ($row['role_title']): ?>
				<div><?= $e($row['role_title']) ?></div>
				<?php endif ?>
				<?php if ($row['started_on'] || $row['ended_on']): ?>
				<div class="small text-muted">
					<?= $e(($row['started_on'] ?: '…') . ' — ' . ($row['ended_on'] ?: Yii::t('p2m/cts', 'Present'))) ?>
				</div>
				<?php endif ?>
				<?php else: ?>
				<?= nl2br($e($row['body'])) ?>
				<?php endif ?>
			</div>
			<?php endforeach ?>
		<?php if ($group === 'relationships'): ?>
			<?php foreach ($incoming as $relation): ?>
			<div class="mb-3">
				<div class="small text-muted"><?= $e($relation->relationshipType->inverse_name) ?></div>
				<?= Html::a($e($relation->contact->display_name), [$routes['view'], 'id' => $relation->contact_id]) ?>
				<?php if ($relation->role_title): ?>
				<div><?= $e($relation->role_title) ?></div>
				<?php endif ?>
				<?php if ($relation->started_on || $relation->ended_on): ?>
				<div class="small text-muted">
					<?= $e(($relation->started_on ?: '…') . ' — ' . ($relation->ended_on ?: Yii::t('p2m/cts', 'Present'))) ?>
				</div>
				<?php endif ?>
				<div class="small text-muted">
					<?= $e(Yii::t('p2m/cts', 'Managed on the linked contact’s card.')) ?>
				</div>
			</div>
			<?php endforeach ?>
			<?php endif ?>
		</section>
		<?php endforeach ?>
	</div>
</article>
