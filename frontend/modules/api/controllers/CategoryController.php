<?php

namespace frontend\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\AccessControl;
use yii\web\Response;
use common\models\Category;

class CategoryController extends Controller
{
    public function behaviors()
    {
        return [
            'contentNegotiator' => [
                'class' => \yii\filters\ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * GET /api/categories
     */
    public function actionIndex()
    {
        $ownerId = Yii::$app->user->id;

        $categories = Category::find()
            ->select(['id', 'name'])
            ->where(['owner_id' => $ownerId])
            ->orderBy(['name' => SORT_ASC])
            ->asArray()
            ->all();

        return [
            'status' => true,
            'data' => $categories,
        ];
    }

    /**
     * POST /api/categories
     * body: { "name": "Food" }
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $ownerId = Yii::$app->user->id;

        $name = trim($request->post('name'));

        if (empty($name)) {
            return [
                'status' => false,
                'message' => 'Category name is required',
            ];
        }

        // duplicate check
        $exists = Category::find()
            ->where([
                'name' => $name,
                'owner_id' => $ownerId
            ])->exists();

        if ($exists) {
            return [
                'status' => false,
                'message' => 'Category already exists',
            ];
        }

        $category = new Category();
        $category->name = $name;
        $category->owner_id = $ownerId;

        if ($category->save()) {
            return [
                'status' => true,
                'message' => 'Category created successfully',
                'data' => [
                    'id' => $category->id,
                    'name' => $category->name,
                ]
            ];
        }

        return [
            'status' => false,
            'errors' => $category->errors,
        ];
    }
}
