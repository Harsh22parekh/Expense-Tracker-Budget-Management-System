<?php

namespace frontend\modules\api\controllers;

use yii\rest\ActiveController;

/**
 * Country Controller API
 *
 * @author Budi Irawan <deerawan@gmail.com>
 */
class CountryController extends ActiveController
{
    public $modelClass = 'api\modules\api\models\Country'; 

    public function actionFoo()
    {
        return [
            'status' => true,
            'messsage' => 'API controller'
        ];
    } 
}