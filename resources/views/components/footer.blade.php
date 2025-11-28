{{-- resources/views/components/footer.blade.php --}}
<footer class="cs_footer cs_style_1 cs_primary_bg cs_bg_filed" data-src="{{ asset('assets/img/footer-bg-1.svg') }}">
    <div class="container">
        <div class="cs_footer_main">
            <div class="row cs_gap_y_30">
                {{-- Logo & Newsletter Section --}}
                <div class="col-xl-5 col-lg-4">
                    <div class="cs_footer_widget cs_text_widget">
                        <div class="cs_logo" data-aos="zoom-in">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="{{ config('app.name') }}">
                        </div>
                        <div class="cs_newsletter cs_style_1">
                            <h3 class="cs_newsletter_heading cs_fs_20 cs_semibold cs_white_color cs_mb_37 cs_mb_lg_20">
                                Subscribe Our Newsletter for Update:
                            </h3>
                            <form action="{{ route('newsletter.subscribe') }}"
                                  method="POST"
                                  class="cs_newsletter_form cs_style_1 position-relative">
                                @csrf
                                <input type="email"
                                       name="email"
                                       placeholder="Enter Email Address"
                                       autocomplete="email"
                                       required>
                                <button type="submit" class="cs_send_icon cs_white_color position-absolute">
                                    <i class="fa-regular fa-paper-plane"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Discover Links --}}
                <div class="col-xl-2 col-lg-2 col-6">
                    <div class="cs_footer_widget cs_menu_widget">
                        <h3 class="cs_footer_widget_title cs_fs_20 cs_semibold cs_white_color cs_mb_17">
                            Discover
                        </h3>
                        <ul class="cs_footer_menu cs_gray_color cs_mp_0">
                            @foreach(config('venues.locations', []) as $location)
                                <li>
                                    <a href="{{ route('venues.location', $location['slug']) }}"
                                       aria-label="Footer menu link">{{ $location['name'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div class="col-xl-2 col-lg-2 col-6">
                    <div class="cs_footer_widget cs_menu_widget">
                        <h3 class="cs_footer_widget_title cs_fs_20 cs_semibold cs_white_color cs_mb_17">
                            Quick Links
                        </h3>
                        <ul class="cs_footer_menu cs_gray_color cs_mp_0">
                            <li><a href="{{ route('about') }}" aria-label="Footer menu link">About Us</a></li>
                            <li><a href="{{ route('how-it-works') }}" aria-label="Footer menu link">How it Works</a></li>
                            <li><a href="{{ route('venues.index') }}" aria-label="Footer menu link">Venues</a></li>
                            <li><a href="{{ route('blog.index') }}" aria-label="Footer menu link">Latest News</a></li>
                            <li><a href="{{ route('faq') }}" aria-label="Footer menu link">FAQ's</a></li>
                        </ul>
                    </div>
                </div>

                {{-- Contact Info --}}
                <div class="col-xl-3 col-lg-4">
                    <div class="cs_footer_widget cs_contact_widget">
                        <h3 class="cs_footer_widget_title cs_fs_20 cs_semibold cs_white_color cs_mb_17">
                            Contact Us
                        </h3>
                        <ul class="cs_contact_list cs_gray_color cs_mp_0">
                            <li>
                                <span class="cs_contact_icon cs_center cs_radius_100 cs_white_color">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.001 19.9992L9.4143 19.5033C7.5793 17.9508 1.5918 12.5633 1.5918 8.40917C1.5918 3.7725 5.3643 0 10.001 0C14.6376 0 18.4101 3.7725 18.4101 8.40917C18.4101 12.5633 12.4226 17.9508 10.5876 19.5033L10.001 19.9992ZM10.001 0.833333C5.82346 0.833333 2.42513 4.23167 2.42513 8.40917C2.42513 12.3025 8.69513 17.8033 9.9518 18.8675L10.001 18.9092L10.0501 18.8675C11.3068 17.8042 17.5768 12.3025 17.5768 8.40917C17.5768 4.23167 14.1785 0.833333 10.001 0.833333Z" fill="currentColor"/>
                                        <path d="M9.99935 11.6667C8.16102 11.6667 6.66602 10.1717 6.66602 8.33333C6.66602 6.495 8.16102 5 9.99935 5C11.8377 5 13.3327 6.495 13.3327 8.33333C13.3327 10.1717 11.8377 11.6667 9.99935 11.6667ZM9.99935 5.83333C8.62102 5.83333 7.49935 6.955 7.49935 8.33333C7.49935 9.71167 8.62102 10.8333 9.99935 10.8333C11.3777 10.8333 12.4993 9.71167 12.4993 8.33333C12.4993 6.955 11.3777 5.83333 9.99935 5.83333Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <p class="mb-0">{{ config('contact.address', '123 Sheikh Zayed Road, Business Bay, Dubai') }}</p>
                            </li>
                            <li>
                                <span class="cs_contact_icon cs_center cs_white_color cs_radius_100">
                                    <svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.6458 7.79167C16.4503 7.79167 16.2917 7.633 16.2917 7.4375C16.2917 3.72725 13.2727 0.708333 9.5625 0.708333C9.367 0.708333 9.20833 0.549667 9.20833 0.354167C9.20833 0.158667 9.367 0 9.5625 0C13.6637 0 17 3.33625 17 7.4375C17 7.633 16.8413 7.79167 16.6458 7.79167ZM14.1667 7.4375C14.1667 4.89883 12.1012 2.83333 9.5625 2.83333C9.367 2.83333 9.20833 2.992 9.20833 3.1875C9.20833 3.383 9.367 3.54167 9.5625 3.54167C11.7109 3.54167 13.4583 5.28912 13.4583 7.4375C13.4583 7.633 13.617 7.79167 13.8125 7.79167C14.008 7.79167 14.1667 7.633 14.1667 7.4375ZM15.7491 15.7753L16.4418 14.9784C16.8017 14.6186 17 14.1397 17 13.6312C17 13.1226 16.8017 12.643 16.4071 12.2535L14.6745 10.9267C13.9322 10.1844 12.7245 10.1837 11.9807 10.9246L10.8956 11.9829C8.28892 10.9211 6.16533 8.79537 5.02067 6.10158L6.07467 5.02138C6.81771 4.27833 6.81771 3.06921 6.10512 2.36087L4.7175 0.559583C3.99712 -0.160792 2.72496 -0.143792 2.04 0.543292L1.20842 1.26863C0.428542 2.04425 0 3.09754 0 4.233C0 9.72187 7.27812 17 12.767 17C13.9025 17 14.955 16.5715 15.7491 15.7753Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <a href="tel:{{ config('contact.phone') }}" aria-label="Make a call link">
                                    {{ config('contact.phone', '+971-2508750') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="cs_footer_bottom cs_gray_color">
            <div class="cs_footer_text">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.
            </div>
        </div>
    </div>
</footer>
