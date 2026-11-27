<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index() {
        $user = [
            "name" => "mayu",
            "age" => "40",
            "hobbies" => ["子供と遊ぶ", "買い物", "Youtube"]
        ];
        return view("profile", $user);
    }
}
