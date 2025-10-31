<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function afficher($name, $age)
    {
        return "Hello $name, votre âge est $age";
    }

    public function start($name, $age, $tel = null)
    {
        return view('message', compact('name', 'age', 'tel'));
    }
}
