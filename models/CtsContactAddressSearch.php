<?php
/**
 * models/CtsContactAddressSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsContactAddress;

/**
 * CtsContactAddressSearch represents the model behind the
 * search form of p2m\contacts\models\CtsContactAddress`.
 */
class CtsContactAddressSearch extends CtsContactAddress
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['id', 'contact_id', 'place_id', 'is_active', 'sort_order', 'created_at', 'updated_at'], 'integer'],
			[['label', 'address', 'postal_code', 'created_by', 'updated_by'], 'safe'],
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
		$query = CtsContactAddress::find();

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
			'place_id' => $this->place_id,
			'is_active' => $this->is_active,
			'sort_order' => $this->sort_order,
			'created_at' => $this->created_at,
			'updated_at' => $this->updated_at,
		]);

		$query->andFilterWhere(['like', 'label', $this->label])
			->andFilterWhere(['like', 'address', $this->address])
			->andFilterWhere(['like', 'postal_code', $this->postal_code])
			->andFilterWhere(['like', 'created_by', $this->created_by])
			->andFilterWhere(['like', 'updated_by', $this->updated_by]);

		return $dataProvider;
	}
}
