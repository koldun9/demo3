<?php

use app\models\App;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\AppSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::$app->user->identity->isAdmin() ? "Панель управления: заявки" : "Мои заявки";
?>
<div class="app-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if(!Yii::$app->user->identity->isAdmin() && !Yii::$app->user->isGuest) : ?>
            <?= Html::a('Создать заявку', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'user_id',
            'room_id',
            'start',
            'payment',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, App $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
