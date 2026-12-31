<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Lecturers $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lecturers-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'study_program_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

       <?= $form->field($model, 'status')->radioList([
    'active' => 'Active',
    'inactive' => 'Inactive',
]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
