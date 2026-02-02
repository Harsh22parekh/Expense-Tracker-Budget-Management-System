<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use common\models\Expense;
use common\models\Category;
use common\models\Team;
use kartik\mpdf\Pdf;

class ReportController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => [
                    'index',
                    'summary',
                    'generate-monthly',
                    'export-csv',
                ],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // logged-in users only
                    ],
                ],
            ],
        ];
    }

    /**
     * Dashboard – current month summary
     */
    public function actionIndex()
    {
        $userId = Yii::$app->user->id;

        $month = date('m');
        $year  = date('Y');

        $start = "$year-$month-01";
        $end   = date('Y-m-t', strtotime($start));

        $totalExpenses = Expense::find()
            ->where(['user_id' => $userId])
            ->andWhere(['between', 'date', $start, $end])
            ->sum('amount') ?: 0;

        $categoryTotals = Expense::find()
            ->alias('e')
            ->select(['c.name AS category_name', 'SUM(e.amount) AS total_amount'])
            ->leftJoin('category c', 'c.id = e.category_id')
            ->where(['e.user_id' => $userId])
            ->andWhere(['between', 'e.date', $start, $end])
            ->groupBy('c.id')
            ->asArray()
            ->all();

        $dataProvider = new ActiveDataProvider([
            'query' => Expense::find()
                ->where(['user_id' => $userId])
                ->andWhere(['between', 'date', $start, $end])
                ->with(['category', 'team'])
                ->orderBy(['date' => SORT_DESC]),
                    'pagination' => [
                        'pageSize' => 10, 
                    ],
        ]);

        return $this->render('index', compact(
            'totalExpenses',
            'categoryTotals',
            'dataProvider',
            'month',
            'year'
        ));
    }

    /**
     * Advanced monthly summary with filters
     */
    public function actionSummary()
    {
        $userId = Yii::$app->user->id;
        $request = Yii::$app->request;

        $month = $request->get('month', date('m'));
        $year  = $request->get('year', date('Y'));
        $categoryId = $request->get('category');
        $teamId = $request->get('team_filter');

        [$start, $end] = $this->getMonthRange($month, $year);

        $query = Expense::find()
            ->alias('e')
            ->where(['e.user_id' => $userId])
            ->andWhere(['between', 'e.date', $start, $end]);

        if ($categoryId) {
            $query->andWhere(['e.category_id' => $categoryId]);
        }

        if ($teamId) {
            $query->andWhere(['e.team_id' => $teamId]);
        }

        // total
        $totalExpenses = (clone $query)->sum('e.amount') ?: 0;

        // category totals
        $categoryTotals = (clone $query)
            ->select([
                'c.name AS category_name',
                'SUM(e.amount) AS total_amount',
                'COUNT(e.id) AS expense_count'
            ])
            ->leftJoin('category c', 'c.id = e.category_id')
            ->groupBy('c.id')
            ->orderBy(['total_amount' => SORT_DESC])
            ->asArray()
            ->all();

        $dataProvider = new ActiveDataProvider([
            'query' => $query->with(['category', 'team']),
            'sort' => ['defaultOrder' => ['date' => SORT_DESC]],
            'pagination' => [
                        'pageSize' => 10, 
                    ],
        ]);

        return $this->render('summary', [
            'totalExpenses'   => $totalExpenses,
            'categoryTotals'  => $categoryTotals,
            'dataProvider'    => $dataProvider,
            'currentMonth'    => $month,
            'currentYear'     => $year,
            'selectedCategory'=> $categoryId,
            'selectedTeam'    => $teamId,
            'categories'      => Category::find()->where(['owner_id' => $userId])->orderBy('name')->all(),
            'teams'           => Team::find()->where(['owner_id' => $userId])->orderBy('name')->all(),
        ]);
    }

    /**
     * CSV export
     */
    public function actionExportCsv($month, $year)
    {
        $userId = Yii::$app->user->id;
        [$start, $end] = $this->getMonthRange($month, $year);

        $expenses = Expense::find()
            ->where(['user_id' => $userId])
            ->andWhere(['between', 'date', $start, $end])
            ->with(['category', 'team'])
            ->orderBy(['date' => SORT_DESC])
            ->all();

        $csv = "Date,Category,Amount,Description,Status,Team\n";

        foreach ($expenses as $e) {
            $csv .= sprintf(
                "\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\"\n",
                date('Y-m-d', $e->date),
                $e->category->name ?? '',
                $e->amount,
                str_replace('"', '""', $e->description),
                $e->status,
                $e->team->name ?? 'Personal'
            );
        }

        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->set('Content-Type', 'text/csv');
        Yii::$app->response->headers->set(
            'Content-Disposition',
            "attachment; filename=expense_report_{$month}_{$year}.csv"
        );

        return $csv;
    }

    /**
     * Helper: month start/end timestamps
     */
    private function getMonthRange($month, $year)
    {
        $start = "$year-$month-01";
        $end   = date('Y-m-t', strtotime($start));
        return [$start, $end];
    }

public function actionGenerateMonthly($month, $year)
{
    $userId = Yii::$app->user->id;

    // DATE RANGE (STRING)
    $start = "$year-$month-01";
    $end   = date('Y-m-t', strtotime($start));

    $expenses = Expense::find()
        ->where(['user_id' => $userId])
        ->andWhere(['between', 'date', $start, $end])
        ->with(['category', 'team'])
        ->orderBy(['date' => SORT_DESC])
        ->all();

    $totalExpenses = Expense::find()
        ->where(['user_id' => $userId])
        ->andWhere(['between', 'date', $start, $end])
        ->sum('amount') ?: 0;

    $categoryTotals = Expense::find()
        ->alias('e')
        ->select([
            'c.name AS category_name',
            'SUM(e.amount) AS total_amount'
        ])
        ->leftJoin('category c', 'c.id = e.category_id')
        ->where(['e.user_id' => $userId])
        ->andWhere(['between', 'e.date', $start, $end])
        ->groupBy('c.id')
        ->orderBy(['total_amount' => SORT_DESC])
        ->asArray()
        ->all();

    // HTML CONTENT
    $content = $this->renderPartial('monthly_report_pdf', [
        'expenses'       => $expenses,
        'totalExpenses'  => $totalExpenses,
        'categoryTotals' => $categoryTotals,
        'month'          => $month,
        'year'           => $year,
    ]);

    $cssPath = Yii::getAlias('@frontend/web/css/report-pdf.css');

    $pdf = new Pdf([
        'mode'        => Pdf::MODE_UTF8,
        'format'      => Pdf::FORMAT_A4,
        'orientation' => Pdf::ORIENT_PORTRAIT,
        'destination' => Pdf::DEST_DOWNLOAD,
        'filename'    => "expense_report_{$month}_{$year}.pdf",
        'content'     => $content,

        'cssFile' => $cssPath,

        'options'     => [
            'title' => 'Monthly Expense Report',
        ],
    ]);

    return $pdf->render();
}


}
