<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function loginPage()
    {
        return view("login");
    }


    public function login(Request $request)
    {
        $validator = validator($request->all(), [
            "email" => "required|email",
            "password" => "required|string",
        ]);



        if ($validator->fails()) return back()->withErrors($validator->errors());


        if (!auth()->guard("web")->attempt($validator->validated())) {
            return back()->withErrors(["error" => "Неверный логин или пароль"]);
        }
        return redirect("/profile");


    }


    public function registerPage()
    {
        return view("register");
    }

    public function register(Request $request)
    {
        $validator = validator($request->all(), [
            "nickname" => "required|string|min:3|max:24",
            "email" => "required|email|unique:users",
            "password" => "required|string|confirmed",
            "policy" => "accepted"
        ]);

        if ($validator->fails()) return back()->withErrors($validator->errors())->withInput();

        $data = $validator->validated();

        $randInt = random_int(1,5);

        $user = User::create([
            "nickname" => $data["nickname"],
            "email" => $data["email"],
            "password" => $data["password"],
            "avatar" => "/avatars/$randInt.png",
        ]);

        auth()->guard("web")->login($user);
        return redirect("/profile");

    }

    public function logout()
    {
        auth()->guard()->logout();
        return redirect("/");
    }
}
