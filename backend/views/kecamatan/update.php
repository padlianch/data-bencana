<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Kecamatan $model */

$this->title = 'Update Kecamatan: ' . $model->id_prov;
$this->params['breadcrumbs'][] = ['label' => 'Kecamatans', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_prov, 'url' => ['view', 'id_prov' => $model->id_prov, 'id_kab' => $model->id_kab, 'id_kec' => $model->id_kec]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="kecamatan-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
