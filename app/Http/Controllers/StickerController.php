<?php

namespace App\Http\Controllers;

use App\Models\Sticker;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StickerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("create_sticker");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator($request->all(), [
            "title" => "required|max:50|string",
            "description" => "required|max:255|string",
            "image" => "required|image|mimes:jpeg,jpg,png,webp|max:5120",
        ]);

        if ($validator->fails()) return back()->withErrors($validator->errors())->withInput();

        $data = $validator->validated();

        $img = $request->file("image");

        $newName = Str::uuid() . "." . $img->getClientOriginalExtension();

        $img->move(public_path("stickers"), $newName);


        Sticker::create([
            "title" => $data["title"],
            "description" => $data["description"],
            "file_path" => "/stickers/$newName"
        ]);

        return redirect("/admin")->with(["success" => "Стикер добавлен!"]);


    }

    /**
     * Display the specified resource.
     */
    public function show(Sticker $sticker)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sticker $sticker)
    {
        return view("edit_sticker", compact("sticker"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sticker $sticker)
    {
        $validator = validator($request->all(), [
            "title" => "required|max:50|string",
            "description" => "required|max:255|string",
            "image" => "nullable|image|mimes:jpeg,jpg,png,webp|max:5120",
        ]);

        if ($validator->fails()) return back()->withErrors($validator->errors());

        $data = $validator->validated();
        unset($data["image"]);

        if ($request->file("image")) {

            if (file_exists(public_path($sticker->file_path))) {
                unlink(public_path($sticker->file_path));
            }


            $img = $request->file("image");

            $newName = Str::uuid() . "." . $img->getClientOriginalExtension();

            $img->move(public_path("stickers"), $newName);

            $data["file_path"] = "/stickers/$newName";
        }

        $sticker->update($data);
        return back()->with(["success" => "Стикер отредактирован"]);
    }


    public function changeStatus(Sticker $sticker)
    {
        if ($sticker->is_published) $sticker->update(["is_published" => false]);
        else $sticker->update(["is_published" => true]);
        return back();
    }


    public function downloadFile(Sticker $sticker)
    {

        $user = auth()->user();

        if (!auth()->user() || $user->status !== "active") return back();


        $file = public_path($sticker->file_path);


        if (!file_exists($file)) {
            return back();
        }


        $fileName = "sticker_" . $sticker->id ."." . pathinfo($sticker->file_path, PATHINFO_EXTENSION);

        $sticker->increment("total_downloads");

        return response()->download($file, $fileName);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sticker $sticker)
    {
        if (file_exists(public_path($sticker->file_path))) {
            unlink(public_path($sticker->file_path));
        }
        $sticker->delete();
        return back()->with(["success" => "Стикер удален"]);
    }
}
