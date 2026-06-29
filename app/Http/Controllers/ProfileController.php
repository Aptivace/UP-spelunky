<?php

namespace App\Http\Controllers;

use App\Models\Sticker;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        $stickers = Sticker::all();
        return view("profile", compact("stickers"));
    }


    public function update(Request $request)
    {

        $user = auth()->user();
        $validator = validator($request->all(), [
            "nickname" => "required|string|max:24",
            "image" => "nullable|image|mimes:jpeg,png,jpg|max:5120",
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator->errors())->withInput();
        }

        $data = $validator->validated();

        unset($data["image"]);


        if ($request->hasFile("image")) {

            $img = $request->file("image");
            $newName = Str::uuid() . "." . $img->getClientOriginalExtension();

            $img->move(public_path("/avatars"), $newName);
            $data["avatar"] = "/avatars/$newName";
        }

        $user->update($data);
        return back();


    }
}
