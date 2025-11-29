<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "kabupaten".
 *
 * @property int $id_prov
 * @property int $id_kab
 * @property string|null $nama_kab
 */
class Kabupaten extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kabupaten';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama_kab'], 'default', 'value' => null],
            [['id_prov', 'id_kab'], 'required'],
            [['id_prov', 'id_kab'], 'default', 'value' => null],
            [['id_prov', 'id_kab'], 'integer'],
            [['nama_kab'], 'string', 'max' => 255],
            [['id_prov', 'id_kab'], 'unique', 'targetAttribute' => ['id_prov', 'id_kab']],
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
            'nama_kab' => 'Nama Kab',
        ];
    }

}
