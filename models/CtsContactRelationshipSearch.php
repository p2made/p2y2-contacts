<?php
/**
 * models/CtsContactRelationshipSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\contacts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use p2m\contacts\models\CtsContactRelationship;

/**
 * CtsContactRelationshipSearch represents the model behind the
 * search form of p2m\contacts\models\CtsContactRelationship`.
 */
class CtsContactRelationshipSearch extends CtsContactRelationship
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['id', 'contact_id', 'related_contact_id', 'relationship_type_id', 'created_at', 'updated_at'], 'integer'],
			[['role_title', 'started_on', 'ended_on', 'notes', 'created_by', 'updated_by'], 'safe'],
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
		$query = CtsContactRelationship::find();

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
			'related_contact_id' => $this->related_contact_id,
			'relationship_type_id' => $this->relationship_type_id,
			'started_on' => $this->started_on,
			'ended_on' => $this->ended_on,
			'created_at' => $this->created_at,
			'updated_at' => $this->updated_at,
		]);

		$query->andFilterWhere(['like', 'role_title', $this->role_title])
			->andFilterWhere(['like', 'notes', $this->notes])
			->andFilterWhere(['like', 'created_by', $this->created_by])
			->andFilterWhere(['like', 'updated_by', $this->updated_by]);

		return $dataProvider;
	}
}
