<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CityController extends Controller
{
    public function show($key)
    {
        $cities = [
            'msk' => 'Moscow',
            'spb' => 'Saint Petersburg',
            'ekb' => 'Yekaterinburg',
        ];

        return $cities[$key] ?? 'Город не найден';
    }

}
