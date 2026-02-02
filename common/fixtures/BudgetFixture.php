<?php

namespace common\fixtures;

use yii\test\ActiveFixture;

class BudgetFixture extends ActiveFixture
{
    public $modelClass = 'common\models\Budget';

    public $depends = [
        'common\fixtures\UserFixture',
        'common\fixtures\CategoryFixture',
        'common\fixtures\TeamFixture',
    ];
}
