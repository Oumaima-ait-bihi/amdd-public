<footer class="footer-section">
    @if (app()->getLocale() == 'ar')
        <div class="container" dir="rtl">
            <div class="footer-cta pt-5 pb-5">
                <div class="row">
                    <div class="col-xl-4 col-md-4 mb-30">
                        <div class="single-cta">
                            <div class="containerIcon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </div>
                            <div class="cta-text">
                                <h4>@lang('messages.Trouvez-nous')</h4>
                                <span>@lang('messages.Quartier Sbata, Casablanca, Maroc')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-4 mb-30">
                        <div class="single-cta">
                            <div class="containerIcon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                            </div>
                            <div class="cta-text">
                                <h4>@lang('messages.Téléphone')</h4>
                                <span>760-122146 212+</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-4 mb-30">
                        <div class="single-cta">
                            <div class="containerIcon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859M12 3v8.25m0 0-3-3m3 3 3-3" />
                                </svg>

                            </div>
                            <div class="cta-text">
                                <h4>@lang('messages.Email')</h4>
                                <span>direction.amdd@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-content pt-5 pb-5">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 mb-50">
                        <div class="footer-widget">
                            <div class="footer-logo">
                                <a href="index.html"><img src="{{ asset('frontend/img/logo-amdd1.png') }}"
                                        class="img-fluid" alt="logo"></a>
                            </div>
                            <div class="footer-text">
                                <p>@lang('messages.association')</p>
                            </div>
                            <div class="footer-social-icon">
                                <span>@lang('messages.Suivez-nous')</span>
                                <a href="#" class='facebook-bg'><svg width="32" height="32"
                                        viewBox="0 0 24 24" stroke="white" fill="none" stroke-linejoin="round"
                                        stroke-width="1.125" stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M3 12.0452C3 16.1081 5.70534 19.5379 9.40044 20.7126C9.99428 20.9014 10.5605 20.4272 10.5605 19.8041V15.0778C10.5605 14.8017 10.3367 14.5778 10.0605 14.5778H8.81055C8.5344 14.5778 8.31055 14.354 8.31055 14.0778V12.5451C8.31055 12.269 8.5344 12.0451 8.81055 12.0451H10.0605C10.3367 12.0451 10.5605 11.8213 10.5605 11.5451V10.0552C10.5605 7.79389 12.0005 6.52756 14.0705 6.52756C14.5612 6.52756 15.1065 6.58243 15.6213 6.64943C15.8679 6.68152 16.0505 6.89311 16.0505 7.1418V8.515C16.0505 8.79114 15.8267 9.015 15.5505 9.015H14.8805C13.8005 9.015 13.5305 9.55771 13.5305 10.2813V11.5451C13.5305 11.8213 13.7544 12.0451 14.0305 12.0451H15.3292C15.6369 12.0451 15.8715 12.3203 15.823 12.6241L15.5779 14.1568C15.5391 14.3993 15.3298 14.5778 15.0841 14.5778H14.0282C13.753 14.5778 13.5295 14.8002 13.5282 15.0754L13.5057 19.7983C13.5027 20.4234 14.0701 20.9007 14.6655 20.7104C18.3478 19.5336 21 16.1056 21 12.0452C21 7.07035 16.95 3 12 3C7.05 3 3 7.07035 3 12.0452Z">
                                        </path>
                                    </svg></i></a>
                                <a href="#" class='twitter-bg'><svg width="32" height="32"
                                        viewBox="0 0 24 24" stroke="white" fill="none" stroke-linejoin="round"
                                        stroke-width="1.125" stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M19.6667 3.00124H4.3282C3.60819 2.99311 3.00878 3.57859 3 4.29861V19.7008C3.00845 20.4213 3.60778 21.0074 4.3282 20.9997H19.6667C20.3889 21.0088 20.9903 20.4227 21 19.7008V4.29756C20.9903 3.57601 20.3881 2.99061 19.6667 3.00011M18.3372 18.3371H15.67V14.1603C15.67 13.1642 15.6523 11.8821 14.2829 11.8821C12.8938 11.8821 12.6812 12.9672 12.6812 14.0877V18.3367H10.0142V9.74757H12.5745V10.9213H12.6104C13.1318 10.03 14.1047 9.49565 15.1367 9.53397C17.8398 9.53397 18.3383 11.312 18.3383 13.6252L18.3372 18.3371ZM7.00481 8.57346C6.15574 8.57346 5.45673 7.87486 5.45673 7.02579C5.45673 6.17671 6.15541 5.47803 7.00449 5.47803C7.85348 5.47803 8.55208 6.17655 8.55225 7.02546C8.55225 7.87438 7.85373 8.57338 7.00481 8.57346ZM8.33833 18.3371H5.66848V9.74757H8.33833V18.3371Z">
                                        </path>
                                    </svg></a>
                                <a href="#" class='google-bg'><svg width="32" height="32"
                                        viewBox="0 0 24 24" stroke="white" fill="none" stroke-linejoin="round"
                                        stroke-width="1.125" stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M17.8463 5H6.15374C3.85969 5 2 6.83965 2 9.10898V14.891C2 17.1603 3.85969 19 6.15374 19H17.8463C20.1403 19 22 17.1603 22 14.891V9.10898C22 6.83965 20.1403 5 17.8463 5ZM15.0371 12.2813L9.56814 14.8616C9.42241 14.9303 9.25408 14.8252 9.25408 14.6655V9.34374C9.25408 9.18177 9.42684 9.0768 9.57287 9.15001L15.0418 11.8916C15.2044 11.973 15.2016 12.2037 15.0371 12.2813Z">
                                        </path>
                                    </svg></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
                        <div class="footer-widget">
                            <div class="footer-widget-heading">
                                <h3>@lang('messages.Liens utiles')</h3>
                            </div>
                            <ul>
                                <li><a href="{{ route('frontend.home') }}">@lang('messages.Acceuil')</a></li>
                                <li><a href="{{ route('frontend.association') }}">@lang('messages.Association AMDD')</a></li>
                                <li><a href="{{ route('frontend.events') }}">@lang('messages.Evénements')</a></li>
                                <li><a href="{{ route('frontend.activites') }}">@lang('messages.Activités')</a></li>
                                <li><a href="{{ route('organigramme') }}">@lang('messages.Organigramme AMDD')</a></li>
                                <li> <a href="{{ route('frontend.contact') }}">@lang('messages.Contact')</a></li>

                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-50">
                        <div class="footer-widget">
                            <div class="footer-widget-heading">
                                <h3>@lang('messages.Abonner')</h3>
                            </div>
                            <div class="footer-text mb-25">
                                <p>@lang("messages.Ne_manquez")</p>
                            </div>
                            <div class="subscribe-form">
                                <form action="#">
                                    <input type="text" placeholder="Email Address">
                                    <button>
                                        <svg width="32" height="32" viewBox="0 0 24 24" stroke="white"
                                            fill="none" stroke-linejoin="round" stroke-width="1.125"
                                            stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10 8L14 12L10 16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(app()->getLocale() == 'fr')
    <div class="container">
        <div class="footer-cta pt-5 pb-5">
            <div class="row">
                <div class="col-xl-4 col-md-4 mb-30">
                    <div class="single-cta">
                        <div class="containerIcon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </div>
                        <div class="cta-text">
                            <h4>@lang('messages.Trouvez-nous')</h4>
                            <span>@lang('messages.Quartier Sbata, Casablanca, Maroc')</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-4 mb-30">
                    <div class="single-cta">
                        <div class="containerIcon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                        </div>
                        <div class="cta-text">
                            <h4>@lang('messages.Téléphone')</h4>
                            <span>760-122146 212+</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-4 mb-30">
                    <div class="single-cta">
                        <div class="containerIcon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859M12 3v8.25m0 0-3-3m3 3 3-3" />
                            </svg>

                        </div>
                        <div class="cta-text">
                            <h4>@lang('messages.Email')</h4>
                            <span>direction.amdd@gmail.com</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-content pt-5 pb-5">
            <div class="row">
                <div class="col-xl-4 col-lg-4 mb-50">
                    <div class="footer-widget">
                        <div class="footer-logo">
                            <a href="index.html"><img src="{{ asset('frontend/img/logo-amdd1.png') }}"
                                    class="img-fluid" alt="logo"></a>
                        </div>
                        <div class="footer-text">
                            <p>@lang('messages.association')</p>
                        </div>
                        <div class="footer-social-icon">
                            <span>@lang('messages.Suivez-nous')</span>
                            <a href="#" class='facebook-bg'><svg width="32" height="32"
                                    viewBox="0 0 24 24" stroke="white" fill="none" stroke-linejoin="round"
                                    stroke-width="1.125" stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M3 12.0452C3 16.1081 5.70534 19.5379 9.40044 20.7126C9.99428 20.9014 10.5605 20.4272 10.5605 19.8041V15.0778C10.5605 14.8017 10.3367 14.5778 10.0605 14.5778H8.81055C8.5344 14.5778 8.31055 14.354 8.31055 14.0778V12.5451C8.31055 12.269 8.5344 12.0451 8.81055 12.0451H10.0605C10.3367 12.0451 10.5605 11.8213 10.5605 11.5451V10.0552C10.5605 7.79389 12.0005 6.52756 14.0705 6.52756C14.5612 6.52756 15.1065 6.58243 15.6213 6.64943C15.8679 6.68152 16.0505 6.89311 16.0505 7.1418V8.515C16.0505 8.79114 15.8267 9.015 15.5505 9.015H14.8805C13.8005 9.015 13.5305 9.55771 13.5305 10.2813V11.5451C13.5305 11.8213 13.7544 12.0451 14.0305 12.0451H15.3292C15.6369 12.0451 15.8715 12.3203 15.823 12.6241L15.5779 14.1568C15.5391 14.3993 15.3298 14.5778 15.0841 14.5778H14.0282C13.753 14.5778 13.5295 14.8002 13.5282 15.0754L13.5057 19.7983C13.5027 20.4234 14.0701 20.9007 14.6655 20.7104C18.3478 19.5336 21 16.1056 21 12.0452C21 7.07035 16.95 3 12 3C7.05 3 3 7.07035 3 12.0452Z">
                                    </path>
                                </svg></i></a>
                            <a href="#" class='twitter-bg'><svg width="32" height="32"
                                    viewBox="0 0 24 24" stroke="white" fill="none" stroke-linejoin="round"
                                    stroke-width="1.125" stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19.6667 3.00124H4.3282C3.60819 2.99311 3.00878 3.57859 3 4.29861V19.7008C3.00845 20.4213 3.60778 21.0074 4.3282 20.9997H19.6667C20.3889 21.0088 20.9903 20.4227 21 19.7008V4.29756C20.9903 3.57601 20.3881 2.99061 19.6667 3.00011M18.3372 18.3371H15.67V14.1603C15.67 13.1642 15.6523 11.8821 14.2829 11.8821C12.8938 11.8821 12.6812 12.9672 12.6812 14.0877V18.3367H10.0142V9.74757H12.5745V10.9213H12.6104C13.1318 10.03 14.1047 9.49565 15.1367 9.53397C17.8398 9.53397 18.3383 11.312 18.3383 13.6252L18.3372 18.3371ZM7.00481 8.57346C6.15574 8.57346 5.45673 7.87486 5.45673 7.02579C5.45673 6.17671 6.15541 5.47803 7.00449 5.47803C7.85348 5.47803 8.55208 6.17655 8.55225 7.02546C8.55225 7.87438 7.85373 8.57338 7.00481 8.57346ZM8.33833 18.3371H5.66848V9.74757H8.33833V18.3371Z">
                                    </path>
                                </svg></a>
                            <a href="#" class='google-bg'><svg width="32" height="32"
                                    viewBox="0 0 24 24" stroke="white" fill="none" stroke-linejoin="round"
                                    stroke-width="1.125" stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M17.8463 5H6.15374C3.85969 5 2 6.83965 2 9.10898V14.891C2 17.1603 3.85969 19 6.15374 19H17.8463C20.1403 19 22 17.1603 22 14.891V9.10898C22 6.83965 20.1403 5 17.8463 5ZM15.0371 12.2813L9.56814 14.8616C9.42241 14.9303 9.25408 14.8252 9.25408 14.6655V9.34374C9.25408 9.18177 9.42684 9.0768 9.57287 9.15001L15.0418 11.8916C15.2044 11.973 15.2016 12.2037 15.0371 12.2813Z">
                                    </path>
                                </svg></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
                    <div class="footer-widget">
                        <div class="footer-widget-heading">
                            <h3>@lang('messages.Liens utiles')</h3>
                        </div>
                        <ul>
                            <li><a href="{{ route('frontend.home') }}">@lang('messages.Acceuil')</a></li>
                            <li><a href="{{ route('frontend.association') }}">@lang('messages.Association AMDD')</a></li>
                            <li><a href="{{ route('frontend.events') }}">@lang('messages.Evénements')</a></li>
                            <li><a href="{{ route('frontend.activites') }}">@lang('messages.Activités')</a></li>
                            <li><a href="{{ route('organigramme') }}">@lang('messages.Organigramme AMDD')</a></li>
                            <li> <a href="{{ route('frontend.contact') }}">@lang('messages.Contact')</a></li>

                        </ul>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 mb-50">
                    <div class="footer-widget">
                        <div class="footer-widget-heading">
                            <h3>@lang('messages.Abonner')</h3>
                        </div>
                        <div class="footer-text mb-25">
                            <p>@lang("messages.Ne_manquez")</p>
                        </div>
                        <div class="subscribe-form">
                            <form action="#">
                                <input type="text" placeholder="Email Address">
                                <button>
                                    <svg width="32" height="32" viewBox="0 0 24 24" stroke="white"
                                        fill="none" stroke-linejoin="round" stroke-width="1.125"
                                        stroke-linecap="round" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10 8L14 12L10 16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <div class="copyright-area">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 text-center text-lg-left">
                    <div class="copyright-text">
                        <p>Copyright &copy; 2025, All Right Reserved <strong><span>Amdd</span></strong></p>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 d-none d-lg-block text-right">
                    <div class="footer-menu">
                        <div class="social-links mt-3">
                            <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
                            <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
                            <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>



<style>
    ul {
        margin: 0px;
        padding: 0px;
    }

    .footer-section {
        background: #F8F8FF;
        position: relative;
    }

    .containerIcon {
        width: 50px;
    }

    .footer-cta {
        border-bottom: 1px solid #373636;
    }

    .single-cta {
        display: flex;
        /* Corrected quotation marks */
        flex-direction: row;
        /* Corrected quotation marks */
        justify-content: center;
        align-items: center;
        /* Added for better vertical alignment */
    }

    .single-cta i {
        color: #005daa;
        font-size: 30px;
        margin-right: 15px;
        /* Adjusted spacing between icon and text */
    }

    .cta-text {
        padding-left: 0;
        /* Adjusted padding for better alignment */
        display: inline-block;
    }

    .cta-text h4 {
        color: black;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .cta-text span {
        color: #757575;
        font-size: 15px;
    }

    .footer-content {
        position: relative;
        z-index: 2;
    }

    .footer-pattern img {
        position: absolute;
        top: 0;
        left: 0;
        height: 330px;
        background-size: cover;
        background-position: 100% 100%;
    }

    .footer-logo {
        margin-bottom: 30px;
    }

    .footer-logo img {
        max-width: 200px;
    }

    .footer-text p {
        margin-bottom: 14px;
        font-size: 14px;
        color: #7e7e7e;
        line-height: 28px;
    }

    .footer-social-icon {
        display: flex;
        justify-content: center;
        /* Center the icons */
        gap: 10px;
        /* Add spacing between icons */
    }

    .footer-social-icon a {
        display: inline-block;
        width: 40px;
        height: 40px;
        text-align: center;
        line-height: 40px;
        border: 2px solid #878787;
        /* Add a border around the icons */
        border-radius: 4px;
        /* Make the border corners slightly rounded */
        font-size: 20px;
        color: #878787;
        transition: all 0.3s ease;
    }

    .footer-social-icon a:hover {
        border-color: #005daa;
        /* Change border color on hover */
        color: #005daa;
        /* Change icon color on hover */
    }

    .footer-social-icon i {
        vertical-align: middle;
    }

    .facebook-bg {
        background: #3B5998;
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }

    .twitter-bg {
        background: #55ACEE;
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }

    .google-bg {
        background: #DD4B39;
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }

    .footer-widget-heading h3 {
        color: black;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 40px;
        position: relative;
    }

    .footer-widget-heading h3::before {
        content: "";
        position: absolute;
        left: 0;
        bottom: -15px;
        height: 2px;
        width: 50px;
        background: #005daa;
    }

    .footer-widget ul li {
        display: inline-block;
        float: left;
        width: 50%;
        margin-bottom: 12px;
    }

    .footer-widget ul li a:hover {
        color: #005daa;
    }

    .footer-widget ul li a {
        color: #878787;
        text-transform: capitalize;
    }

    .subscribe-form {
        position: relative;
    }

    .subscribe-form input {
        width: 100%;
        padding: 14px 28px;
        background: #FFFAFA;
        border: 1px solid #005daa;
        color: black;
    }

    .subscribe-form button {
        position: absolute;
        right: 0;
        background: #005daa;
        padding: 10px 15px;
        border: 1px solid #005daa;
        top: 0;
    }

    .subscribe-form button i {
        color: black;
        font-size: 22px;
        transform: rotate(-6deg);
    }

    .copyright-area {
        background: #202020;
        padding: 25px 0;
    }

    .copyright-text p {
        margin: 0;
        font-size: 14px;
        color: #878787;
    }

    .copyright-text p a {
        color: #005daa;
    }

    .footer-menu li {
        display: inline-block;
        margin-left: 20px;
    }

    .footer-menu li:hover a {
        color: #005daa;
    }

    .footer-menu li a {
        font-size: 14px;
        color: #878787;
    }
</style>
