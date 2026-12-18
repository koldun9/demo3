<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\App $model */

$this->title = 'Изменение заявки: ' . $model->id;
?>
<div class="app-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,

        'rooms' => $rooms,
        'payments' => $payments,
    ]) ?>

</div>
