<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">



    @include('layouts.partials.frontend.head')

    <body>
        <div class="page-wraper">

            {{-- comment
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
            --}}

            <header class="header-area">
                @include('layouts.partials.frontend.navbar')
            </header>

            <footer class="site-footer style-1">
                <!-- Footer Category -->
                <div class="footer-category">
                    <div class="container">
                        <div class="category-toggle">
                            <a href="javascript:void(0);" class="toggle-btn text-light catalogue">Catalogue</a>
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

            @yield('modal')

            @yield('content')

            @include('layouts.partials.frontend.footer')

            <button class="scroltop" type="button"><i class="fas fa-arrow-up"></i></button>
        </div>
        <!-- JAVASCRIPT FILES ========================================= -->
        <script src="{{ asset('assets/js/scripts.js') }}">
            $(document).ready(function () {
                $('.increment-btn').click(function (e) {
                    e.preventDefault();
                    var inc_value = $('.qty').val();
                    var value = parseInt(inc_value, 10);
                    value = isNaN(value) ? 0 : value;
                    if(value<-10)
                    {
                        value++;
                        $('.qty').val(value);
                    }
                });

            });
        </script>
        <script src="{{ asset('assets/js/jquery.min.js') }}"></script><!-- JQUERY MIN JS -->
        <script src="{{ asset('assets/vendor/wow/wow.min.js') }}"></script><!-- WOW JS -->
        <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script><!-- BOOTSTRAP MIN JS -->
        <script src="{{ asset('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script><!-- BOOTSTRAP SELECT MIN JS -->
        <script src="{{ asset('assets/vendor/counter/waypoints-min.js') }}"></script><!-- WAYPOINTS JS -->
        <script src="{{ asset('assets/vendor/counter/counterup.min.js') }}"></script><!-- COUNTERUP JS -->
        <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script><!-- SWIPER JS -->
        <script src="{{ asset('assets/js/dz.carousel.js') }}"></script><!-- DZ CAROUSEL JS -->
        <script src="{{ asset('assets/js/dz.ajax.js') }}"></script><!-- AJAX -->
        <script src="{{ asset('assets/js/custom.js') }}"></script><!-- CUSTOM JS -->
        @include('sweetalert::alert')
        @yield('scripts')
    </body>
</html>
