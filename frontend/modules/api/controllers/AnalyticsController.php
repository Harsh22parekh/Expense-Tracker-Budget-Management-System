<?php

namespace frontend\modules\api\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use common\models\Expense;
use common\models\Category;

class AnalyticsController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::behaviors();
    }

    /**
     * GET /api/analytics/summary
     * Overview stats
     */
    public function actionSummary()
    {
        if (Yii::$app->user->isGuest) {
            return ['status' => false, 'message' => 'Unauthorized'];
        }

        $userId = Yii::$app->user->id;

        $totalSpent = Expense::find()
            ->where(['user_id' => $userId])
            ->sum('amount');

        $totalExpenses = Expense::find()
            ->where(['user_id' => $userId])
            ->count();

        $paidCount = Expense::find()
            ->where(['user_id' => $userId, 'status' => 'paid'])
            ->count();

        $unpaidCount = Expense::find()
            ->where(['user_id' => $userId, 'status' => 'unpaid'])
            ->count();

        return [
            'status' => true,
            'data' => [
                'total_spent' => (float) ($totalSpent ?: 0),
                'total_expenses' => (int) $totalExpenses,
                'paid_expenses' => (int) $paidCount,
                'unpaid_expenses' => (int) $unpaidCount,
            ]
        ];
    }

    /**
     * GET /api/analytics/category-breakdown
     * Spending by category
     */
    public function actionCategoryBreakdown()
    {
        if (Yii::$app->user->isGuest) {
            return ['status' => false, 'message' => 'Unauthorized'];
        }

        $userId = Yii::$app->user->id;

        $data = Expense::find()
            ->select([
                'category.name AS category',
                'SUM(expense.amount) AS total'
            ])
            ->innerJoin('category', 'category.id = expense.category_id')
            ->where(['expense.user_id' => $userId])
            ->groupBy('expense.category_id')
            ->orderBy(['total' => SORT_DESC])
            ->asArray()
            ->all();

        return [
            'status' => true,
            'data' => $data
        ];
    }

    /**
     * GET /api/analytics/trends
     * Monthly expense trends
     */
    public function actionTrends()
    {
        if (Yii::$app->user->isGuest) {
            return ['status' => false, 'message' => 'Unauthorized'];
        }

        $userId = Yii::$app->user->id;

        $data = Expense::find()
            ->select([
                new \yii\db\Expression("DATE_FORMAT(date, '%Y-%m') AS month"),
                new \yii\db\Expression("SUM(amount) AS total")
            ])
            ->where(['user_id' => $userId])
            ->groupBy(new \yii\db\Expression("DATE_FORMAT(date, '%Y-%m')"))
            ->orderBy(new \yii\db\Expression("DATE_FORMAT(date, '%Y-%m')"))
            ->asArray()
            ->all();

        return [
            'status' => true,
            'data' => $data
        ];
    }

}
