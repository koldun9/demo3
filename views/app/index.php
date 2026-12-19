<?php

use app\models\App;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use yii\widgets\ListView;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\AppSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::$app->user->identity->isAdmin() ? "Панель управления: заявки" : "Мои заявки";
?>
<div class="app-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if(!Yii::$app->user->identity->isAdmin() && !Yii::$app->user->isGuest) : ?>
            <?= Html::a('Новая заявка', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif ?>
    </p>

    <?php Pjax::begin(); ?>
        
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => '_card',
            'layout' => "{summary}\n<div class='row'>{items}</div>\n{pager}",
            'summary' => 'Показаны заявки {begin}-{end} из {totalCount}.',
            'itemOptions' => ['tag' => false],
            'pager' => [
                'class' => \yii\bootstrap5\LinkPager::class,
                'options' => ['class' => 'pagination justify-content-center mt-3'],
            ],
        ]) ?>
    <?php Pjax::end(); ?>

</div>
