<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\DataBencanaKecamatan $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Data Bencana Kecamatans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="data-bencana-kecamatan-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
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
            'sekolah_rusak_berat',
        ],
    ]) ?>

</div>
