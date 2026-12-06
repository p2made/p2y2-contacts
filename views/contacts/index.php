<?php
/**
 * views/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

use yii\helpers\Html;
use yii\helpers\Json;
use p2m\contacts\assets\ContactsAsset;

/** @var \yii\web\View $this */
/** @var \p2m\contacts\components\ContactEditor|null $editor */
/** @var bool $editing */
ContactsAsset::register($this);
$this->title = Yii::t('p2m/cts', 'Contacts');
$this->params['breadcrumbs'][] = $this->title;
$options = [
	'perPage' => 10, 'perPageSelect' => [10, 25, 50],
	'labels' => [
		'placeholder' => Yii::t('p2m/cts', 'Search contacts…'),
		'perPage' => Yii::t('p2m/cts', 'per page'),
		'noRows' => Yii::t('p2m/cts', 'No contacts to display'),
		'noResults' => Yii::t('p2m/cts', 'No matching contacts'),
		'info' => Yii::t('p2m/cts', 'Showing {start} to {end} of {rows} contacts'),
	],
];
$kinds = ['person' => Yii::t('p2m/cts', 'Person'), 'organisation' => Yii::t('p2m/cts', 'Organisation'), 'unknown' => Yii::t('p2m/cts', 'Unclassified')];
?>
<div data-contacts-workspace
	data-directory-key="<?= Html::encode($routes['index']) ?>">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
		<div>
			<h1 class="h2 mb-1"><?= Html::encode($this->title) ?></h1>
			<p class="text-muted mb-0">
				<?= Html::encode(Yii::t(
					'p2m/cts',
					'People, organisations and the connections between them.'
				)) ?>
			</p>
		</div>
		<?= Html::a(
			Yii::t('p2m/cts', 'New contact'),
			[$routes['create']],
			['class' => 'btn btn-primary']
		) ?>
	</div>
	<div class="card">
		<div class="card-body">
			<?php if (!$contacts): ?>
				<p class="text-muted mb-0">
					<?= Html::encode(Yii::t(
						'p2m/cts',
						'No contacts yet. Create one to get started.'
					)) ?>
				</p>
			<?php else: ?>
				<div class="table-responsive">
					<table class="table table-hover align-middle"
						data-contacts-table
						data-options="<?= Html::encode(Json::encode($options)) ?>">
						<caption class="visually-hidden">
							<?= Html::encode(Yii::t(
								'p2m/cts',
								'Select a contact to view its card.'
							)) ?>
						</caption>
						<thead>
							<tr>
								<th scope="col"><?= Html::encode(Yii::t('p2m/cts', 'Name')) ?></th>
								<th scope="col"><?= Html::encode(Yii::t('p2m/cts', 'Kind')) ?></th>
								<th scope="col"><?= Html::encode(Yii::t('p2m/cts', 'Place')) ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($contacts as $item): ?>
								<tr>
									<td>
										<?= Html::a(
											Html::encode($item->display_name),
											[$routes['view'], 'id' => $item->id]
										) ?>
										<?php if (!$item->is_active): ?>
											<span class="badge bg-secondary">
												<?= Html::encode(Yii::t('p2m/cts', 'Inactive')) ?>
											</span>
										<?php endif ?>
									</td>
									<td><?= Html::encode($kinds[$item->kind] ?? $item->kind) ?></td>
									<td><?= Html::encode($item->place->name ?? '—') ?></td>
								</tr>
							<?php endforeach ?>
						</tbody>
					</table>
				</div>
			<?php endif ?>
		</div>
	</div>
</div>
<?= $this->render('_validationLists') ?>
