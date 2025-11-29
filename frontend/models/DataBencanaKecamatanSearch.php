<?php

namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\DataBencanaKecamatan;

/**
 * DataBencanaKecamatanSearch represents the model behind the search form of `common\models\DataBencanaKecamatan`.
 */
class DataBencanaKecamatanSearch extends DataBencanaKecamatan
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'id_jenis_bencana', 'id_prov', 'id_kab', 'id_kec', 'jumlah_penduduk', 'meninggal', 'luka', 'hilang', 'pengungsi', 'terdampak', 'rumah_rusak_ringan', 'rumah_rusak_sedang', 'rumah_rusak_berat', 'sekolah_rusak_ringan', 'sekolah_rusak_sedang', 'sekolah_rusak_berat'], 'integer'],
            [['jenis_bencana', 'nama_kecamatan'], 'safe'],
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
        $query = DataBencanaKecamatan::find();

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
            'id_jenis_bencana' => $this->id_jenis_bencana,
            'id_prov' => $this->id_prov,
            'id_kab' => $this->id_kab,
            'id_kec' => $this->id_kec,
            'jumlah_penduduk' => $this->jumlah_penduduk,
            'meninggal' => $this->meninggal,
            'luka' => $this->luka,
            'hilang' => $this->hilang,
            'pengungsi' => $this->pengungsi,
            'terdampak' => $this->terdampak,
            'rumah_rusak_ringan' => $this->rumah_rusak_ringan,
            'rumah_rusak_sedang' => $this->rumah_rusak_sedang,
            'rumah_rusak_berat' => $this->rumah_rusak_berat,
            'sekolah_rusak_ringan' => $this->sekolah_rusak_ringan,
            'sekolah_rusak_sedang' => $this->sekolah_rusak_sedang,
            'sekolah_rusak_berat' => $this->sekolah_rusak_berat,
        ]);

        $query->andFilterWhere(['ilike', 'jenis_bencana', $this->jenis_bencana])
            ->andFilterWhere(['ilike', 'nama_kecamatan', $this->nama_kecamatan]);

        return $dataProvider;
    }
}
