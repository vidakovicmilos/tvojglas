<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // role and isVerified are intentionally not allowed,
    // so the database defaults (student, FALSE) are always used.
    protected $allowedFields = ['username', 'fullName', 'passwordHash'];

    // createdAt and updatedAt are filled in by the database itself.
    protected $useTimestamps = false;
}
