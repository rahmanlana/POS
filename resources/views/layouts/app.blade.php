<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - Polinema</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">POS POLINEMA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Produk</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/category/food-beverage">Food & Beverage</a></li>
                        <li><a class="dropdown-item" href="/category/beauty-health">Beauty & Health</a></li>
                        <li><a class="dropdown-item" href="/category/home-care">Home Care</a></li>
                        <li><a class="dropdown-item" href="/category/baby-kid">Baby & Kid</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="/user/244107/name/lana">Profil</a></li>
                <li class="nav-item"><a class="btn btn-outline-warning ms-lg-2" href="/sales">Kasir</a></li>
            </ul>
        </div>
    </div>
</nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>