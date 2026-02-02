<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use backend\models\ExpenseSearch;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use common\models\Expense;
use yii\web\UploadedFile;

class ExpenseController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity->role === 'admin';
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel  = new ExpenseSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionReceipt($id, $index = 0)
    {
        $user = Yii::$app->user->identity;

        if ($user->role !== 'admin') {
            throw new ForbiddenHttpException('Access denied');
        }

        $expense = Expense::findOne($id);

        if (!$expense || empty($expense->receipt)) {
            throw new NotFoundHttpException('Receipt not found');
        }

        // normalize to array
        $files = json_decode($expense->receipt, true);
        if (!is_array($files)) {
            $files = [$expense->receipt];
        }

        if (!isset($files[$index])) {
            throw new NotFoundHttpException('File not found');
        }

        $filePath = Yii::getAlias('@frontend/web/') . $files[$index];

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('File not found on server');
        }

        $mimeType = mime_content_type($filePath);

        return Yii::$app->response->sendFile(
            $filePath,
            basename($filePath),
            [
                'inline'   => true,   // open in new tab
                'mimeType'=> $mimeType,
            ]
        );
    }

    public function actionView($id)
    {
        $model = Expense::findOne($id);

        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Expense not found.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    
    public function actionCreate()
{
    $model = new Expense();
    $model->user_id = Yii::$app->user->id;

    if ($model->load(Yii::$app->request->post())) {

        $model->receiptFile = UploadedFile::getInstances($model, 'receiptFile');

        if ($model->validate()) {

            $paths = [];

            if (!empty($model->receiptFile)) {
                foreach ($model->receiptFile as $file) {
                    $fileName = 'receipt_' . time() . '_' . uniqid() . '.' . $file->extension;
                    $uploadPath = Yii::getAlias('@frontend/web/uploads/receipts/');

                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0775, true);
                    }

                    $file->saveAs($uploadPath . $fileName);
                    $paths[] = 'uploads/receipts/' . $fileName;
                }
            }

            if (!empty($paths)) {
                $model->receipt = json_encode($paths);
            }

            $model->save(false);

            Yii::$app->session->setFlash('success', 'Expense created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);

        } else {
            Yii::$app->session->setFlash('error', 'Failed to create expense. Please check inputs.');
        }
    }

    return $this->render('create', ['model' => $model]);
}


    public function actionUpdate($id)
{
    $model = $this->findModel($id);

    $existing = [];
    if (!empty($model->receipt)) {
        $decoded = json_decode($model->receipt, true);
        $existing = is_array($decoded) ? $decoded : [$model->receipt];
    }

    if ($model->load(Yii::$app->request->post())) {

        $model->receiptFile = UploadedFile::getInstances($model, 'receiptFile');

        if ($model->validate()) {

            $paths = $existing;

            if (!empty($model->receiptFile)) {
                foreach ($model->receiptFile as $file) {
                    $fileName = 'receipt_' . time() . '_' . uniqid() . '.' . $file->extension;
                    $uploadPath = Yii::getAlias('@frontend/web/uploads/receipts/');

                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0775, true);
                    }

                    $file->saveAs($uploadPath . $fileName);
                    $paths[] = 'uploads/receipts/' . $fileName;
                }
            }

            $model->receipt = json_encode($paths);
            $model->save(false);

            Yii::$app->session->setFlash('success', 'Expense updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);

        } else {
            Yii::$app->session->setFlash('error', 'Failed to update expense.');
        }
    }

    return $this->render('update', ['model' => $model]);
}


    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('error', 'Expense deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Expense::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Expense not found.');
    }
    

}
