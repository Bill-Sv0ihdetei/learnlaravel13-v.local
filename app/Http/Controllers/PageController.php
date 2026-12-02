<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show1()
    {
        return 'page 1';
    }

    public function show2()
    {
        return 'page 2';
    }

    public function show3()
    {
        return 'page 3';
    }
}
