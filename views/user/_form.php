<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
$this->registerCssFile('https://cloudflare.com');
?>

<div class="user-form">

    <?php $form = ActiveForm::begin([
        'errorCssClass' => 'is-invalid',
        'fieldConfig' => [
            'errorOptions' => ['class' => 'help-block text-danger animate__animated animate__bounce'],
        ],
    ]); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'full_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone')->widget(\yii\widgets\MaskedInput::class, ['mask' => '9(999)999-99-99']) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>


    <div class="form-group">
        <?= Html::submitButton('Создать пользователя', ['class' => 'btn btn-success']) ?>
    </div>

    <div>
        <?= Html::a('Уже зарегистрированы? Вход', ['site/login']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
