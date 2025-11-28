{{-- resources/views/pages/blog/show.blade.php --}}
@extends('layouts.app')

@section('title', $post->meta_title ?? $post->title . ' - La Dolce Vita')
@section('meta_description', $post->meta_description ?? $post->excerpt)

@section('content')
    {{-- Post Header --}}
    <section class="cs_page_heading cs_bg_filed" data-src="{{ asset($post->featured_image) }}">
        <div class="container">
            <div class="cs_page_heading_in">
                <h1 class="cs_page_heading_title cs_fs_61 gold-text" data-aos="fade-down">
                    {{ $post->title }}
                </h1>
                <ol class="breadcrumb cs_fs_18 cs_white_color">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($post->title, 30) }}</li>
                </ol>
            </div>
        </div>
    </section>

    {{-- Post Content --}}
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    {{-- Post Meta --}}
                    <div class="cs_post_meta_wrapper d-flex align-items-center gap-4 mb-4">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa fa-user cs_primary_color"></i>
                            <span>{{ $post->author->name }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa fa-calendar cs_primary_color"></i>
                            <span>{{ $post->published_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa fa-clock cs_primary_color"></i>
                            <span>{{ $post->reading_time }} min read</span>
                        </div>
                    </div>

                    {{-- Featured Image --}}
                    <div class="cs_post_featured_image cs_radius_20 overflow-hidden mb-5">
                        <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" class="w-100">
                    </div>

                    {{-- Post Content --}}
                    <div class="cs_post_content cs_fs_18">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    {{-- Share Buttons --}}
                    <div class="cs_share_buttons cs_radius_20 p-4 mt-5">
                        <h4 class="cs_fs_25 cs_semibold mb-3">Share This Article</h4>
                        <div class="d-flex gap-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="cs_social_btn cs_primary_bg cs_white_color cs_radius_10">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}"
                               target="_blank"
                               class="cs_social_btn cs_primary_bg cs_white_color cs_radius_10">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="cs_social_btn cs_primary_bg cs_white_color cs_radius_10">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_80"></div>

        {{-- Related Posts --}}
        @if($relatedPosts->count() > 0)
            <div class="container">
                <h2 class="cs_fs_49 cs_semibold gold-text text-center mb-5">Related Articles</h2>
                <div class="row cs_gap_y_30">
                    @foreach($relatedPosts as $relatedPost)
                        <div class="col-lg-4 col-md-6">
                            <x-blog-card :post="$relatedPost" />
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="cs_height_140 cs_height_lg_80"></div>
        @endif
    </section>
@endsection
