<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\Expense;

class ReportController extends Controller
{
    public function actionGenerateMonthly($month = null)
    {
        $month = $month ?: date('Y-m');

        echo "Generating report for $month\n";

        $start = $month . '-01';
        $end = date('Y-m-t', strtotime($start));

        $total = Expense::find()
            ->andWhere(['>=', 'date', $start])
            ->andWhere(['<=', 'date', $end])
            ->sum('amount');

        echo "Total spent in $month: " . ($total ?: 0) . "\n";
    }
}
