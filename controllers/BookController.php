<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use app\models\Book;

class BookController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // JSON формат ответа
        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    /**
     * GET /books
     * Список всех книг
     */
    public function actionIndex()
    {
        return Book::find()->all();
    }

    /**
     * POST /books
     * Создание новой книги
     */
    public function actionCreate()
    {
        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (empty($data['title']) || empty($data['author']) || empty($data['published_year'])) {
            throw new BadRequestHttpException('title, author и published_year обязательны');
        }

        $book = new Book();
        $book->title = $data['title'];
        $book->author = $data['author'];
        $book->published_year = $data['published_year'];

        if ($book->save()) {
            return ['success' => true, 'id' => $book->id];
        }

        return ['success' => false, 'errors' => $book->errors];
    }

    /**
     * GET /books/{id}
     * Просмотр книги
     */
    public function actionView($id)
    {
        $book = Book::findOne($id);
        if (!$book) {
            throw new NotFoundHttpException('Книга не найдена');
        }

        return $book;
    }

    /**
     * PUT /books/{id}
     * Обновление книги
     */
    public function actionUpdate($id)
    {
        $book = Book::findOne($id);
        if (!$book) {
            throw new NotFoundHttpException('Книга не найдена');
        }

        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (!empty($data['title'])) {
            $book->title = $data['title'];
        }
        if (!empty($data['author'])) {
            $book->author = $data['author'];
        }
        if (!empty($data['published_year'])) {
            $book->published_year = $data['published_year'];
        }

        if ($book->save()) {
            return ['success' => true];
        }

        return ['success' => false, 'errors' => $book->errors];
    }

    /**
     * DELETE /books/{id}
     * Удаление книги
     */
    public function actionDelete($id)
    {
        $book = Book::findOne($id);
        if (!$book) {
            throw new NotFoundHttpException('Книга не найдена');
        }

        if ($book->delete()) {
            return ['success' => true];
        }

        return ['success' => false];
    }
}
