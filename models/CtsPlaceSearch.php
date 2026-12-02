<?php
/**
 * models/CtsPlaceSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsPlace;

/**
 * CtsPlaceSearch represents the model behind the
 * search form of p2m\contacts\models\CtsPlace`.
 */
class CtsPlaceSearch extends CtsPlace
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['id', 'parent_id', 'is_active'], 'integer'],
			[['name', 'kind', 'country_code', 'notes'], 'safe'],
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
		$query = CtsPlace::find();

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
			'id' => $this->id,
			'parent_id' => $this->parent_id,
			'is_active' => $this->is_active,
		]);

		$query->andFilterWhere(['like', 'name', $this->name])
			->andFilterWhere(['like', 'kind', $this->kind])
			->andFilterWhere(['like', 'country_code', $this->country_code])
			->andFilterWhere(['like', 'notes', $this->notes]);

		return $dataProvider;
	}
}
