<!doctype html>
<html lang="it">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DigiDex - {{ $digimon['mon'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('media/style.css') }}">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('media/logo agumon.png') }}" alt="Logo Digimon" width="50" height="50">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipale">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipale">
                <ul class="navbar-nav ms-auto"> 
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="/chi-siamo">Chi siamo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="/servizi">Servizi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 text-center">
                
                <h1 class="digi-title text-uppercase mb-4">{{ $digimon['mon'] }}</h1>

                <div class="mb-4">
                    <img src="{{ asset('media/' . $digimon['img']) }}" alt="{{ $digimon['mon'] }}" class="img-fluid hero-image" style="max-height: 350px; object-fit: contain;">
                </div>

                <div class="card digi-card p-4 mx-auto" style="max-width: 500px;">
                    <div class="card-body">
                        <h4 class="mb-4">Dati di Rete</h4>
                        
                        <p class="fs-5">
                            <strong>Tipo:</strong> 
                            <span class="badge text-bg-primary fs-6">{{ $digimon['type'] }}</span>
                        </p>
                        
                        <p class="fs-5 mb-0">
                            <strong>Livello:</strong> 
                            <span class="badge text-bg-success fs-6">{{ $digimon['level'] }}</span>
                        </p>
                    </div>
                </div>

                <div class="mt-5">
                    <a href="{{ route('digimon.list') }}" class="btn btn-outline-warning btn-lg fw-bold px-4">
                        Torna al DigiDex
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
