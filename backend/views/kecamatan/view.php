<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Kecamatan $model */

$this->title = $model->id_prov;
$this->params['breadcrumbs'][] = ['label' => 'Kecamatans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="kecamatan-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_prov' => $model->id_prov, 'id_kab' => $model->id_kab, 'id_kec' => $model->id_kec], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_prov' => $model->id_prov, 'id_kab' => $model->id_kab, 'id_kec' => $model->id_kec], [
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
            'id_prov',
            'id_kab',
            'id_kec',
            'nama_kec',
        ],
    ]) ?>

</div>
