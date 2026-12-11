@extends('frontend.layouts.app')
@section('title', 'Sanatan Events')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    .sanatan-page {
        padding: 50px 0;
        background: #f8f9fc;
        min-height: 600px;
    }
    .sanatan-heading {
        margin-bottom: 30px;
    }
    .sanatan-heading h2 {
        font-size: 30px;
        font-weight: 700;
        color: #222;
        margin-bottom: 8px;
    }
    .sanatan-heading p {
        color: #6c757d;
        margin-bottom: 0;
    }
    .sanatan-filter-card {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,.06);
        position: sticky;
        top: 20px;
    }
    .sanatan-filter-card h4 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 22px;
        color: #222;
    }
    .sanatan-filter-group {
        margin-bottom: 22px;
    }
    .sanatan-filter-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    .sanatan-filter-group select {
        width: 100%;
        height: 46px;
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        padding: 0 12px;
        background: #fff;
        color: #444;
        outline: none;
    }
    .sanatan-reset-btn {
        width: 100%;
        border: 0;
        background: #e85d04;
        color: #fff;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        transition: .3s;
    }
    .sanatan-reset-btn:hover {
        background: #c94d00;
        color: #fff;
    }
    .sanatan-results-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .sanatan-results-header h4 {
        font-size: 21px;
        font-weight: 700;
        margin: 0;
        color: #222;
    }
    .sanatan-results-count {
        color: #777;
        font-size: 14px;
    }
    .sanatan-card {
        height: 100%;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(0,0,0,.06);
        transition: transform .3s, box-shadow .3s;
        display: flex;
        flex-direction: column;
    }
    .sanatan-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 28px rgba(0,0,0,.1);
    }
    .sanatan-card-image {
        height: 220px;
        overflow: hidden;
        background: #f1f1f1;
    }
    .sanatan-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s;
    }
    .sanatan-card:hover .sanatan-card-image img {
        transform: scale(1.05);
    }
    .sanatan-card-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0e6;
        color: #e85d04;
        font-size: 48px;
    }
    .sanatan-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .sanatan-event-type {
        display: inline-block;
        align-self: flex-start;
        background: #fff0e6;
        color: #d94f00;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 20px;
        margin-bottom: 12px;
    }
    .sanatan-card-body h5 {
        font-size: 19px;
        font-weight: 700;
        color: #222;
        margin-bottom: 10px;
        line-height: 1.4;
    }
    .sanatan-card-description {
        color: #6c757d;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 15px;
        flex: 1;
    }
    .sanatan-meta {
        border-top: 1px solid #eee;
        padding-top: 14px;
        margin-top: auto;
    }
    .sanatan-meta p {
        font-size: 13px;
        color: #666;
        margin-bottom: 8px;
        overflow-wrap: anywhere;
    }
    .sanatan-meta p:last-child {
        margin-bottom: 0;
    }
    .sanatan-languages {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
        margin-bottom: 15px;
    }
    .sanatan-language-badge {
        background: #f0f2f5;
        color: #555;
        font-size: 11px;
        padding: 5px 8px;
        border-radius: 5px;
    }
    .sanatan-price {
        color: #e85d04;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 15px;
    }
    .sanatan-card-actions {
        display: flex;
        gap: 10px;
    }
    .sanatan-view-btn {
        display: block;
        flex: 1;
        text-align: center;
        background: #e85d04;
        color: #fff;
        text-decoration: none;
        padding: 11px 8px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        transition: .3s;
    }
    .sanatan-view-btn:hover {
        background: #c94d00;
        color: #fff;
    }
    .sanatan-pagination {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 35px;
    }
    .sanatan-pagination nav {
        display: flex;
        justify-content: center;
        width: 100%;
    }
    .sanatan-pagination .pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 7px;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .sanatan-pagination .page-item {
        margin: 0;
    }
    .sanatan-pagination .page-link {
        min-width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        border: 1px solid #e5e7eb;
        border-radius: 7px !important;
        background: #fff;
        color: #444;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: none;
        transition: all .25s ease;
    }
    .sanatan-pagination .page-link:hover {
        background: #fff0e6;
        color: #e85d04;
        border-color: #e85d04;
    }
    .sanatan-pagination .page-item.active .page-link {
        background: #e85d04;
        border-color: #e85d04;
        color: #fff;
        box-shadow: 0 3px 8px rgba(232, 93, 4, .2);
    }
    .sanatan-pagination .page-item.disabled .page-link {
        background: #f5f5f5;
        color: #aaa;
        border-color: #eee;
        cursor: not-allowed;
        pointer-events: none;
    }
    .sanatan-empty {
        background: #fff;
        text-align: center;
        padding: 55px 20px;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(0,0,0,.05);
    }
    .sanatan-empty h5 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .sanatan-empty p {
        color: #777;
        margin-bottom: 0;
    }
    .sanatan-loading {
        opacity: .5;
        pointer-events: none;
    }
    .sanatan-filter-card .select2-container {
        width: 100% !important;
    }
    .sanatan-filter-card .select2-container--default
    .select2-selection--single {
        height: 46px;
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        display: flex;
        align-items: center;
    }
    .sanatan-filter-card .select2-container--default
    .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        padding-right: 30px;
        color: #444;
        line-height: 44px;
    }
    .sanatan-filter-card .select2-container--default
    .select2-selection--single .select2-selection__arrow {
        height: 44px;
        right: 7px;
    }
    .sanatan-filter-card .select2-dropdown {
        border: 1px solid #e1e5eb;
        border-radius: 8px;
        overflow: hidden;
    }
    .sanatan-filter-card .select2-search--dropdown .select2-search__field {
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 5px;
        outline: none;
    }
    .sanatan-filter-card .select2-results__option {
        padding: 9px 12px;
        font-size: 14px;
    }
    @media(max-width:991px) {
        .sanatan-filter-card {
            position: static;
            margin-bottom: 25px;
        }
        .sanatan-page {
            padding: 35px 0;
        }
    }
    @media(max-width:575px) {
        .sanatan-heading h2 {
            font-size: 25px;
        }
        .sanatan-card-image {
            height: 200px;
        }
        .sanatan-card-actions {
            flex-direction: column;
        }
    }
</style>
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
                        Sanatan 
                        <span class="text-danger">Events</span>
                    </h1>
                    <p class="text-muted mx-auto mb-0" style="max-width:720px;">
                       Explore spiritual programs, devotional gatherings and traditional religious events.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="sanatan-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="sanatan-filter-card">
                    <h4>Filter Events</h4>
                    <form id="sanatanFilterForm">
                        <div class="sanatan-filter-group">
                            <label for="language">
                                Select Language
                            </label>
                            <select name="language" id="language">
                                <option value="">
                                    All Languages
                                </option>
                                @foreach($languageOptions as $language)
                                    <option value="{{ $language }}"  {{ request('language') == $language ? 'selected' : '' }} >
                                        {{ $language }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sanatan-filter-group">
                            <label for="program_type">
                                Event Type
                            </label>
                            <select name="program_type" id="program_type">
                                <option value="">
                                    All Event Types
                                </option>
                                @foreach($programTypes as $programType)
                                    <option value="{{ $programType }}" {{ request('program_type') == $programType ? 'selected' : '' }}>
                                        {{ $programType }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sanatan-filter-group">
                            <label for="created_by">
                                Created By
                            </label>
                            <select name="created_by" id="created_by">
                                <option value="">
                                    Search or select user
                                </option>
                                @foreach($creators as $creator)
                                    <option  value="{{ $creator->id }}" {{ request('created_by') == $creator->id ? 'selected' : '' }} >
                                        {{ $creator->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button"  id="resetSanatanFilters" class="sanatan-reset-btn">
                            Reset Filters
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="sanatan-results-header">
                    <h4>Explore Events</h4>
                    <span class="sanatan-results-count" id="sanatanResultsCount">
                        Showing {{ $sanatans->firstItem() ?? 0 }}–{{ $sanatans->lastItem() ?? 0 }}
                        of {{ $sanatans->total() }} events
                    </span>
                </div>
                <div id="sanatanResults">
                    <div class="row g-4" id="sanatanCards">
                        @forelse($sanatans as $sanatan)
                            <div class="col-md-6 col-xl-4 mb-4">
                                <div class="sanatan-card">
                                    <div class="sanatan-card-image">
                                        @if($sanatan->banner_image || $sanatan->image)
                                            <img src="{{ asset('storage/' . ($sanatan->banner_image ?: $sanatan->image)) }}"   alt="{{ $sanatan->name }}" >
                                        @else
                                            <div class="sanatan-card-placeholder">
                                                <i class="fas fa-om"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="sanatan-card-body">
                                        @if($sanatan->program_type)
                                            <span class="sanatan-event-type">
                                                {{ $sanatan->program_type }}
                                            </span>
                                        @endif
                                        <h5>{{ $sanatan->name }}</h5>
                                        <p class="sanatan-card-description">
                                            {{ $sanatan->short_description ?: \Illuminate\Support\Str::limit(strip_tags($sanatan->description ?? ''), 130) }}
                                        </p>
                                        <div class="sanatan-meta">
                                            @if($sanatan->duration)
                                                <p>
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ $sanatan->duration }}
                                                </p>
                                            @endif
                                            <p>
                                                <i class="fa fa-user me-1"></i>
                                                Created by: {{ $sanatan->creator_name ?? 'N/A' }}
                                            </p>
                                            @if(!empty($sanatan->languages))
                                                <div class="sanatan-languages">
                                                    @foreach($sanatan->languages as $language)
                                                        <span class="sanatan-language-badge">
                                                            {{ $language }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        <div class="sanatan-price">
                                            ₹{{ number_format((float) $sanatan->price, 2) }}
                                        </div>
                                        <div class="sanatan-card-actions">
                                            <a href="{{ route('frontend.sanatanevents.buy', $sanatan->slug) }}" class="sanatan-view-btn">
                                                <i class="fa fa-shopping-cart me-1"></i>
                                                Add to Cart
                                            </a>
                                            <a href="{{ route('frontend.sanatanevents.show', $sanatan->slug) }}" class="sanatan-view-btn">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="sanatan-empty">
                                    <h5>No Events Found</h5>
                                    <p>
                                        No Sanatan events are currently available
                                        for the selected filters.
                                    </p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <div class="sanatan-pagination" id="sanatanPagination">
                        @if($sanatans->lastPage() > 1)
                            <nav aria-label="Sanatan Events Pagination">
                                <ul class="pagination">
                                    <li class="page-item {{ $sanatans->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="#" data-page="{{ $sanatans->currentPage() - 1 }}">
                                            &laquo;
                                        </a>
                                    </li>
                                    @for($page = 1; $page <= $sanatans->lastPage(); $page++)
                                        @if($page == 1 || $page == $sanatans->lastPage() ||  abs($page - $sanatans->currentPage()) <= 2 )
                                            <li class="page-item {{ $page == $sanatans->currentPage() ? 'active' : '' }}">
                                                <a class="page-link" href="#"  data-page="{{ $page }}">
                                                    {{ $page }}
                                                </a>
                                            </li>
                                        @elseif($page == $sanatans->currentPage() - 3 ||  $page == $sanatans->currentPage() + 3)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                    @endfor
                                    <li class="page-item {{ !$sanatans->hasMorePages() ? 'disabled' : '' }}">
                                        <a class="page-link"  href="#" data-page="{{ $sanatans->currentPage() + 1 }}" >
                                            &raquo;
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {
    const listingUrl = @json(route('frontend.sanatanevents'));
    let currentRequest = null;
    let requestId = 0;
    $('#language').select2({
        width: '100%',
        placeholder: 'Select Language',
        allowClear: true,
        minimumResultsForSearch: 0
    });
    $('#created_by').select2({
        width: '100%',
        placeholder: 'Search or select user',
        allowClear: true,
        minimumResultsForSearch: 0
    });
    $('#program_type').select2({
        width: '100%',
        placeholder: 'All Event Types',
        allowClear: true,
        minimumResultsForSearch: 0
    });
    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }
    function formatPrice(value) {
        return Number(value || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
    function renderLanguages(languages) {
        if (!Array.isArray(languages) || languages.length === 0) {
            return '';
        }
        return `
            <div class="sanatan-languages">
                ${languages.map(language => `
                    <span class="sanatan-language-badge">
                        ${escapeHtml(language)}
                    </span>
                `).join('')}
            </div>
        `;
    }
    function renderEvents(events) {
        if (!events || events.length === 0) {
            return `
                <div class="col-12">
                    <div class="sanatan-empty">
                        <h5>No Events Found</h5>
                        <p>
                            No Sanatan events are currently available
                            for the selected filters.
                        </p>
                    </div>
                </div>
            `;
        }
        return events.map(event => {
            const image = event.image
                ? `
                    <img
                        src="${escapeHtml(event.image)}"
                        alt="${escapeHtml(event.name)}"
                    >
                `
                : `
                    <div class="sanatan-card-placeholder">
                        <i class="fas fa-om"></i>
                    </div>
                `;
            const eventType = event.program_type
                ? `
                    <span class="sanatan-event-type">
                        ${escapeHtml(event.program_type)}
                    </span>
                `
                : '';
            const duration = event.duration
                ? `
                    <p>
                        <i class="far fa-clock me-1"></i>
                        ${escapeHtml(event.duration)}
                    </p>
                `
                : '';
            const detailUrl = event.detail_url;
            const buyUrl = event.buy_url;
            return `
                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="sanatan-card">
                        <div class="sanatan-card-image">
                            ${image}
                        </div>
                        <div class="sanatan-card-body">
                            ${eventType}
                            <h5>
                               ${escapeHtml(event.name)}
                            </h5>
                            <p class="sanatan-card-description">
                                ${escapeHtml(event.short_description || '')}
                            </p>
                            <div class="sanatan-meta">
                                ${duration}
                                <p>
                                    <i class="fa fa-user me-1"></i>
                                    Created by:
                                    ${escapeHtml(event.creator_name || 'N/A')}
                                </p>
                                ${renderLanguages(event.languages)}
                            </div>
                            <div class="sanatan-price">
                                ₹${formatPrice(event.price)}
                            </div>
                            <div class="sanatan-card-actions">
                                <a   href="${escapeHtml(buyUrl)}" class="sanatan-view-btn">
                                    <i class="fa fa-shopping-cart me-1"></i>
                                    Add to Cart
                                </a>
                                <a href="${escapeHtml(detailUrl)}" class="sanatan-view-btn">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }
    function renderPagination(pagination) {
        if (!pagination || pagination.last_page <= 1) {
            $('#sanatanPagination').html('');
            return;
        }
        let html = `
            <nav aria-label="Sanatan Events Pagination">
                <ul class="pagination">
                    <li class="page-item ${pagination.current_page <= 1 ? 'disabled' : ''}">
                        <a class="page-link"  href="#"  data-page="${pagination.current_page - 1}" >
                            &laquo;
                        </a>
                    </li>
        `;
        for (let page = 1; page <= pagination.last_page; page++) {
            if (page === 1 || page === pagination.last_page || Math.abs(page - pagination.current_page) <= 2) {
                html += `
                    <li class="page-item ${page === pagination.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${page}">
                            ${page}
                        </a>
                    </li>
                `;
            } else if (page === pagination.current_page - 3 || page === pagination.current_page + 3) {
                html += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                `;
            }
        }
        html += `
                <li class="page-item ${pagination.current_page >= pagination.last_page ? 'disabled' : ''}">
                    <a  class="page-link" href="#"  data-page="${pagination.current_page + 1}">
                        &raquo;
                    </a>
                </li>
            </ul>
            </nav>
        `;
        $('#sanatanPagination').html(html);
    }
    function loadEvents(page = 1) {
        const thisRequestId = ++requestId;
        if (currentRequest) {
            currentRequest.abort();
        }
        $('#sanatanResults').addClass('sanatan-loading');
        const request = $.ajax({
            url: listingUrl,
            type: 'GET',
            dataType: 'json',
            data: {
                language: $('#language').val(),
                program_type: $('#program_type').val(),
                created_by: $('#created_by').val(),
                page: page
            },
            success: function (response) {
                if (thisRequestId !== requestId) {
                    return;
                }
                $('#sanatanCards').html(
                    renderEvents(response.events)
                );
                const pagination = response.pagination || {};
                renderPagination(pagination);
                $('#sanatanResultsCount').text(
                    `Showing ${pagination.from || 0}–${pagination.to || 0} of ${pagination.total || 0} events`
                );
            },
            error: function (xhr, status) {
                if (status !== 'abort' && thisRequestId === requestId) {
                    $('#sanatanCards').html(`
                        <div class="col-12">
                            <div class="sanatan-empty">
                                <h5>Unable to Load Events</h5>
                                <p>
                                    Please refresh the page and try again.
                                </p>
                            </div>
                        </div>
                    `);
                    $('#sanatanPagination').html('');
                }
            },
            complete: function () {
                if (thisRequestId === requestId) {
                    $('#sanatanResults').removeClass('sanatan-loading');
                    currentRequest = null;
                }
            }
        });
        currentRequest = request;
    }
    $('#language, #program_type, #created_by').on('change', function () {
        loadEvents(1);
    });
    $('#resetSanatanFilters').on('click', function () {
        $('#language').val('').trigger('change.select2');
        $('#program_type').val('').trigger('change.select2');
        $('#created_by').val('').trigger('change.select2');
        loadEvents(1);
    });
    $(document).on(
        'click',
        '#sanatanPagination a[data-page]',
        function (event) {
            event.preventDefault();
            if ($(this).closest('.page-item').hasClass('disabled')) {
                return;
            }
            const page = parseInt(
                $(this).attr('data-page'),
                10
            );
            if (!isNaN(page) && page > 0) {
                loadEvents(page);
            }
        }
    );
});
</script>
@endpush