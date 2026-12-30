@extends('frontend.layouts.app')
@section('title', 'Explore Temples')
@section('meta_keyword', 'Temples, Hindu Temples, Famous Temples, India Temples')
@section('meta_description', 'Discover sacred temples across India. Explore temple details, locations and book online pujas.')
@section('content')
<style>
    .temple-directory {
        background: #faf9fc;
        min-height: 600px;
        
    }
    .temple-page-header {
        margin-bottom: 35px;
    }
    .temple-page-header h1 {
        font-size: 38px;
    }
    /* Filter Sidebar */
    .temple-filter-card {
        background: #fff;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        position: sticky;
        top: 100px;
    }
    .temple-filter-heading {
        font-size: 19px;
        font-weight: 700;
        color: #610233;
    }
    .temple-filter-label {
        font-size: 13px;
        font-weight: 600;
        color: #51475c;
        margin-bottom: 8px;
    }
    .temple-filter-card .form-control,
    .temple-filter-card .form-select {
        min-height: 43px;
        border: 1px solid #e8e4ec;
        border-radius: 9px;
        font-size: 13px;
        box-shadow: none;
    }
    .temple-filter-card .form-control:focus,
    .temple-filter-card .form-select:focus {
        border-color: #610233;
    }
    .temple-filter-section {
        margin-bottom: 21px;
    }
    .temple-clear-filter {
        border: 1px solid #610233;
        color: #610233;
        background: #fff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        padding: 10px;
        transition: .3s;
    }
    .temple-clear-filter:hover {
        background: #610233;
        color: #fff;
    }
    /* Temple Cards */
    .temple-directory-card {
        border: 1px solid #f0edf2;
        transition: all .3s ease;
    }
    .temple-directory-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,.09) !important;
    }
    .temple-directory-image {
        height: 210px;
        background: #f1edf3;
    }
    .temple-directory-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }
    .temple-directory-card:hover .temple-directory-image img {
        transform: scale(1.05);
    }
    .temple-verified-badge {
        position: absolute;
        top: 13px;
        right: 13px;
        background: #fff;
        color: #159957;
        border-radius: 30px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 700;
        z-index: 2;
    }
    .temple-directory-title {
        font-size: 17px;
        font-weight: 700;
        line-height: 1.5;
        min-height: 48px;
    }
    .temple-directory-title a {
        color: #292333;
        text-decoration: none;
    }
    .temple-directory-title a:hover {
        color: #610233;
    }
    .temple-directory-location {
        color: #77717f;
        font-size: 13px;
        min-height: 20px;
    }
    .temple-directory-button {
        color: #610233;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }
    .temple-button-icon {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f3;
        border-radius: 50%;
    }
    .temple-empty-state {
        padding: 65px 20px;
    }
    .temple-empty-icon {
        font-size: 45px;
        color: #610233;
    }
    /* Pagination */
    .temple-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .temple-page-button {
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border: 1px solid #e8e3ec;
        border-radius: 8px;
        background: #fff;
        color: #4b4354;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
    }
    .temple-page-button.is-active {
        background: #610233;
        color: #fff;
        border-color: #610233;
    }
    .temple-page-button.is-disabled {
        opacity: .45;
        pointer-events: none;
    }
    .temple-page-dots {
        color: #888;
    }
    .temple-loading {
        opacity: .45;
        pointer-events: none;
    }
    @media(max-width: 991px) {
        .temple-filter-card {
            position: static;
            margin-bottom: 25px;
        }
        .temple-page-header h1 {
            font-size: 29px;
        }
    }
    .temple-hero{position:relative;min-height:360px;display:flex;align-items:center;overflow:hidden;background-image:url("{{ asset('assets/frontend/assets/images/banner/GoldenTemple.png') }}");background-size:cover;background-position:center 48%;background-repeat:no-repeat}.hero-overlay{position:absolute;inset:0;background:linear-gradient(90deg,rgba(255,247,235,.92) 0,rgba(255,241,221,.82) 35%,rgba(255,229,190,.2) 68%,rgba(0,0,0,.08) 100%)}
</style>
<section class="temple-hero">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <div class="temple-page-header text-center">
                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 mb-3">
                        <i class="fa fa-om me-2"></i>
                        DIVINE DESTINATIONS
                    </span>
                    <h1 class="fw-bold  mb-3">
                        Explore Sacred
                        <span class="text-danger">Temples</span>
                    </h1>
                    <p class="text-white mx-auto mb-0" style="max-width:720px;">
                        Discover India's sacred temples, explore their spiritual
                        significance and connect with divine traditions.
                        Find your temple and experience the blessings of devotion.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="temple-directory py-5">
    <div class="container">
        
        <!-- Main Layout -->
        <div class="row g-4">
            <!-- LEFT FILTER SIDEBAR -->
            <div class="col-lg-3 col-md-4">
                <div class="temple-filter-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="temple-filter-heading mb-0">
                            <i class="fa fa-sliders text-danger me-2"></i>
                            Filters
                        </h5>
                        <button type="button" class="btn btn-link text-danger text-decoration-none p-0 small" id="clearTempleFilters">
                            Clear All
                        </button>
                    </div>
                    <div class="temple-filter-section">
                        <label class="temple-filter-label">
                            Search Temple
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fa fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control"  id="templeSearch"  placeholder="Enter temple name...">
                        </div>
                    </div>
                    <div class="temple-filter-section">
                        <label class="temple-filter-label">
                            <i class="fa fa-om text-danger me-1"></i>
                            Select Deity / God
                        </label>
                        <select class="form-select" id="templeDeity">
                            <option value="">All Deities / Gods</option>
                            @foreach($deities as $deity)
                                <option value="{{ $deity->id }}">
                                    {{ $deity->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="temple-filter-section">
                        <label class="temple-filter-label">
                            <i class="fa fa-globe text-danger me-1"></i>
                            Country
                        </label>
                        <select class="form-select" id="templeCountry">
                            <option value="">All Countries</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}">
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="temple-filter-section">
                        <label class="temple-filter-label">
                            <i class="fa fa-map text-danger me-1"></i>
                            State
                        </label>
                        <select class="form-select" id="templeState" disabled>
                            <option value="">All States</option>
                        </select>
                    </div>
                    <div class="temple-filter-section">
                        <label class="temple-filter-label">
                            <i class="fa fa-map-marker text-danger me-1"></i>
                            City
                        </label>
                        <select class="form-select" id="templeCity" disabled>
                            <option value="">All Cities</option>
                        </select>
                    </div>
                    <hr>
                    <div class="temple-filter-section mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="hidden" id="verifiedTemples"   value="1">
                            <label class="form-check-label small" for="verifiedTemples">
                                Show Verified Temples Only
                            </label>
                        </div>
                    </div>
                    <button type="button"  class="temple-clear-filter w-100" id="clearTempleFiltersBottom">
                        <i class="fa fa-refresh me-2"></i>
                        Reset Filters
                    </button>
                </div>
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <div>
                        <h5 class="card-title font-weight-bold mb-3">
                            Sacred Temples
                        </h5>
                        <p class="text-muted small mb-0" id="templeResultCount">
                            Showing
                            {{ $temples->firstItem() ?? 0 }}
                            to
                            {{ $temples->lastItem() ?? 0 }}
                            of
                            {{ $temples->total() }}
                            temples
                        </p>
                    </div>
                    <div class="small text-muted">
                        <i class="fa fa-map-marker text-danger me-1"></i>
                        Discover Divine Places
                    </div>
                </div>
                <div id="templeResults">
                    <div class="row g-4">
                        @forelse($temples as $temple)
                            <div class="col-xl-4 col-lg-6 col-md-12 col-sm-6 mb-4">
                                <div class="temple-directory-card h-100 bg-white rounded-4 shadow-sm overflow-hidden">
                                    <div class="temple-directory-image position-relative overflow-hidden">
                                        <a href="{{ route('frontend.our-temple.show', $temple->slug) }}">
                                            <img src="{{ $temple->main_image
                                                ? asset('storage/' . $temple->main_image)
                                                : asset('assets/frontend/assets/images/temple-placeholder.jpg') }}"
                                                alt="{{ $temple->name }}"
                                                loading="lazy">
                                        </a>
                                        @if($temple->is_verified)
                                            <span class="temple-verified-badge">
                                                <i class="fa fa-check-circle me-1"></i>
                                                Verified
                                            </span>
                                        @endif
                                    </div>
                                    <div class="temple-directory-content p-3 p-lg-4">
                                        <h3 class="temple-directory-title">
                                            <a href="{{ route('frontend.our-temple.show', $temple->slug) }}">
                                                {{ $temple->name }}
                                            </a>
                                        </h3>
                                        <div class="temple-directory-location mb-3">
                                            <i class="fa fa-map-marker text-danger me-2"></i> &nbsp;
                                             {{ $temple->city->name ?? '' }}
                                            @if($temple->city && $temple->state)
                                                ,
                                            @endif
                                             {{ $temple->state->name ?? '' }}
                                        </div>
                                        <div class="border-top pt-3">
                                            <a href="{{ route('frontend.our-temple.show', $temple->slug) }}"
                                                class="temple-directory-button d-flex align-items-center justify-content-between">
                                                <span>Explore Temple</span>
                                                <span class="temple-button-icon">
                                                    <i class="fa fa-arrow-right"></i>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="temple-empty-state text-center bg-white rounded-4 shadow-sm">
                                    <div class="temple-empty-icon mb-3">
                                        <i class="fa fa-university"></i>
                                    </div>
                                    <h4 class="fw-bold text-dark">
                                        No Temples Available
                                    </h4>
                                    <p class="text-muted mb-0">
                                        We are currently updating our temple directory.
                                        Please check back soon.
                                    </p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="temple-pagination-wrapper mt-5">
                    <div class="temple-pagination-info text-center mb-3" id="templePaginationInfo">
                        Showing
                        {{ $temples->firstItem() ?? 0 }}
                        to
                        {{ $temples->lastItem() ?? 0 }}
                        of
                        {{ $temples->total() }}
                        temples
                    </div>
                    <nav class="temple-pagination"  id="templePagination"  aria-label="Temple pagination">
                        @if($temples->lastPage() > 1)
                            @php
                                $currentPage = $temples->currentPage();
                                $lastPage = $temples->lastPage();
                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($lastPage, $currentPage + 2);
                            @endphp
                            <button type="button" class="temple-page-button {{ $temples->onFirstPage() ? 'is-disabled' : '' }}"
                                data-page="{{ $currentPage - 1 }}"  {{ $temples->onFirstPage() ? 'disabled' : '' }}>
                                <i class="fa fa-angle-left"></i>
                                Previous
                            </button>
                            @for($page = $startPage; $page <= $endPage; $page++)
                                <button type="button"   class="temple-page-button {{ $page === $currentPage ? 'is-active' : '' }}"
                                    data-page="{{ $page }}">
                                    {{ $page }}
                                </button>
                            @endfor
                            <button type="button" class="temple-page-button {{ !$temples->hasMorePages() ? 'is-disabled' : '' }}"
                                data-page="{{ $currentPage + 1 }}"
                                {{ !$temples->hasMorePages() ? 'disabled' : '' }}>
                                Next
                                <i class="fa fa-angle-right"></i>
                            </button>
                        @endif
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const endpoint = @json(url()->current());
    const country = document.getElementById('templeCountry');
    const state = document.getElementById('templeState');
    const city = document.getElementById('templeCity');
    const deity = document.getElementById('templeDeity');
    const search = document.getElementById('templeSearch');
    const verified = document.getElementById('verifiedTemples');
    const results = document.getElementById('templeResults');
    const resultCount = document.getElementById('templeResultCount');
    const paginationInfo = document.getElementById('templePaginationInfo');
    const pagination = document.getElementById('templePagination');
    let searchTimer;
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }
    async function loadOptions(type, parentId) {
        const params = new URLSearchParams();
        params.append('filter_options', type);
        if (type === 'states') {
            params.append('country_id', parentId);
        }
        if (type === 'cities') {
            params.append('state_id', parentId);
        }
        const response = await fetch(endpoint + '?' + params.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        if (!response.ok) {
            throw new Error('Unable to load filter options.');
        }
        return await response.json();
    }
    function populateDropdown(element, items, defaultText) {
        element.innerHTML = '';
        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.textContent = defaultText;
        element.appendChild(defaultOption);
        items.forEach(function (item) {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            element.appendChild(option);
        });
    }
    country.addEventListener('change', async function () {
        populateDropdown(state, [], 'All States');
        populateDropdown(city, [], 'All Cities');
        state.disabled = true;
        city.disabled = true;
        if (this.value) {
            try {
                const states = await loadOptions('states', this.value);
                populateDropdown(state, states, 'All States');
                state.disabled = false;
            } catch (error) {
                console.error(error);
            }
        }
        loadTemples(1);
    });
    state.addEventListener('change', async function () {
        populateDropdown(city, [], 'All Cities');
        city.disabled = true;
        if (this.value) {
            try {
                const cities = await loadOptions('cities', this.value);
                populateDropdown(city, cities, 'All Cities');
                city.disabled = false;
            } catch (error) {
                console.error(error);
            }
        }
        loadTemples(1);
    });
    city.addEventListener('change', function () {
        loadTemples(1);
    });
    deity.addEventListener('change', function () {
        loadTemples(1);
    });
    verified.addEventListener('change', function () {
        loadTemples(1);
    });
    search.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadTemples(1);
        }, 400);
    });
    function getFilters(page) {
        const params = new URLSearchParams();
        params.append('page', page);
        if (country.value) {
            params.append('country_id', country.value);
        }
        if (state.value) {
            params.append('state_id', state.value);
        }
        if (city.value) {
            params.append('city_id', city.value);
        }
        if (search.value.trim()) {
            params.append('search', search.value.trim());
        }
        if (verified.checked) {
            params.append('verified', '1');
        }
        if (deity.value) {
            params.append('deity_id', deity.value);
        }
        return params;
    }
    function renderTemples(temples) {
        if (!temples.length) {
            results.innerHTML = `
                <div class="row">
                    <div class="col-12">
                        <div class="temple-empty-state text-center bg-white rounded-4 shadow-sm">
                            <div class="temple-empty-icon mb-3">
                                <i class="fa fa-university"></i>
                            </div>
                            <h4 class="fw-bold text-dark">
                                No Temples Found
                            </h4>
                            <p class="text-muted mb-0">
                                Try changing your filters to find more temples.
                            </p>
                        </div>
                    </div>
                </div>
            `;
            return;
        }
        let html = '<div class="row g-4">';
        temples.forEach(function (temple) {
            const name = escapeHtml(temple.name);
            const image = escapeHtml(temple.image);
            const url = escapeHtml(temple.url);
            const location = [
                temple.city,
                temple.state
            ].filter(Boolean).map(escapeHtml).join(', ');
            html += `
                <div class="col-xl-4 col-lg-6 col-md-12 col-sm-6 mb-4">
                    <div class="temple-directory-card h-100 bg-white rounded-4 shadow-sm overflow-hidden">
                        <div class="temple-directory-image position-relative overflow-hidden">
                            <a href="${url}">
                                <img src="${image}"
                                    alt="${name}"
                                    loading="lazy">
                            </a>
                            ${temple.is_verified ? `
                                <span class="temple-verified-badge">
                                    <i class="fa fa-check-circle me-1"></i>
                                    Verified
                                </span>
                            ` : ''}
                        </div>
                        <div class="temple-directory-content p-3 p-lg-4">
                            <h3 class="temple-directory-title">
                                <a href="${url}">
                                    ${name}
                                </a>
                            </h3>
                            <div class="temple-directory-location mb-3">
                                <i class="fa fa-map-marker text-danger me-2"></i>
                                ${location}
                            </div>
                            <div class="border-top pt-3">
                                <a href="${url}"
                                    class="temple-directory-button d-flex align-items-center justify-content-between">
                                    <span>Explore Temple</span>
                                    <span class="temple-button-icon">
                                        <i class="fa fa-arrow-right"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        results.innerHTML = html;
    }
    function renderPagination(data) {
        const current = data.current_page;
        const last = data.last_page;
        pagination.innerHTML = '';
        if (last <= 1) {
            return;
        }
        function addButton(label, page, active = false, disabled = false) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'temple-page-button';
            if (active) {
                button.classList.add('is-active');
            }
            if (disabled) {
                button.classList.add('is-disabled');
            }
            button.disabled = disabled;
            button.dataset.page = page;
            button.innerHTML = label;
            pagination.appendChild(button);
        }
        addButton(
            '<i class="fa fa-angle-left"></i> Previous',
            current - 1,
            false,
            current === 1
        );
        const start = Math.max(1, current - 2);
        const end = Math.min(last, current + 2);
        if (start > 1) {
            addButton('1', 1);
            if (start > 2) {
                const dots = document.createElement('span');
                dots.className = 'temple-page-dots';
                dots.textContent = '...';
                pagination.appendChild(dots);
            }
        }
        for (let page = start; page <= end; page++) {
            addButton(String(page),page,page === current);
        }
        if (end < last) {
            if (end < last - 1) {
                const dots = document.createElement('span');
                dots.className = 'temple-page-dots';
                dots.textContent = '...';
                pagination.appendChild(dots);
            }
            addButton(String(last), last);
        }
        addButton(
            'Next <i class="fa fa-angle-right"></i>',
            current + 1,
            false,
            current === last
        );
    }
    async function loadTemples(page = 1) {
        results.classList.add('temple-loading');
        const params = getFilters(page);
        try {
            const response = await fetch(endpoint + '?' + params.toString(), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            if (!response.ok) {
                throw new Error('Unable to load temples.');
            }
            const data = await response.json();
            renderTemples(data.temples);
            const paginationData = data.pagination;
            const from = paginationData.from ?? 0;
            const to = paginationData.to ?? 0;
            const total = paginationData.total;
            const message = `Showing ${from} to ${to} of ${total} temples`;
            resultCount.textContent = message;
            paginationInfo.textContent = message;
            renderPagination(paginationData);
        } catch (error) {
            console.error(error);
            results.innerHTML = `
                <div class="alert alert-danger">
                    Unable to load temples. Please try again.
                </div>
            `;
        } finally {
            results.classList.remove('temple-loading');
        }
    }
    pagination.addEventListener('click', function (event) {
        const button = event.target.closest('[data-page]');
        if (!button || button.disabled) {
            return;
        }
        loadTemples(parseInt(button.dataset.page, 10));
    });
    function clearFilters() {
        country.value = '';
        populateDropdown(state, [], 'All States');
        populateDropdown(city, [], 'All Cities');
        state.disabled = true;
        city.disabled = true;
        search.value = '';
        verified.checked = false;
        deity.value = '';
        loadTemples(1);
    }
    document.getElementById('clearTempleFilters').addEventListener('click', clearFilters);
    document.getElementById('clearTempleFiltersBottom').addEventListener('click', clearFilters);
});
</script>
@endsection