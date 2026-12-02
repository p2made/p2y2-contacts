<?php
/**
 * models/CtsContactSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsContact;

/**
 * CtsContactSearch represents the model behind the
 * search form of p2m\contacts\models\CtsContact`.
 */
class CtsContactSearch extends CtsContact
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['id', 'primary_language_id', 'place_id', 'is_active', 'created_at', 'updated_at'], 'integer'],
			[['kind', 'display_name', 'raw_name', 'notes', 'created_by', 'updated_by'], 'safe'],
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
		$query = CtsContact::find();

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
			'primary_language_id' => $this->primary_language_id,
			'place_id' => $this->place_id,
			'is_active' => $this->is_active,
			'created_at' => $this->created_at,
			'updated_at' => $this->updated_at,
		]);

		$query->andFilterWhere(['like', 'kind', $this->kind])
			->andFilterWhere(['like', 'display_name', $this->display_name])
			->andFilterWhere(['like', 'raw_name', $this->raw_name])
			->andFilterWhere(['like', 'notes', $this->notes])
			->andFilterWhere(['like', 'created_by', $this->created_by])
			->andFilterWhere(['like', 'updated_by', $this->updated_by]);

		return $dataProvider;
	}
}
