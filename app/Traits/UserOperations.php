<?php

namespace App\Traits;

use App\Facades\Model\UserModel;
use App\Facades\Model\RoleModel;
use Illuminate\Support\Facades\Hash;

trait UserOperations
{
    protected function getUserModel()
    {
        return UserModel::getModel();
    }

    protected function getRoles()
    {
        return RoleModel::getOptions();
    }

    protected function updateUserPassword($user, $password)
    {
        return $user->update([
            'password' => bcrypt($password)
        ]);
    }
}