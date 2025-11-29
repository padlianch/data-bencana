<?php

use yii\db\Migration;

class m251129_164608_data_korban extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%data_bencana_kecamatan}}', [
            'id' => $this->primaryKey(),
            'id_jenis_bencana' => $this->integer(),
            'jenis_bencana' => $this->string(),
            'id_prov' => $this->integer(),
            'id_kab' => $this->integer(),
            'id_kec' => $this->integer(),
            'nama_kecamatan' => $this->string(),
            'jumlah_penduduk' => $this->integer(),
            'meninggal' => $this->integer(),
            'luka' => $this->integer(),
            'hilang' => $this->integer(),
            'pengungsi' => $this->integer(),
            'terdampak' => $this->integer(),
            'rumah_rusak_ringan' => $this->integer(),
            'rumah_rusak_sedang' => $this->integer(),
            'rumah_rusak_berat' => $this->integer(),
            'sekolah_rusak_ringan' => $this->integer(),
            'sekolah_rusak_sedang' => $this->integer(),
            'sekolah_rusak_berat' => $this->integer(),
        ]);

        $this->batchInsert(
            'data_bencana_kecamatan',
            [
                'id_jenis_bencana',
                'jenis_bencana',
                'id_prov',
                'id_kab',
                'id_kec',
                'nama_kecamatan',
                'jumlah_penduduk',
                'meninggal',
                'luka',
                'hilang',
                'pengungsi',
                'terdampak',
                'rumah_rusak_ringan',
                'rumah_rusak_sedang',
                'rumah_rusak_berat',
                'sekolah_rusak_ringan',
                'sekolah_rusak_sedang',
                'sekolah_rusak_berat'
            ],
            [
                [
                    1,
                    'Banjir Bandang',
                    '12',
                    '4',
                    '30',
                    'PANDAN',
                    67081,
                    11,
                    2,
                    8,
                    1010,
                    67081,
                    null,
                    null,
                    null,
                    null,
                    null,
                    1
                ],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m251129_164608_data_korban cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251129_164608_data_korban cannot be reverted.\n";

        return false;
    }
    */
}
