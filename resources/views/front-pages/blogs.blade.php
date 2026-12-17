@extends('layouts.app')

@section('title', 'Blog | Grih Shree & Pihu Jewel')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/blogs/blogs.css') }}" />
@endpush

@php
  $siteName = 'Grih Shree & Pihu Jewel';

  $card = fn($b) => [
    'img_url' => $b->image_url,
    'alt'     => $b->title,
    'brand'   => $b->author ?: $siteName,
    'cat'     => $b->category ?: 'Stories',
    'title'   => $b->title,
    'text'    => $b->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $b->content), 110),
    'url'     => route('blog.show', $b->slug),
    'date'    => $b->display_date,
  ];

  // tab 1 = all, then one tab per category found on this page
  $tabs = [['All Stories', $posts]];
  foreach ($posts->groupBy(fn($b) => $b->category ?: 'Stories') as $label => $items) {
    $tabs[] = [$label, $items];
  }
@endphp

@section('content')
  {{-- ================= BANNER ================= --}}
  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Blog</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Stories &amp; Inspiration</span>
          <h1 class="banner-title">Ideas, Inspiration &amp; Everything Beautiful</h1>
          <p class="banner-desc">
            Explore thoughtful ideas for beautiful living, jewellery styling, meaningful gifting and the little
            details that make every occasion special.
          </p>
        </div>

        <div class="banner-visual">
          <figure class="vis-main">
            <img src="{{ asset('assets/images/home/banner2.jpg') }}" alt="Grih Shree home and living" />
            <span class="vis-tag"><i></i>Grih Shree</span>
          </figure>
          <figure class="vis-sub">
            <img src="{{ asset('assets/images/home/jewellery.jpg') }}" alt="Pihu Jewel jewellery" />
            <span class="vis-tag"><i></i>Pihu Jewel</span>
          </figure>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= A : FEATURED STORY ================= --}}
  @if($featured)
    <section class="blog-secA">
      <div class="container">
        <div class="heading">
          <span>Editor's Pick</span>
          <h3>Stories Worth <span>Discovering</span></h3>
        </div>

        <article class="feat_story">
          <a href="{{ route('blog.show', $featured->slug) }}" class="fs-media">
            <img src="{{ $featured->image_url }}" alt="{{ $featured->title }}" />
            <span class="fs-badge">Featured</span>
          </a>

          <div class="fs-card">
            @if($featured->category)<span class="fs-cat">{{ $featured->category }}</span>@endif
            <h2><a href="{{ route('blog.show', $featured->slug) }}">{{ $featured->title }}</a></h2>
            <p>{{ $featured->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $featured->content), 180) }}</p>

            <ul class="fs-meta">
              <li>
                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                <time datetime="{{ $featured->display_date->format('Y-m-d') }}">{{ $featured->display_date->format('d M Y') }}</time>
              </li>
              <li>
                <i class="fa-solid fa-gem" aria-hidden="true"></i> {{ $featured->author ?: $siteName }}
              </li>
            </ul>

            <a href="{{ route('blog.show', $featured->slug) }}" class="btn btn-primary">
              Read Article <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
          </div>
        </article>
      </div>
    </section>
  @endif

  {{-- ================= B : CATEGORIES + LATEST ARTICLES ================= --}}
  @if($posts->isNotEmpty())
    <section class="blog-secB" id="latestStories">
      <div class="container">
        <div class="heading">
          <span>Explore Our Stories</span>
          <h3>Find Inspiration for <span>Every Interest</span></h3>
        </div>

        @if(count($tabs) > 2)
          <ul class="tab-nav">
            @foreach($tabs as $n => [$label, $items])
              <li data-tab="{{ $n + 1 }}" class="{{ $loop->first ? 'active' : '' }}">{{ $label }}</li>
            @endforeach
          </ul>
        @endif

        <div class="tab-nav-content">
          @foreach($tabs as $n => [$label, $items])
            @continue(count($tabs) <= 2 && !$loop->first)
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $n + 1 }}">
              <div class="story-grid">
                @foreach($items as $b)
                  @include('partials.story-card', ['s' => $card($b)])
                @endforeach
              </div>
            </div>
          @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($posts->hasPages())
          <nav class="story-pager" aria-label="Blog pagination">
            <ul>
              <li>
                @if($posts->onFirstPage())
                  <span class="pg pg-nav is-disabled" aria-disabled="true">
                    <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
                    <span class="pg-txt">Previous</span>
                  </span>
                @else
                  <a href="{{ $posts->previousPageUrl() }}" class="pg pg-nav" rel="prev">
                    <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
                    <span class="pg-txt">Previous</span>
                  </a>
                @endif
              </li>

              @foreach(range(1, $posts->lastPage()) as $page)
                <li>
                  <a href="{{ $posts->url($page) }}" class="pg {{ $page === $posts->currentPage() ? 'is-current' : '' }}"
                    @if($page === $posts->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                </li>
              @endforeach

              <li>
                @if($posts->hasMorePages())
                  <a href="{{ $posts->nextPageUrl() }}" class="pg pg-nav" rel="next">
                    <span class="pg-txt">Next</span>
                    <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                  </a>
                @else
                  <span class="pg pg-nav is-disabled" aria-disabled="true">
                    <span class="pg-txt">Next</span>
                    <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                  </span>
                @endif
              </li>
            </ul>
          </nav>
        @endif
      </div>
    </section>
  @endif

  {{-- ================= NEWSLETTER ================= --}}
  @include('partials.newsletter', [
    'nlEyebrow' => 'Join Our Journal',
    'nlTitle'   => 'Stay Inspired',
    'nlText'    => 'Get fresh ideas, styling inspiration and thoughtful discoveries delivered to your inbox.',
  ])
@endsection