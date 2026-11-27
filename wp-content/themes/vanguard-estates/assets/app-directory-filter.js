/**
 * Vanguard Commercial & Luxury Estates — Hybrid Client State & REST API Filter Engine
 * Zero jQuery Dependencies • ES6+ Modular Architecture • 250ms Debounce • Two-Way URL Sync
 */

(() => {
  'use strict';

  /* ========================================================================
     1. Structured CPT `property` + ACF Pro `group_property_specs` Portfolio
     ======================================================================== */
  const PORTFOLIO = [
    {
      id: 'VGD-101',
      title: 'The Glasshouse Sky Villa',
      location: '42 Mercer St, SoHo, Manhattan, NY',
      market: 'Manhattan, NY',
      type: 'Penthouse',
      status: 'for_sale',
      statusLabel: 'For Sale',
      price: 4850000,
      priceSuffix: '',
      sqft: 4120,
      beds: 4,
      baths: 3.5,
      yearBuilt: 2025,
      photosCount: 12,
      amenities: ['rooftop_terrace', 'ev_charging', 'leed_certified'],
      skylineHue: '#0F172A',
    },
    {
      id: 'VGD-104',
      title: 'One Congress Architectural Flagship',
      location: '600 Congress Ave, Downtown, Austin, TX',
      market: 'Austin, TX',
      type: 'Office',
      status: 'for_lease',
      statusLabel: 'For Lease',
      price: 580000,
      priceDisplay: '$48,500',
      priceSuffix: '/month NNN',
      sqft: 11400,
      beds: 0,
      baths: 4,
      yearBuilt: 2024,
      photosCount: 18,
      amenities: ['rooftop_terrace', 'ev_charging', 'leed_certified'],
      skylineHue: '#1E293B',
    },
    {
      id: 'VGD-109',
      title: 'Mayfair Sovereign Triplex Residence',
      location: '18 Grosvenor Square, Mayfair, London, UK',
      market: 'London, UK',
      type: 'Penthouse',
      status: 'for_sale',
      statusLabel: 'For Sale',
      price: 12400000,
      priceSuffix: '',
      sqft: 6850,
      beds: 5,
      baths: 5.5,
      yearBuilt: 2025,
      photosCount: 24,
      amenities: ['rooftop_terrace', 'ev_charging', 'helipad', 'leed_certified'],
      skylineHue: '#172554',
    },
    {
      id: 'VGD-112',
      title: 'Vanguard Marina Crown Penthouse',
      location: 'Pier 7 Promenade, Dubai Marina',
      market: 'Dubai Marina',
      type: 'Penthouse',
      status: 'pre_development',
      statusLabel: 'Pre-Development',
      price: 8900000,
      priceSuffix: '',
      sqft: 7200,
      beds: 4,
      baths: 5,
      yearBuilt: 2026,
      photosCount: 15,
      amenities: ['rooftop_terrace', 'helipad', 'ev_charging'],
      skylineHue: '#0C4A6E',
    },
    {
      id: 'VGD-118',
      title: 'The Beaux-Arts Corner Gallery',
      location: '512 Greene St, SoHo, Manhattan, NY',
      market: 'Manhattan, NY',
      type: 'Retail',
      status: 'for_lease',
      statusLabel: 'For Lease',
      price: 980000,
      priceDisplay: '$82,000',
      priceSuffix: '/month',
      sqft: 6400,
      beds: 0,
      baths: 2,
      yearBuilt: 2023,
      photosCount: 10,
      amenities: ['leed_certified'],
      skylineHue: '#1E1B4B',
    },
    {
      id: 'VGD-124',
      title: 'East River Automated Logistics Hub',
      location: '880 Wythe Ave, Williamsburg, Manhattan, NY',
      market: 'Manhattan, NY',
      type: 'Industrial',
      status: 'for_sale',
      statusLabel: 'For Sale',
      price: 16750000,
      priceSuffix: '',
      sqft: 19500,
      beds: 0,
      baths: 4,
      yearBuilt: 2025,
      photosCount: 14,
      amenities: ['ev_charging', 'helipad', 'leed_certified'],
      skylineHue: '#0F172A',
    },
    {
      id: 'VGD-131',
      title: 'Domain Northside Tech Campus Tower',
      location: '11800 Alterra Pkwy, Austin, TX',
      market: 'Austin, TX',
      type: 'Office',
      status: 'for_sale',
      statusLabel: 'For Sale',
      price: 9400000,
      priceSuffix: '',
      sqft: 14800,
      beds: 0,
      baths: 6,
      yearBuilt: 2024,
      photosCount: 16,
      amenities: ['rooftop_terrace', 'ev_charging', 'leed_certified'],
      skylineHue: '#1E293B',
    },
    {
      id: 'VGD-136',
      title: 'Knightsbridge Private Garden Duplex',
      location: '94 Brompton Rd, Knightsbridge, London, UK',
      market: 'London, UK',
      type: 'Penthouse',
      status: 'for_sale',
      statusLabel: 'For Sale',
      price: 7650000,
      priceSuffix: '',
      sqft: 3980,
      beds: 3,
      baths: 3.5,
      yearBuilt: 2024,
      photosCount: 19,
      amenities: ['rooftop_terrace', 'ev_charging'],
      skylineHue: '#0F172A',
    },
    {
      id: 'VGD-142',
      title: 'Bond Street Luxury Flagship Atelier',
      location: '27 New Bond St, Mayfair, London, UK',
      market: 'London, UK',
      type: 'Retail',
      status: 'for_lease',
      statusLabel: 'For Lease',
      price: 1250000,
      priceDisplay: '$104,000',
      priceSuffix: '/month',
      sqft: 5100,
      beds: 0,
      baths: 3,
      yearBuilt: 2024,
      photosCount: 11,
      amenities: ['leed_certified'],
      skylineHue: '#172554',
    },
    {
      id: 'VGD-149',
      title: 'Palm Jumeirah Sky Cantilever Office',
      location: 'Crescent West, Dubai Marina',
      market: 'Dubai Marina',
      type: 'Office',
      status: 'pre_development',
      statusLabel: 'Pre-Development',
      price: 11200000,
      priceSuffix: '',
      sqft: 12600,
      beds: 0,
      baths: 5,
      yearBuilt: 2026,
      photosCount: 20,
      amenities: ['rooftop_terrace', 'ev_charging', 'helipad', 'leed_certified'],
      skylineHue: '#0C4A6E',
    },
    {
      id: 'VGD-155',
      title: 'South Congress Flagship Showroom',
      location: '1420 S Congress Ave, Austin, TX',
      market: 'Austin, TX',
      type: 'Retail',
      status: 'for_sale',
      statusLabel: 'For Sale',
      price: 3950000,
      priceSuffix: '',
      sqft: 4600,
      beds: 0,
      baths: 2,
      yearBuilt: 2023,
      photosCount: 9,
      amenities: ['rooftop_terrace', 'ev_charging'],
      skylineHue: '#1E293B',
    },
    {
      id: 'VGD-162',
      title: 'Jebel Ali Autonomous Cold-Chain Facility',
      location: 'Logistics Corridor 4, Dubai Marina',
      market: 'Dubai Marina',
      type: 'Industrial',
      status: 'for_sale',
      statusLabel: 'For Sale',
      price: 14500000,
      priceSuffix: '',
      sqft: 18500,
      beds: 0,
      baths: 4,
      yearBuilt: 2025,
      photosCount: 13,
      amenities: ['ev_charging', 'helipad', 'leed_certified'],
      skylineHue: '#0F172A',
    },
  ];

  /* ========================================================================
     2. Unified Filter State & Favorites Store (`localStorage`)
     ======================================================================== */
  const STORAGE_KEY = 'vanguard_saved_properties_v1';

  function loadSavedFavorites() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : ['VGD-101', 'VGD-109'];
    } catch (_) {
      return ['VGD-101'];
    }
  }

  function saveFavorites(ids) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
    } catch (_) {}
  }

  const STATE = {
    search: '',
    location: '',
    type: [],
    status: 'all',
    min_price: 0,
    max_price: 25000000,
    min_sqft: 0,
    beds: 0,
    baths: 0,
    amenities: [],
    sort: 'price-desc',
    view: 'grid',
    favoritesOnly: false,
    visibleCount: 6,
    savedIds: loadSavedFavorites(),
  };

  /* ========================================================================
     3. DOM References
     ======================================================================== */
  const dom = {
    searchInput: document.getElementById('global-search-input'),
    searchBtn: document.getElementById('hero-search-btn'),
    autoDropdown: document.getElementById('autocomplete-dropdown'),
    locationPills: document.querySelectorAll('#location-pills .location-quick-pill'),
    typeCheckboxes: document.querySelectorAll('input[name="property_type"]'),
    statusRadios: document.querySelectorAll('input[name="listing_status"]'),
    minPriceSlider: document.getElementById('min-price-slider'),
    maxPriceSlider: document.getElementById('max-price-slider'),
    minPriceInput: document.getElementById('min-price-input'),
    maxPriceInput: document.getElementById('max-price-input'),
    priceRangeLabel: document.getElementById('price-range-label'),
    minSqftSlider: document.getElementById('min-sqft-slider'),
    sqftRangeLabel: document.getElementById('sqft-range-label'),
    bedsBtns: document.querySelectorAll('#beds-picker .seg-btn'),
    bathsBtns: document.querySelectorAll('#baths-picker .seg-btn'),
    amenityCheckboxes: document.querySelectorAll('input[name="amenity"]'),
    activeFilterCount: document.getElementById('active-filter-count'),
    activeChipsContainer: document.getElementById('active-chips-container'),
    clearAllBtn: document.getElementById('clear-all-filters'),
    sortSelect: document.getElementById('sort-select'),
    viewBtns: document.querySelectorAll('.view-toggle-btn'),
    splitMapPanel: document.getElementById('split-map-panel'),
    mapPinsContainer: document.getElementById('map-pins-container'),
    skeletonGrid: document.getElementById('skeleton-grid'),
    propertyGrid: document.getElementById('property-grid'),
    emptyStateBox: document.getElementById('empty-state-box'),
    emptyResetBtn: document.getElementById('empty-reset-btn'),
    paginationBox: document.getElementById('pagination-box'),
    paginationStatusText: document.getElementById('pagination-status-text'),
    loadMoreBtn: document.getElementById('load-more-btn'),
    resultsCounterText: document.getElementById('results-counter-text'),
    heroLiveCounter: document.getElementById('hero-live-counter'),
    urlSyncIndicator: document.getElementById('url-sync-indicator'),
    savedToggleBtn: document.getElementById('saved-favorites-toggle'),
    savedCountBadge: document.getElementById('saved-count-badge'),
    mobileFilterTrigger: document.getElementById('mobile-filter-trigger'),
    mobileActiveBadge: document.getElementById('mobile-active-badge'),
    facetSidebar: document.getElementById('facet-sidebar'),
    quickviewModal: document.getElementById('quickview-modal'),
    closeQuickviewBtn: document.getElementById('close-quickview-btn'),
    qvStatusBadge: document.getElementById('qv-status-badge'),
    qvTitle: document.getElementById('qv-title'),
    qvLocation: document.getElementById('qv-location'),
    qvRefId: document.getElementById('qv-ref-id'),
    qvPrice: document.getElementById('qv-price'),
    qvSpecTable: document.getElementById('qv-spec-table'),
    qvInquiryForm: document.getElementById('qv-inquiry-form'),
  };

  const currencyFormatter = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    maximumFractionDigits: 0,
  });

  function formatCompactUSD(num) {
    if (num >= 1000000) return `$${(num / 1000000).toFixed(1).replace(/\.0$/, '')}M`;
    if (num >= 1000) return `$${Math.round(num / 1000)}k`;
    return `$${num}`;
  }

  /* ========================================================================
     4. Two-Way URL Sync (`history.pushState` & Initial Query Parsing)
     ======================================================================== */
  function syncStateToURL() {
    const params = new URLSearchParams();
    if (STATE.search) params.set('search', STATE.search);
    if (STATE.location) params.set('location', STATE.location);
    if (STATE.type.length > 0) params.set('type', STATE.type.join(','));
    if (STATE.status !== 'all') params.set('status', STATE.status);
    if (STATE.min_price > 0) params.set('min_price', String(STATE.min_price));
    if (STATE.max_price < 25000000) params.set('max_price', String(STATE.max_price));
    if (STATE.min_sqft > 0) params.set('min_sqft', String(STATE.min_sqft));
    if (STATE.beds > 0) params.set('beds', String(STATE.beds));
    if (STATE.baths > 0) params.set('baths', String(STATE.baths));
    if (STATE.amenities.length > 0) params.set('amenities', STATE.amenities.join(','));
    if (STATE.sort !== 'price-desc') params.set('sort', STATE.sort);

    const queryStr = params.toString();
    const previewPath = `/properties/${queryStr ? '?' + queryStr : '?status=all'}`;
    dom.urlSyncIndicator.textContent = previewPath;

    try {
      const nextUrl = `${window.location.pathname}${queryStr ? '?' + queryStr : ''}`;
      window.history.pushState({ ...STATE }, '', nextUrl);
    } catch (_) {}
  }

  function restoreStateFromURL() {
    try {
      const params = new URLSearchParams(window.location.search);
      if (params.has('search')) STATE.search = params.get('search') || '';
      if (params.has('location')) STATE.location = params.get('location') || '';
      if (params.has('type')) STATE.type = params.get('type').split(',').filter(Boolean);
      if (params.has('status')) STATE.status = params.get('status') || 'all';
      if (params.has('min_price')) STATE.min_price = Number(params.get('min_price')) || 0;
      if (params.has('max_price')) STATE.max_price = Number(params.get('max_price')) || 25000000;
      if (params.has('min_sqft')) STATE.min_sqft = Number(params.get('min_sqft')) || 0;
      if (params.has('beds')) STATE.beds = Number(params.get('beds')) || 0;
      if (params.has('baths')) STATE.baths = Number(params.get('baths')) || 0;
      if (params.has('amenities')) STATE.amenities = params.get('amenities').split(',').filter(Boolean);
      if (params.has('sort')) STATE.sort = params.get('sort') || 'price-desc';
    } catch (_) {}
  }

  function syncControlsFromState() {
    dom.searchInput.value = STATE.search;
    dom.locationPills.forEach((pill) => {
      pill.classList.toggle('active', pill.dataset.location === STATE.location);
    });
    dom.typeCheckboxes.forEach((cb) => {
      cb.checked = STATE.type.includes(cb.value);
    });
    dom.statusRadios.forEach((rb) => {
      rb.checked = rb.value === STATE.status;
    });
    dom.minPriceSlider.value = String(STATE.min_price);
    dom.maxPriceSlider.value = String(STATE.max_price);
    dom.minPriceInput.value = String(STATE.min_price);
    dom.maxPriceInput.value = String(STATE.max_price);
    dom.priceRangeLabel.textContent = `${formatCompactUSD(STATE.min_price)} – ${formatCompactUSD(STATE.max_price)}`;

    dom.minSqftSlider.value = String(STATE.min_sqft);
    dom.sqftRangeLabel.textContent = STATE.min_sqft > 0 ? `${STATE.min_sqft.toLocaleString()}+ Sq Ft` : 'Any Area';

    dom.bedsBtns.forEach((btn) => {
      btn.classList.toggle('active', Number(btn.dataset.beds) === STATE.beds);
    });
    dom.bathsBtns.forEach((btn) => {
      btn.classList.toggle('active', Number(btn.dataset.baths) === STATE.baths);
    });
    dom.amenityCheckboxes.forEach((cb) => {
      cb.checked = STATE.amenities.includes(cb.value);
    });
    dom.sortSelect.value = STATE.sort;
    dom.savedCountBadge.textContent = `(${STATE.savedIds.length})`;
    dom.savedToggleBtn.classList.toggle('active', STATE.favoritesOnly);
  }

  /* ========================================================================
     5. Active Filter Chips Builder & Individual Removal
     ======================================================================== */
  function renderActiveFilterChips() {
    const chips = [];

    if (STATE.search) {
      chips.push({ label: `“${STATE.search}”`, clear: () => { STATE.search = ''; } });
    }
    if (STATE.location) {
      chips.push({ label: STATE.location, clear: () => { STATE.location = ''; } });
    }
    STATE.type.forEach((t) => {
      chips.push({
        label: t,
        clear: () => { STATE.type = STATE.type.filter((item) => item !== t); },
      });
    });
    if (STATE.status !== 'all') {
      const statusMap = {
        for_sale: 'For Sale',
        for_lease: 'For Lease',
        pre_development: 'Pre-Development',
      };
      chips.push({
        label: statusMap[STATE.status] || STATE.status,
        clear: () => { STATE.status = 'all'; },
      });
    }
    if (STATE.min_price > 0 || STATE.max_price < 25000000) {
      chips.push({
        label: `${formatCompactUSD(STATE.min_price)}–${formatCompactUSD(STATE.max_price)}`,
        clear: () => { STATE.min_price = 0; STATE.max_price = 25000000; },
      });
    }
    if (STATE.min_sqft > 0) {
      chips.push({
        label: `${STATE.min_sqft.toLocaleString()}+ Sq Ft`,
        clear: () => { STATE.min_sqft = 0; },
      });
    }
    if (STATE.beds > 0) {
      chips.push({ label: `${STATE.beds}+ Beds`, clear: () => { STATE.beds = 0; } });
    }
    if (STATE.baths > 0) {
      chips.push({ label: `${STATE.baths}+ Baths`, clear: () => { STATE.baths = 0; } });
    }
    STATE.amenities.forEach((am) => {
      const cleanName = am.replace(/_/g, ' ');
      chips.push({
        label: cleanName,
        clear: () => { STATE.amenities = STATE.amenities.filter((a) => a !== am); },
      });
    });
    if (STATE.favoritesOnly) {
      chips.push({
        label: '♥ Saved Only',
        clear: () => { STATE.favoritesOnly = false; },
      });
    }

    dom.activeFilterCount.textContent = String(chips.length);
    dom.mobileActiveBadge.textContent = `${chips.length} Active`;
    dom.activeChipsContainer.innerHTML = '';

    if (chips.length === 0) {
      dom.activeChipsContainer.innerHTML =
        '<span style="font-size:12px;color:var(--color-text-subtle);">Showing all portfolio criteria</span>';
      return;
    }

    chips.forEach((chip) => {
      const pill = document.createElement('span');
      pill.className = 'active-filter-chip';
      pill.innerHTML = `<span>${chip.label}</span><button type="button" aria-label="Remove ${chip.label}">✕</button>`;
      pill.querySelector('button').addEventListener('click', () => {
        chip.clear();
        syncControlsFromState();
        triggerFilterUpdate(false);
      });
      dom.activeChipsContainer.appendChild(pill);
    });
  }

  /* ========================================================================
     6. Filtering, Sorting & Card DOM Rendering
     ======================================================================== */
  function getFilteredProperties() {
    const q = STATE.search.trim().toLowerCase();

    const filtered = PORTFOLIO.filter((p) => {
      if (STATE.favoritesOnly && !STATE.savedIds.includes(p.id)) return false;
      if (q) {
        const hay = `${p.id} ${p.title} ${p.location} ${p.type}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      if (STATE.location && p.market !== STATE.location) return false;
      if (STATE.type.length > 0 && !STATE.type.includes(p.type)) return false;
      if (STATE.status !== 'all' && p.status !== STATE.status) return false;
      if (p.price < STATE.min_price || p.price > STATE.max_price) return false;
      if (p.sqft < STATE.min_sqft) return false;
      if (STATE.beds > 0 && p.beds < STATE.beds) return false;
      if (STATE.baths > 0 && p.baths < STATE.baths) return false;
      if (STATE.amenities.length > 0) {
        const hasAll = STATE.amenities.every((am) => p.amenities.includes(am));
        if (!hasAll) return false;
      }
      return true;
    });

    filtered.sort((a, b) => {
      if (STATE.sort === 'price-asc') return a.price - b.price;
      if (STATE.sort === 'newest') return b.yearBuilt - a.yearBuilt;
      if (STATE.sort === 'sqft-desc') return b.sqft - a.sqft;
      return b.price - a.price;
    });

    return filtered;
  }

  function createArchitecturalSVG(prop) {
    return `
      <svg class="card-arch-svg" viewBox="0 0 400 250" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
        <rect width="400" height="250" fill="${prop.skylineHue}"/>
        <circle cx="320" cy="60" r="90" fill="#0284C7" fill-opacity="0.16"/>
        <rect x="48" y="70" width="90" height="180" fill="#1E293B" stroke="#475569" stroke-width="1.5"/>
        <rect x="130" y="38" width="120" height="212" fill="#0F172A" stroke="#38BDF8" stroke-opacity="0.45" stroke-width="1.5"/>
        <rect x="242" y="92" width="110" height="158" fill="#1E293B" stroke="#475569" stroke-width="1.5"/>
        <line x1="150" y1="65" x2="230" y2="65" stroke="#38BDF8" stroke-opacity="0.35" stroke-width="2"/>
        <line x1="150" y1="90" x2="230" y2="90" stroke="#38BDF8" stroke-opacity="0.35" stroke-width="2"/>
        <line x1="150" y1="115" x2="230" y2="115" stroke="#38BDF8" stroke-opacity="0.35" stroke-width="2"/>
        <line x1="150" y1="140" x2="230" y2="140" stroke="#38BDF8" stroke-opacity="0.35" stroke-width="2"/>
      </svg>
    `;
  }

  function renderResults() {
    const matches = getFilteredProperties();
    const visibleSlice = matches.slice(0, STATE.visibleCount);

    dom.resultsCounterText.textContent = `Showing ${visibleSlice.length} of ${matches.length} matching properties`;
    dom.heroLiveCounter.textContent = `DISPLAYING ${matches.length} AVAILABLE COMMERCIAL & RESIDENTIAL PROPERTIES`;

    // Render Interactive Map Pins
    dom.mapPinsContainer.innerHTML = '';
    matches.forEach((p) => {
      const pin = document.createElement('button');
      pin.type = 'button';
      pin.className = 'map-pin-chip';
      pin.textContent = `📍 ${p.id} • ${p.priceDisplay || formatCompactUSD(p.price)} (${p.market})`;
      pin.addEventListener('click', () => openQuickView(p));
      dom.mapPinsContainer.appendChild(pin);
    });

    dom.propertyGrid.innerHTML = '';

    if (matches.length === 0) {
      dom.emptyStateBox.classList.add('visible');
      dom.paginationBox.style.display = 'none';
      return;
    }

    dom.emptyStateBox.classList.remove('visible');
    dom.paginationBox.style.display = 'flex';
    dom.paginationStatusText.textContent = `Displaying ${visibleSlice.length} of ${matches.length} matching properties`;
    dom.loadMoreBtn.style.display = visibleSlice.length < matches.length ? 'inline-block' : 'none';

    visibleSlice.forEach((prop) => {
      const isSaved = STATE.savedIds.includes(prop.id);
      const formattedPrice = prop.priceDisplay || currencyFormatter.format(prop.price);
      const bedsText = prop.beds > 0 ? `${prop.beds} Beds` : 'Commercial Open';

      const card = document.createElement('article');
      card.className = 'property-card';
      card.innerHTML = `
        <div class="card-media-header">
          ${createArchitecturalSVG(prop)}
          <div class="media-top-row">
            <div class="badge-group">
              <span class="status-pill ${prop.status}">${prop.statusLabel}</span>
              <span class="type-pill">${prop.type}</span>
            </div>
            <button type="button" class="btn-favorite-heart ${isSaved ? 'saved' : ''}" data-fav-id="${prop.id}" aria-label="Save ${prop.title} to favorites">
              ${isSaved ? '♥' : '♡'}
            </button>
          </div>
          <div class="media-bottom-row">
            <span class="photo-count-chip">📷 1/${prop.photosCount} Photos</span>
            <span class="photo-count-chip">${prop.id}</span>
          </div>
        </div>

        <div class="card-body">
          <div class="card-price">
            ${formattedPrice} <small>${prop.priceSuffix}</small>
          </div>
          <h3 class="card-title" title="${prop.title}">${prop.title}</h3>
          <p class="card-location">📍 ${prop.location}</p>
          <div class="specs-ribbon">
            <span>🛏 ${bedsText}</span>
            <span>•</span>
            <span>🛁 ${prop.baths} Baths</span>
            <span>•</span>
            <span>📐 ${prop.sqft.toLocaleString()} Sq Ft</span>
          </div>
          <button type="button" class="btn-card-details" data-quickview-id="${prop.id}">
            <span>View Property Details</span>
            <span style="color:var(--color-brand-accent);">→</span>
          </button>
        </div>
      `;

      // Bind Favorite Heart Button (`localStorage` synced)
      const favBtn = card.querySelector('[data-fav-id]');
      favBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const idx = STATE.savedIds.indexOf(prop.id);
        if (idx > -1) {
          STATE.savedIds.splice(idx, 1);
        } else {
          STATE.savedIds.push(prop.id);
        }
        saveFavorites(STATE.savedIds);
        syncControlsFromState();
        renderResults();
      });

      // Bind Quick-View Modal Trigger
      card.querySelector('[data-quickview-id]').addEventListener('click', () => {
        openQuickView(prop);
      });

      dom.propertyGrid.appendChild(card);
    });
  }

  /* ========================================================================
     7. Debounced Asynchronous Transition (250ms Skeleton + Opacity Pulse)
     ======================================================================== */
  let debounceTimer = null;

  function triggerFilterUpdate(useDebounce = true) {
    STATE.visibleCount = 6;
    renderActiveFilterChips();
    syncStateToURL();

    if (!useDebounce) {
      renderResults();
      return;
    }

    dom.propertyGrid.classList.add('fetching');
    dom.skeletonGrid.classList.add('active');

    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      dom.skeletonGrid.classList.remove('active');
      dom.propertyGrid.classList.remove('fetching');
      renderResults();
    }, 250);
  }

  /* ========================================================================
     8. Quick-View Modal & Live Auto-Complete Handlers
     ======================================================================== */
  function openQuickView(prop) {
    dom.qvStatusBadge.textContent = `${prop.statusLabel.toUpperCase()} • ${prop.type.toUpperCase()}`;
    dom.qvStatusBadge.className = `status-pill ${prop.status}`;
    dom.qvTitle.textContent = prop.title;
    dom.qvLocation.textContent = `📍 ${prop.location}`;
    dom.qvRefId.textContent = `REF ID: ${prop.id} • BUILT ${prop.yearBuilt}`;
    dom.qvPrice.textContent = `${prop.priceDisplay || currencyFormatter.format(prop.price)} ${prop.priceSuffix}`;

    const rows = [
      ['listing_status', prop.status],
      ['property_price', `${prop.price} (USD Numeric)`],
      ['property_sqft', `${prop.sqft.toLocaleString()} Sq Ft`],
      ['property_bedrooms / baths', `${prop.beds} Beds • ${prop.baths} Baths`],
      ['property_year_built', String(prop.yearBuilt)],
      ['property_amenities', prop.amenities.join(', ')],
      ['property_floor_plan', `📄 ${prop.id}-Architectural-Floorplan.pdf`],
    ];
    dom.qvSpecTable.innerHTML = rows
      .map(([k, v]) => `<tr><td>${k}</td><td><strong>${v}</strong></td></tr>`)
      .join('');

    dom.quickviewModal.classList.add('open');
  }

  dom.closeQuickviewBtn.addEventListener('click', () => {
    dom.quickviewModal.classList.remove('open');
  });
  dom.quickviewModal.addEventListener('click', (e) => {
    if (e.target === dom.quickviewModal) dom.quickviewModal.classList.remove('open');
  });
  dom.qvInquiryForm.addEventListener('submit', (e) => {
    e.preventDefault();
    alert('✅ Offering Memorandum & Private Tour Request Dispatched to Vanguard Advisory!');
    dom.quickviewModal.classList.remove('open');
  });

  /* ========================================================================
     9. Bind All Facet Controls & Event Listeners
     ======================================================================== */
  dom.searchInput.addEventListener('input', (e) => {
    STATE.search = e.target.value;
    const q = STATE.search.trim().toLowerCase();

    if (q.length >= 2) {
      const suggestions = PORTFOLIO.filter((p) =>
        `${p.id} ${p.title} ${p.location}`.toLowerCase().includes(q)
      ).slice(0, 4);

      if (suggestions.length > 0) {
        dom.autoDropdown.innerHTML = suggestions
          .map(
            (s) =>
              `<button type="button" class="autocomplete-item" data-suggest="${s.title}">
                <span><strong>${s.title}</strong> — <small style="color:#6B7280;">${s.location}</small></span>
                <span style="font-family:var(--font-mono);font-size:11px;color:#0284C7;">${s.id}</span>
              </button>`
          )
          .join('');
        dom.autoDropdown.classList.add('open');
        dom.autoDropdown.querySelectorAll('[data-suggest]').forEach((btn) => {
          btn.addEventListener('click', () => {
            STATE.search = btn.dataset.suggest;
            dom.searchInput.value = STATE.search;
            dom.autoDropdown.classList.remove('open');
            triggerFilterUpdate(false);
          });
        });
      } else {
        dom.autoDropdown.classList.remove('open');
      }
    } else {
      dom.autoDropdown.classList.remove('open');
    }

    triggerFilterUpdate(true);
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.global-search-wrapper')) {
      dom.autoDropdown.classList.remove('open');
    }
  });

  dom.locationPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      STATE.location = pill.dataset.location || '';
      syncControlsFromState();
      triggerFilterUpdate(false);
    });
  });

  dom.typeCheckboxes.forEach((cb) => {
    cb.addEventListener('change', () => {
      STATE.type = Array.from(dom.typeCheckboxes)
        .filter((i) => i.checked)
        .map((i) => i.value);
      triggerFilterUpdate(false);
    });
  });

  dom.statusRadios.forEach((rb) => {
    rb.addEventListener('change', () => {
      if (rb.checked) {
        STATE.status = rb.value;
        triggerFilterUpdate(false);
      }
    });
  });

  function handlePriceChange() {
    let minVal = Number(dom.minPriceSlider.value);
    let maxVal = Number(dom.maxPriceSlider.value);
    if (minVal > maxVal - 250000) {
      minVal = Math.max(0, maxVal - 250000);
      dom.minPriceSlider.value = String(minVal);
    }
    STATE.min_price = minVal;
    STATE.max_price = maxVal;
    dom.minPriceInput.value = String(minVal);
    dom.maxPriceInput.value = String(maxVal);
    dom.priceRangeLabel.textContent = `${formatCompactUSD(minVal)} – ${formatCompactUSD(maxVal)}`;
    triggerFilterUpdate(true);
  }

  dom.minPriceSlider.addEventListener('input', handlePriceChange);
  dom.maxPriceSlider.addEventListener('input', handlePriceChange);

  dom.minPriceInput.addEventListener('change', () => {
    STATE.min_price = Math.max(0, Number(dom.minPriceInput.value) || 0);
    syncControlsFromState();
    triggerFilterUpdate(true);
  });
  dom.maxPriceInput.addEventListener('change', () => {
    STATE.max_price = Math.min(25000000, Number(dom.maxPriceInput.value) || 25000000);
    syncControlsFromState();
    triggerFilterUpdate(true);
  });

  dom.minSqftSlider.addEventListener('input', (e) => {
    STATE.min_sqft = Number(e.target.value);
    dom.sqftRangeLabel.textContent = STATE.min_sqft > 0 ? `${STATE.min_sqft.toLocaleString()}+ Sq Ft` : 'Any Area';
    triggerFilterUpdate(true);
  });

  dom.bedsBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      STATE.beds = Number(btn.dataset.beds);
      syncControlsFromState();
      triggerFilterUpdate(false);
    });
  });

  dom.bathsBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      STATE.baths = Number(btn.dataset.baths);
      syncControlsFromState();
      triggerFilterUpdate(false);
    });
  });

  dom.amenityCheckboxes.forEach((cb) => {
    cb.addEventListener('change', () => {
      STATE.amenities = Array.from(dom.amenityCheckboxes)
        .filter((i) => i.checked)
        .map((i) => i.value);
      triggerFilterUpdate(false);
    });
  });

  function resetAllFilters() {
    STATE.search = '';
    STATE.location = '';
    STATE.type = [];
    STATE.status = 'all';
    STATE.min_price = 0;
    STATE.max_price = 25000000;
    STATE.min_sqft = 0;
    STATE.beds = 0;
    STATE.baths = 0;
    STATE.amenities = [];
    STATE.favoritesOnly = false;
    syncControlsFromState();
    triggerFilterUpdate(false);
  }

  dom.clearAllBtn.addEventListener('click', resetAllFilters);
  dom.emptyResetBtn.addEventListener('click', resetAllFilters);

  dom.sortSelect.addEventListener('change', (e) => {
    STATE.sort = e.target.value;
    triggerFilterUpdate(false);
  });

  dom.viewBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      dom.viewBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      STATE.view = btn.dataset.view;
      dom.propertyGrid.classList.toggle('compact-list', STATE.view === 'list');
      dom.splitMapPanel.classList.toggle('visible', STATE.view === 'map');
    });
  });

  dom.loadMoreBtn.addEventListener('click', () => {
    STATE.visibleCount += 6;
    renderResults();
  });

  dom.savedToggleBtn.addEventListener('click', () => {
    STATE.favoritesOnly = !STATE.favoritesOnly;
    syncControlsFromState();
    triggerFilterUpdate(false);
  });

  dom.mobileFilterTrigger.addEventListener('click', () => {
    dom.facetSidebar.classList.toggle('sheet-open');
  });

  // Initialize from URL on load
  restoreStateFromURL();
  syncControlsFromState();
  renderActiveFilterChips();
  renderResults();
})();
