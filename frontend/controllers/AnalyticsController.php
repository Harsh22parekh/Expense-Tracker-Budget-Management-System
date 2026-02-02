<?php
namespace frontend\controllers;
use yii\web\Controller;

class AnalyticsController extends Controller
{
    public function actionIndex()
    {
        // compute or fetch analytics data
        return $this->render('index');
    }

    // endpoints to provide JSON for charts can be added
}
