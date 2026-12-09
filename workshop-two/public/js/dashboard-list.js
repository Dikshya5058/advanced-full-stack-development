const dashboard = document.querySelector('[data-record-list]');
const search = dashboard.querySelector('input[type="search"]');
const results = dashboard.querySelector('tbody');
const status = dashboard.querySelector('[data-status]');
const template = dashboard.querySelector('[data-row]');
const pagination = dashboard.querySelector('[data-pagination]');
const previous = pagination?.querySelector('[data-previous]');
const next = pagination?.querySelector('[data-next]');
const pageLabel = pagination?.querySelector('[data-page]');

let currentPage = 1;
let lastPage = 1;
let searchTimeout;
let activeRequest;

const formatField = {
    duration: value => `${value} weeks`,
    fee: value => Number(value).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }),
    is_active: value => value ? 'Yes' : 'No',
};

function renderRows(records) {
    if (records.length === 0) {
        const row = document.createElement('tr');
        const cell = row.insertCell();
        cell.colSpan = dashboard.querySelectorAll('th').length;
        cell.textContent = pagination ? 'No students found.' : 'No courses found.';
        results.replaceChildren(row);
        return;
    }

    const rows = records.map(record => {
        const row = template.content.firstElementChild.cloneNode(true);
        for (const cell of row.querySelectorAll('[data-field]')) {
            const field = cell.dataset.field;
            const value = record[field];
            cell.textContent = formatField[field] ? formatField[field](value) : (value ?? '');
        }

        const id = encodeURIComponent(record.id);
        for (const link of row.querySelectorAll('a[href]')) {
            link.href = link.getAttribute('href').replace('__id__', id);
        }
        const form = row.querySelector('form');
        form.action = form.getAttribute('action').replace('__id__', id);
        return row;
    });

    results.replaceChildren(...rows);
}

function updatePagination(busy = false) {
    if (pagination) {
        previous.disabled = busy || currentPage <= 1;
        next.disabled = busy || currentPage >= lastPage;
        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
    }
}

async function loadRecords(page = 1) {
    activeRequest?.abort();
    const request = new AbortController();
    activeRequest = request;

    const url = new URL(dashboard.dataset.recordList, document.baseURI);
    url.search = new URLSearchParams({ search: search.value });
    if (pagination) {
        url.searchParams.set('page', page);
    }

    updatePagination(true);
    status.textContent = 'Loading…';

    try {
        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal: request.signal,
        });
        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        const data = await response.json();
        if (request.signal.aborted) {
            return;
        }

        renderRows(pagination ? data.students : data.courses);
        if (pagination) {
            currentPage = data.current_page;
            lastPage = data.last_page;
        }
        status.textContent = '';
    } catch (error) {
        if (!request.signal.aborted) {
            status.textContent = 'Unable to load results. Please try again.';
        }
    } finally {
        if (!request.signal.aborted) {
            updatePagination();
        }
    }
}

search.addEventListener('input', () => {
    clearTimeout(searchTimeout);
    activeRequest?.abort();
    updatePagination(true);
    searchTimeout = setTimeout(() => loadRecords(1), 300);
});

if (pagination) {
    previous.addEventListener('click', () => loadRecords(currentPage - 1));
    next.addEventListener('click', () => loadRecords(currentPage + 1));
    loadRecords();
}
