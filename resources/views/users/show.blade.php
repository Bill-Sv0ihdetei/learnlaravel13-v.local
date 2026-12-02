<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<div>
    <h2>Логин: {{ $user->login }}</h2>
    <p>Имя: {{ $user->profile->name }}</p>
    <p>Фамилия: {{ $user->profile->surname }}</p>
    <p>Email: {{ $user->profile->email }}</p>
</div>

</body>
</html>
