@extends('layouts.app')

@section('title', ($page->meta_title ?: $page->heading) . ' | Grih Shree & Pihu Jewel')
@section('meta_description', $page->meta_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $page->short_description), 155))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}" />
@endpush

@section('content')
  <section class="common-policies-secA">
    <div class="container-fluid">
      <div class="banner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <ol>
            <li>
              <a href="{{ route('home') }}">Home</a>
              <i class="fa-solid fa-chevron-right"></i>
            </li>
            <li aria-current="page">{{ $page->heading }}</li>
          </ol>
        </nav>
        <div class="heading">
          <h1>{{ $page->heading }}</h1>
          @if($page->short_description)
            <p>{{ $page->short_description }}</p>
          @endif
        </div>
      </div>
    </div>
  </section>

  <section class="common-policies-secB">
    <div class="container-fluid">
      @if($navPages->count() > 1)
        <nav class="policy-nav" aria-label="Policy pages">
          @foreach($navPages as $p)
            <a href="{{ route('page.show', $p->slug) }}" class="{{ $p->id === $page->id ? 'active' : '' }}">{{ $p->heading }}</a>
          @endforeach
        </nav>
      @endif

      <div class="website-content">
        <p class="last-updated"><strong>Last updated:</strong> {{ $page->updated_at->format('d F Y') }}</p>

        {!! $page->renderedContent($general) !!}

        <div class="policy-help">
          <div>
            <h4>Still Have a Question?</h4>
            <p>Our team usually replies within one business day.</p>
          </div>
          <a href="{{ route('contact') }}" class="btn btn-white">Contact Us</a>
        </div>
      </div>
    </div>
  </section>
@endsection