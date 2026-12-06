<?php
/**
 * views/_lookupList.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

/** Shared validation-list row editor. */
use yii\helpers\Html;
use p2m\contacts\assets\ContactsAsset;
use p2m\contacts\components\LookupEditor;

/** @var yii\db\ActiveRecord $model */
ContactsAsset::register($this);
$this->title = Yii::t('p2m/cts', $title);
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Contacts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
if ($editing && $model->isNewRecord) {
	array_unshift($rows, $model);
}
?>
<div data-contacts-workspace data-directory-key="<?= Html::encode($list) ?>">
	<h1><?= Html::encode($this->title) ?></h1>
	<p><?= Html::encode(Yii::t('p2m/cts', 'Values in use must be deactivated rather than deleted.')) ?></p>
	<div class="d-flex flex-wrap gap-2 mb-3">
		<?= Html::a(Yii::t('p2m/cts', 'Back to contacts'), ['index'], ['class' => 'btn btn-outline-secondary']) ?>
		<?= Html::a(Yii::t('p2m/cts', 'Add record'), [$list, 'new' => 1], ['class' => 'btn btn-primary']) ?>
	</div>
	<?php if ($editing): ?>
		<?= Html::errorSummary($model, ['class' => 'alert alert-danger', 'role' => 'alert']) ?>
		<?= Html::beginForm(['lookup-save', 'list' => $list, 'id' => $model->id], 'post', [
			'id' => 'lookup-editor', 'data-initial-dirty' => $model->hasErrors() ? '1' : '0',
		]) ?>
		<?= Html::hiddenInput('Lookup[revision]', $revision) ?>
		<?= Html::endForm() ?>
	<?php endif ?>
	<div class="table-responsive">
		<table class="table table-striped align-middle"
			data-options='<?= Html::encode(json_encode(['columns' => [
				['select' => count($fields), 'sortable' => false, 'searchable' => false],
			]])) ?>'
			<?= !$editing ? 'data-contacts-table' : '' ?>>
			<thead><tr>
				<?php foreach ($fields as $field): ?>
					<th scope="col"><?= Html::encode($model->getAttributeLabel($field)) ?></th>
				<?php endforeach ?>
				<th scope="col"><?= Html::encode(Yii::t('p2m/cts', 'Actions')) ?></th>
			</tr></thead>
			<tbody>
			<?php foreach ($rows as $row): ?>
				<?php $selected = $editing && $row->id === $model->id; ?>
				<tr>
					<?php foreach ($fields as $field): ?>
						<td>
							<?php if ($selected): ?>
								<?php $options = [
									'form' => 'lookup-editor', 'class' => 'form-control',
									'aria-label' => $model->getAttributeLabel($field),
									'aria-invalid' => $model->hasErrors($field) ? 'true' : 'false',
								]; ?>
								<?php if (isset($choices[$field])): ?>
									<?= Html::dropDownList('Lookup[' . $field . ']', $model->$field,
										$choices[$field], array_replace($options, ['class' => 'form-select'])) ?>
								<?php elseif (in_array($field, ['description', 'notes'], true)): ?>
									<?= Html::textarea('Lookup[' . $field . ']', $model->$field, $options) ?>
								<?php else: ?>
									<?= Html::input($field === 'sort_order' ? 'number' : 'text',
										'Lookup[' . $field . ']', $model->$field, $options) ?>
								<?php endif ?>
							<?php else: ?>
								<?= Html::encode($choices[$field][$row->$field ?? ''] ?? $row->$field) ?>
							<?php endif ?>
						</td>
					<?php endforeach ?>
					<td><div class="d-flex gap-2">
						<?php if ($selected): ?>
							<?= Html::submitButton(Yii::t('p2m/cts', 'Save'), [
								'form' => 'lookup-editor', 'class' => 'btn btn-primary btn-sm',
							]) ?>
							<?= Html::a(Yii::t('p2m/cts', 'Cancel'), [$list],
								['class' => 'btn btn-outline-secondary btn-sm']) ?>
						<?php else: ?>
							<?= Html::a(Yii::t('p2m/cts', 'Edit'), [$list, 'id' => $row->id],
								['class' => 'btn btn-outline-primary btn-sm']) ?>
							<?= Html::beginForm(['lookup-delete', 'list' => $list, 'id' => $row->id], 'post', [
								'data-category-delete' => Yii::t('p2m/cts', 'Delete this record?'),
							]) ?>
							<?= Html::hiddenInput('Lookup[revision]', LookupEditor::revision($row)) ?>
							<?= Html::submitButton(Yii::t('p2m/cts', 'Delete'),
								['class' => 'btn btn-outline-danger btn-sm']) ?>
							<?= Html::endForm() ?>
						<?php endif ?>
					</div></td>
				</tr>
			<?php endforeach ?>
			</tbody>
		</table>
	</div>
</div>
<?= $this->render('_validationLists') ?>
