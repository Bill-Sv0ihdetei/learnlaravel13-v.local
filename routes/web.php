<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CityController;

Route::get('/', function () {
    return view('welcome');
});

// Примеры из начальных уроков
Route::get('/posts/{id}/{userId}', function ($id, $userId) {
    return 'post ' . $id . ' by ' . $userId;
});

Route::get('/posts/page/{page?}', function ($page = 1) {
    return 'page number ' . $page;
});

// 15. Маршруты — Введение
Route::get('/about', function () {
    return 'about page';
});

Route::get('/contacts', function () {
    return 'posts list';
});

// 16. Параметры маршрутов
Route::get('/user/{id}', function ($id) {
    return 'post ' . $id;
});

Route::get('/user/{name}', function () {
    return '';
});

Route::get('/city/{name}', function ($city) {
    return 'city ' . $city;
});

// 17. Несколько параметров
Route::get('/user/{surname}/{name}', function ($surname, $name) {
    return $surname . ' ' . $name;
});

Route::get('/city/{country}/{name}', function ($country, $name) {
    return $country . ' ' . $name;
});

Route::get('/post/{id}/comment/{num}', function ($id, $num) {
    return $id . ' ' . $num;
});

// 18. Необязательные параметры
Route::get('/city/{city?}', function ($city = 'minsk') {
    return $city;
});

Route::get('/page/{num?}', function ($num = 1) {
    return $num;
});

// 19. Ограничения параметра
Route::get('/user/{id}', function ($id) {
    return $id;
})->where('id', '[0-9]+');

Route::get('/product/{code}', function ($code) {
    return $code;
})->where('code', '[0-9]{4}');

// 20. Ограничения нескольких параметров
Route::get('/user/{id}/{name}', function ($id, $name) {
    return $id . ' ' . $name;
})->where([
    'id' => '[0-9]+',
    'name' => '[a-z]{3,}',
]);

Route::get('/posts/{date}', function ($date) {
    return $date;
})->where('date', '[0-9]{4}-[0-9]{2}-[0-9]{2}');

Route::get('/{year}/{month}/{day}', function ($year, $month, $day) {
    return $year . '-' . $month . '-' . $day;
})->where([
    'year' => '[0-9]{4}',
    'month' => '[0-9]{2}',
    'day' => '[0-9]{2}',
]);

Route::get('/users/{order}', function ($order) {
    return $order;
})->where('order', 'name|surname|age');

Route::get('/product/{code}', function ($code) {
    return $code;
})->where('code', '[0-9]{4}');

// 21. Шаблонные ограничения параметров
Route::get('/user/{id}', function ($id) {
    return $id;
})->whereNumber('id');

Route::get('/city/{name}', function ($name) {
    return $name;
})->whereAlpha('name');

Route::get('/tag/{slug}', function ($slug) {
    return $slug;
})->whereAlphaNumeric('slug');

Route::get('/users/{order}', function ($order) {
    return $order;
})->whereIn('order', ['name', 'surname', 'age']);

// 22. Глобальные ограничения параметров
Route::get('/user/{id}', function ($id) {
    return $id;
});

// 23. Разрешение конфликтов маршрутов
Route::get('/user/all', function () {
    return 'all';
});
Route::get('/user/{id}', function ($id) {
    return 'id';
});

Route::get('/page', function () {
    return 'page';
});
Route::get('/page/about', function () {
    return 'about';
});
Route::get('/page/{num}', function ($num) {
    return 'num';
});

Route::get('/user', function () {
    return 'user';
});
Route::get('/user/all', function () {
    return 'all';
});
Route::get('/user/{id?}', function ($id = null) {
    return 'id';
});

Route::get('/user/all/desc', function () {
    return 'all desc';
});
Route::get('/user/all', function () {
    return 'all';
});
Route::get('/user/{name}/{id?}', function ($name, $id = null) {
    return 'name id';
});

// 24. Группировка маршрутов
Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return 'all';
    });
    Route::get('/user/{id}', function ($id) {
        return $id;
    });
});

Route::prefix('shop')->group(function () {
    Route::prefix('product')->group(function () {
        Route::get('/all', function () {
            return 'all';
        });
        Route::get('/{id}', function ($id) {
            return $id;
        });
    });

    Route::get('/category/{id}', function ($id) {
        return $id;
    });
});

// 25. Именованные маршруты
Route::get('/user/profile', function () {
    return 'profile';
})->name('profile');

Route::get('/user/{id}', function ($id) {
    return $id;
})->name('user');

Route::get('/about', function () {
    return 'about';
})->name('about');

// 27. Маршруты для контроллеров (и 28. Генерация контроллеров)
Route::get('/user', [UserController::class, 'show']);
Route::get('/user/all', [UserController::class, 'all']);

Route::get('/about', [PageController::class, 'about']);
Route::get('/contacts', [PageController::class, 'contacts']);

// 29. Параметры маршрутов (в контроллерах)
Route::get('/user/{name}', [UserController::class, 'showName']);
Route::get('/user/{surname}/{name}', [UserController::class, 'showFullName']);

// 30. Применение параметров маршрутов
Route::get('/city/{name}', [CityController::class, 'show']);

Route::get('/post/{id}', [PostController::class, 'show'])
    ->whereNumber('id');

Route::get('/user/{name}', [UserController::class, 'showCity']);
Route::get('/user/index/{index}', [UserController::class, 'showByIndex']);
Route::get('/city/{key}', [CityController::class, 'show']);
Route::get('/user/grid/{row}/{col}', [UserController::class, 'showByCoords']);

// 28. Генерация контроллеров (или 30. Применение параметров маршрутов)
Route::get('/page1', [PageController::class, 'show1']);
Route::get('/page2', [PageController::class, 'show2']);
Route::get('/page3', [PageController::class, 'show3']);

// 30. Применение параметров маршрутов (закрепление контроллеров и именованных маршрутов из 25-го урока)
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/posts', [PostController::class, 'index'])->name('post.index');
Route::get('/test', [PostController::class, 'index'])->name('post.index');
Route::get('/dir/test', [PostController::class, 'index'])->name('post.index');
//177
Route::get('/user', [UserController::class, 'show']);
