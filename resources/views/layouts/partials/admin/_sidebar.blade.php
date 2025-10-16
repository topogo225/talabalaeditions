
<div class="nk-sidebar nk-sidebar-fixed is-theme" id="sidebar">
    <div class="nk-sidebar-element nk-sidebar-head">
        <div class="nk-sidebar-brand">
            <a href="{{ route('admin') }}" class="logo-link">
                <div class="logo-wrap">
                     <img src="{{ asset('assets/images/logo_tabala.png') }}" alt="">
                </div>

            </a>
            <div class="nk-compact-toggle me-n1">
                <button class="btn btn-md btn-icon text-light btn-no-hover compact-toggle">
                   <em class="icon off ni ni-chevrons-left"></em>
                       <em class="icon on ni ni-chevrons-right"></em>
                </button>
            </div>
            <div class="nk-sidebar-toggle me-n1">
                <button class="btn btn-md btn-icon text-light btn-no-hover sidebar-toggle">
                   <em  class="icon ni ni-arrow-left"></em>
                </button>
            </div>
        </div>
    </div>

    <div class="nk-sidebar-element nk-sidebar-body">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">
                    <li class="nk-menu-heading">
                        <a href="{{ route('admin') }}" >
                            <span class="nk-menu-icon"><em class="icon ni ni-dashboard"></em></span>
                            <span class="nk-menu-text fs-3">
                                Tableau de bord
                            </span>
                        </a>
                        {{-- <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="index.html" class="nk-menu-link">
                                    <span  class="nk-menu-text">Par défaut/Analytique</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="index-ecommerce.html" class="nk-menu-link">
                                  <span class="nk-menu-text">commerce électronique</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="index-project.html" class="nk-menu-link">
                                    <span  class="nk-menu-text">Gestion de projet</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="index-marketing.html" class="nk-menu-link">
                                   <span class="nk-menu-text">Commercialisation</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="index-nft.html" class="nk-menu-link">
                                    <span  class="nk-menu-text">NFT</span>
                                </a>
                            </li>
                        </ul> --}}
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                        class="nk-menu-icon"><em class="icon ni ni-layers"></em></span><span
                                class="nk-menu-text fs-3">Commandes </span></a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{ route('comande_client') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Liste des commandes</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span  class="nk-menu-icon">
                                <em class="icon ni ni-users"></em>
                            </span>
                            <span class="nk-menu-text fs-3">
                                Agendas
                            </span>
                        </a>

                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="{{ route('form_agenda') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Ajouter un agenda</span></a>
                            </li>
                            <li class="nk-menu-item"><a href="{{ route('agenda_liste') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Liste des agendas et événements</span></a>
                            </li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-users"></em></span><span
                                class="nk-menu-text fs-3">Gestion utilisateurs</span></a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="{{ route('form_utilisateur') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Ajouter un administrateur</span></a>
                            </li>
                            <li class="nk-menu-item"><a href="{{ route('utilisateur_liste') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Liste des administrateurs</span></a>
                            </li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon">
                                <em class="icon ni ni-bag"></em>
                            </span>
                            <span class="nk-menu-text fs-3">
                                Catalogues
                            </span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="{{ route('form_category') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Ajouter un catalogue</span></a>
                            </li>
                            <li class="nk-menu-item"><a href="{{ route('category_liste') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">La liste du catalogue</span></a>
                            </li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                        class="nk-menu-icon"><em class="icon ni ni-layers"></em></span><span
                                class="nk-menu-text fs-3">Collections </span></a>
                        <ul class="nk-menu-sub">

                            <li class="nk-menu-item"><a href="{{ route('form_collection') }}"
                                class="nk-menu-link"><span class="nk-menu-text">Ajouter une collection</span></a>
                            </li>

                            <li class="nk-menu-item"><a href="{{ route('collection_liste') }}"
                                class="nk-menu-link"><span class="nk-menu-text">Liste des collections</span></a></li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-layers"></em></span><span
                                class="nk-menu-text fs-3">Actualités</span></a>
                        <ul class="nk-menu-sub">

                            <li class="nk-menu-item"><a href="{{ route('form_actualite') }}"
                                class="nk-menu-link"><span class="nk-menu-text">Ajouter une actualité</span></a>
                            </li>

                            <li class="nk-menu-item"><a href="{{ route('actualite_liste') }}"
                                class="nk-menu-link"><span class="nk-menu-text">Liste des actualités</span></a></li>
                       </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-layers"></em></span><span
                                class="nk-menu-text fs-3">Ouvrages</span></a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="{{ route('form_ouvrage') }}"
                                class="nk-menu-link"><span class="nk-menu-text">Ajouter un ouvrage</span></a>
                            </li>
                            <li class="nk-menu-item"><a href="{{ route('ouvrage_liste') }}"
                                class="nk-menu-link"><span class="nk-menu-text">Liste des ouvrages</span></a>
                            </li>

                       </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-package"></em></span><span
                                class="nk-menu-text fs-3">Abonnés</span></a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="{{ route('form_abonne') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Ajouter un abonné</span></a>
                            </li>
                            <li class="nk-menu-item"><a href="{{ route('abonne_list') }}"
                                    class="nk-menu-link"><span class="nk-menu-text">Abonnées</span></a>
                            </li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-package"></em></span><span
                                class="nk-menu-text fs-3">Newsletters</span></a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="#"
                                    class="nk-menu-link"><span class="nk-menu-text">Envoyer un newsletter</span></a>
                            </li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-package"></em></span><span
                                class="nk-menu-text fs-3">Carrousel</span></a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="{{ route('form_carrousel') }}"
                                class="nk-menu-link"><span class="nk-menu-text">Ajouter</span></a>
                            </li>
                            <li class="nk-menu-item"><a href="{{ route('carrousel_list') }}"
                                class="nk-menu-link"><span class="nk-menu-text">liste</span></a>
                            </li>
                        </ul>
                    </li>

                    <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-package"></em></span><span
                                class="nk-menu-text fs-3">Etre édité</span></a>
                                <ul class="nk-menu-sub">
                                    <li class="nk-menu-item"><a href="{{ route('auteur_edite') }}"
                                        class="nk-menu-link"><span class="nk-menu-text">liste</span></a>
                                    </li>
                                </ul>
                    </li>

                    {{-- <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                                class="nk-menu-icon"><em class="icon ni ni-signin"></em></span><span
                                class="nk-menu-text fs-3">Pages d'authentification</span></a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item"><a href="auths/auth-register.html" class="nk-menu-link"
                                    target="_blank"><span class="nk-menu-text">Registre d'authentification</span></a></li>
                            <li class="nk-menu-item"><a href="auths/auth-login.html" class="nk-menu-link"
                                    target="_blank"><span class="nk-menu-text">Connexion authentifiée</span></a></li>
                            <li class="nk-menu-item"><a href="auths/auth-reset.html" class="nk-menu-link"
                                    target="_blank"><span class="nk-menu-text">Mot de passe oublié</span></a>
                            </li>
                        </ul>
                    </li> --}}

                </ul>
            </div>
        </div>
    </div>
    <br>
</div>

