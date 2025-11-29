<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "data_bencana_kecamatan".
 *
 * @property int $id
 * @property int|null $id_jenis_bencana
 * @property string|null $jenis_bencana
 * @property int|null $id_prov
 * @property int|null $id_kab
 * @property int|null $id_kec
 * @property string|null $nama_kecamatan
 * @property int|null $jumlah_penduduk
 * @property int|null $meninggal
 * @property int|null $luka
 * @property int|null $hilang
 * @property int|null $pengungsi
 * @property int|null $terdampak
 * @property int|null $rumah_rusak_ringan
 * @property int|null $rumah_rusak_sedang
 * @property int|null $rumah_rusak_berat
 * @property int|null $sekolah_rusak_ringan
 * @property int|null $sekolah_rusak_sedang
 * @property int|null $sekolah_rusak_berat
 */
class DataBencanaKecamatan extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_bencana_kecamatan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_jenis_bencana', 'jenis_bencana', 'id_prov', 'id_kab', 'id_kec', 'nama_kecamatan', 'jumlah_penduduk', 'meninggal', 'luka', 'hilang', 'pengungsi', 'terdampak', 'rumah_rusak_ringan', 'rumah_rusak_sedang', 'rumah_rusak_berat', 'sekolah_rusak_ringan', 'sekolah_rusak_sedang', 'sekolah_rusak_berat'], 'default', 'value' => null],
            [['id_jenis_bencana', 'id_prov', 'id_kab', 'id_kec', 'jumlah_penduduk', 'meninggal', 'luka', 'hilang', 'pengungsi', 'terdampak', 'rumah_rusak_ringan', 'rumah_rusak_sedang', 'rumah_rusak_berat', 'sekolah_rusak_ringan', 'sekolah_rusak_sedang', 'sekolah_rusak_berat'], 'default', 'value' => null],
            [['id_jenis_bencana', 'id_prov', 'id_kab', 'id_kec', 'jumlah_penduduk', 'meninggal', 'luka', 'hilang', 'pengungsi', 'terdampak', 'rumah_rusak_ringan', 'rumah_rusak_sedang', 'rumah_rusak_berat', 'sekolah_rusak_ringan', 'sekolah_rusak_sedang', 'sekolah_rusak_berat'], 'integer'],
            [['jenis_bencana', 'nama_kecamatan'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_jenis_bencana' => 'Id Jenis Bencana',
            'jenis_bencana' => 'Jenis Bencana',
            'id_prov' => 'Id Prov',
            'id_kab' => 'Id Kab',
            'id_kec' => 'Id Kec',
            'nama_kecamatan' => 'Nama Kecamatan',
            'jumlah_penduduk' => 'Jumlah Penduduk',
            'meninggal' => 'Meninggal',
            'luka' => 'Luka',
            'hilang' => 'Hilang',
            'pengungsi' => 'Pengungsi',
            'terdampak' => 'Terdampak',
            'rumah_rusak_ringan' => 'Rumah Rusak Ringan',
            'rumah_rusak_sedang' => 'Rumah Rusak Sedang',
            'rumah_rusak_berat' => 'Rumah Rusak Berat',
            'sekolah_rusak_ringan' => 'Sekolah Rusak Ringan',
            'sekolah_rusak_sedang' => 'Sekolah Rusak Sedang',
            'sekolah_rusak_berat' => 'Sekolah Rusak Berat',
        ];
    }

}
