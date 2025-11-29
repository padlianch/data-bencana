<?php

use common\models\DataBencanaKecamatan;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\DataBencanaKecamatanSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Data Bencana Kecamatans';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="data-bencana-kecamatan-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Data Bencana Kecamatan', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'id_jenis_bencana',
            'jenis_bencana',
            'id_prov',
            'id_kab',
            //'id_kec',
            //'nama_kecamatan',
            //'jumlah_penduduk',
            //'meninggal',
            //'luka',
            //'hilang',
            //'pengungsi',
            //'terdampak',
            //'rumah_rusak_ringan',
            //'rumah_rusak_sedang',
            //'rumah_rusak_berat',
            //'sekolah_rusak_ringan',
            //'sekolah_rusak_sedang',
            //'sekolah_rusak_berat',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, DataBencanaKecamatan $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
