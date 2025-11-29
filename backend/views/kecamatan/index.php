<?php

use common\models\Kecamatan;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\KecamatanSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Kecamatans';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="kecamatan-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Kecamatan', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_prov',
            'id_kab',
            'id_kec',
            'nama_kec',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Kecamatan $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_prov' => $model->id_prov, 'id_kab' => $model->id_kab, 'id_kec' => $model->id_kec]);
                 }
            ],
        ],
    ]); ?>


</div>
