<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    # SE CONECTA AL AMINDITADO DE YII PERO DE FORMA ESTATICO
    /*     public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    } */


    # AHORA AGREGAMOS LA LINEA QUE RECOMNIENDAN EN GUITHUB DE WEBVIMARK

    public $freeAccessActions = ['index', 'noticia', 'search' , 'all_news' , 'contact' ]; # esta son las vistas para que no las bloque las deje libres


    public function behaviors() # COMPORTAMIENTO ESA PERSONA SI NO ESTA LOGUEADA MANDALA A QUE SE LOGUEE HAY QUE EVITAR QUE PIDA EL LOGIN PEDIR UNA INSTRUCCION PARA QUE NO BLOQUE ESAS VISTAS
    {
        return [
            'ghost-access' => [
                'class' => 'webvimark\modules\UserManagement\components\GhostAccessControl',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /* NUEVO AGREGADO  DESPUES VAMOS A VIEWS , sitecontroler ponemos nuevo archivo en view ->site  = y aqui agregamos el nuevp php identidad.php */

    public function actionIdentidad()
    {
        return $this->render('identidad');
    }


    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    /*     public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    } */

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
    /* Nuevo agregado  PARA VER NOTICIAS*/
    public function actionNoticia()
    {
        return $this->render('noticia');
    }

    public function actionContact()
    {
        return $this->render('contact');
    }

    public function actionAll_news()
    {
        return $this->render('all_news');
    }

    public function actionPanel()
    {
        return $this->render('panel');
    }

    public function actionSearch()
    {
        return $this->render('search');
    }
}
