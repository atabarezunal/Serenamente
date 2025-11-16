<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="{{('css/navbar.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">
    <link href="{{('css/font-size.css') }}" rel="stylesheet">
    <title>Serenamente</title>
    
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary navContainer">
        <div class="container-fluid">

            <a class="nav-link active nav-item-custom" aria-current="page" href="{{ route('home.mostrar') }}">
                <span>Home</span>
                <i class="fa-solid fa-home"></i>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">

                    <a class="nav-link active nav-item-custom" aria-current="page" href="#">
                        <span>Home</span>
                        <i class="fa-solid fa-home"></i>
                    </a>

                    <a class="nav-link active nav-item-custom " aria-current="page" href="#">
                        <span>IA</span>
                        <i class="fa-solid fa-brain"></i>
                    </a>

                </div>

                <div class="dropdown ms-auto">
                    <button 
                        class="btn btn-secondary dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Dropdown button
                    </button>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('font-size.mostrar') }}">Tamaño de Fuente</a></li>
                        <li><a class="dropdown-item" href="#">Another action</a></li>
                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </nav>

    <script src="{{('js/font-size.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</body>
</html>