{{-- resources/views/pages/events/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Events - La Dolce Vita')
@section('meta_description', 'Discover upcoming events and experiences in Dubai')

@section('content')
    <!-- Start Property List Section -->
    <section>
        <div class="cs_height_100 cs_height_lg_80"></div>
        <div class="cs_height_60 cs_height_lg_50"></div>
        <div class="container">
            <div class="row cs_gap_y_40">
                <div class="col-lg-12">
                    <div class="cs_property_list_wrapper" data-aos="fade-up">
                        <div class="cs_property_list_header d-flex align-items-center justify-content-between gap-3 flex-wrap">
                            <p class="cs_primary_color cs_primary_font mb-0">
                                <span class="cs_fs_20 cs_semibold me-1">Upcoming Events</span>
                                @if($totalRecords > 0)
                                    <span class="cs_fs_16">({{ $totalRecords }} events found)</span>
                                @endif
                            </p>
                            <div class="cs_property_sort_wrapper">
                                <span>Filter by</span>
                                <div class="cs_property_sort w-100">
                                    <form action="{{ route('events.index') }}" method="GET" id="filterForm">
                                        <select class="tom_select" name="category" onchange="this.form.submit()">
                                            <option value="" {{ request('category') == '' ? 'selected' : '' }}>
                                                All Categories
                                            </option>
                                            <option value="Breakfast" {{ request('category') == 'Breakfast' ? 'selected' : '' }}>
                                                Breakfast
                                            </option>
                                            <option value="Lunch" {{ request('category') == 'Lunch' ? 'selected' : '' }}>
                                                Lunch
                                            </option>
                                            <option value="Dinner" {{ request('category') == 'Dinner' ? 'selected' : '' }}>
                                                Dinner
                                            </option>
                                            <option value="Brunch" {{ request('category') == 'Brunch' ? 'selected' : '' }}>
                                                Brunch
                                            </option>
                                            <option value="Club" {{ request('category') == 'Club' ? 'selected' : '' }}>
                                                Club
                                            </option>
                                            <option value="Pool and Beach Venue" {{ request('category') == 'Pool and Beach Venue' ? 'selected' : '' }}>
                                                Pool and Beach Venue
                                            </option>
                                            <option value="Special Event" {{ request('category') == 'Special Event' ? 'selected' : '' }}>
                                                Special Event
                                            </option>
                                        </select>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="cs_height_50 cs_height_lg_50"></div>

                        @if ($events->count() > 0)
                            <div class="row cs_gap_y_45">
                                @foreach ($events as $event)
                                    <div class="col-xl-4 col-md-6">
                                        <div class="cs_card cs_style_1">
                                            <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                aria-label="View event details"
                                                class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">
                                                @if(isset($event['eventImages']) && count($event['eventImages']) > 0)
                                                    <img src="{{ $event['eventImages'][0]['image'] ?? asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
                                                         class="cs_card_img_front"
                                                         alt="{{ $event['event_name'] ?? 'Event' }}"
                                                         style="width: 100%; height: 300px; object-fit: cover;">
                                                    @if(count($event['eventImages']) > 1)
                                                        <img src="{{ $event['eventImages'][1]['image'] ?? asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
                                                             class="cs_card_img_back"
                                                             alt="{{ $event['event_name'] ?? 'Event' }}"
                                                             style="width: 100%; height: 300px; object-fit: cover;">
                                                    @else
                                                        <img src="{{ $event['eventImages'][0]['image'] ?? asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
                                                             class="cs_card_img_back"
                                                             alt="{{ $event['event_name'] ?? 'Event' }}"
                                                             style="width: 100%; height: 300px; object-fit: cover;">
                                                    @endif
                                                @else
                                                    <img src="{{ asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
                                                         class="cs_card_img_front"
                                                         alt="{{ $event['event_name'] ?? 'Event' }}"
                                                         style="width: 100%; height: 300px; object-fit: cover;">
                                                    <img src="{{ asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
                                                         class="cs_card_img_back"
                                                         alt="{{ $event['event_name'] ?? 'Event' }}"
                                                         style="width: 100%; height: 300px; object-fit: cover;">
                                                @endif
                                                <span class="cs_property_price cs_primary_bg cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 position-absolute">
                                                    {{ $event['category'] ?? 'Event' }}
                                                </span>
                                            </a>
                                            <div class="cs_card_content">
                                                <ul class="cs_property_features cs_mb_23 list-unstyled">
                                                    <li>
                                                        <span class="cs_primary_color">
                                                            <i class="fa-regular fa-calendar"></i>
                                                        </span>
                                                        <span>{{ \Carbon\Carbon::parse($event['event_date'] ?? now())->format('d M Y') }}</span>
                                                    </li>
                                                    <li>
                                                        <span class="cs_primary_color">
                                                            <i class="fa-regular fa-clock"></i>
                                                        </span>
                                                        <span>{{ \Carbon\Carbon::parse($event['start_time'] ?? now())->format('h:i A') }}</span>
                                                    </li>
                                                </ul>
                                                <hr class="cs_mb_17 mt-0">
                                                <div class="cs_property_info">
                                                    <div class="cs_property_info_text">
                                                        <h3 class="cs_property_title cs_fs_25 cs_mb_10">
                                                            <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                                aria-label="View event details">
                                                                {{ Str::limit($event['event_name'] ?? 'Event', 50) }}
                                                            </a>
                                                        </h3>
                                                        <div class="cs_property_location_text">
                                                            <span>
                                                                <i class="fa-solid fa-location-dot"></i>
                                                            </span>
                                                            <p class="mb-0">
                                                                {{ Str::limit($event['event_location'] ?? 'Dubai, UAE', 40) }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="cs_property_view_btn">
                                                        <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                            aria-label="View event details"
                                                            class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20">
                                                            <span>View Details</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fa-solid fa-calendar-xmark" style="font-size: 64px; color: #D4AF37;"></i>
                                </div>
                                <h3>No events found</h3>
                                <p class="text-muted">Try adjusting your filters or check back later for new events</p>
                                @if(request('category'))
                                    <a href="{{ route('events.index') }}" class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 mt-3">
                                        <span>Clear Filters</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Pagination --}}
                    @if ($totalPages > 1)
                        <div class="cs_height_60 cs_height_lg_50"></div>
                        <ul class="cs_pagination_box cs_mp_0">
                            {{-- Previous Button --}}
                            @if ($hasPreviousPages)
                                <li>
                                    <a href="{{ route('events.index', array_merge(request()->except('page'), ['page' => $currentPage - 1])) }}"
                                       aria-label="Previous page"
                                       class="cs_pagination_arrow cs_pagination_arrow_left cs_center cs_secondary_color">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                </li>
                            @else
                                <li>
                                    <span class="cs_pagination_arrow cs_pagination_arrow_left cs_center cs_secondary_color disabled">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </span>
                                </li>
                            @endif

                            {{-- Page Numbers --}}
                            @for ($page = 1; $page <= $totalPages; $page++)
                                @if ($page == $currentPage)
                                    <li>
                                        <a class="cs_pagination_item cs_center active" href="#">{{ $page }}</a>
                                    </li>
                                @elseif ($page == 1 || $page == $totalPages || abs($page - $currentPage) < 2)
                                    <li>
                                        <a class="cs_pagination_item cs_center"
                                           href="{{ route('events.index', array_merge(request()->except('page'), ['page' => $page])) }}">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @elseif (abs($page - $currentPage) == 2)
                                    <li>
                                        <span class="cs_pagination_item cs_center">...</span>
                                    </li>
                                @endif
                            @endfor

                            {{-- Next Button --}}
                            @if ($hasMorePages)
                                <li>
                                    <a href="{{ route('events.index', array_merge(request()->except('page'), ['page' => $currentPage + 1])) }}"
                                       aria-label="Next page"
                                       class="cs_pagination_arrow cs_pagination_arrow_right cs_center">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li>
                                    <span class="cs_pagination_arrow cs_pagination_arrow_right cs_center disabled">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
    <!-- End Property List Section -->
@endsection
