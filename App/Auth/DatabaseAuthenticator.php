<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;

class DatabaseAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app) { parent::__construct($app); }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll('nickname = ?', [mb_strtolower(trim($username), 'UTF-8')], limit: 1);
        $user = $users[0] ?? null;
        if ($user === null || !$this->verifyPassword($password, $user)) {
            return null;
        }
        return new UserIdentity((int)$user->id, $user->nickname, (bool)$user->is_public, $user->role);
    }

    private function verifyPassword(string $password, User $user): bool
    {
        $stored = (string)$user->password_hash;
        if (str_starts_with($stored, 'pbkdf2_sha256$')) {
            [, $iterations, $salt, $expected] = explode('$', $stored, 4);
            $actual = hash_pbkdf2('sha256', $password, base64_decode($salt, true), (int)$iterations, 32, true);
            if (!hash_equals(base64_decode($expected, true), $actual)) { return false; }
            $user->password_hash = password_hash($password, PASSWORD_DEFAULT);
            $user->save();
            return true;
        }
        return password_verify($password, $stored);
    }
}
