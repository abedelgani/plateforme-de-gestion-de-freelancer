   <!-- Menu Start -->
   <header class="header-primary">
       <div class="container">
           <nav class="navbar navbar-expand-xl justify-content-between">
               <a href="index-2.html">
                   <img src="{{ asset('mainassets/img/logo/logo-light.svg') }}" alt="" />
               </a>
               <div class="collapse navbar-collapse" id="navbarNav">
                   <ul class="navbar-nav mx-auto">
                       <li class="d-block d-xl-none">
                           <div class="logo">
                               <a href="index-2.html"><img src="{{ asset('mainassets/img/logo/logo-light.svg') }}"
                                       alt="" /></a>
                           </div>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="/">Acceuil</a>
                       </li>
                       <li class="nav-item ">
                           <a class="nav-link" href="/freelancer">Freelancer</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="/projet">Projet</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="/about">A propos</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="/contact">Contact</a>
                       </li>
                   </ul>
                   @guest
                       <div class="navbar-right d-flex align-items-center gap-4">
                           <div class="align-items-center d-none d-lg-flex">
                               <a href="/login" class="w-btn-secondary-lg">
                                   <svg xmlns="http://www.w3.org/2000/svg" width="13" height="17" viewBox="0 0 13 17"
                                       fill="none">
                                       <path fill-rule="evenodd" clip-rule="evenodd"
                                           d="M6.5 7.55556C8.55134 7.55556 10.2143 5.86419 10.2143 3.77778C10.2143 1.69137 8.55134 0 6.5 0C4.44866 0 2.78571 1.69137 2.78571 3.77778C2.78571 5.86419 4.44866 7.55556 6.5 7.55556ZM6.5 17C10.0899 17 13 15.3086 13 13.2222C13 11.1358 10.0899 9.44444 6.5 9.44444C2.91015 9.44444 0 11.1358 0 13.2222C0 15.3086 2.91015 17 6.5 17Z"
                                           fill="white" />
                                   </svg>Login</a>
                           </div>
                           <button class="navbar-toggler d-block d-xl-none" type="button" data-bs-toggle="collapse"
                               data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                               aria-label="Toggle navigation">
                               <span></span>
                           </button>
                       </div>
                   @else
                       @php
                           $role = Auth::user()->role;
                           $dashboardRoute = '#';
                           if ($role == 'client') {
                               $dashboardRoute = '/client/dashboard';
                           } elseif ($role == 'freelancer') {
                               $dashboardRoute = '/freelancer/dashboard';
                           } elseif ($role == 'admin') {
                               $dashboardRoute = '/admin/dashboard';
                           }
                       @endphp
                       <div class="user-profile d-flex align-items-center">
                           <div class="user-avatar me-2">
                               <img src="{{ Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : asset('mainassets/img/default-avatar.png') }}"
                                   class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                           </div>
                           <div class="user-info">
                               <a href="{{ $dashboardRoute }}"><span class="user-name fw-bold">{{ Auth::user()->nom }}
                                       {{ Auth::user()->prenom }}</span></a </div>
                           </div>
                           {{--  affichage de notification  --}}
                           @auth
                               <li class="nav-item dropdown">
                                   <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                       <i class="fa fa-envelope"></i>
                                       <span class="badge bg-danger" id="unreadMessagesBadge">0</span>
                                   </a>
                                   <ul class="dropdown-menu" id="messagesDropdown">
                                       <li>
                                           <h6 class="dropdown-header">Messages</h6>
                                       </li>
                                       <li><a class="dropdown-item text-center" href="#">Chargement...</a></li>
                                   </ul>
                               </li>
                           @endauth

                           <script>
                               // Charger le nombre de messages non lus
                               function loadUnreadMessagesCount() {
                                   fetch('/messages/unread/count')
                                       .then(response => response.json())
                                       .then(data => {
                                           const badge = document.getElementById('unreadMessagesBadge');
                                           if (badge && data.count > 0) {
                                               badge.textContent = data.count;
                                               badge.style.display = 'inline';
                                           }
                                       });
                               }

                               // Charger au démarrage
                               document.addEventListener('DOMContentLoaded', function() {
                                   @auth
                                   loadUnreadMessagesCount();
                                   // Rafraîchir toutes les minutes
                                   setInterval(loadUnreadMessagesCount, 60000);
                               @endauth
                               });
                           </script>
                       @endguest
                   </div>

           </nav>
       </div>
   </header>
   <!-- Menu End -->
