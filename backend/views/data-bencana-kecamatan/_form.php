<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\DataBencanaKecamatan $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="data-bencana-kecamatan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php // $form->field($model, 'id_jenis_bencana')->textInput() ?>

    <?php // $form->field($model, 'jenis_bencana')->textInput(['maxlength' => true]) ?>

    <?php // $form->field($model, 'id_prov')->textInput() ?>

    <?php // $form->field($model, 'id_kab')->textInput() ?>

    <?php // $form->field($model, 'id_kec')->textInput() ?>

    <?= $form->field($model, 'nama_kecamatan')->textInput(['readonly' => true]) ?>

    <?= $form->field($model, 'jumlah_penduduk')->textInput() ?>

    <?= $form->field($model, 'meninggal')->textInput() ?>

    <?= $form->field($model, 'luka')->textInput() ?>

    <?= $form->field($model, 'hilang')->textInput() ?>

    <?= $form->field($model, 'pengungsi')->textInput() ?>

    <?= $form->field($model, 'terdampak')->textInput() ?>

    <?= $form->field($model, 'rumah_rusak_ringan')->textInput() ?>

    <?= $form->field($model, 'rumah_rusak_sedang')->textInput() ?>

    <?= $form->field($model, 'rumah_rusak_berat')->textInput() ?>

    <?= $form->field($model, 'sekolah_rusak_ringan')->textInput() ?>

    <?= $form->field($model, 'sekolah_rusak_sedang')->textInput() ?>

    <?= $form->field($model, 'sekolah_rusak_berat')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
