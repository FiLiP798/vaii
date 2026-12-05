<?php

namespace App\Controllers;

use App\Configuration;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool { return true; }
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the admin dashboard.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $logged = null;
        if ($request->hasValue('submit')) {
            $logged = $this->app->getAuthenticator()->login($request->value('username'), $request->value('password'));
            if ($logged) {
                return $this->redirect($this->url("home.index"));
            }
        }

        $message = $logged === false ? 'Nesprávny nickname alebo heslo.' : null;
        return $this->html(compact("message"));
    }

    public function register(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $nickname = mb_strtolower(trim((string)$request->post('nickname')), 'UTF-8');
            $password = (string)$request->post('password');
            $confirm = (string)$request->post('password_confirm');
            if (!preg_match('/^[a-z0-9_]{3,30}$/', $nickname)) {
                $message = 'Nickname môže obsahovať 3 až 30 znakov: malé písmená, čísla a podčiarkovník.';
            } elseif (strlen($password) < 6) {
                $message = 'Heslo musí mať aspoň 6 znakov.';
            } elseif ($password !== $confirm) {
                $message = 'Zadané heslá sa nezhodujú.';
            } elseif (\App\Models\User::getCount('nickname = ?', [$nickname]) > 0) {
                $message = 'Tento nickname už používa iný účet.';
            } else {
                $user = new \App\Models\User();
                $user->nickname = $nickname;
                $user->password_hash = password_hash($password, PASSWORD_DEFAULT);
                $user->is_public = $request->post('is_public') === '1' ? 1 : 0;
                $user->role = 'user';
                try {
                    $user->save();
                } catch (\Throwable $exception) {
                    if (!$this->isDuplicateNickname($exception)) { throw $exception; }
                    return $this->html(['message' => 'Tento nickname už používa iný účet.']);
                }
                $this->app->getAuthenticator()->login($nickname, $password);
                return $this->redirect($this->url('home.index'));
            }
        }
        return $this->html(compact('message'));
    }

    private function isDuplicateNickname(\Throwable $exception): bool
    {
        for ($cause = $exception; $cause !== null; $cause = $cause->getPrevious()) {
            if ($cause instanceof \PDOException && isset($cause->errorInfo[1]) && (int)$cause->errorInfo[1] === 1062) {
                return true;
            }
        }
        return false;
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('auth.login'));
    }
}
