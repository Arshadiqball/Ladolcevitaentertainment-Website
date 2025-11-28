{{-- resources/views/components/header.blade.php --}}
{{-- @props(['isAuthenticated' => false]) --}}

<header
    class="cs_site_header cs_style_1 cs_sticky_header cs_primary_color cs_fs_14 cs_medium cs_primary_font text-uppercase">
    <div class="cs_header_main position-relative">
        <div class="container">
            <div class="cs_main_header_in">
                {{-- Logo --}}
                <div class="cs_main_header_left">
                    <a href="{{ route('home') }}" aria-label="Home page link" class="cs_site_brand">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="{{ config('app.name') }}">
                    </a>
                </div>

                {{-- Main Navigation --}}
                <div class="cs_main_header_center">
                    <div class="cs_nav">
                        <div class="cs_nav_list_wrap">
                            <ul class="cs_nav_list cs_mp_0">
                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>

                                {{-- Venues Dropdown --}}
                                <li class="{{ request()->is('venues*') ? 'active' : '' }}">
                                    <a href="{{ route('venues.index') }}">Venues</a>
                                </li>
                                {{-- <li class="menu-item-has-children {{ request()->is('venues*') ? 'active' : '' }}">
                                    <a href="{{ route('venues.index') }}">Venues</a>
                                    <ul class="cs_dropdown_list cs_mp_0">
                                        @foreach (config('venues.locations', []) as $location)
                                            <li>
                                                <a href="{{ route('venues.location', $location['slug']) }}"
                                                    aria-label="Nav link">{{ $location['name'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li> --}}

                                {{-- Events Dropdown --}}
                                <li class="menu-item-has-children {{ request()->is('events*') ? 'active' : '' }}">
                                    <a href="{{ route('events.index') }}">Events</a>
                                    <ul class="cs_dropdown_list cs_mp_0">
                                        @foreach (config('events.categories', []) as $category)
                                            <li>
                                                <a href="{{ route('events.category', $category['slug']) }}"
                                                    aria-label="Nav link">{{ $category['name'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                                <li class="{{ request()->routeIs('blog*') ? 'active' : '' }}">
                                    <a href="{{ route('blog.index') }}">Blog</a>
                                </li>

                                <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                                    <a href="{{ route('contact') }}" aria-label="Nav link">Contact</a>
                                </li>
                            </ul>

                            {{-- Mobile Only Navigation --}}
                            <ul class="cs_right_nav_list cs_mp_0 only_mobile">
                                @auth
                                    <li>
                                        <a href="{{ route('user.account') }}" aria-label="Profile page link"
                                            class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                            <img style="width: 24px; height: 24px; border-radius: 50px;"
                                                src="{{ auth()->user()->avatar ?? asset('assets/img/default-avatar.jpg') }}"
                                                alt="{{ auth()->user()->name }}">
                                            <span>{{ auth()->user()->name }}</span>
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ route('member.login') }}" aria-label="Profile page link"
                                            class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                            <span>Login Members</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('member.register.authentication') }}" aria-label="Profile page link"
                                            class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                            <span>Join with Us</span>
                                        </a>
                                    </li>
                                @endauth
                            </ul>

                            <span class="cs_close_nav"></span>
                        </div>
                    </div>
                </div>

                {{-- Right Side Actions --}}
                <div class="cs_main_header_right">
                    <ul class="cs_right_nav_list cs_mp_0">
                        @auth
                            <li>
                                <a href="{{ route('user.account') }}" aria-label="Profile page link"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                    <img style="width: 24px; height: 24px; border-radius: 50px;"
                                        src="{{ auth()->user()->avatar ?? asset('assets/img/default-avatar.jpg') }}"
                                        alt="{{ auth()->user()->name }}">
                                    <span>{{ auth()->user()->name }}</span>
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('member.login') }}" aria-label="Profile page link"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                    <span>Login Members</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('member.register.authentication') }}" aria-label="Profile page link"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                    <span>Join with Us</span>
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="cs_height_100 cs_height_lg_80"></div>
