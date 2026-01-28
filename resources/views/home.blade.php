@extends('master')
@section('title', 'Home - Business')
@section('content')
<!-- Header-->
            <header class="bg-dark py-5">
                <div class="container px-5">
                    <div class="row gx-5 align-items-center justify-content-center">
                        <div class="col-lg-8 col-xl-7 col-xxl-6">
                            <div class="my-5 text-center text-xl-start">
                                <h1 class="display-5 fw-bolder text-white mb-2">Des solutions modernes pour des entreprises performantes.</h1>
                                <p class="lead fw-normal text-white-50 mb-4">Nous aidons les organisations à optimiser leurs processus, améliorer leur performance et réussir leur transformation numérique.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Features section-->
            <section class="py-5" id="features">
                <div class="container px-5 my-5">
                    <div class="row gx-5">
                        <div class="col-lg-4 mb-5 mb-lg-0">
                            <h2 class="fw-bolder mb-0">Accélérez la performance de votre entreprise</h2>
                             <p class="text-muted mt-3">Une approche stratégique et technologique adaptée aux besoins des entreprises modernes.</p>
                        </div>
                        <div class="col-lg-8">
                            <div class="row gx-5 row-cols-1 row-cols-md-2">
                                <div class="col mb-5 h-100">
                                    <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-collection"></i></div>
                                    <h2 class="h5">Conseil stratégique</h2>
                                    <p class="mb-0">Analyse de vos objectifs d’affaires et élaboration de stratégies efficaces pour soutenir votre croissance.</p>
                                </div>
                                <div class="col mb-5 h-100">
                                    <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-building"></i></div>
                                    <h2 class="h5">Solutions d’entreprise</h2>
                                    <p class="mb-0">Développement de solutions numériques sur mesure pour améliorer l’efficacité et la productivité.</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Testimonial section-->
            <div class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-10 col-xl-7">
                            <div class="text-center">
                                <div class="fs-4 mb-4 fst-italic">« Grâce à NovaCore Consulting, notre entreprise a pu améliorer ses processus internes et adopter des solutions numériques adaptées à nos besoins. »</div>
                                <div class="d-flex align-items-center justify-content-center">
                                    <img class="rounded-circle me-3" src="https://dummyimage.com/40x40/ced4da/6c757d" alt="..." />
                                    <div class="fw-bold">
                                        Marc Tremblay
                                        <span class="fw-bold text-primary mx-1">/</span>
                                        Directeur général
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Blog / Insights section-->
<section class="py-5">
    <div class="container px-5 my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bolder">Nos expertises</h2>
            <p class="lead fw-normal text-muted">
                Découvrez comment nous accompagnons les entreprises dans leur évolution numérique.
            </p>
            <div><a class="btn btn-primary btn-lg" href="/about">En savoir plus</a></div>
        </div>             
            </section>
        </main>

@endsection