<?php

use yii\db\Migration;

class m251129_171120_data_korban_kecamatan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("
        DELETE FROM data_bencana_kecamatan;
        ");
        
        $this->execute("
        INSERT INTO data_bencana_kecamatan
        (
            id_jenis_bencana,
            jenis_bencana,
            id_prov,
            id_kab,
            id_kec,
            nama_kecamatan,
            jumlah_penduduk,
            meninggal,
            luka,
            hilang,
            pengungsi,
            terdampak,
            rumah_rusak_ringan,
            rumah_rusak_sedang,
            rumah_rusak_berat,
            sekolah_rusak_ringan,
            sekolah_rusak_sedang,
            sekolah_rusak_berat
        )
        SELECT
            1,
            'Tanah Longsor',
            k.id_prov,
            k.id_kab,
            k.id_kec,
            k.nama_kec AS nama_kecamatan,
            NULL, NULL, NULL, NULL, NULL, NULL,
            NULL, NULL, NULL,
            NULL, NULL, NULL
        FROM kecamatan k;
        ");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m251129_171120_data_korban_kecamatan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251129_171120_data_korban_kecamatan cannot be reverted.\n";

        return false;
    }
    */
}
