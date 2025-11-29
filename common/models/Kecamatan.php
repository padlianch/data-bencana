<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "kecamatan".
 *
 * @property int $id_prov
 * @property int $id_kab
 * @property int $id_kec
 * @property string|null $nama_kec
 */
class Kecamatan extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kecamatan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama_kec'], 'default', 'value' => null],
            [['id_prov', 'id_kab', 'id_kec'], 'required'],
            [['id_prov', 'id_kab', 'id_kec'], 'default', 'value' => null],
            [['id_prov', 'id_kab', 'id_kec'], 'integer'],
            [['nama_kec'], 'string', 'max' => 255],
            [['id_prov', 'id_kab', 'id_kec'], 'unique', 'targetAttribute' => ['id_prov', 'id_kab', 'id_kec']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_prov' => 'Id Prov',
            'id_kab' => 'Id Kab',
            'id_kec' => 'Id Kec',
            'nama_kec' => 'Nama Kec',
        ];
    }

}
