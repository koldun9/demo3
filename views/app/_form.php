<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\App $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="app-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if (!Yii::$app->user->identity->isAdmin()) :?>
        <?php if ($model->isNewRecord) : ?>

            <?= $form->field($model, 'user_id')->textInput([
                'type' => 'hidden', 'value' => Yii::$app->user->identity->id,
            ])-> label(false) ?>

            <?= $form->field($model, 'room_id')->dropDownList($rooms) ?>

            <?= $form->field($model, 'start')->textInput([
                'type' => 'date', 'min' => date('Y-m-d'),
            ]) ?>

            <?= $form->field($model, 'payment')->dropDownList($payments) ?>

            <?php elseif ($model->status == "Завершено") : ?>
                <?= $form->field($model, 'feedback')->textarea(['rows' => 6]) ?>
            <?php endif ?>

            <?php else : ?>

                <?= $form->field($model, 'status')->dropDownList([
                    'Новая' => 'Новая',
                    'Мероприятие назначено' => 'Мероприятие назначено',
                    'Завершено' => 'Завершено',
                ]) ?>
            <?php endif ?>

            

    <div class="form-group">
        <?= Html::submitButton('Создать', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
