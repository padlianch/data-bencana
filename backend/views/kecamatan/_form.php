<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Kecamatan $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="kecamatan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_prov')->textInput() ?>

    <?= $form->field($model, 'id_kab')->textInput() ?>

    <?= $form->field($model, 'id_kec')->textInput() ?>

    <?= $form->field($model, 'nama_kec')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
