<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="format-detection" content="telephone=no">

    <meta name="description"
          content="The Educational IT Portal for Programming Languages is an online resource that provides a free and
          convenient platform for learning various programming languages. The main languages available on the site
          include Java, C++, JavaScript, C#, PHP, and others. The site offers learning materials of different
          difficulty levels to help both beginners and experienced programmers expand their knowledge and skills.
          Each lesson contains theoretical material, code examples, and exercises to help reinforce knowledge and
          apply it in practice. The Educational IT Portal for Programming Languages is the ideal place for those
          who want to improve their programming skills and grow in this field.">
    <meta name="keywords"
          content="it, IT portal, programming, learning, Java, C++, JavaScript, PHP, C#, lessons, exercises, online resource, ">

    <link rel="canonical" href="{{ route('main') }}"/>

    <meta property="og:title" content="@yield('title')  — Educational IT portal for programming languages">
    <meta property="og:local" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('main') }}">
    <meta property="og:image" content="{{ asset('storage/images/icon.png') }}">
    <meta property="og:site_name" content="Educational IT portal for programming languages">
    <meta property="og:description"
          content="The Educational IT Portal for Programming Languages is an online resource that provides a free and
          convenient platform for learning various programming languages.">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title')  — Educational IT portal for programming languages">
    <meta name="twitter:description" content="The Educational IT Portal for Programming Languages is an online resource that provides a free and
          convenient platform for learning various programming languages.">
    <meta name="twitter:image" content="{{ asset('storage/images/icon.png') }}">

    <meta itemprop="name" content="@yield('title') — Educational IT portal for programming languages">
    <meta itemprop="description" content="The Educational IT Portal for Programming Languages is an online resource that provides a free and
          convenient platform for learning various programming languages.">
    <meta itemprop="image" content="{{ asset('storage/images/icon.png') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('meta_tags')

    <title>@yield('title') Educational IT portal for programming languages</title>
    <link rel="icon" href="{{ asset('storage/images/icon.png') }}" type="image/icon">

    <link rel="stylesheet" href="{{ asset('css/reboot.css') }}">
    <link rel="stylesheet" href="{{ asset('css/helpers.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    @yield('styles')

    <script src="{{ asset('js/app.js') }}" defer></script>
    @yield('scripts')
</head>
<body>
<div id="app" class="container">
    <header id="header">
        @include('partials.header')
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer id="footer">
        @include('partials.footer')
    </footer>
</div>
</body>
</html>
