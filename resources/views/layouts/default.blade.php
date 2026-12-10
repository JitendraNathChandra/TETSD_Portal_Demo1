<!doctype html>
<html lang="en">

<head>
    @include('include.header')
</head>

<body>
    @include('include.header-nav')
    <main class="main">
        @yield('content')
    </main>
    @include('include.footer')
</body>

</html>
