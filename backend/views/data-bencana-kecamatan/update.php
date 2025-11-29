<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\DataBencanaKecamatan $model */

$this->title = 'Update Data Bencana Kecamatan: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Data Bencana Kecamatans', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="data-bencana-kecamatan-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
