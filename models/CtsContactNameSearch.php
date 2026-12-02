<?php
/**
 * models/CtsContactNameSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsContactName;

/**
 * CtsContactNameSearch represents the model behind the
 * search form of p2m\contacts\models\CtsContactName`.
 */
class CtsContactNameSearch extends CtsContactName
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['id', 'contact_id', 'sort_order'], 'integer'],
			[['name', 'kind', 'language_code'], 'safe'],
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
		$query = CtsContactName::find();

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
			'contact_id' => $this->contact_id,
			'sort_order' => $this->sort_order,
		]);

		$query->andFilterWhere(['like', 'name', $this->name])
			->andFilterWhere(['like', 'kind', $this->kind])
			->andFilterWhere(['like', 'language_code', $this->language_code]);

		return $dataProvider;
	}
}
