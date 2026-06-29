<?php

namespace App\Http\Controllers;

use App\Models\Sticker;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {

        $stickers = Sticker::all();

        $users = User::query()->where("role", "user");
        if ($request->has("search")) {
            $users->where("email", "LIKE", "%" . $request->search . "%");
        }


        $users = $users->paginate(6)->withQueryString();


        return view("admin", compact("users", "stickers"));
    }


    public function changeUserStatus(User $user)
    {

        $message = "";
        if ($user->status === "active") {
            $user->update(["status" => "banned"]);
            $message = "Пользователь заблокирован";
        } else {
            $user->update(["status" => "active"]);
            $message = "Пользователь разблокирован";

        }

        return back()->with(["success" => $message]);
    }
}
