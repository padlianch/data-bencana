<?php

use yii\db\Migration;

/**
 * Class m241108_065917_create_provinsi_table
 */
class m241108_065917_create_provinsi_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->createTable('provinsi', [
            'id_prov'           => $this->primaryKey(),
            'nama_prov'         => $this->string(),
        ]);

        $this->batchInsert(
            'provinsi',
            [
                'id_prov',
                'nama_prov',
            ],
            [
                [11, 'ACEH'],
                [12, 'SUMATERA UTARA'],
                [13, 'SUMATERA BARAT'],
                [14, 'RIAU'],
                [15, 'JAMBI'],
                [16, 'SUMATERA SELATAN'],
                [17, 'BENGKULU'],
                [18, 'LAMPUNG'],
                [19, 'KEPULAUAN BANGKA BELITUNG'],
                [20, 'KEPULAUAN RIAU'],
                [31, 'JAKARTA'],
                [32, 'JAWA BARAT'],
                [33, 'JAWA TENGAH'],
                [34, 'D I YOGYAKARTA'],
                [35, 'JAWA TIMUR'],
                [36, 'BANTEN'],
                [51, 'BALI'],
                [52, 'NUSA TENGGARA BARAT'],
                [53, 'NUSA TENGGARA TIMUR'],
                [61, 'KALIMANTAN BARAT'],
                [62, 'KALIMANTAN TENGAH'],
                [63, 'KALIMANTAN SELATAN'],
                [64, 'KALIMANTAN TIMUR'],
                [65, 'KALIMANTAN UTARA'],
                [71, 'SULAWESI UTARA'],
                [72, 'SULAWESI TENGAH'],
                [73, 'SULAWESI SELATAN'],
                [74, 'SULAWESI TENGGARA'],
                [75, 'GORONTALO'],
                [76, 'SULAWESI BARAT'],
                [81, 'MALUKU'],
                [82, 'PAPUA'],
                [83, 'MALUKU UTARA'],
                [84, 'PAPUA BARAT'],
            ]
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190618_084814_table_provinsi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190618_084814_table_provinsi cannot be reverted.\n";

        return false;
    }
    */
}
