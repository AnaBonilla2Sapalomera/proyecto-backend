<?php

/**
 * @author Ana Bonilla Vilà
 */

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ArticleController;
use App\Controllers\AuthController;
use App\Controllers\PasswordRecoveryController;
use App\Controllers\ProfileController;
use App\Controllers\UserController;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Router;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use App\Models\ArticleModel;
use App\Models\RememberTokenModel;
use App\Models\UserModel;
use App\Services\EmailService;
use App\Services\ImageService;
use App\Services\ReCaptcha;
use App\Services\RememberMeService;
use Latte\Engine as Latte;
use Latte\Loaders\FileLoader;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;

// Carregar configuració

$baseDir = dirname(__DIR__);

$GLOBALS['cfg'] = [
    'captcha' => require $baseDir . '/config/captcha.php',
    'database' => require $baseDir . '/config/database.php',
    'mail' => require $baseDir . '/config/mail.php',
];

// Instanciar classes

$database = new Database();
$connection = $database->connect();

$articleModel = new ArticleModel($connection);
$userModel = new UserModel($connection);
$rememberTokenModel = new RememberTokenModel($connection);

$flash = new Flash();
$session = new Session();

$latte = new Latte();
$latte->setCacheDirectory(sys_get_temp_dir() . '/latte');
$latte->setLoader(new FileLoader($baseDir . '/resources/views'));
$latte->addFunction('getSession', fn () => $session);

$mailTransport = Transport::fromDsn($GLOBALS['cfg']['mail']['dsn']);
$mailer = new Mailer($mailTransport);
$emailService = new EmailService($mailer);

$captcha = new ReCaptcha();
$rememberMeService = new RememberMeService($rememberTokenModel);
$imageService = new ImageService();

$articleController = new ArticleController($articleModel, $session, $flash, $imageService, $latte);
$authController = new AuthController($userModel, $rememberMeService, $session, $flash, $captcha, $latte);
$passwordRecoveryController = new PasswordRecoveryController($userModel, $emailService, $flash, $latte);
$profileController = new ProfileController($userModel, $session, $flash, $latte);
$userController = new UserController($userModel, $session, $flash, $latte);

$authMiddleware = new AuthMiddleware($userModel, $rememberMeService, $session);

$router = new Router();

// Afegir rutes

$router->add('GET', '/', [$articleController, 'index']);

$router->add('GET', '/article', [$articleController, 'articlePage']);

$router->add('GET', '/article/create', [$articleController, 'showCreate']);
$router->add('POST', '/article/create', [$articleController, 'create']);

$router->add('GET', '/article/edit', [$articleController, 'showEdit']);
$router->add('POST', '/article/edit', [$articleController, 'update']);

$router->add('POST', '/article/delete', [$articleController, 'delete']);

$router->add('GET', '/register', [$authController, 'showRegister']);
$router->add('POST', '/register', [$authController, 'register']);

$router->add('GET', '/login', [$authController, 'showLogin']);
$router->add('POST', '/login', [$authController, 'login']);

$router->add('POST', '/logout', [$authController, 'logout']);

$router->add('GET', '/recover-password', [$passwordRecoveryController, 'showRecoverPassword']);
$router->add('POST', '/recover-password', [$passwordRecoveryController, 'requestPasswordRecovery']);

$router->add('GET', '/reset-password', [$passwordRecoveryController, 'showResetPassword']);
$router->add('POST', '/reset-password', [$passwordRecoveryController, 'resetPassword']);

$router->add('GET', '/profile/edit', [$profileController, 'showEdit']);
$router->add('POST', '/profile/edit', [$profileController, 'update']);

$router->add('GET', '/users/manage', [$userController, 'showManage']);
$router->add('POST', '/users/delete', [$userController, 'deleteUser']);

// Restaurar la sessió i despatxar la petició mitjançant el rúter

$authMiddleware->handle();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($path, $method);
