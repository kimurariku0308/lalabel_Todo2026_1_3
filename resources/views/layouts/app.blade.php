<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
