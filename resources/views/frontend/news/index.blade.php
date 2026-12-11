@extends('frontend.layouts.app')
@section('title', 'Latest News | Sri Mandir')
@section('meta_keyword', 'Sri Mandir News, Temple News, Religious News, Spiritual Updates')
@section('meta_description', 'Stay updated with the latest temple news, religious events, spiritual updates and announcements from Sri Mandir.')
@section('content')
<style>
    .temple-hero{position:relative;min-height:360px;display:flex;align-items:center;overflow:hidden;background-image:url("{{ asset('assets/frontend/assets/images/banner/GoldenTemple.png') }}");background-size:cover;background-position:center 48%;background-repeat:no-repeat}.hero-overlay{position:absolute;inset:0;background:linear-gradient(90deg,rgba(255,247,235,.92) 0,rgba(255,241,221,.82) 35%,rgba(255,229,190,.2) 68%,rgba(0,0,0,.08) 100%)}
</style>
<section class="temple-hero">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <div class="temple-page-header text-center">
                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 mb-3">
                        <i class="fa fa-om me-2"></i>
                        DIVINE EXPERIENCES
                    </span>
                    <h1 class="fw-bold text-dark mb-3">
                       Sri Mandir 
                        <span class="text-danger">News</span>
                    </h1>
                    <p class="text-muted mx-auto mb-0" style="max-width:720px;">
                       Stay connected with the latest temple news, spiritual updates  and religious announcements.
                </div>
            </div>
        </div>
    </div>
</section>
<div class="news-page">
    <div class="container">
        
        <div class="row">
            @forelse($news as $item)
                <div class="col-lg-4 col-md-6 mb-4">
                    <article class="news-card">
                        <div class="news-image">
                            <a href="{{ route('frontend.news.show', ['slug' => $item->slug]) }}">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy">
                                @else
                                    <img src="{{ asset('assets/frontend/assets/images/news/news-1.jpg') }}" alt="{{ $item->title }}" loading="lazy">
                                @endif
                            </a>
                            <div class="news-date-badge">
                                <i class="fa fa-calendar"></i>
                                {{ $item->created_at->format('d M Y') }}
                            </div>
                        </div>
                        <div class="news-content">
                            <div class="news-meta">
                                <a class="news-temple" href="{{ !empty($item->temple?->slug) ? route('frontend.our-temple.show', $item->temple->slug) : 'javascript:void(0)' }}">
                                    <i class="fa fa-landmark"></i>
                                    {{ $item->temple->name ?? 'Sri Mandir' }}
                                </a>
                                <span class="news-category">
                                    <i class="fa fa-clock-o"></i>
                                    News Update
                                </span>
                            </div>
                            <h3 class="news-title">
                                <a href="{{ route('frontend.news.show', ['slug' => $item->slug]) }}">
                                    {{ $item->title }}
                                </a>
                            </h3>
                            <p class="news-description">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->short_description ?: $item->description), 140) }}
                            </p>
                            <a href="{{ route('frontend.news.show', ['slug' => $item->slug]) }}" class="news-read-more">
                                <span>Read Full Story</span>
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-lg-12">
                    <div class="news-empty-state">
                        <div class="news-empty-icon">
                            <i class="fa fa-newspaper-o"></i>
                        </div>
                        <h4>No News Available</h4>
                        <p>
                            There are currently no news articles available.
                            Please check back later for the latest updates.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>
        @if($news->hasPages())
            <div class="news-pagination">
                <ul class="li-pagination-box">
                    @if($news->onFirstPage())
                        <li class="disabled">
                            <span>
                                <i class="fa fa-angle-left"></i> Previous
                            </span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $news->previousPageUrl() }}">
                                <i class="fa fa-angle-left"></i> Previous
                            </a>
                        </li>
                    @endif
                    @foreach($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                        <li class="{{ $news->currentPage() == $page ? 'active' : '' }}">
                            <a href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach
                    @if($news->hasMorePages())
                        <li>
                            <a href="{{ $news->nextPageUrl() }}">
                                Next <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="disabled">
                            <span>
                                Next <i class="fa fa-angle-right"></i>
                            </span>
                        </li>
                    @endif
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection