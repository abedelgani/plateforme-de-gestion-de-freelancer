  <style>
    .job-card {
    min-height: 380px;
    transition: transform .3s ease, box-shadow .3s ease;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.job-image img {
    height: 150px;
    width: 150px;
    object-fit: cover;
}

/* Swiper slide spacing */
.swiper-slide {
    padding: 15px !important;
}

  </style>
  <section class="py-110">
            <div class="container">
                <div class="row mb-40 justify-content-between align-items-end">
                    <div class="col-md-auto">
                        <h2 class="fw-bold section-title">Recent Job Post</h2>
                        <p class="section-desc">Get some Inspirations from 86K+ skills</p>
                    </div>
                    <div class="col-md-auto position-relative mt-30 mt-md-0">
                        <div class="d-flex gap-3">
                            <button class="recentJobPrev swiper-prev">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 19.5 8.25 12l7.5-7.5" />
                                </svg>
                            </button>
                            <button class="recentJobNext swiper-next">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="swiper recentJob">
                    <div class="swiper-wrapper">
               <div class="swiper-wrapper">
    @foreach ($projet as $p)
    <article class="swiper-slide">
        <div class="job-card shadow-sm rounded-4 p-4 bg-white position-relative h-100">

            <!-- Badge -->
            <div class="position-absolute top-0 start-0 ms-3 mt-3">
                <span class="badge bg-danger px-3 py-2 rounded-pill">Urgent</span>
            </div>

            <!-- Content -->
            <div class="text-center d-flex flex-column align-items-center">

                <!-- Image -->
                <div class="job-image mb-3">
                    <img src="{{ asset('uploads/' . $p->image) }}" alt="Image Projet" class="img-fluid rounded-3">
                </div>

                <!-- Budget -->
                <p class="text-muted fw-semibold mb-1">{{ $p->budget }} TND</p>
                 <p class="text-muted fw-semibold mb-1">Client : {{ $p->client->nom }} {{ $p->client->prenom }} </p>
                <!-- Title -->
                <h3 class="fw-bold fs-5 mb-3">
                    <a href="/projet/details/{{ $p->id }}" class="text-dark text-decoration-none">
                        {{ $p->titre }}
                    </a>
                </h3>
                <!-- Button -->
                <a href="/projet/details/{{ $p->id }}" class="btn btn-primary w-100 py-2 rounded-3">
                    Postuler maintenant
                </a>
            </div>
        </div>
    </article>
    @endforeach
</div>

                    </div>
                </div>
            </div>
        </section>
