<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Peminjaman Peralatan Laboratorium</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; margin: 20px; color: #000; background: #fff; }
        a { color: #000; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
        input, select {
            font-family: Arial, sans-serif;
            font-size: 14px;
            padding: 4px 8px;
            border: 1px solid #000;
            background: #fff;
            color: #000;
            border-radius: 0;
        }
        button {
            font-family: Arial, sans-serif;
            font-size: 14px;
            background: none;
            border: none;
            padding: 0;
            color: #000;
            text-decoration: underline;
            cursor: pointer;
            margin-right: 10px;
        }
        hr { border: 0; border-top: 1px solid #000; margin: 12px 0; }
    </style>
</head>
<body>
    @include('layouts.navigation')

    @isset($header)
        <div>
            {{ $header }}
        </div>
        <hr>
    @endisset

    <main>
        {{ $slot }}
    </main>
</body>
</html>
