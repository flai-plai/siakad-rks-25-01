<?php

use app\models\Lecturers;
use app\models\StudyPrograms;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Lecturers $model */
/** @var yii\widgets\ActiveForm $form */

if ($model->isNewRecord && empty($model->status)) {
    $model->status = Lecturers::STATUS_ACTIVE;
}
?>

<div class="lecturers-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'study_program_id')->dropDownList(
        ArrayHelper::map(StudyPrograms::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
        [
            'prompt' => 'Select Study Program',
            'class' => 'form-select',
        ]
    ) ?>

    <?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->radioList(
        [
            Lecturers::STATUS_ACTIVE => 'Active',
            Lecturers::STATUS_INACTIVE => 'Inactive',
        ],
        [
            'item' => function ($index, $label, $name, $checked, $value) {
                return Html::tag(
                    'div',
                    Html::radio($name, $checked, [
                        'value' => $value,
                        'id' => 'lecturers-status-' . $value,
                        'class' => 'form-check-input',
                    ]) . Html::label($label, 'lecturers-status-' . $value, [
                        'class' => 'form-check-label',
                    ]),
                    ['class' => 'form-check form-check-inline']
                );
            },
        ]
    ) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
