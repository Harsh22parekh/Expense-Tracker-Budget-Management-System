<?php

namespace frontend\modules\api\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use common\models\Expense;

class ReportsController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::behaviors();
    }

    /**
     * GET /api/reports/monthly?month=2025-01
     */
    public function actionMonthly()
    {
        if (Yii::$app->user->isGuest) {
            return ['status' => false, 'message' => 'Unauthorized'];
        }

        $month = Yii::$app->request->get('month');

        if (!$month) {
            return ['status' => false, 'message' => 'Month is required'];
        }

        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $expenses = Expense::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->andWhere(['>=', 'date', $startDate])
            ->andWhere(['<=', 'date', $endDate])
            ->orderBy(['date' => SORT_ASC])
            ->asArray()
            ->all();

        $total = array_sum(array_column($expenses, 'amount'));

        return [
            'status' => true,
            'data' => [
                'month' => $month,
                'total_spent' => (float) $total,
                'expenses' => $expenses
            ]
        ];
    }
}
