{{-- resources/views/pages/blog/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Blog - La Dolce Vita')
@section('meta_description', 'Read the latest news, tips, and stories from La Dolce Vita')

@section('content')
    {{-- Hero Section --}}
    <section class="cs_page_heading cs_bg_filed" data-src="{{ asset('assets/img/Day2-0342.jpg') }}">
        <div class="container">
            <div class="cs_page_heading_in">
                <h1 class="cs_page_heading_title cs_fs_61 gold-text" data-aos="fade-down">
                    Our Blog
                </h1>
                <ol class="breadcrumb cs_fs_18 cs_white_color">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Blog</li>
                </ol>
            </div>
        </div>
    </section>

    {{-- Blog Posts --}}
    <section class="cs_gray2_bg">
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            {{-- Search --}}
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6">
                    <form action="{{ route('blog.index') }}" method="GET">
                        <div class="cs_search_form position-relative">
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search articles..."
                                   class="cs_form_field cs_radius_20 pe-5">
                            <button type="submit" class="cs_search_btn position-absolute">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($posts->count() > 0)
                <div class="row cs_gap_y_30">
                    @foreach($posts as $post)
                        <div class="col-lg-4 col-md-6">
                            <x-blog-card :post="$post" />
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="cs_height_50"></div>
                <div class="d-flex justify-content-center">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <h3>No articles found</h3>
                    <p>Try a different search term</p>
                </div>
            @endif
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection
