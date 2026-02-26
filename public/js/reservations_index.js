
document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('reservations-app');
    if (!app) return;

    const restaurantId = app.dataset.restaurantId;
    const apiBase = app.dataset.apiBase;
    const loginUrl = app.dataset.loginUrl;

    const showUrlTemplate = app.dataset.showUrlTemplate;
    const deleteUrlTemplate = app.dataset.deleteUrlTemplate;

    const grid = document.getElementById('reservations-grid');
    const empty = document.getElementById('reservations-empty');
    const pagination = document.getElementById('reservations-pagination');
    const errorBox = document.getElementById('reservations-error');

    const form = document.getElementById('filters-form');
    const inputName = document.getElementById('filter-name');
    const inputDate = document.getElementById('filter-date');

    const btnAll = document.getElementById('btn-all');
    const btnToday = document.getElementById('btn-today');


    const ITEMS_PER_PAGE = 10;

    let currentPage = 1;
    let debounceTimer = null;

    function apiMember(json) {
        return json.member ?? json['hydra:member'] ?? [];
    }

    function apiTotal(json) {
        return json.totalItems ?? json['hydra:totalItems'] ?? 0;
    }

    function escapeHtml(str) {
        return String(str)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function formatDate(iso) {

        try {
            const d = new Date(iso);
            return new Intl.DateTimeFormat('fr-FR').format(d);
        } catch {
            return iso;
        }
    }

    function formatTime(iso) {

        const d = new Date(iso);
        if (!isNaN(d)) {
            return new Intl.DateTimeFormat('fr-FR', { hour: '2-digit', minute: '2-digit' }).format(d);
        }

        const match = String(iso).match(/T(\d{2}:\d{2})/);
        return match ? match[1] : iso;
    }

    function buildUrl(page) {
        const params = new URLSearchParams();
        params.set('page', String(page));


        params.set('restaurant.id', String(restaurantId));

        const name = inputName.value.trim();
        const date = inputDate.value.trim();

        if (name) params.set('client.nom', name);


        if (date) params.set('date', date);

        return `${apiBase}?${params.toString()}`;
    }

    function setError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
    }

    function clearError() {
        errorBox.classList.add('d-none');
        errorBox.textContent = '';
    }

    function renderReservations(items) {
        grid.innerHTML = '';
        empty.classList.add('d-none');

        if (!items.length) {
            empty.classList.remove('d-none');
            return;
        }

        for (const r of items) {
            const client = r.client || {};
            const clientName = `${client.prenom ?? ''} ${client.nom ?? ''}`.trim();

            const showUrl = showUrlTemplate.replace('RES_ID', r.id);
            const deleteUrl = deleteUrlTemplate.replace('RES_ID', r.id);

            const card = document.createElement('div');
            card.className = 'col-md-6 col-lg-4';
            card.innerHTML = `
        <div class="card h-100 border-0 shadow-sm hover-lift overflow-hidden">
          <div class="card-body p-0">
            <div class="bg-warning p-3 d-flex justify-content-between align-items-center border-bottom">
              <span class="fw-bold bi bi-calendar3 me-1 text-dark"> ${escapeHtml(formatDate(r.date))}</span>
              <span class="badge bg-dark">${escapeHtml(formatTime(r.heure))}</span>
            </div>
            <div class="p-3">
              <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Client</small>
              <h5 class="fw-bold text-dark mb-2">${escapeHtml(clientName || '—')}</h5>
              <div class="d-flex align-items-center text-muted">
                <i class="bi bi-people me-2 text-warning"></i>
                <span>${escapeHtml(r.nbPers)} couverts</span>
              </div>
            </div>
          </div>
          <div class="card-footer bg-white border-0 p-3 d-flex justify-content-between">
            <a href="${showUrl}" class="btn btn-sm btn-warning fw-bold shadow-sm">Voir détails</a>
            <a href="${deleteUrl}" class="btn btn-sm btn-outline-danger shadow-sm bi bi-trash"></a>
          </div>
        </div>
      `;
            grid.appendChild(card);
        }
    }

    function renderPagination(totalItems) {
        pagination.innerHTML = '';

        const totalPages = Math.max(1, Math.ceil(totalItems / ITEMS_PER_PAGE));
        if (totalPages <= 1) return;

        const addPageItem = (label, page, disabled = false, active = false) => {
            const li = document.createElement('li');
            li.className = `page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}`;

            const a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = label;

            a.addEventListener('click', (e) => {
                e.preventDefault();
                if (disabled || active) return;
                load(page);
            });

            li.appendChild(a);
            pagination.appendChild(li);
        };

        addPageItem('«', currentPage - 1, currentPage === 1);

        // simple window around current page
        const start = Math.max(1, currentPage - 2);
        const end = Math.min(totalPages, currentPage + 2);

        for (let p = start; p <= end; p++) {
            addPageItem(String(p), p, false, p === currentPage);
        }

        addPageItem('»', currentPage + 1, currentPage === totalPages);
    }

    async function load(page = 1) {
        currentPage = page;
        clearError();

        const url = buildUrl(page);

        try {
            const res = await fetch(url, { credentials: 'same-origin' });

            if (res.status === 401) {
                window.location.href = loginUrl;
                return;
            }
            if (res.status === 403) {
                setError("Accès interdit (vous n'avez pas les droits).");
                return;
            }
            if (!res.ok) {
                setError('Erreur API: ' + res.status);
                return;
            }

            const json = await res.json();
            const items = apiMember(json);
            const total = apiTotal(json);

            renderReservations(items);
            renderPagination(total);
        } catch (e) {
            setError('Erreur réseau.');
        }
    }

    // Events
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        load(1);
    });

    inputName.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => load(1), 300);
    });

    inputDate.addEventListener('change', () => load(1));

    btnAll.addEventListener('click', () => {
        inputName.value = '';
        inputDate.value = '';
        load(1);
    });

    btnToday.addEventListener('click', () => {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        inputDate.value = `${yyyy}-${mm}-${dd}`;
        load(1);
    });

    // Initial load
    load(1);
});
