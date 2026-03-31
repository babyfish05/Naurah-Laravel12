<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>Beranda</title>
    <style>
        .footer{
            position: absolute;
            bottom: 0;
            right: 0;
            height: 50px;
            line-height: 50px;
            background-color: #ff8080;
            text-align: center;
            color: #ffff;
            width: 100%;    
        }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="{{url('/beranda')}}">MyBlog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{url('/beranda')}}">Beranda</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="{{url('/profil')}}">profil</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="{{url('tentang-kami')}}">Tentang kami</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="{{url('produk')}}">Produk kami</a>
                </li>
                <li class="nav-item">
                     <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true"></a>
                </li>
            </ul>
         </div>
        </div>
    </nav>
    @yield('content')
    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>