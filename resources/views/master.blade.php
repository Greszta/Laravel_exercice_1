<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>@yield('title')</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{asset('css/styles.css')}}" rel="stylesheet" />
    </head>
    <body class="d-flex flex-column h-100">
        <main class="flex-shrink-0">
            <!-- Navigation-->
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container px-5">
                    <a class="navbar-brand" href="/home">NovaCore</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link" href="/home">Accueil</a></li>
                            <li class="nav-item"><a class="nav-link" href="/about">À propos</a></li>
                            <li class="nav-item"><a class="nav-link" href="/contact">Contactez-nous</a></li>
                            <li class="nav-item"><a class="nav-link" href="/faq">FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- content-->
             @yield('content')

             <!-- Footer-->
        <footer class="bg-dark py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0 text-white">© 2026 NovaCore Consulting. Tous droits réservés.</div></div>
                    <div class="small text-white-50">Projet académique – Cadriciel Web (Laravel)</div>
                    <div class="col-auto">
                        <a class="link-light small" href="/about">À propos</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="/faq">FAQ</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="/contact">Contact</a>
                    </div>
                </div>
            </div>
        </footer>
         <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{asset('js/scripts.js')}}"></script>
        @yield('scripts')
    </body>
</html>
