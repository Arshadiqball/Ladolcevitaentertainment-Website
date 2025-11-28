{{-- resources/views/components/blog-card.blade.php --}}
@props(['post'])

<article class="cs_post cs_style_1">
    <a href="{{ route('blog.show', $post->slug) }}"
       aria-label="Post details page link"
       class="cs_post_thumbnail cs_radius_10 cs_mb_12 overflow-hidden">
        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}">
    </a>
    <div class="cs_post_content">
        <div class="cs_post_meta">
            <span class="cs_reading_time">{{ $post->reading_time }} min read</span>
        </div>
        <h3 class="cs_post_title cs_fs_31 cs_semibold cs_mb_19">
            <a href="{{ route('blog.show', $post->slug) }}"
               aria-label="Post details page link">{{ $post->title }}</a>
        </h3>
        <a href="{{ route('blog.show', $post->slug) }}"
           class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20"
           aria-label="Post details page link">
            <span>View Details</span>
        </a>
    </div>
</article>
