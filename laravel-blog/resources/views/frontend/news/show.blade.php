@extends('frontend.frontlayout.app')

@section('title', $post->title)
@section('meta_description', \Illuminate\Support\Str::limit($post->content, 150))

@section('content')

    <section id="news-detail" class="news-detail section">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-8">
                    <article
                        style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">

                        <!-- Post Image -->
                        <div class="post-img">
                            @php
                                $img = $post->image
                                    ? asset('storage/' . $post->image)
                                    : asset('college/assets/img/placeholder-thumb.jpg');
                            @endphp
                            <img src="{{ $img }}" alt="{{ $post->title }}" class="img-fluid ms-5"
                                style="height: 400px; object-fit: fill
                                ; border-radius: 8px;">
                        </div>
                        <!-- Post Title -->
                        <h2 class="fw-semibold ms-5 my-1">{{ $post->title }}</h2>

                        <div class="d-flex align-items-center ms-5 ">
                            <span class="text-muted">{{ $post->created_at->format('F j, Y') }}</span>
                            <span class="text-muted ms-2">by</span>
                            <a href="#" class="text-primary ms-2">{{ $post->author }}</a>
                        </div>
                        <div class="post-content ms-5">
                            {!! $post->content !!}
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

@endsection
