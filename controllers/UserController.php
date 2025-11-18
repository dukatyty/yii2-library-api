<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;
use app\models\User;

use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key;
use Lcobucci\JWT\Signer\Key\InMemory;
use DateTimeImmutable;

class UserController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // JSON формат ответа
        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    /**
     * POST /users
     * Регистрация нового пользователя
     */
    public function actionCreate()
    {
        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
            throw new BadRequestHttpException('Username, email и password обязательны');
        }

        if (User::findOne(['username' => $data['username']])) {
            throw new BadRequestHttpException('Username уже занят');
        }

        if (User::findOne(['email' => $data['email']])) {
            throw new BadRequestHttpException('Email уже занят');
        }

        $user = new User();
        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->setPassword($data['password']);
        $user->auth_key = Yii::$app->security->generateRandomString();
        $user->created_at = time();
        $user->updated_at = time();

        if ($user->save()) {
            return ['success' => true, 'id' => $user->id];
        }

        return ['success' => false, 'errors' => $user->errors];
    }

    /**
     * POST /auth/login
     * Получение JWT-токена
     */
    public function actionLogin()
{
    $data = json_decode(Yii::$app->request->getRawBody(), true);

    if (empty($data['username']) || empty($data['password'])) {
        throw new BadRequestHttpException('Username и password обязательны');
    }

    $user = User::findOne(['username' => $data['username']]);
    if (!$user || !$user->validatePassword($data['password'])) {
        throw new BadRequestHttpException('Неверный логин или пароль');
    }

    $jwt = Yii::$app->jwt;

    // Создаем токен через Builder (v3.2.5)
    $builder = $jwt->getBuilder()
        ->setIssuer('http://example.com')      // Кто выдал
        ->setAudience('http://example.com')    // Для кого
        ->setId('token_id', true)              // Идентификатор токена
        ->setIssuedAt(time())                  // Время создания
        ->setExpiration(time() + 3600)         // Время жизни (1 час)
        ->set('uid', $user->id);               // Пользовательский claim

    // Подписываем токен вручную
    $signer = new Sha256();
    $key = $jwt->key; // это строка из твоего компонента

    $token = $builder->sign($signer, $key)->getToken();

    return ['token' => (string)$token];
}

    /**
     * GET /users/{id}
     * Просмотр пользователя
     */
    public function actionView($id)
    {
        $user = User::findOne($id);
        if (!$user) {
            throw new BadRequestHttpException('Пользователь не найден');
        }

        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
        ];
    }
}
