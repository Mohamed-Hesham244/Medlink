/**
 * MED LINK - API Search & Interaction Helper for Laravel
 * 
 * Provides:
 *  - Debounced search fetch requests to Laravel search routes
 *  - CSRF Token handling from meta tag or cookies
 *  - Dynamic customer search in Invoice/Payment modals
 *  - Dynamic last price lookup for customer & product in Invoices
 *  - Graceful fallback: If backend search endpoint is not yet defined,
 *    it filters the existing server-rendered HTML rows in the table.
 */

(function (window) {
    'use strict';

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.content) return meta.content;
        const match = document.cookie.match(new RegExp('(^|;\\s*)XSRF-TOKEN=([^;]*)'));
        return match ? decodeURIComponent(match[2]) : '';
    }

    function debounce(func, wait = 300) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }

    async function apiFetch(url, options = {}) {
        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(options.headers || {})
        };

        const csrf = getCsrfToken();
        if (csrf) headers['X-CSRF-TOKEN'] = csrf;

        const response = await fetch(url, { ...options, headers });
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return await response.json();
    }

    const MedAPI = {
        debounce,
        apiFetch,
        getCsrfToken,

        /**
         * Generic debounced table search:
         * Intercepts typing, calls Laravel search endpoint or filters table rows.
         */
        attachTableSearch({ inputId, tableBodyId, paginationId, searchUrl, renderRowCallback, rowFilterCallback }) {
            const input = document.getElementById(inputId);
            const tbody = document.getElementById(tableBodyId);
            const pagination = paginationId ? document.getElementById(paginationId) : null;
            if (!input || !tbody) return;

            // Store the initial server-rendered HTML from Laravel Controller
            let initialHtml = tbody.innerHTML;
            let isSearching = false;

            const handleSearch = debounce(async (query) => {
                query = query.trim();

                // If search input is cleared, restore original server-rendered rows & pagination
                if (!query) {
                    tbody.innerHTML = initialHtml;
                    if (pagination) pagination.style.display = '';
                    isSearching = false;
                    return;
                }

                if (pagination) pagination.style.display = 'none';
                isSearching = true;

                // Show subtle loading state
                tbody.innerHTML = `<tr><td colspan="100%" class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span> جاري البحث...</td></tr>`;

                try {
                    // 1. Try fetching from Laravel backend search API
                    const sep = searchUrl.includes('?') ? '&' : '?';
                    const fullUrl = `${searchUrl}${sep}q=${encodeURIComponent(query)}`;
                    const res = await apiFetch(fullUrl);
                    const items = Array.isArray(res) ? res : (res.data || []);

                    if (items.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="100%" class="text-center py-4 text-muted">لا توجد نتائج مطابقة للبحث عن "${query}".</td></tr>`;
                    } else if (typeof renderRowCallback === 'function') {
                        tbody.innerHTML = items.map(renderRowCallback).join('');
                    }
                } catch (err) {
                    console.warn('[MedAPI] Backend search route not reachable or not defined yet. Filtering initial rows locally.', err);
                    
                    // Fallback: Filter original server-rendered rows in DOM
                    const temp = document.createElement('tbody');
                    temp.innerHTML = initialHtml;
                    const rows = Array.from(temp.querySelectorAll('tr'));
                    
                    const filtered = rows.filter(row => {
                        if (typeof rowFilterCallback === 'function') {
                            return rowFilterCallback(row, query.toLowerCase());
                        }
                        return row.innerText.toLowerCase().includes(query.toLowerCase());
                    });

                    if (filtered.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="100%" class="text-center py-4 text-muted">لا توجد نتائج مطابقة للبحث عن "${query}".</td></tr>`;
                    } else {
                        tbody.innerHTML = '';
                        filtered.forEach(r => tbody.appendChild(r.cloneNode(true)));
                    }
                }
            }, 300);

            input.addEventListener('input', (e) => handleSearch(e.target.value));
        },

        /**
         * Search customers for autocomplete dropdown in modals
         */
        async searchCustomers(query) {
            try {
                const res = await apiFetch(`/api/customers/search?q=${encodeURIComponent(query)}`);
                return Array.isArray(res) ? res : (res.data || []);
            } catch (err) {
                // Try alternate route
                try {
                    const res = await apiFetch(`/customers/search?q=${encodeURIComponent(query)}`);
                    return Array.isArray(res) ? res : (res.data || []);
                } catch (e) {
                    return [];
                }
            }
        },

        /**
         * Get last sale/buy prices for item and customer
         */
        async getLastPrices(customerId, itemId) {
            try {
                return await apiFetch(`/api/invoices/last-prices?customer_id=${customerId}&item_id=${itemId}`);
            } catch (err) {
                try {
                    return await apiFetch(`/invoices/last-prices?customer_id=${customerId}&item_id=${itemId}`);
                } catch (e) {
                    return null;
                }
            }
        }
    };

    window.MedAPI = MedAPI;

})(window);
