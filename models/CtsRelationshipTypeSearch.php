<?php
/**
 * models/CtsRelationshipTypeSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsRelationshipType;

/**
 * CtsRelationshipTypeSearch represents the model behind the
 * search form of p2m\contacts\models\CtsRelationshipType`.
 */
class CtsRelationshipTypeSearch extends CtsRelationshipType
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['id', 'is_active', 'sort_order'], 'integer'],
			[['code', 'name', 'inverse_name', 'description'], 'safe'],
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
		$query = CtsRelationshipType::find();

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
			'is_active' => $this->is_active,
			'sort_order' => $this->sort_order,
		]);

		$query->andFilterWhere(['like', 'code', $this->code])
			->andFilterWhere(['like', 'name', $this->name])
			->andFilterWhere(['like', 'inverse_name', $this->inverse_name])
			->andFilterWhere(['like', 'description', $this->description]);

		return $dataProvider;
	}
}
