<?php
/**
 * views/places.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-contacts
 */

use p2m\contacts\models\CtsPlace;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\CtsPlaceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('p2m/cts', 'Contact Places');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cts-place-index">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/cts', 'Create Cts Place'), ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			'id',
			'name',
			'kind',
			'parent_id',
			'country_code',
			//'notes:ntext',
			//'is_active',
			[
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action, CtsPlace $model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				 }
			],
		],
	]); ?>

</div>
