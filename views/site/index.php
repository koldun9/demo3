<?php

use yii\bootstrap5\Carousel;
use yii\helpers\Html;
/** @var yii\web\View $this */

$this->title = 'Конференции.РФ';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Конференции.РФ</h1>

        <p class="lead">Бронирование помещений для Всеросийских конференций.</p>

        <p> <?= Html::a('Забронировать помещение', ['app/create'], ['class' => 'btn btn-lg btn-success']) ?></p>
    </div>

    <div class="jumbotron text-center mt-5 mb-5 bg-primary">
        <?php 
            echo Carousel::widget([
                'items' => [
                    ['content' => Html::img('@web/images/auditoria.png', ['alt' => 'Аудитория']), 'caption' => 'Аудитория'],
                    ['content' => Html::img('@web/images/kvorking.png', ['alt' => 'Кворкинг']), 'caption' => 'Кворкинг'],
                    ['content' => Html::img('@web/images/kinozal.png', ['alt' => 'Кинозал']), 'caption' => 'Кинозал'],
                ],
                'clientOptions' => ['interval' => 3000],
                'crossfade' => true,
            ]);
        ?>
    </div>

    <div class="body-content">



        <div class="row">
            <div class="col-lg-4 mb-3">
                <h2>Удобно</h2>

                <p>Выбирайте помещение из каталога и бронируйте в пару кликов.</p>

            </div>
            <div class="col-lg-4 mb-3">
                <h2>Быстро</h2>

                <p>Заявка рассматривается администатором в течение дня.</p>

            </div>
            <div class="col-lg-4">
                <h2>Надежно</h2>

                <p>Статус заявки всегда актуален в личном кабинете.</p>

            </div>
        </div>

    </div>
</div>
