{{-- resources/views/components/event-card.blade.php --}}
@props(['event'])

<div class="cs_card cs_style_1">
    <a href="{{ route('events.show', $event->slug) }}"
       aria-label="View event details link"
       class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">
        <img src="{{ $event->image }}"
             class="cs_card_img_front"
             alt="{{ $event->title }}">
        <img src="{{ $event->hover_image ?? $event->image }}"
             class="cs_card_img_back"
             alt="{{ $event->title }}">
        <span class="cs_property_price cs_primary_bg cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 position-absolute">
            {{ $event->category_name }}
        </span>
    </a>
    <div class="cs_card_content">
        <ul class="cs_property_features cs_mb_23 list-unstyled">
            <li>
                <span class="cs_primary_color">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 14C17.5523 14 18 13.5523 18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.5523 16.4477 14 17 14Z" fill="currentColor"/>
                        <path d="M17 18C17.5523 18 18 17.5523 18 17C18 16.4477 17.5523 16 17 16C16.4477 16 16 16.4477 16 17C16 17.5523 16.4477 18 17 18Z" fill="currentColor"/>
                    </svg>
                </span>
                <span>{{ optional($event->date)->format('M d, Y') ?? 'No date available' }}</span>

            </li>
            <li>
                <span class="cs_primary_color">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" fill="currentColor"/>
                        <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z" fill="currentColor"/>
                    </svg>
                </span>
                <span>{{ $event->time }}</span>
            </li>
            <li>
                <span class="cs_primary_color">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" fill="currentColor"/>
                    </svg>
                </span>
                <span>{{ $event->venue->name }}</span>
            </li>
        </ul>
        <h3 class="cs_card_title cs_fs_25 cs_semibold cs_mb_17">
            <a href="{{ route('events.show', $event->slug) }}"
               aria-label="Event details page link">{{ $event->title }}</a>
        </h3>
        <p class="cs_card_subtitle mb-0">{{ Str::limit($event->description, 100) }}</p>
        <div class="cs_height_25"></div>
        <a href="{{ route('events.show', $event->slug) }}"
           class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20"
           aria-label="Event details page link">
            <span>View Details</span>
            <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </a>
    </div>
</div>
