<!DOCTYPE html>
<html data-bs-theme="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" class="chrome windows fontawesome-i2svg-active fontawesome-i2svg-complete">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="theme-color" content="#ffffff">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" href="/SUB.png">

        <!-- <title>{{ config('app.name', 'hrms') }}</title> -->
         <title>SUB | HRMS</title>

        <!-- Styles -->
        @vite('resources/css/app.css')
    </head>
    <body class="scrollbar">
        <div id="app"></div>
        @vite('resources/views/web/main.js')
    </body>
</html>
