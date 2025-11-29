<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "kelurahan".
 *
 * @property int $id_prov
 * @property int $id_kab
 * @property int $id_kec
 * @property int $id_kel
 * @property string|null $nama_kel
 */
class Kelurahan extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kelurahan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama_kel'], 'default', 'value' => null],
            [['id_prov', 'id_kab', 'id_kec', 'id_kel'], 'required'],
            [['id_prov', 'id_kab', 'id_kec', 'id_kel'], 'default', 'value' => null],
            [['id_prov', 'id_kab', 'id_kec', 'id_kel'], 'integer'],
            [['nama_kel'], 'string', 'max' => 255],
            [['id_prov', 'id_kab', 'id_kec', 'id_kel'], 'unique', 'targetAttribute' => ['id_prov', 'id_kab', 'id_kec', 'id_kel']],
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
            'id_kel' => 'Id Kel',
            'nama_kel' => 'Nama Kel',
        ];
    }

}
