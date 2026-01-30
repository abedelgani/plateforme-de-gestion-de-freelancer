     <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        <li class="nav-item">
                            <a href="/client/dashboard" class="nav-link">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                            </a>
                        </li> <!-- end Dashboard Menu -->
                            <li class="nav-item">
                            <a href="/client/categorie" class="nav-link">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">categorie</span>
                            </a>
                        </li> <!-- end Dashboard Menu -->
                         <li class="nav-item">
                            <a href="/client/projet" class="nav-link">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Projet</span>
                            </a>
                        </li> <!-- end Dashboard Menu -->
                            <li class="nav-item">
                            <a class="nav-link" href="/client/listproposition">
                                <i class="ri-group-line"></i> <span data-key="t-apps">Proposition</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/client/avancement">
                               <i class="ri-truck-line"></i> <span data-key="t-apps">avancement de projet</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="/freelancers">
                                <i class="ri-honour-line"></i> <span data-key="t-widgets">contacter freelancers</span>
                            </a>
                        </li>

                    <li class="nav-item">
    <a class="nav-link menu-link" href="#paiementMenu" data-bs-toggle="collapse">
        <i class="ri-secure-payment-line"></i>
        <span>Faire un paiement</span>
    </a>
    <div class="collapse" id="paiementMenu">
        <ul class="nav nav-sm flex-column ms-3">
            <li class="nav-item">
                <a href="{{ url('/client/paiement/d17') }}" class="nav-link">
                    Paiement hors ligne (D17)
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/client/paiement/stripe') }}" class="nav-link">
                    Paiement en ligne (Stripe)
                </a>
            </li>
        </ul>
    </div>
</li>
        </ul>
    </div>
</li>

                    </ul>
