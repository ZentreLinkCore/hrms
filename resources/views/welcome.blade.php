<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <link rel="icon" href="/SUB.png">

        <!-- <title>{{ config('app.name', 'hrms') }}</title> -->
         <title>SUB HRMS</title>

        <!-- Styles -->
        <link rel="stylesheet" href="{{asset('assets/vendors/core/core.css')}}">
        @vite('resources/css/app.css')
    </head>
    <body class="sidebar-dark">
        <div id="app">
            @vite('resources/views/vue/main.js')
        </div>
       
        <script src="{{asset('assets/vendors/core/core.js')}}"></script>
    </body>
</html>
