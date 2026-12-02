<?php
/**
 * models/CtsContactCategorySearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsContactCategory;

/**
 * CtsContactCategorySearch represents the model behind the
 * search form of p2m\contacts\models\CtsContactCategory`.
 */
class CtsContactCategorySearch extends CtsContactCategory
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['contact_id', 'category_id'], 'integer'],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function scenarios()
	{
		// bypass scenarios() implementation in the parent class
		return Model::scenarios();
	}

	/**
	 * Creates data provider instance with search query applied
	 *
	 * @param array $params
	 * @param string|null $formName Form name to be used into `->load()` method.
	 *
	 * @return ActiveDataProvider
	 */
	public function search($params, $formName = null)
	{
		$query = CtsContactCategory::find();

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);

		$this->load($params, $formName);

		if (!$this->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}

		// grid filtering conditions
		$query->andFilterWhere([
			'contact_id' => $this->contact_id,
			'category_id' => $this->category_id,
		]);

		return $dataProvider;
	}
}
