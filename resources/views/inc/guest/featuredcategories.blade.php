   <style>
 .feature-category-card {
    width: 100%;
    padding: 20px;
}
.swiper-slide {
    width: 500px !important;
}

   </style>
   <section class="bg-offWhite py-110">
            <div class="container">
                <div class="row mb-40 justify-content-between align-items-end">
                    <div class="col-md-auto">
                        <h2 class="fw-bold section-title">Featured Categories</h2>
                        <p class="section-desc">Get some Inspirations from 86K+ skills</p>
                    </div>
                    <div class="col-md-auto position-relative mt-30 mt-md-0">
                        <div class="d-flex gap-3">
                            <button class="featurePrev swiper-prev">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 19.5 8.25 12l7.5-7.5" />
                                </svg>
                            </button>
                            <button class="featureNext swiper-next">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="position-relative">
                    <div class="swiper featureCategory">
                        <div class="swiper-wrapper">
                            @foreach ($categorie as $c )
                            <div class="swiper-slide">
                                <div class="feature-category-card bg-white">
                                    <img src="{{ asset('mainassets/img/categories/1.svg') }}" class="mb-4" alt="" />
                                    <h3 class="feature-category-link fw-semibold">
                                        <a href="services.html">{{ $c->nom }}</a>
                                    </h3>
                                    <p class="feature-category-desc fs-6">{{ $c->description }}</p>
                                    <a  href="/projet/categorie/list/{{ $c->id }}" class="btn btn-primary">voir le categorie</a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>