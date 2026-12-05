<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?string $tableName = 'users';
    protected static ?string $primaryKey = 'id';
    protected static ?array $fillable = ['nickname', 'password_hash', 'is_public', 'role'];

    public $id = null;
    public $nickname = '';
    public $password_hash = '';
    public $is_public = 0;
    public $role = 'user';
}
