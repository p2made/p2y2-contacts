<?php
/**
 * models/CtsChannelTypeSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsChannelType;

/**
 * CtsChannelTypeSearch represents the model behind the
 * search form of p2m\contacts\models\CtsChannelType`.
 */
class CtsChannelTypeSearch extends CtsChannelType
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['id', 'is_active', 'sort_order'], 'integer'],
			[['code', 'name', 'value_kind'], 'safe'],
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
		$query = CtsChannelType::find();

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
			->andFilterWhere(['like', 'value_kind', $this->value_kind]);

		return $dataProvider;
	}
}
