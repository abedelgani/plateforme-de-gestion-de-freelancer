<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>À Propos - Plateforme Freelance</title>
    <link rel="stylesheet" href="{{ asset('mainassets/css/glightbox.min.css') }}" />
    <!-- Aos -->
    <link rel="stylesheet" href="{{ asset('mainassets/css/aos.css') }}" />
    <!-- Nice Select -->
    <link rel="stylesheet" href="{{ asset('mainassets/css/nice-select.css') }}" />
    <!-- Quill CSS -->
    <link href="{{ asset('mainassets/css/quill.core.css') }}" rel="stylesheet" />
    <link href="{{ asset('mainassets/css/quill.snow.css') }}" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="{{ asset('mainassets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <!-- Font-awesome CSS -->
    <link href="{{ asset('mainassets/css/font-awesome-all.min.css') }}" rel="stylesheet" />
    <!-- Swiper CSS -->
    <link href="{{ asset('mainassets/css/swiper-bundle.min.css') }}" rel="stylesheet" />
    <!-- Main CSS -->
    <link href="{{ asset('mainassets/css/style.css') }}" rel="stylesheet" />
    <!-- Responsive CSS -->
    <link href="{{ asset('mainassets/css/resposive.css') }}" rel="stylesheet" />
</head>
<body>
@include('inc.guest.header')

<!-- Début du contenu principal -->
<main>
    <!-- Fil d'Ariane -->
    <section class="w-breadcrumb-area" style="background: url('{{ asset('mainassets/img/common/breadcrumb-bg.png') }}') no-repeat center center/cover;">
        <div class="container">
            <div class="row">
                <div class="col-auto">
                    <div class="position-relative z-2" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="linear">
                        <h2 class="section-title-light mb-2">À Propos</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb w-breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">À Propos</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin du Fil d'Ariane -->

    <!-- Fonctionnalités Principales -->
    <section class="latest-features bg-offWhite py-110">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-auto">
                    <div class="text-center mb-40">
                        <p class="section-subtitle fw-semibold">Fonctionnalités</p>
                        <h2 class="section-title fw-bold">Nos Fonctionnalités Principales</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center g-4">
                <div class="col-xl col-lg-4 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('mainassets/img/features/1.svg') }}" class="mx-auto d-block" alt="Travaux horaires" />
                        <h3 class="fw-bold feature-card-title text-center">Travaux à Tarif Horaire</h3>
                    </div>
                </div>
                <div class="col-xl col-lg-4 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('mainassets/img/features/2.svg') }}" class="mx-auto d-block" alt="Catalogue de projets" />
                        <h3 class="fw-bold feature-card-title text-center">Catalogue de Projets</h3>
                    </div>
                </div>
                <div class="col-xl col-lg-4 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('mainassets/img/features/3.svg') }}" class="mx-auto d-block" alt="Abonnement payant" />
                        <h3 class="fw-bold feature-card-title text-center">Abonnement Premium</h3>
                    </div>
                </div>
                <div class="col-xl col-lg-4 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('mainassets/img/features/4.svg') }}" class="mx-auto d-block" alt="Commande personnalisée" />
                        <h3 class="fw-bold feature-card-title text-center">Commandes Personnalisées</h3>
                    </div>
                </div>
                <div class="col-xl col-lg-4 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('mainassets/img/features/5.svg') }}" class="mx-auto d-block" alt="Chat en direct" />
                        <h3 class="fw-bold feature-card-title text-center">Chat en Direct</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin des Fonctionnalités -->

    <!-- À Propos de l'Entreprise -->
    <section class="about-company position-relative pt-110 pb-150 bg-offWhite">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="text-left">
                        <p class="section-subtitle fw-semibold mb-2">À Propos de Nous</p>
                        <h2 class="section-title fw-bold mb-3">Rejoignez la Meilleure Plateforme Freelance Mondiale</h2>
                        <p class="about-desc">
                            Notre plateforme connecte les talents indépendants avec les entreprises qui ont besoin de leurs compétences.
                            Que vous soyez freelance à la recherche de nouvelles opportunités ou une entreprise cherchant des professionnels qualifiés,
                            nous offrons un écosystème sécurisé et performant pour faciliter vos collaborations.
                        </p>
                        <ul class="about-list py-4 d-flex flex-wrap">
                            <li class="d-flex gap-2 align-items-center fst-italic about-list-item py-2">
                                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="9.5" cy="9.50037" r="9.5" fill="#22BE0D" />
                                    <path d="M7.7291 10.0754C7.99366 9.77772 8.24647 9.48543 8.51103 9.19856C9.71039 7.89408 11.0185 6.69245 12.5177 5.68027C12.6735 5.57472 12.8352 5.47458 12.9998 5.37715C13.0527 5.34738 13.1203 5.32302 13.1821 5.32302C13.5201 5.31761 13.8582 5.32032 14.1933 5.32032C14.2991 5.32032 14.3844 5.35279 14.4226 5.44752C14.4608 5.53953 14.4314 5.61802 14.352 5.68568C12.9792 6.8386 11.8475 8.18096 10.7716 9.56662C9.78094 10.8413 8.86378 12.162 8.00248 13.5179C7.97308 13.5667 7.93487 13.6181 7.88489 13.6478C7.77907 13.7155 7.65855 13.6776 7.57918 13.5612C7.44689 13.3664 7.32343 13.1661 7.18233 12.9767C6.3563 11.8806 5.5244 10.7845 4.69543 9.69112C4.66309 9.65052 4.62782 9.60993 4.59842 9.56662C4.53963 9.48002 4.54257 9.3853 4.619 9.31493C4.83947 9.10925 5.06582 8.90356 5.29217 8.70058C5.38035 8.6221 5.47442 8.62751 5.59201 8.70058C5.95652 8.93333 6.32103 9.16879 6.6826 9.40154C7.02947 9.62616 7.37634 9.84809 7.7291 10.0754Z" fill="white"/>
                                </svg>
                                Développez votre activité professionnelle
                            </li>
                            <li class="d-flex gap-2 align-items-center fst-italic about-list-item py-2">
                                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="9.5" cy="9.50037" r="9.5" fill="#22BE0D" />
                                    <path d="M7.7291 10.0754C7.99366 9.77772 8.24647 9.48543 8.51103 9.19856C9.71039 7.89408 11.0185 6.69245 12.5177 5.68027C12.6735 5.57472 12.8352 5.47458 12.9998 5.37715C13.0527 5.34738 13.1203 5.32302 13.1821 5.32302C13.5201 5.31761 13.8582 5.32032 14.1933 5.32032C14.2991 5.32032 14.3844 5.35279 14.4226 5.44752C14.4608 5.53953 14.4314 5.61802 14.352 5.68568C12.9792 6.8386 11.8475 8.18096 10.7716 9.56662C9.78094 10.8413 8.86378 12.162 8.00248 13.5179C7.97308 13.5667 7.93487 13.6181 7.88489 13.6478C7.77907 13.7155 7.65855 13.6776 7.57918 13.5612C7.44689 13.3664 7.32343 13.1661 7.18233 12.9767C6.3563 11.8806 5.5244 10.7845 4.69543 9.69112C4.66309 9.65052 4.62782 9.60993 4.59842 9.56662C4.53963 9.48002 4.54257 9.3853 4.619 9.31493C4.83947 9.10925 5.06582 8.90356 5.29217 8.70058C5.38035 8.6221 5.47442 8.62751 5.59201 8.70058C5.95652 8.93333 6.32103 9.16879 6.6826 9.40154C7.02947 9.62616 7.37634 9.84809 7.7291 10.0754Z" fill="white"/>
                                </svg>
                                Satisfaction client garantie
                            </li>
                            <li class="d-flex gap-2 align-items-center fst-italic about-list-item py-2">
                                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="9.5" cy="9.50037" r="9.5" fill="#22BE0D" />
                                    <path d="M7.7291 10.0754C7.99366 9.77772 8.24647 9.48543 8.51103 9.19856C9.71039 7.89408 11.0185 6.69245 12.5177 5.68027C12.6735 5.57472 12.8352 5.47458 12.9998 5.37715C13.0527 5.34738 13.1203 5.32302 13.1821 5.32302C13.5201 5.31761 13.8582 5.32032 14.1933 5.32032C14.2991 5.32032 14.3844 5.35279 14.4226 5.44752C14.4608 5.53953 14.4314 5.61802 14.352 5.68568C12.9792 6.8386 11.8475 8.18096 10.7716 9.56662C9.78094 10.8413 8.86378 12.162 8.00248 13.5179C7.97308 13.5667 7.93487 13.6181 7.88489 13.6478C7.77907 13.7155 7.65855 13.6776 7.57918 13.5612C7.44689 13.3664 7.32343 13.1661 7.18233 12.9767C6.3563 11.8806 5.5244 10.7845 4.69543 9.69112C4.66309 9.65052 4.62782 9.60993 4.59842 9.56662C4.53963 9.48002 4.54257 9.3853 4.619 9.31493C4.83947 9.10925 5.06582 8.90356 5.29217 8.70058C5.38035 8.6221 5.47442 8.62751 5.59201 8.70058C5.95652 8.93333 6.32103 9.16879 6.6826 9.40154C7.02947 9.62616 7.37634 9.84809 7.7291 10.0754Z" fill="white"/>
                                </svg>
                                Croissance de votre entreprise
                            </li>
                        </ul>
                        <div class="d-flex flex-column flex-md-row gap-4 align-items-md-center mt-40">
                            <div>
                                <a href="#" class="w-btn-secondary-xl">
                                    En savoir plus
                                    <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9 9L13 5M13 5L9 1M13 5L1 5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </div>
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ asset('mainassets/img/avatar/u-sm-1.png') }}" class="rounded-circle ceo-avatar" alt="CEO" />
                                <img src="{{ asset('mainassets/img/about/sign.png') }}" alt="Signature" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="position-relative about-img-group">
                        <li class="position-lg-absolute d-flex flex-column flex-md-row gap-3">
                            <img src="{{ asset('mainassets/img/about/img-1.png') }}" alt="Équipe freelance" />
                            <img src="{{ asset('mainassets/img/about/img-2.png') }}" class="d-md-block d-lg-none d-xl-block z-2" alt="Collaboration" />
                        </li>
                        <li class="position-absolute d-none d-lg-block">
                            <img src="{{ asset('mainassets/img/about/img-3.png') }}" alt="Projet freelance" />
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin À Propos de l'Entreprise -->

    <!-- Section Avantages -->
    <section class="py-110">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-5">
                    <div class="feature-tab-left" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="linear">
                        <div class="mb-5">
                            <h2 class="section-title fw-bold">Un monde de talents freelance à portée de main</h2>
                        </div>
                        <nav>
                            <div class="d-flex flex-column">
                                <div class="feature-tab">
                                    <div class="d-flex align-items-center gap-3">
                                        <div>
                                            <img src="{{ asset('mainassets/img/about/tab-icon-1.png') }}" alt="Qualité garantie" />
                                        </div>
                                        <div>
                                            <h3 class="text-24 fw-bold text-dark-300 mb-2">Preuve de Qualité</h3>
                                            <p class="text-dark-200 fs-6">
                                                Tous nos freelances sont vérifiés et leurs compétences validées pour assurer l'excellence de chaque projet.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="feature-tab">
                                    <div class="d-flex align-items-center gap-3">
                                        <div>
                                            <img src="{{ asset('mainassets/img/about/tab-icon-2.png') }}" alt="Paiement sécurisé" />
                                        </div>
                                        <div>
                                            <h3 class="text-24 fw-bold text-dark-300 mb-2">Paiement Sécurisé</h3>
                                            <p class="text-dark-200 fs-6">
                                                Votre argent est protégé jusqu'à la satisfaction complète de votre projet.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="feature-tab">
                                    <div class="d-flex align-items-center gap-3">
                                        <div>
                                            <img src="{{ asset('mainassets/img/about/tab-icon-3.png') }}" alt="Support 24/7" />
                                        </div>
                                        <div>
                                            <h3 class="text-24 fw-bold text-dark-300 mb-2">Support 24h/24</h3>
                                            <p class="text-dark-200 fs-6">
                                                Notre équipe est disponible à tout moment pour vous accompagner dans vos projets.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="feature-tab-right" data-aos="fade-up" data-aos-duration="800" data-aos-easing="linear">
                        <div class="position-relative feature-tab-images">
                            <img src="{{ asset('mainassets/img/about/f-girl.png') }}" class="img-fluid" alt="Freelance travaillant" />
                            <img src="{{ asset('mainassets/img/about/v-card-1.png') }}" class="position-absolute feature-tab-img-one d-none d-xl-block" alt="Témoignage client" />
                            <img src="{{ asset('mainassets/img/about/v-card-2.png') }}" class="position-absolute feature-tab-img-two d-none d-xl-block" alt="Projet réussi" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin Section Avantages -->

    <!-- CTA -->
    <section class="cta-area pb-110">
        <div class="container">
            <div class="bg-darkGreen cta-area-bg">
                <div class="row align-items-center">
                    <div class="col-12 col-xl-7">
                        <div class="cta-content" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="linear">
                            <p class="cta-subtitle fw-bold mb-2">Explorez de Nouvelles Opportunités</p>
                            <h2 class="section-title-light fw-bold mb-4">
                                Ne cherchez plus seulement. Soyez trouvé ! Présentez votre CV aux meilleurs employeurs
                            </h2>
                            <p class="section-desc-light mb-40">
                                Rejoignez des milliers de freelances qui ont trouvé des projets passionnants et développé leur carrière grâce à notre plateforme.
                            </p>
                            <a href="#" class="cta-btn-link">
                                Publier une Offre
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="10" viewBox="0 0 14 10" fill="none">
                                    <path d="M9 9L13 5M13 5L9 1M13 5L1 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                        <div class="cta-counter mt-5">
                            <div class="cta-counter-item">
                                <h3 class="cta-counter-title fw-bold">
                                    <span class="counter">950</span><span>K+</span>
                                </h3>
                                <p class="cta-counter-desc fw-bold">Freelances Actifs</p>
                            </div>
                            <div class="cta-counter-item">
                                <h3 class="cta-counter-title fw-bold">
                                    <span class="counter">32</span><span>K+</span>
                                </h3>
                                <p class="cta-counter-desc fw-bold">Entreprises Satisfaites</p>
                            </div>
                            <div class="cta-counter-item">
                                <h3 class="cta-counter-title fw-bold">
                                    <span class="counter">120</span><span>K+</span>
                                </h3>
                                <p class="cta-counter-desc fw-bold">Projets Réalisés</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-5 mt-5 mt-xl-0">
                        <div class="cta-img">
                            <img src="{{ asset('mainassets/img/cta/cta-img.png') }}" class="img-fluid w-100" alt="Équipe freelance" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin CTA -->

    <!-- Témoignages -->
    <section class="bg-offWhite py-110">
        <div class="container">
            <div class="row mb-40 justify-content-center">
                <div class="col-auto">
                    <div class="text-center">
                        <h2 class="fw-bold section-title">Témoignages</h2>
                        <p class="section-desc">Note moyenne de 4.8/5 étoiles sur plus de 10 000+ avis.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carrousel de témoignages -->
        <div class="swiper testimonialsSlider">
            <div class="swiper-wrapper">
                <!-- Témoignage 1 -->
                <div class="swiper-slide">
                    <div class="testimonial-card bg-white">
                        <div class="testimonial-content">
                            <div class="d-flex gap-2 align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35" fill="none">
                                    <path d="M17.5 0C27.165 0 35 7.83502 35 17.5C35 27.165 27.165 35 17.5 35C7.83502 35 0 27.165 0 17.5C0 7.83502 7.83502 0 17.5 0Z" fill="#F7F5F0"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M19.1352 21.6719C18.4288 20.3063 18.0757 18.823 18.0757 17.222C18.0757 15.5975 18.5054 14.2555 19.3647 13.196C20.2241 12.1365 21.5602 11.6068 23.3731 11.6068V13.8317C22.7374 13.8317 22.2724 13.973 21.9781 14.2555C21.6838 14.538 21.5367 15.0795 21.5367 15.88V16.2332H24.1147V21.6719H19.1352ZM11.8246 21.6719C11.1183 20.3063 10.7651 18.823 10.7651 17.222C10.7651 15.5975 11.1948 14.2555 12.0542 13.196C12.9135 12.1365 14.2497 11.6068 16.0626 11.6068V13.8317C15.4269 13.8317 14.9619 13.973 14.6676 14.2555C14.3733 14.538 14.2261 15.0795 14.2261 15.88V16.2332H16.8042V21.6719H11.8246Z" fill="currentColor"/>
                                </svg>
                                <span class="testimonial-title">Excellente Plateforme !</span>
                            </div>
                            <p class="testimonial-feedback">
                                "J'ai trouvé des clients réguliers grâce à cette plateforme. L'interface est intuitive et le système de paiement sécurisé."
                            </p>
                        </div>
                        <div class="testimonial-meta d-flex align-items-center justify-content-between">
                            <div class="d-flex gap-3 align-items-center">
                                <div>
                                    <img src="{{ asset('mainassets/img/testimonial/au-1.png') }}" class="testimonial-author-img" alt="Sophie Martin" />
                                </div>
                                <div>
                                    <h4 class="testimonial-author-name fw-semibold">Sophie Martin</h4>
                                    <p class="testimonial-author-title">Développeuse Web</p>
                                </div>
                            </div>
                            <div>
                                <!-- Étoiles -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="95" height="16" viewBox="0 0 95 16" fill="none">
                                    <path d="M55.863 5.78722C55.8112 5.62592 55.6753 5.5107 55.5102 5.48436L50.5915 4.77331L48.3781 0.246895C48.3037 0.0954657 48.1516 0 47.9866 0C47.8215 0 47.6695 0.0954657 47.595 0.250187L45.4107 4.78977L40.492 5.53375C40.327 5.56008 40.1911 5.6753 40.1393 5.8366C40.0875 5.99791 40.1329 6.17567 40.2526 6.29089L43.8219 9.80997L42.9967 14.794C42.9676 14.9619 43.0355 15.1297 43.1714 15.2285C43.2459 15.2845 43.3365 15.3141 43.4271 15.3141C43.4983 15.3141 43.5662 15.2976 43.631 15.2614L48.0222 12.8945L52.4264 15.2351C52.4911 15.268 52.559 15.2845 52.627 15.2845C52.8664 15.2845 53.0638 15.0836 53.0638 14.84C53.0638 14.8038 53.0606 14.7709 53.0509 14.738L52.1998 9.78364L55.7465 6.2448C55.8727 6.12629 55.9147 5.94853 55.863 5.78722Z" fill="#FF9E15"/>
                                    <!-- Plus de chemins d'étoiles -->
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Ajouter d'autres témoignages similaires -->
            </div>
        </div>
    </section>
    <!-- Fin Témoignages -->

    <!-- FAQ -->
    <section class="pb-80 bg-offWhite">
        <div class="container">
            <div class="row justify-content-center mb-40">
                <div class="col-auto">
                    <div class="text-center">
                        <h2 class="section-title fw-bold mb-3">Questions Fréquentes</h2>
                        <p class="section-desc">Explorez notre section FAQ informative</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="faq-accordions">
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                        Comment créer un profil freelance sur la plateforme ?
                                    </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <p>
                                            Créez votre compte, complétez votre profil avec vos compétences, expériences et portfolio.
                                            Une fois validé, vous pouvez commencer à postuler aux projets.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                        Comment fonctionne le système de paiement ?
                                    </button>
                                </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <p>
                                            Les paiements sont sécurisés via notre plateforme. Le client dépose le montant qui est bloqué jusqu'à la livraison satisfaisante du projet.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                        Y a-t-il des frais pour utiliser la plateforme ?
                                    </button>
                                </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <p>
                                            L'inscription est gratuite. Nous prélevons une commission modique uniquement sur les projets réalisés avec succès.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin FAQ -->
</main>
<!-- Fin du contenu principal -->

@include('inc.guest.footer')

<!-- Scripts -->
<script src="{{ asset('mainassets/js/jquery.min.js') }}"></script>
<script src="{{ asset('mainassets/js/jquery-migrate.min.js') }}"></script>
<script src="{{ asset('mainassets/js/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('mainassets/js/waypoints.min.js') }}"></script>
<script src="{{ asset('mainassets/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('mainassets/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('mainassets/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('mainassets/js/aos.js') }}"></script>
<script src="{{ asset('mainassets/js/quill.js') }}"></script>
<script src="{{ asset('mainassets/js/glightbox.min.js') }}"></script>
<script src="{{ asset('mainassets/js/popper.min.js') }}"></script>
<script src="{{ asset('mainassets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('mainassets/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('mainassets/js/main.js') }}"></script>
</body>
</html>
