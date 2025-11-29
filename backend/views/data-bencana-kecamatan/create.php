<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\DataBencanaKecamatan $model */

$this->title = 'Create Data Bencana Kecamatan';
$this->params['breadcrumbs'][] = ['label' => 'Data Bencana Kecamatans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="data-bencana-kecamatan-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
