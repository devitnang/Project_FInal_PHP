/**
 * SETEC Library — Table Sort Utility
 * Provides client-side column sorting for any admin table.
 *
 * Usage:
 *   1. Add data-sort="key" to each <th> you want sortable.
 *   2. Call initTableSort(tableEl, getData, renderRows) once the table is in the DOM.
 *      - tableEl  : the <table> element
 *      - getData  : () => array  — function that returns the current full dataset
 *      - renderRows : (rows) => void — function that renders the sorted rows
 */

function initTableSort(tableEl, getData, renderRows) {
  if (!tableEl) return;

  // Sort state for this table instance
  let sortKey = null;
  let sortDir = 1; // 1 = asc, -1 = desc

  const ths = tableEl.querySelectorAll('thead th[data-sort]');

  ths.forEach(th => {
    th.classList.add('sortable-th');

    // Build indicator span
    const indicator = document.createElement('span');
    indicator.className = 'sort-indicator';
    indicator.innerHTML = '<i class="fa-solid fa-sort"></i>';
    th.appendChild(indicator);

    th.addEventListener('click', () => {
      const key = th.dataset.sort;

      if (sortKey === key) {
        sortDir *= -1; // flip direction
      } else {
        sortKey = key;
        sortDir = 1;
      }

      // Update visual state on all sortable headers
      ths.forEach(t => {
        t.classList.remove('sort-asc', 'sort-desc');
        t.querySelector('.sort-indicator').innerHTML = '<i class="fa-solid fa-sort"></i>';
      });

      th.classList.add(sortDir === 1 ? 'sort-asc' : 'sort-desc');
      th.querySelector('.sort-indicator').innerHTML = sortDir === 1
        ? '<i class="fa-solid fa-sort-up"></i>'
        : '<i class="fa-solid fa-sort-down"></i>';

      // Sort and re-render
      const sorted = [...getData()].sort((a, b) => {
        let av = a[key], bv = b[key];

        // Nulls last
        if (av == null) av = '';
        if (bv == null) bv = '';

        // Numeric sort
        const an = parseFloat(av), bn = parseFloat(bv);
        if (!isNaN(an) && !isNaN(bn)) return (an - bn) * sortDir;

        // String sort (case-insensitive)
        return String(av).toLowerCase().localeCompare(String(bv).toLowerCase()) * sortDir;
      });

      renderRows(sorted);
    });
  });
}
