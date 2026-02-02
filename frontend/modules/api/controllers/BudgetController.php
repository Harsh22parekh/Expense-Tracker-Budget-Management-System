<?php

namespace frontend\modules\api\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use common\models\Budget;
use common\models\Expense;

class BudgetController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::behaviors();
    }

    /**
     * POST /api/budgets
     * Create Budget
     */
   public function actionCreate()
{
    if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'owner') {
        return ['status' => false, 'message' => 'Unauthorized'];
    }

    $model = new Budget();
    $data = Yii::$app->request->bodyParams;

    $model->load($data, '');
    $model->owner_id = Yii::$app->user->id;

    if ($model->save()) {
        return [
            'status' => true,
            'message' => 'Budget created successfully',
            'data' => $model
        ];
    }

    return ['status' => false, 'errors' => $model->errors];
}

    /**
     * GET /api/budgets
     * List Budgets
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return ['status' => false, 'message' => 'Unauthorized'];
        }

        $budgets = Budget::find()
            ->where(['owner_id' => Yii::$app->user->id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        return [
            'status' => true,
            'data' => $budgets
        ];
    }

    /**
     * PUT /api/budgets/{id}
     * Update Budget
     */
    public function actionUpdate($id)
    {
        $model = Budget::findOne([
            'id' => $id,
            'owner_id' => Yii::$app->user->id
        ]);

        if (!$model) {
            throw new NotFoundHttpException('Budget not found');
        }

        $data = Yii::$app->request->bodyParams;
        $model->load($data, '');

        if ($model->save()) {
            return [
                'status' => true,
                'message' => 'Budget updated successfully'
            ];
        }

        return [
            'status' => false,
            'errors' => $model->errors
        ];
    }

    /**
     * DELETE /api/budgets/{id}
     * Delete Budget
     */
    public function actionDelete($id)
    {
        $model = Budget::findOne([
            'id' => $id,
            'owner_id' => Yii::$app->user->id
        ]);

        if (!$model) {
            throw new NotFoundHttpException('Budget not found');
        }

        $model->delete();

        return [
            'status' => true,
            'message' => 'Budget deleted successfully'
        ];
    }

    /**
     * GET /api/budgets/{id}/progress
     * Budget vs Expense Progress
     */
    public function actionProgress($id)
{
    if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'owner') {
        return ['status' => false, 'message' => 'Unauthorized'];
    }

    $budget = Budget::findOne([
        'id' => $id,
        'owner_id' => Yii::$app->user->id
    ]);

    if (!$budget) {
        throw new NotFoundHttpException('Budget not found');
    }

    $spent = Expense::find()
        ->where([
            'category_id' => $budget->category_id
        ])
        ->andWhere(['>=', 'date', $budget->start_date])
        ->andWhere(['<=', 'date', $budget->end_date])
        ->sum('amount');

    $spent = $spent ?: 0;

    return [
        'status' => true,
        'data' => [
            'budget_amount' => (float) $budget->amount,
            'spent_amount' => (float) $spent,
            'remaining_amount' => (float) ($budget->amount - $spent),
            'period' => [
                'from' => $budget->start_date,
                'to' => $budget->end_date,
            ]
        ]
    ];
}

}
