<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\Cors;
use app\models\User;

class AuthController extends Controller
{
    public $enableCsrfValidation = false;

    public function beforeAction($action)
    {
        if (Yii::$app->request->isOptions) {
            Yii::$app->response->statusCode = 200;
            Yii::$app->end();
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        return parent::beforeAction($action);
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:3000'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
            ],
        ];

        return $behaviors;
    }
    public function actionLogin()
    {
        $request = Yii::$app->request;

        $username = trim($request->post('username'));
        $password = $request->post('password');

        if (empty($username) || empty($password)) {
            return [
                'success' => false,
                'message' => 'Username dan Password wajib diisi.'
            ];
        }

        $user = User::find()
            ->where(['username' => $username])
            ->andWhere(['disabled' => 0])
            ->one();

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Username tidak ditemukan.'
            ];
        }

        if (!Yii::$app->security->validatePassword($password, $user->password_hash)) {
            return [
                'success' => false,
                'message' => 'Password salah.'
            ];
        }

        $user->last_login = date('Y-m-d H:i:s');
        $user->last_session = Yii::$app->security->generateRandomString(32);
        $user->save(false);

        return [
            'success' => true,
            'message' => 'Login berhasil.',
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'nama' => $user->nama,
                'role' => $user->id_role,
            ]
        ];
    }

    public function actionLogout()
    {
        return [
            'success' => true,
            'message' => 'Logout berhasil.'
        ];
    }
}
