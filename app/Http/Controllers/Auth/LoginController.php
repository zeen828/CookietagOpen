<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
//
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    //
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }
    
    public function handleProviderCallback($provider)
    {
        $user = Socialite::driver($provider)->user();
        dd($user);
    
        // 使用 $user->token 取得 token
        // 使用 $user->getId() 取得 user ID
        // 使用 $user->getName() 取得 user name
        // 使用 $user->getEmail() 取得 user email
        // 根據您的需要儲存或使用這些資料
    }
}
