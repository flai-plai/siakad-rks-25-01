<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Lecturers;

/**
 * LecturersSearch represents the model behind the search form of `app\models\Lecturers`.
 */
class LecturersSearch extends Lecturers
{
    public $study_program_name;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'study_program_id'], 'integer'],
            [['code', 'name', 'email', 'status', 'created_at', 'study_program_name'], 'safe'],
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
        $query = Lecturers::find()->joinWith(['studyProgram']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 5,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_ASC],
                'attributes' => [
                    'id' => ['asc' => ['lecturers.id' => SORT_ASC], 'desc' => ['lecturers.id' => SORT_DESC]],
                    'study_program_id' => ['asc' => ['study_programs.name' => SORT_ASC], 'desc' => ['study_programs.name' => SORT_DESC]],
                    'study_program_name' => ['asc' => ['study_programs.name' => SORT_ASC], 'desc' => ['study_programs.name' => SORT_DESC]],
                    'code' => ['asc' => ['lecturers.code' => SORT_ASC], 'desc' => ['lecturers.code' => SORT_DESC]],
                    'name' => ['asc' => ['lecturers.name' => SORT_ASC], 'desc' => ['lecturers.name' => SORT_DESC]],
                    'email' => ['asc' => ['lecturers.email' => SORT_ASC], 'desc' => ['lecturers.email' => SORT_DESC]],
                    'status' => ['asc' => ['lecturers.status' => SORT_ASC], 'desc' => ['lecturers.status' => SORT_DESC]],
                    'created_at' => ['asc' => ['lecturers.created_at' => SORT_ASC], 'desc' => ['lecturers.created_at' => SORT_DESC]],
                ],
            ],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'lecturers.id' => $this->id,
            'lecturers.study_program_id' => $this->study_program_id,
            'lecturers.created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'lecturers.code', $this->code])
            ->andFilterWhere(['like', 'lecturers.name', $this->name])
            ->andFilterWhere(['like', 'lecturers.email', $this->email])
            ->andFilterWhere(['like', 'lecturers.status', $this->status])
            ->andFilterWhere(['or', ['like', 'study_programs.name', $this->study_program_name], ['like', 'study_programs.code', $this->study_program_name]]);

        return $dataProvider;
    }
}
