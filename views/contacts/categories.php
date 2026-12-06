<?php
/**
 * views/categories.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

/** Category validation list; copy with the rest of views/contacts. */
use yii\helpers\Html;
use p2m\contacts\assets\ContactsAsset;
use p2m\contacts\components\CategoryEditor;

/** @var p2m\contacts\models\ContactsCategory $model */
ContactsAsset::register($this);
$this->title = Yii::t('p2m/cts', 'Categories');
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/cts', 'Contacts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$fields = ['code', 'name', 'description', 'is_active', 'sort_order'];
$rows = $categories;
if ($editing && $model->isNewRecord) {
	array_unshift($rows, $model);
}
?>
<div data-contacts-workspace data-directory-key="categories">
	<h1><?= Html::encode($this->title) ?></h1>
	<p><?= Html::encode(Yii::t('p2m/cts', 'Categories in use must be deactivated rather than deleted.')) ?></p>
	<div class="d-flex flex-wrap gap-2 mb-3">
		<?= Html::a(Yii::t('p2m/cts', 'Back to contacts'), ['index'], ['class' => 'btn btn-outline-secondary']) ?>
		<?= Html::a(Yii::t('p2m/cts', 'Add category'), ['categories', 'new' => 1], ['class' => 'btn btn-primary']) ?>
	</div>
	<?php if ($editing): ?>
		<?= Html::errorSummary($model, ['class' => 'alert alert-danger', 'role' => 'alert']) ?>
		<?= Html::beginForm(['category-save', 'id' => $model->id], 'post', [
			'id' => 'category-editor', 'data-initial-dirty' => $model->hasErrors() ? '1' : '0',
		]) ?>
		<?= Html::hiddenInput('Category[revision]', $revision) ?>
		<?= Html::endForm() ?>
	<?php endif ?>
	<div class="table-responsive">
		<table class="table table-striped align-middle"
			data-options='{"columns":[{"select":5,"sortable":false,"searchable":false}]}'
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
									'form' => 'category-editor', 'class' => 'form-control',
									'aria-label' => $model->getAttributeLabel($field),
									'aria-invalid' => $model->hasErrors($field) ? 'true' : 'false',
								]; ?>
								<?php if ($field === 'is_active'): ?>
									<?= Html::dropDownList('Category[is_active]', $model->is_active, [
										1 => Yii::t('p2m/cts', 'Active'), 0 => Yii::t('p2m/cts', 'Inactive'),
									], array_replace($options, ['class' => 'form-select'])) ?>
								<?php elseif ($field === 'description'): ?>
									<?= Html::textarea('Category[description]', $model->$field, $options) ?>
								<?php else: ?>
									<?= Html::input($field === 'sort_order' ? 'number' : 'text',
										'Category[' . $field . ']', $model->$field, $options) ?>
								<?php endif ?>
							<?php else: ?>
								<?= Html::encode($field === 'is_active'
									? Yii::t('p2m/cts', $row->$field ? 'Active' : 'Inactive') : $row->$field) ?>
							<?php endif ?>
						</td>
					<?php endforeach ?>
					<td><div class="d-flex gap-2">
						<?php if ($selected): ?>
							<?= Html::submitButton(Yii::t('p2m/cts', 'Save'), [
								'form' => 'category-editor', 'class' => 'btn btn-primary btn-sm',
							]) ?>
							<?= Html::a(Yii::t('p2m/cts', 'Cancel'), ['categories'],
								['class' => 'btn btn-outline-secondary btn-sm']) ?>
						<?php else: ?>
							<?= Html::a(Yii::t('p2m/cts', 'Edit'), ['categories', 'id' => $row->id],
								['class' => 'btn btn-outline-primary btn-sm']) ?>
							<?= Html::beginForm(['category-delete', 'id' => $row->id], 'post', [
								'data-category-delete' => Yii::t('p2m/cts', 'Delete this category?'),
							]) ?>
							<?= Html::hiddenInput('Category[revision]', CategoryEditor::revision($row)) ?>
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
