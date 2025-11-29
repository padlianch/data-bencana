<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\DataBencanaKecamatanSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="data-bencana-kecamatan-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'id_jenis_bencana') ?>

    <?= $form->field($model, 'jenis_bencana') ?>

    <?= $form->field($model, 'id_prov') ?>

    <?= $form->field($model, 'id_kab') ?>

    <?php // echo $form->field($model, 'id_kec') ?>

    <?php // echo $form->field($model, 'nama_kecamatan') ?>

    <?php // echo $form->field($model, 'jumlah_penduduk') ?>

    <?php // echo $form->field($model, 'meninggal') ?>

    <?php // echo $form->field($model, 'luka') ?>

    <?php // echo $form->field($model, 'hilang') ?>

    <?php // echo $form->field($model, 'pengungsi') ?>

    <?php // echo $form->field($model, 'terdampak') ?>

    <?php // echo $form->field($model, 'rumah_rusak_ringan') ?>

    <?php // echo $form->field($model, 'rumah_rusak_sedang') ?>

    <?php // echo $form->field($model, 'rumah_rusak_berat') ?>

    <?php // echo $form->field($model, 'sekolah_rusak_ringan') ?>

    <?php // echo $form->field($model, 'sekolah_rusak_sedang') ?>

    <?php // echo $form->field($model, 'sekolah_rusak_berat') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
