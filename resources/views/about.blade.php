@extends('master')
@section('title', 'Home - Business')
@section('content')
            <!-- Header-->
            <header class="py-5">
                <div class="container px-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-xxl-6">
                            <div class="text-center my-5">
                                <h1 class="fw-bolder mb-3">À propos de NovaCore Consulting</h1>
                                <p class="lead fw-normal text-muted mb-4">Un partenaire stratégique pour les entreprises modernes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- About section one-->
            <section class="py-5 bg-light" id="scroll-target">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-container-center ">
                        <div class="col-lg-10 ">
                            <h2 class="fw-bolder mb-3">Qui sommes-nous?</h2>
                            <p class="lead fw-normal text-muted p-2">NovaCore Consulting est une entreprise fictive créée dans le cadre d’un projet académique visant à démontrer la conception d’un site web professionnel avec le framework Laravel.</p>
                            <p class="lead fw-normal text-muted p-2">Nous accompagnons les entreprises dans leur transformation numérique en leur proposant des solutions stratégiques et technologiques adaptées à leurs besoins d’affaires.</p>
                            <p class="lead fw-normal text-muted p-2">Notre approche repose sur l’écoute, l’analyse et la mise en œuvre de solutions efficaces, durables et orientées vers la performance.</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Mission & Vision-->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h2 class="fw-bolder">Notre mission</h2>
                            <p class="lead fw-normal text-muted mb-0 p-1">Aider les entreprises à améliorer leur efficacité opérationnelle et leur performance globale grâce à des solutions numériques modernes et fiables.</p>
                            <p class="lead fw-normal text-muted mb-0 p-1">Nous mettons l’accent sur la simplicité, la qualité et la valeur ajoutée dans chacun des projets que nous réalisons.</p>
                        </div>
                            <div class="col-md-6 mb-4">
                                <h3 class="fw-bolder">Notre vision</h3>
                                <p class="lead fw-normal text-muted mb-0 p-1">Devenir un partenaire de confiance pour les organisations souhaitant évoluer dans un environnement numérique en constante évolution.</p>
                                <p class="lead fw-normal text-muted mb-0 p-1">Nous croyons en des solutions durables et évolutives qui répondent aux besoins réels des entreprises modernes.</p>
                            </div>
                        </div>
                    </div>
            </section>
        </main>
@endsection