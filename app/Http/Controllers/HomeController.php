<?php

namespace App\Http\Controllers;

use App\Models\Sticker;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stickers = Sticker::all();

        return view("home", compact("stickers"));
    }
}
