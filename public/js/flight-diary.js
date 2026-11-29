class FlightDiaryTable {
    constructor(tableSection) {
        this.section = tableSection;
        this.body = tableSection.querySelector('tbody');
        this.rows = Array.from(this.body.querySelectorAll('[data-flight-row]'));
        this.emptyState = this.body.querySelector('[data-empty-state]');
        this.filtersForm = document.querySelector('#flight-filters');
        this.status = document.querySelector('[data-filter-status]');
        this.sortKey = 'date';
        this.sortDirection = -1;
        this.summaryCount = document.querySelector('[data-summary-count]');
        this.summaryDistance = document.querySelector('[data-summary-distance]');
        this.summaryPrice = document.querySelector('[data-summary-price]');
        this.numberFormat = new Intl.NumberFormat('sk-SK');
        this.moneyFormat = new Intl.NumberFormat('sk-SK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        this.bindEvents();
        this.applyFilters();
    }

    bindEvents() {
        this.filtersForm.addEventListener('submit', (event) => event.preventDefault());
        this.filtersForm.querySelectorAll('[data-filter]').forEach((control) => {
            control.addEventListener(control.type === 'search' ? 'input' : 'change', () => this.applyFilters());
        });
        this.filtersForm.addEventListener('reset', () => window.setTimeout(() => this.applyFilters(), 0));
        this.section.querySelectorAll('[data-sort]').forEach((button) => {
            button.addEventListener('click', () => this.changeSort(button.dataset.sort));
        });
    }

    currentFilters() {
        return {
            search: this.normalize(this.filtersForm.querySelector('[data-filter="search"]').value),
            airport: this.filtersForm.querySelector('[data-filter="airport"]').value,
            airline: this.filtersForm.querySelector('[data-filter="airline"]').value,
            year: this.filtersForm.querySelector('[data-filter="year"]').value,
            payment: this.filtersForm.querySelector('[data-filter="payment"]').value
        };
    }

    normalize(value) {
        return value.trim().toLocaleLowerCase('sk').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    rowMatches(row, filters) {
        const searchMatches = !filters.search || this.normalize(row.dataset.search).includes(filters.search);
        const airportMatches = !filters.airport || row.dataset.departureId === filters.airport || row.dataset.arrivalId === filters.airport;
        const airlineMatches = !filters.airline || row.dataset.airlineId === filters.airline;
        const yearMatches = !filters.year || row.dataset.date.startsWith(filters.year);
        const paymentMatches = !filters.payment || row.dataset.payment === filters.payment;
        return searchMatches && airportMatches && airlineMatches && yearMatches && paymentMatches;
    }

    applyFilters() {
        const filters = this.currentFilters();
        const visibleRows = this.rows.filter((row) => this.rowMatches(row, filters));
        this.sortRows(visibleRows);
        this.rows.forEach((row) => { row.hidden = !visibleRows.includes(row); });
        visibleRows.forEach((row) => this.body.appendChild(row));
        if (this.emptyState) this.body.appendChild(this.emptyState);
        this.updateSummary(visibleRows);
        if (this.emptyState) this.emptyState.hidden = visibleRows.length > 0;
        this.updateStatus(visibleRows.length);
    }

    changeSort(key) {
        this.sortDirection = this.sortKey === key ? this.sortDirection * -1 : 1;
        this.sortKey = key;
        this.updateSortIndicators();
        this.applyFilters();
    }

    sortRows(rows) {
        rows.sort((left, right) => {
            const a = this.sortValue(left, this.sortKey);
            const b = this.sortValue(right, this.sortKey);
            let result = typeof a === 'number' ? a - b : a.localeCompare(b, 'sk', { numeric: true, sensitivity: 'base' });
            if (result === 0) result = Number(left.dataset.id) - Number(right.dataset.id);
            return result * this.sortDirection;
        });
    }

    sortValue(row, key) {
        if (key === 'date') return row.dataset.date;
        if (key === 'number') return row.dataset.number;
        if (key === 'route') return row.dataset.route;
        if (key === 'airline') return row.dataset.airline;
        if (key === 'payment') return row.dataset.payment;
        if (key === 'distance') return Number(row.dataset.distance) || 0;
        if (key === 'price') return Number(row.dataset.price) || 0;
        return '';
    }

    updateSortIndicators() {
        this.section.querySelectorAll('[data-sort-column]').forEach((heading) => {
            const active = heading.dataset.sortColumn === this.sortKey;
            heading.setAttribute('aria-sort', active ? (this.sortDirection === 1 ? 'ascending' : 'descending') : 'none');
            const icon = heading.querySelector('[aria-hidden="true"]');
            if (icon) icon.textContent = active ? (this.sortDirection === 1 ? '↑' : '↓') : '↕';
        });
    }

    updateSummary(rows) {
        const distance = rows.reduce((sum, row) => sum + (Number(row.dataset.distance) || 0), 0);
        const price = rows.reduce((sum, row) => sum + (Number(row.dataset.price) || 0), 0);
        this.summaryCount.textContent = this.numberFormat.format(rows.length);
        this.summaryDistance.textContent = this.numberFormat.format(distance);
        this.summaryPrice.textContent = this.moneyFormat.format(price);
    }

    updateStatus(visibleCount) {
        const total = this.rows.length;
        this.status.textContent = `Zobrazených ${this.numberFormat.format(visibleCount)} z ${this.numberFormat.format(total)} letov.`;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const table = document.querySelector('[data-flight-table]');
    if (table) new FlightDiaryTable(table);
});
