<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\Budget;
use common\models\Expense;

class ExpenseController extends Controller
{
    public function actionSendBudgetAlerts()
    {
        echo "Checking budget alerts...\n";

        $budgets = Budget::find()->all();

        foreach ($budgets as $budget) {

            $spent = Expense::find()
                ->where(['category_id' => $budget->category_id])
                ->andWhere(['>=', 'date', $budget->start_date])
                ->andWhere(['<=', 'date', $budget->end_date])
                ->sum('amount');

            $spent = $spent ?: 0;

            if ($spent >= $budget->amount) {
                // Later: Email / Notification
                echo "⚠ Budget exceeded: {$budget->name}\n";
            }
        }

        echo "Done.\n";
    }

    public function actionProcessRecurring()
    {
        echo "Processing recurring expenses...\n";

        $expenses = Expense::find()
            ->where(['is_recurring' => 1])
            ->all();

        foreach ($expenses as $expense) {
            $new = new Expense();
            $new->attributes = $expense->attributes;
            $new->id = null;
            $new->date = date('Y-m-d');
            $new->created_at = time();
            $new->updated_at = time();
            $new->save(false);

            echo "Created recurring expense for user {$expense->user_id}\n";
        }

        echo "Done.\n";
    }

}
