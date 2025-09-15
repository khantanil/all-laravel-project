@extends('frontend.frontlayout.app')

@section('title', 'All News - College Bootstrap Template')
@section('meta_description', 'News page of the College template integrated with Laravel')



@section('content')
<!-- News Hero Section -->

<section id="news-hero" class="news-hero section" >
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-4">

      <!-- Main Content Area -->
      <div class="col-lg-8">
        <div class="row g-4">

          @forelse($secondary as $post)
            <div class="col-md-6">
              <article class="secondary-post" data-aos="fade-up">
                <div class="post-image">
                  @php
                    $img = $post->image ? asset('storage/'.$post->image) : asset('college/assets/img/placeholder.jpg');
                  @endphp
                  <a href="{{ route('front.news.show',$post->slug) }}">
                    <img src="{{ $img }}" alt="{{ $post->title }}" class="img-fluid"
                         style="height: 350px; width:100%; object-fit: fill;">
                  </a>
                </div>

                <div class="post-content mt-3">
                  <div class="post-meta d-flex align-items-center gap-3">
                    <span class="badge bg-dark">
                      {{ $post->category->name ?? 'General' }}
                    </span>
                    <span class="text-muted small">
                      {{ $post->created_at->format('m/d/Y') }}
                    </span>
                  </div>

                  <h3 class="post-title mt-2">
                    <a href="{{ route('front.news.show',$post) }}" class="text-decoration-none">
                      {{ $post->title }}
                    </a>
                  </h3>

                  <div class="post-author small text-muted">
                    by <a href="#" class="text-primary text-decoration-none">{{ $post->author }}</a>
                  </div>
                </div>
              </article>
            </div>
          @empty
            <p>No blog posts found.</p>
          @endforelse

        </div>
      </div>
      <!-- End Main Content Area -->

      <!-- Sidebar with Tabs -->
      <div class="col-lg-4">
        <div class="news-tabs" data-aos="fade-up" data-aos-delay="200">

          <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#top-stories" type="button">
                Top stories
              </button>
            </li>
          </ul>

          <div class="tab-content">
            <!-- Top Stories Tab -->
            <div class="tab-pane fade show active" id="top-stories">
              @forelse($topStories as $post)
                <article class="tab-post py-3 border-bottom">
                  <div class="row g-0 align-items-center">
                    <div class="col-4 pe-3">
                      @php
                        $img = $post->image ? asset('storage/'.$post->image) : asset('college/assets/img/placeholder-thumb.jpg');
                      @endphp
                      <a href="{{ route('front.news.show', $post) }}">
                        <img src="{{ $img }}" alt="{{ $post->title }}" class="img-fluid"
                             style="height: 100px; width:100%; object-fit: fill;">
                      </a>
                    </div>
                    <div class="col-8">
                      <div class="post-content">
                        <span class="badge bg-secondary">
                          {{ $post->category->name ?? 'General' }}
                        </span>
                        <h4 class="post-title my-1">
                          <a class="text-decoration-none" href="{{ route('front.news.show', $post) }}">
                            {{ \Illuminate\Support\Str::limit($post->title, 70) }}
                          </a>
                        </h4>
                        <div class="post-author small text-muted">
                          by <a href="#" class="text-decoration-none">{{ $post->author }}</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </article>
              @empty
                <p class="mt-3">No top stories found.</p>
              @endforelse
            </div>
          </div>

        </div>
      </div>
      <!-- End Sidebar -->

    </div>
  </div>
</section>
<!-- /News Hero Section -->

<section id="news-posts" class="news-posts section">
    <div class="container">
        <div class="row g-4">
  @forelse($latestPosts as $post)
    <div class="col-xl-4 col-md-6" data-aos="fade-up">
      <article style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">

        {{-- Image --}}
        <div class="post-img mb-3">
          @php
            $img = $post->image 
              ? asset('storage/'.$post->image) 
              : asset('college/assets/img/placeholder-thumb.jpg');
          @endphp
          <a href="{{ route('front.news.show', $post) }}">
            <img src="{{ $img }}" alt="{{ $post->title }}" class="img-fluid w-100"
                 style="height: 300px; object-fit: contain; border-radius: 8px;">
          </a>
        </div>

        {{-- Category --}}
        <div class="d-flex align-items-center mb-2">
          <span class="category text-muted fw-bold fs-5 fst-italic">
            {{ $post->category->name ?? 'General' }}
          </span>
        </div>

        {{-- Title --}}
        <h5 class="fw-semibold mb-2">
          <a href="{{ route('front.news.show', $post) }}" style="text-decoration: none; color: #000;">
            {{ \Illuminate\Support\Str::limit($post->title, 60) }}
          </a>
        </h5>

        {{-- Author --}}
        <p class="mb-0 text-muted" style="font-size: 14px;">
          by <span class="fw-bold text-primary">{{ $post->author }}</span>
        </p>

      </article>
    </div>
  @empty
    <p>No blog posts found.</p>
  @endforelse
</div>

    </div>
</section>

@endsection
