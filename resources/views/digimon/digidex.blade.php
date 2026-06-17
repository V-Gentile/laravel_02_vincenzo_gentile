<!doctype html>
<html lang="it">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Digimon - I Nostri Digimon</title>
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

    <header class="container mt-5 text-center">
        <h1 class="digi-title text-uppercase mb-5">Il DigiDex</h1>
    </header>

<section class="container mb-5">
    <div class="row g-4">

        @foreach($digidex as $digimon)
            
            <div class="col-12 col-md-3">
                <div class="card digi-card h-100 text-center p-3">
                    
                    <img src="{{ asset('media/' . $digimon['img']) }}" class="card-img-top img-fluid" alt="{{ $digimon['mon'] }}" style="max-height: 200px; object-fit: contain;">
                    
                    <div class="card-body flex-column d-flex justify-content-end">
                        <h5 class="card-title digi-title mt-3">{{ $digimon['mon'] }}</h5>
                        
                        <div class="mt-2">
                            <span class="badge text-bg-primary mb-1">
                                Tipo: {{ $digimon['type'] }}
                            </span>
                            <br>
                            <span class="badge text-bg-success">
                                Livello: {{ $digimon['level'] }}
                            </span>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('digimon.dettagli', ['mon' => $digimon['mon']]) }}" class="card-link d-block">
                                Scopri di più
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        @endforeach            
        
    </div>
</section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
