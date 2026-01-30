
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact - Plateforme Freelance</title>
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
@include('inc.flash-message');
<!-- Début du contenu principal -->
<main>
    <!-- Fil d'Ariane -->
    <section class="w-breadcrumb-area" style="background: url('{{ asset('mainassets/img/common/breadcrumb-bg.png') }}') no-repeat center center/cover;">
        <div class="container">
            <div class="row">
                <div class="col-auto">
                    <div class="position-relative z-2" data-aos="fade-up" data-aos-duration="1000" data-aos-easing="linear">
                        <h2 class="section-title-light mb-2">Contactez-nous</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb w-breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin du Fil d'Ariane -->

    <!-- Widgets de Contact -->
    <section class="py-110 bg-offWhite">
        <div class="container">
            <div class="bg-white contact-widgets rounded-4 p-5">
                <div class="row g-5 justify-content-between d-flex">
                    <div class="col-xxl col-lg-6">
                        <div class="contact-widget-item d-flex text-center text-md-start flex-column align-content-md-start align-content-center flex-md-row gap-3">
                            <div>
                                <img src="{{ asset('mainassets/img/contact/ic-1.svg') }}" alt="Téléphone" />
                            </div>
                            <div class="flex-shrink-0">
                                <h4 class="contact-widget-title">Téléphone</h4>
                                <p class="contact-widget-info">+(33) 1 23 45 67 89</p>
                                <p class="contact-widget-info">+(33) 1 98 76 54 32</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl col-lg-6">
                        <div class="contact-widget-item d-flex text-center text-md-start flex-column align-content-md-start align-content-center flex-md-row gap-3">
                            <div>
                                <img src="{{ asset('mainassets/img/contact/ic-2.svg') }}" alt="Email" />
                            </div>
                            <div class="flex-shrink-0">
                                <h4 class="contact-widget-title">Email</h4>
                                <p class="contact-widget-info">contact@plateforme-freelance.fr</p>
                                <p class="contact-widget-info">support@plateforme-freelance.fr</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl col-lg-6">
                        <div class="contact-widget-item d-flex text-center text-md-start flex-column align-content-md-start align-content-center flex-md-row gap-3">
                            <div>
                                <img src="{{ asset('mainassets/img/contact/ic-3.svg') }}" alt="Localisation" />
                            </div>
                            <div>
                                <h4 class="contact-widget-title">Adresse</h4>
                                <p class="contact-widget-info">
                                    123 Avenue des Champs-Élysées<br>75008 Paris, France
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl col-lg-6">
                        <div class="contact-widget-item ps-0 ps-xl-4 text-center text-md-start text-md-start d-flex flex-column gap-3">
                            <div>
                                <h4 class="contact-widget-title">Suivez-nous :</h4>
                            </div>
                            <div class="d-flex justify-content-center justify-content-md-start gap-4 contact-social-links">
                                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                                <a href="https://twitter.com" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin des Widgets de Contact -->

    <!-- Formulaire de Contact -->
    <section class="pb-110 bg-offWhite">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="contact-form">
                        <div class="mb-5">
                            <h3 class="mb-4 contact-form-title">Contactez-nous</h3>
                            <p class="contact-form-desc">
                                Vous avez des questions sur notre plateforme freelance ? Vous souhaitez collaborer avec nous ou signaler un problème ?
                                Notre équipe est là pour vous aider. Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.
                            </p>
                        </div>
                        <form action="/contact/store" method="POST">
                            @csrf
                            <div class="row g-4">
                                <div class="contact-form-input col-lg-6">
                                    <label for="name" class="form-label">
                                        Nom <span class="text-lime-300">*</span>
                                    </label>
                                    <input type="text" id="name" name="nom" placeholder="Votre nom" class="form-control shadow-none" required />
                                </div>
                                <div class="contact-form-input col-lg-6">
                                    <label for="phone" class="form-label">
                                        Téléphone <span class="text-lime-300">*</span>
                                    </label>
                                    <input type="text" id="phone" name="telephone" placeholder="Votre numéro de téléphone" class="form-control shadow-none" required />
                                </div>
                                <div class="contact-form-input col-lg-6">
                                    <label for="email" class="form-label">
                                        Email <span class="text-lime-300">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" placeholder="Votre adresse email" class="form-control shadow-none" required />
                                </div>
                                <div class="contact-form-input col-lg-6">
                                    <label for="subject" class="form-label">
                                        Sujet <span class="text-lime-300">*</span>
                                    </label>
                                    <input type="text" id="subject" name="sujet" placeholder="Sujet de votre message" class="form-control shadow-none" required />
                                </div>
                                <div class="contact-form-input col-lg-12">
                                    <label for="message" class="form-label d-block">
                                        Message <span class="text-lime-300">*</span>
                                    </label>
                                    <textarea id="message" name="message" placeholder="Décrivez votre demande ici..." class="form-textarea form-control shadow-none" rows="6" required></textarea>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="w-btn-secondary-sm">Envoyer le message</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916256937595!2d2.292292615509614!3d48.8583700792875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca9ee380ef7e0!2sTour%20Eiffel!5e0!3m2!1sfr!2sfr!4v1678901234567!5m2!1sfr!2sfr"
                            allowfullscreen=""
                            width="100%"
                            height="650"
                            style="border-radius: 16px"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Carte de localisation"
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Fin du Formulaire de Contact -->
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
