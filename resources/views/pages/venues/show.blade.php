{{-- resources/views/pages/venues/show.blade.php --}}
@extends('layouts.app')

@section('title', $venue->meta_title ?? $venue->name . ' - La Dolce Vita')
@section('meta_description', $venue->meta_description ?? $venue->description)

@section('content')
    {{-- Property Details Section --}}
    <section>
        <div class="cs_height_100 cs_height_lg_80"></div>
        <div class="container">
            {{-- Property Header --}}
            <div class="cs_property_header d-flex align-items-end justify-content-between gap-3 flex-wrap cs_mb_32">
                <div class="cs_property_header_left">
                    <h2 class="cs_property_title cs_fs_39 mb-0">{{ $venue->name }}</h2>
                    <p class="cs_property_subtitle cs_primary_color mb-0">
                        <span>{{ $venue->location ?? 'Dubai, UAE' }}</span>
                    </p>
                </div>
                <div class="cs_property_header_right">
                    <h3 class="cs_property_price cs_fs_39 cs_mb_8 gold-text" data-aos="zoom-in">
                        {{ $venue->events->count() }} Events
                    </h3>
                    <p class="cs_fs_20 cs_semibold mb-0">{{ $venue->location ?? 'Dubai, UAE' }}</p>
                </div>
            </div>

            <div class="row">
                {{-- Right Column (Description & Tags) --}}
                <div class="col-xl-6 order-xl-2">
                    {{-- Tags --}}
                    @php
                        $tags = is_string($venue->tags) ? json_decode($venue->tags, true) : $venue->tags;
                    @endphp
                    @if ($tags && is_array($tags))
                        <div class="mb-3">
                            @foreach ($tags as $tag)
                                <span
                                    class="cs_property_price cs_property_tags cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    {{-- Description --}}
                    <div class="cs_single_property_content cs_radius_20 mb-4">
                        <div class="cs_property_desc">
                            <h3 class="cs_fs_25 cs_semibold cs_mb_15" data-aos="fade-down">Description</h3>
                            <p class="mb-0">{{ $venue->description }}</p>
                        </div>
                    </div>

                    {{-- View Events Button --}}
                    <a href="{{ route('events.index', ['venue' => $venue->slug]) }}"
                        class="w-100 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 aos-init aos-animate"
                        data-aos="fade-up">
                        <span>View Events</span>
                    </a>
                </div>

                {{-- Left Column (Image Slider) --}}
                <div class="col-xl-6 order-xl-1">
                    <div class="cs_slider cs_style_1 cs_slider_gap_24 cs_hover_show_arrows position-relative">
                        <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="0"
                            data-variable-width="0" data-slides-per-view="1" data-xs-slides="1" data-sm-slides="1"
                            data-md-slides="1" data-lg-slides="1" data-add-slides="1">
                            <div class="cs_slider_wrapper">
                                {{-- Featured Image --}}
                                @if ($venue->featured_image)
                                    <div class="cs_slide">
                                        <div class="cs_property_banner cs_radius_20 position-relative">
                                            @if (Str::startsWith($venue->featured_image, 'assets/'))
                                                <img src="{{ asset($venue->featured_image) }}" alt="{{ $venue->name }}">
                                            @elseif(Str::startsWith($venue->featured_image, 'http'))
                                                <img src="{{ $venue->featured_image }}" alt="{{ $venue->name }}">
                                            @else
                                                <img src="{{ asset('storage/' . $venue->featured_image) }}"
                                                    alt="{{ $venue->name }}">
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                {{-- Hover Image --}}
                                @if ($venue->hover_image)
                                    <div class="cs_slide">
                                        <div class="cs_property_banner cs_radius_20 position-relative">
                                            @if (Str::startsWith($venue->hover_image, 'assets/'))
                                                <img src="{{ asset($venue->hover_image) }}" alt="{{ $venue->name }}">
                                            @elseif(Str::startsWith($venue->hover_image, 'http'))
                                                <img src="{{ $venue->hover_image }}" alt="{{ $venue->name }}">
                                            @else
                                                <img src="{{ asset('storage/' . $venue->hover_image) }}"
                                                    alt="{{ $venue->name }}">
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                {{-- Gallery Images --}}
                                @php
                                    $galleryImages = is_string($venue->gallery_images)
                                        ? json_decode($venue->gallery_images, true)
                                        : $venue->gallery_images;
                                @endphp
                                @if ($galleryImages && is_array($galleryImages))
                                    @foreach ($galleryImages as $image)
                                        <div class="cs_slide">
                                            <div class="cs_property_banner cs_radius_20 position-relative">
                                                @if (Str::startsWith($image, 'assets/'))
                                                    <img src="{{ asset($image) }}" alt="{{ $venue->name }}">
                                                @elseif(Str::startsWith($image, 'http'))
                                                    <img src="{{ $image }}" alt="{{ $venue->name }}">
                                                @else
                                                    <img src="{{ asset('storage/' . $image) }}" alt="{{ $venue->name }}">
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div class="cs_height_0 cs_height_lg_40"></div>
                            <div class="cs_slider_arrows cs_style_1 cs_type_2">
                                <div class="cs_left_arrow slick-arrow">
                                    <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                            fill="currentColor" />
                                    </svg>
                                </div>
                                <div class="cs_right_arrow slick-arrow">
                                    <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                            fill="currentColor" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Property Features --}}
            <div class="row cs_mt_32">
                <div class="col-lg-12">
                    <ul class="cs_property_feature_list">
                        @if ($venue->instagram)
                            <li>
                                <img src="{{ asset('assets/img/icons/instagram.svg') }}" alt="Instagram icon">
                                <a href="{{ $venue->instagram }}" target="_blank">@{{ basename($venue - > instagram) }}</a>
                            </li>
                        @endif
                        @if ($venue->website)
                            <li>
                                <img src="{{ asset('assets/img/icons/globe.svg') }}" alt="Website icon">
                                <a href="{{ $venue->website }}"
                                    target="_blank">{{ parse_url($venue->website, PHP_URL_HOST) }}</a>
                            </li>
                        @endif
                        @if ($venue->google_reviews)
                            <li>
                                <img src="{{ asset('assets/img/icons/star.svg') }}" alt="Reviews icon">
                                <a href="{{ $venue->google_reviews }}" target="_blank">Google Reviews</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        <div class="cs_height_60 cs_height_lg_40"></div>
    </section>

    {{-- Property Location Section --}}
    @if ($venue->address || $venue->map_embed)
        <section>
            <div class="container">
                <div class="cs_property_location cs_radius_20">
                    <h3 class="cs_fs_25 cs_semibold cs_mb_30">Location</h3>
                    @if ($venue->map_embed)
                        <div class="cs_property_map cs_radius_20">
                            {!! $venue->map_embed !!}
                        </div>
                    @else
                        <div class="cs_property_map cs_radius_20">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3608.1764745366557!2d55.27618681500849!3d25.204849183905745!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f43278f9c871b%3A0xd0e3f8e6f0f0f0f0!2sDubai!5e0!3m2!1sen!2sae!4v1234567890"
                                style="border:0; width: 100%; height: 400px;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    @endif
                    <p class="cs_property_map_address cs_fs_20 mb-0 cs_mt_20">
                        <strong>Address:</strong> {{ $venue->address ?? ($venue->location ?? 'Dubai, UAE') }}
                    </p>
                </div>
            </div>
            <div class="cs_height_120 cs_height_lg_80"></div>
        </section>
    @endif

    {{-- Sidebar Section --}}
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    {{-- Property Details --}}
                    <div class="cs_single_property_content cs_radius_20">
                        <h3 class="cs_fs_25 cs_semibold cs_mb_25">Venue Details</h3>
                        <ul class="cs_single_property_details">
                            <li>
                                <span class="cs_single_property_label">Publish Date</span>
                                <span class="cs_single_property_value">{{ $venue->created_at->format('M d, Y') }}</span>
                            </li>
                            <li>
                                <span class="cs_single_property_label">Total Events</span>
                                <span class="cs_single_property_value">{{ $venue->events->count() }}</span>
                            </li>
                            <li>
                                <span class="cs_single_property_label">Upcoming Events</span>
                                <span class="cs_single_property_value">{{ $venue->events()->upcoming()->count() }}</span>
                            </li>
                            @if ($venue->capacity)
                                <li>
                                    <span class="cs_single_property_label">Capacity</span>
                                    <span class="cs_single_property_value">{{ $venue->capacity }} guests</span>
                                </li>
                            @endif
                            @if ($venue->venue_type)
                                <li>
                                    <span class="cs_single_property_label">Venue Type</span>
                                    <span class="cs_single_property_value">{{ ucfirst($venue->venue_type) }}</span>
                                </li>
                            @endif
                            <li>
                                <span class="cs_single_property_label">Area</span>
                                <span class="cs_single_property_value">{{ $venue->location ?? 'Dubai' }}</span>
                            </li>
                            <li>
                                <span class="cs_single_property_label">Views</span>
                                <span class="cs_single_property_value">{{ number_format($venue->views ?? 0) }}</span>
                            </li>
                            <li>
                                <span class="cs_single_property_label">Status</span>
                                <span class="cs_single_property_value">{{ ucfirst($venue->status ?? 'active') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    {{-- Schedule A Tour Form --}}
                    <div class="cs_sidebar cs_style_1 cs_gray2_bg cs_radius_20">
                        <form action="#" class="cs_schedule_form">
                            <h2 class="cs_fs_25 cs_semibold text-center cs_mb_25">Schedule A Tour</h2>
                            <div class="cs_input_wrapper cs_mb_17">
                                <input type="text" placeholder="Your Name" class="cs_form_field cs_radius_10"
                                    required>
                            </div>
                            <div class="cs_input_wrapper cs_mb_17">
                                <input type="email" placeholder="Your Email" class="cs_form_field cs_radius_10"
                                    required>
                            </div>
                            <div class="cs_input_wrapper cs_mb_17">
                                <input type="tel" placeholder="Your Phone Number" class="cs_form_field cs_radius_10">
                            </div>
                            <div class="cs_input_wrapper cs_mb_17">
                                <textarea rows="5" placeholder="Message" class="cs_form_field cs_radius_10"></textarea>
                            </div>
                            <button type="submit"
                                class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_radius_10 w-100">
                                <span>Send Message</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_127 cs_height_lg_80"></div>
    </section>

    {{-- Related Events Section --}}
    @if ($venue->events->count() > 0)
        <section class="cs_slider cs_style_1 cs_slider_gap_24">
            <div class="cs_height_127 cs_height_lg_80"></div>
            <div class="container">
                <div class="cs_section_heading cs_style_1 cs_type_1">
                    <div class="cs_section_heading_left">
                        <h2 class="cs_section_title cs_fs_49 mb-0" data-aos="fade-down" data-aos-offset="100">Upcoming
                            Events</h2>
                    </div>
                    <div class="cs_section_heading_right">
                        <div class="cs_slider_arrows cs_style_2 cs_type_1" data-aos="fade-left">
                            <div class="cs_left_arrow cs_center cs_radius_10 slick-arrow">
                                <i class="fa-solid fa-arrow-left"></i>
                            </div>
                            <div class="cs_right_arrow cs_center cs_radius_10 slick-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cs_height_60 cs_height_lg_40"></div>
                <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="0"
                    data-variable-width="0" data-slides-per-view="responsive" data-xs-slides="1" data-sm-slides="2"
                    data-md-slides="2" data-lg-slides="3" data-add-slides="3">
                    <div class="cs_slider_wrapper">
                        @foreach ($venue->events()->upcoming()->take(6)->get() as $event)
                            <div class="cs_slide">
                                <div class="cs_card cs_style_1">
                                    <a href="{{ route('events.show', $event->slug) }}"
                                        aria-label="View event details link"
                                        class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">
                                        @if ($event->featured_image)
                                            @if (Str::startsWith($event->featured_image, 'assets/'))
                                                <img src="{{ asset($event->featured_image) }}" class="cs_card_img_front"
                                                    alt="{{ $event->name }}">
                                            @elseif(Str::startsWith($event->featured_image, 'http'))
                                                <img src="{{ $event->featured_image }}" class="cs_card_img_front"
                                                    alt="{{ $event->name }}">
                                            @else
                                                <img src="{{ asset('storage/' . $event->featured_image) }}"
                                                    class="cs_card_img_front" alt="{{ $event->name }}">
                                            @endif
                                        @else
                                            <img src="{{ asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
                                                class="cs_card_img_front" alt="{{ $event->name }}">
                                        @endif

                                        @if ($event->hover_image)
                                            @if (Str::startsWith($event->hover_image, 'assets/'))
                                                <img src="{{ asset($event->hover_image) }}" class="cs_card_img_back"
                                                    alt="{{ $event->name }}">
                                            @elseif(Str::startsWith($event->hover_image, 'http'))
                                                <img src="{{ $event->hover_image }}" class="cs_card_img_back"
                                                    alt="{{ $event->name }}">
                                            @else
                                                <img src="{{ asset('storage/' . $event->hover_image) }}"
                                                    class="cs_card_img_back" alt="{{ $event->name }}">
                                            @endif
                                        @else
                                            <img src="{{ asset('assets/img/45091310_1906299909488627_5520962979043999744_o-Cropped-1280x670.jpg') }}"
                                                class="cs_card_img_back" alt="{{ $event->name }}">
                                        @endif

                                        <span
                                            class="cs_property_price cs_primary_bg cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 position-absolute">
                                            {{ ucfirst($event->event_type) }} 🥂
                                        </span>
                                    </a>
                                    <div class="cs_card_content">
                                        <ul class="cs_property_features cs_mb_23 list-unstyled">
                                            <li>
                                                <span class="cs_primary_color">
                                                    <svg width="20" height="20" viewBox="0 0 24 24"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M17 14C17.5523 14 18 13.5523 18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.5523 16.4477 14 17 14Z"
                                                            fill="currentColor" />
                                                        <path
                                                            d="M17 18C17.5523 18 18 17.5523 18 17C18 16.4477 17.5523 16 17 16C16.4477 16 16 16.4477 16 17C16 17.5523 16.4477 18 17 18Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                                {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}
                                            </li>
                                            <li>
                                                <span class="cs_primary_color">
                                                    <svg width="20" height="20" viewBox="0 0 24 24"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"
                                                            fill="currentColor" />
                                                        <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                                {{ \Carbon\Carbon::parse($event->event_time)->format('g:i A') }}
                                            </li>
                                        </ul>
                                        <h3 class="cs_property_title cs_fs_25 cs_mb_10">
                                            <a href="{{ route('events.show', $event->slug) }}"
                                                aria-label="View event details link">
                                                {{ $event->name }}
                                            </a>
                                        </h3>
                                        <div class="cs_property_info">
                                            <div class="cs_property_info_text">
                                                <div class="cs_property_location_text">
                                                    <span>
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M10.001 19.9992L9.4143 19.5033C7.5793 17.9508 1.5918 12.5633 1.5918 8.40917C1.5918 3.7725 5.3643 0 10.001 0C14.6376 0 18.4101 3.7725 18.4101 8.40917C18.4101 12.5633 12.4226 17.9508 10.5876 19.5033L10.001 19.9992ZM10.001 0.833333C5.82346 0.833333 2.42513 4.23167 2.42513 8.40917C2.42513 12.3025 8.69513 17.8033 9.9518 18.8675L10.001 18.9092L10.0501 18.8675C11.3068 17.8042 17.5768 12.3025 17.5768 8.40917C17.5768 4.23167 14.1785 0.833333 10.001 0.833333Z"
                                                                fill="currentColor" />
                                                            <path
                                                                d="M9.99935 11.6667C8.16102 11.6667 6.66602 10.1717 6.66602 8.33333C6.66602 6.495 8.16102 5 9.99935 5C11.8377 5 13.3327 6.495 13.3327 8.33333C13.3327 10.1717 11.8377 11.6667 9.99935 11.6667ZM9.99935 5.83333C8.62102 5.83333 7.49935 6.955 7.49935 8.33333C7.49935 9.71167 8.62102 10.8333 9.99935 10.8333C11.3777 10.8333 12.4993 9.71167 12.4993 8.33333C12.4993 6.955 11.3777 5.83333 9.99935 5.83333Z"
                                                                fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                    <p class="mb-0">{{ $event->location ?? $venue->location }}</p>
                                                </div>
                                            </div>
                                            <div class="cs_property_info_price">
                                                @if ($event->price)
                                                    <span class="cs_property_price cs_fs_25 cs_semibold cs_primary_color">
                                                        AED {{ number_format($event->price) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="cs_height_134 cs_height_lg_80"></div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        // Initialize sliders
        $(document).ready(function() {
            // Initialize main image slider
            $('.cs_slider_container').each(function() {
                var $this = $(this);
                var autoplay = $this.data('autoplay') == 1;
                var loop = $this.data('loop') == 1;
                var speed = $this.data('speed') || 800;
                var center = $this.data('center') == 1;
                var variableWidth = $this.data('variable-width') == 1;

                $this.find('.cs_slider_wrapper').slick({
                    autoplay: autoplay,
                    infinite: loop,
                    speed: speed,
                    centerMode: center,
                    variableWidth: variableWidth,
                    slidesToShow: $this.data('lg-slides') || 1,
                    slidesToScroll: 1,
                    prevArrow: $this.parent().find('.cs_left_arrow'),
                    nextArrow: $this.parent().find('.cs_right_arrow'),
                    responsive: [{
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: $this.data('md-slides') || 1,
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: $this.data('sm-slides') || 1,
                            }
                        },
                        {
                            breakpoint: 576,
                            settings: {
                                slidesToShow: $this.data('xs-slides') || 1,
                            }
                        }
                    ]
                });
            });
        });
    </script>
@endpush
