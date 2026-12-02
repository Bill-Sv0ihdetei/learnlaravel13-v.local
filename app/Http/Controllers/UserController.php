<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show()
    {
        $user = User::find(1);
        dump($user);
        dump($user->profile);
        return view('user.show', [
            'user' => $user,
        ]);
    }

    public function all()
    {
        return 'all users';
    }

    public function info()
    {
        return 'user info';
    }

    public function showName($name)
    {
        return $name;
    }

    public function showFullName($surname, $name)
    {
        return $surname . ' ' . $name;
    }
    public function showCity($name)
    {
        $users = [
            'user1' => 'city1',
            'user2' => 'city2',
            'user3' => 'city3',
            'user4' => 'city4',
            'user5' => 'city5',
        ];

        return $users[$name] ?? 'Такого пользователя не существует';
    }

    public function showByIndex($index)
    {
        $users = [
            'user1',
            'user2',
            'user3',
            'user4',
            'user5',
        ];

        return $users[$index] ?? 'Пользователь с таким индексом не найден';
    }

    public function showByCoords($row, $col)
    {
        $users = [
            ['user1', 'user2', 'user3'],
            ['user4', 'user5', 'user6'],
            ['user7', 'user8', 'user9'],
        ];

        return $users[$row][$col] ?? 'Пользователь по таким координатам не найден';
    }

}
