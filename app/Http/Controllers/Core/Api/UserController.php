<?php

namespace App\Http\Controllers\Core\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\LoginRequest;
use App\Http\Requests\Core\UserRequest;
use App\Services\Master\UpdateService;
use App\Traits\UserOperations;
use App\Facades\Model\UserModel;
use Illuminate\Support\Facades\Hash;
use Plugins\Notes;

class UserController extends Controller
{
    use UserOperations;

    public function login(LoginRequest $request)
    {
        $user = UserModel::where('username', $request->username)->first();

        if (!Hash::check($request->password, $user->password)) {
            return Notes::error([
                'password' => 'Password Tidak Di temukan',
            ], 'Login Gagal');
        }

        $token = $user->createToken($user->name);
        $string_token = $token->plainTextToken;
        $user->api_token = $string_token;
        $user->save();

        return Notes::token($user->toArray());
    }

    public function getProfile()
    {
        return auth()->user();
    }

    public function updateProfile(UserRequest $request, UpdateService $service)
    {
        $data = $service->update($this->getUserModel(), $request, auth()->id());
        return response()->json($data);
    }
}