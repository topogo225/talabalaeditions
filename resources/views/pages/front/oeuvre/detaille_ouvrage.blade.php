@extends('layouts.masters_front')

@section('content')

<div class="page-wraper">
	<div id="loading-area" class="preloader-wrapper-1">
		<div class="preloader-inner">
			<div class="preloader-shade"></div>
			<div class="preloader-wrap"></div>
			<div class="preloader-wrap wrap2"></div>
			<div class="preloader-wrap wrap3"></div>
			<div class="preloader-wrap wrap4"></div>
			<div class="preloader-wrap wrap5"></div>
		</div>
	</div>

	<!-- Header End -->
	<div class="page-content bg-grey">
		<section class="content-inner-1">
			<div class="container">
				<div class="row book-grid-row style-4 m-b60">
					<div class="col">
						<div class="dz-box">
							<div class="dtail-media">
                                <img src="{{ $detaille->couverture1 }}"  width="30px"  alt="..."></div>
							<div class="dz-content">
								<div class="dz-header">
									<h3 class="title">{{ $detaille->titre}}</h3>
									<div class="shop-item-rating">
										<div class="d-lg-flex d-sm-inline-flex d-flex align-items-center">
											<ul class="dz-rating">
												<li><i class="flaticon-star text-yellow"></i></li>
												<li><i class="flaticon-star text-yellow"></i></li>
												<li><i class="flaticon-star text-yellow"></i></li>
												<li><i class="flaticon-star text-yellow"></i></li>
												<li><i class="flaticon-star text-muted"></i></li>
											</ul>
											<h6 class="m-b0">4.0</h6>
										</div>
										<div class="social-area">
											<ul class="dz-social-icon style-3">
												<li><a href="https://www.facebook.com/tabala.editions" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
												<li><a href="#" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
												<li><a href="#" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>
												<li><a href="#" target="_blank"><i class="fa-solid fa-envelope"></i></a></li>
											</ul>
										</div>
									</div>
								</div>
								<div class="dz-body">
									<div class="book-detail">
										<ul class="book-info">
											<li>
												<div class="writer-info">
													<img src="{{ $detaille->couverture1 }}" width="50px" alt="book">
													<div>
														<span>Écrit par</span>{!! $detaille->name_auteur !!}
													</div>
												</div>
											</li>
											<li><span>Éditeur</span>{{ $detaille->edit }}</li>
											<li><span>Année</span>{{ $detaille->an }}</li>
										</ul>
									</div>
									<p class="text-1">{!! $detaille->resume !!}</p>
									<p class="text-2">{{ $detaille->resume }}</p>
									<div class="book-footer">
										<div class="price">
											<h5>{{ $detaille->prixbas }}Fcfa</h5>
											<p class="p-lr10">{{ $detaille->prixbase}}Fcfa</p>
										</div>
										<div class="product-num">
											<a href="{{ route('add_panier',$detaille->id) }}" class="btn btn-primary btnhover btnhover2"><i class="flaticon-shopping-cart-1"></i> <span>Ajouter au panier</span></a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="row">

                        <div class="col-xl-8">
						<div class="product-description tabs-site-button">
                            <ul class="nav nav-tabs">
                                <li><a data-bs-toggle="tab" href="#graphic-design-1" class="active">Details Product</a></li>
                                <li><a data-bs-toggle="tab" href="#developement-1">Avis des clients</a></li>
                            </ul>
							<div class="tab-content">
								<div id="graphic-design-1" class="tab-pane show active">
                                    <table class="table border book-overview">
                                        <tr>
                                            <th>Titre de livre</th>
                                            <td>{{ $detaille->titre}}</td>
                                        </tr>
                                        <tr>
                                            <th>Auteur(e)</th>
                                            <td>{{ $detaille->name_auteur}}</td>
                                        </tr>
										<tr>
                                            <th>Langue d'édition</th>
                                            <td>Français</td>
                                        </tr>
                                        <tr>
                                            <th>Date publiée</th>
                                            <td>{{ $detaille->an }}</td>
                                        </tr>
										<tr>
                                            <th>Éditeur</th>
                                            <td>{{ $detaille->edit }}</td>
                                        </tr>
										<tr>
                                            <th>Pages</th>
                                            <td>{{ $detaille->ftechnique }}</td>
                                        </tr>

                                    </table>
                                </div>
								<div id="developement-1" class="tab-pane">
                                    <div class="clear" id="comment-list">
										<div class="post-comments comments-area style-1 clearfix">
											<h4 class="comments-title">COMMENTAIRES</h4>
											<!-- <div id="comment">
												<ol class="comment-list">
													<li class="comment even thread-even depth-1 comment" id="comment-2">
														<div class="comment-body">
														  <div class="comment-author vcard">
																<cite class="fn"></cite> <span class="says"></span>
																<div class="comment-meta">
																	<a href="javascript:void(0);"></a>
																</div>
														  </div>
													  <div class="comment-content dlab-page-text">
														 <p> </p>
													  </div>
													  
												   </div>
												   <ol class="children">
													  <li class="comment byuser comment-author-w3itexpertsuser bypostauthor odd alt depth-2 comment" id="comment-3">
														 <div class="comment-body" id="div-comment-3">
															<div class="comment-author vcard">
															   <cite class="fn"></cite> <span class="says"></span>
															   <div class="comment-meta">
																  <a href="javascript:void(0);"></a>
															   </div>
															</div>
															<div class="comment-content dlab-page-text">
															<p></p>
															</div>
															
														 </div>
													  </li>
												   </ol>
												</li>
												<li class="comment even thread-odd thread-alt depth-1 comment" id="comment-4">
												   <div class="comment-body" id="div-comment-4">
													  <div class="comment-author vcard">
														 <cite class="fn"></cite> <span class="says"></span>
														 <div class="comment-meta">
															<a href="javascript:void(0);"></a>
														 </div>
													  </div>
													  <div class="comment-content dlab-page-text">
														 <p></p>
													  </div>
													  
												   </div>
												</li>
												<li class="comment odd alt thread-even depth-1 comment" id="comment-5">
												   <div class="comment-body" id="div-comment-5">
													  <div class="comment-author vcard">
														 <cite class="fn"></cite> <span class="says"></span>
														 <div class="comment-meta">
															<a href="javascript:void(0);"></a>
														 </div>
													  </div>
													  <div class="comment-content dlab-page-text">
														 <p></p>
													  </div>
													  
												   </div>
												</li>
											 </ol>
										    </div> -->
										  <div class="default-form comment-respond style-1" id="respond">
											 <h4 class="comment-reply-title" id="reply-title">LAISSER UNE RÉPONSE <small> <a rel="nofollow" id="cancel-comment-reply-link" href="javascript:void(0)" style="display:none;">Annuler la réponse</a> </small></h4>
											 <div class="clearfix">
												<form method="post" id="comments_form" class="comment-form" novalidate>
													<p class="comment-form-author"><input id="name" placeholder="Auteur(e)" name="author" type="text" value=""></p>
													<p class="comment-form-email"><input id="email" required="required" placeholder="Email" name="email" type="email" value=""></p>
													<p class="comment-form-comment"><textarea id="comments" placeholder="Tapez un commentaire ici" class="form-control4" name="comment" cols="45" rows="3" required="required"></textarea></p>
													<p class="col-md-12 col-sm-12 col-xs-12 form-submit">
													  <button id="submit" type="submit" class="submit btn btn-primary filled">
                                                        Soumettre maintenant<i class="fa fa-angle-right m-l10"></i>
													  </button>
												   </p>
												</form>
											 </div>
										  </div>
									   </div>
									</div>

								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-4 mt-5 mt-xl-0">
						<div class="widget">
							<h4 class="widget-title">Livres en relation</h4>
							<div class="row">
                                @foreach ($same_book as $item)
                                    <div class="col-xl-12 col-lg-6">
                                        <div class="dz-shop-card style-5">
                                            <div class="dz-media">
													
														 <img src=" {{ $item->couverture1}}" width="50px" alt="book">
													

                                            </div>
                                            <div class="dz-content">
                                                <h5 class="subtitle">{{ $item->titre}}</h5>
                                                <ul class="dz-tags">
                                                    <li>{{ $item->category}}</li>
                                                </ul>
                                                <div class="price">
                                                    <span class="price-num">{{ $item->prixbas}}Fcfa</span>
                                                    <del>{{ $item->prixbase}}Fcfa</del>
                                                </div>
                                                <a href="{{ route('add_panier',$item->id) }}" class="btn btn-secondary add-to-cart-btn btnhover btnhover2 " role="button"><i class="flaticon-shopping-cart-1 m-r10"></i> Ajouter au panier</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
							</div>
						</div>
					</div>


				</div>
			</div>
		</section>

		<!-- Client Start-->

		<!-- Client End-->

		<!-- Newsletter -->
		<section class="py-5 newsletter-wrapper" style="background-image:url({{ asset('assets/images/biblio.jpg') }}); background-size: cover;">
			<div class="container">
				<div class="subscride-inner">
					<div class="row style-1 justify-content-xl-between justify-content-lg-center align-items-center text-xl-start text-center">
						<div class="col-xl-7 col-lg-12">
							<div class="section-head mb-0">
								<h2 class="title text-white my-lg-3 mt-0">Abonnez-vous à notre newsletter pour les dernières mises à jour de livres</h2>
							</div>
						</div>
						<div class="col-xl-5 col-lg-6">
							<form class="dzSubscribe style-1" action="https://makaanlelo.com/tf_products_007/bookland/xhtml/script/mailchamp.php" method="post">
								<div class="dzSubscribeMsg"></div>
								<div class="form-group">
									<div class="input-group mb-0">
										<input name="dzEmail" required="required" type="email" class="form-control bg-transparent text-white" placeholder="Votre adresse e-mail">
										<div class="input-group-addon">
											<button name="submit" value="Submit" type="submit" class="btn btn-primary btnhover">
												<span>S'ABONNER</span>
												<i class="fa-solid fa-paper-plane"></i>
											</button>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Newsletter End -->
	</div>
	<!-- Footer -->
	<footer class="site-footer style-1">
		<!-- Footer Category -->
		<div class="footer-category">
			<div class="container">
				<div class="category-toggle">
					<a href="javascript:void(0);" class="toggle-btn">Catégories de livres</a>
					<div class="toggle-items row book-grid-row">
                        @foreach ($category as $items )
                            <div class="footer-col-book">
                                <ul>
                                    <li>
                                        <a href="{{ route('category',$items->rfk)}}">{{ $items->category }}</a>
                                    </li>
                                </ul>
                            </div>
                        @endforeach

					</div>
				</div>
			</div>
		</div>
		<!-- Footer Category End -->

	</footer>
	<!-- Footer End -->

	<button class="scroltop" type="button"><i class="fas fa-arrow-up"></i></button>
</div>
@endsection

@section('modal')
<!-- login -->
    <div class="modal fade" id="login" tabindex="-1" aria-labelledby="login" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Connexion</h1>
                </div>
                <form action="{{ route('login_user') }}" method="post">
                    @csrf
                        <div class="modal-body">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Address email </label>
                                    <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">Mot de passe</label>
                                    <input type="password" name="password" class="form-control" id="exampleFormControlInput1" placeholder="XXXXXXXXXX">
                                </div>
                        </div>
                    <div class="modal-footer">
                    <a href="#">Mot de passe oublier?</a>
                    <a data-bs-toggle="modal"  href="#register">Créer un compte</a>
                    <button type="submit" class="btn btn-secondary">Connexion</button>

                    </div>
                </form>
            </div>
        </div>
    </div>

{{-- register --}}

<div class="modal fade" id="register" tabindex="-1" aria-labelledby="register" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5 text-center" id="register">Inscription</h1>
        </div>
        <div class="modal-body">
            <form action="{{ route('register_user') }}" method="post">
                @if (Session::has('success'))
                    <div class="alerte alerte-success">{{ Session::get('seccuss') }}</div>
                @endif
                @if (Session::has('fail'))
                    <div class="alerte alerte-danger">{{ Session::get('fail') }}</div>
                @endif
                @csrf


                <p class="font-weight-600">Si vous n'avez pas de compte chez nous, veuillez vous inscrire.</p>
                <div class="mb-4">
                    <label class="label-title">Nom et Prénoms*</label>
                    <input name="name" required="" class="form-control" placeholder="Votre nom et prénoms " type="text">
                    <span class="text-danger">
                        @error('name') {{ $message }}
                        @enderror
                    </span>
                </div>
                <div class="mb-4">
                    <label class="label-title">Email *</label>
                    <input name="email" required="" class="form-control" placeholder="Votre adresse e-mail" type="email">
                    <span class="text-danger">
                        @error('email') {{ $message }}
                        @enderror
                    </span>
                </div>
                <div class="mb-4">
                    <label class="label-title">Mot de passe*</label>
                    <input name="password" required="" class="form-control " placeholder="Mot de passe" type="password">
                    <span class="text-danger">
                        @error('password') {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-5">
                    <small>Vos données personnelles seront utilisées pour soutenir votre expérience sur ce site Web, pour gérer l'accès à votre compte et à d'autres fins décrites dans notre . <a href="privacy-policy.html">politique de confidentialité</a>.</small>
                </div>
               <div class="row">
                    <div class="text-left row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary btnhover w-100 me-2">Inscription</button>
                        </div>
                        <div class="col-md-6">
                            <a class="text-lowercase" data-bs-toggle="modal"  href="#login" role="button">J'ai déja un compte</a>
                        </div>
                    </div>
               </div>

            </form>

        </div>

    </div>
    </div>
</div>
@endsection
