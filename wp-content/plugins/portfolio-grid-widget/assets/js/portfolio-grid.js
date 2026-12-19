/**
 * Portfolio Grid Widget — Frontend JS
 * Handles: masonry distribution, card rendering, filter bar injection, filtering
 * Author: Hafiz Burhan Ulhaq | hafizburhanulhaq.com
 */
(function () {
  'use strict';

  /* ─── Height map for masonry (same as React) ─────────────────────── */
  var HEIGHT_LARGE  = 420;
  var HEIGHT_MEDIUM = 300;
  var HEIGHT_SMALL  = 220;

  /* Assign size bucket based on index cycling, matching React behavior */
  var SIZE_CYCLE = ['large', 'medium', 'small', 'small', 'medium', 'large'];

  function getSize(index) {
    return SIZE_CYCLE[index % SIZE_CYCLE.length];
  }

  function getHeight(size) {
    if (size === 'large')  return HEIGHT_LARGE;
    if (size === 'medium') return HEIGHT_MEDIUM;
    return HEIGHT_SMALL;
  }

  /* ─── SVG arrow icon ─────────────────────────────────────────────── */
  var ARROW_SVG =
    '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" ' +
    'stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' +
    '<path d="M5 12h14m-7-7 7 7-7 7"/></svg>';

  /* ─── Build a single card element ───────────────────────────────── */
  function buildCard(project, size) {
    var h       = getHeight(size);
    var accent  = project.accent || '#1A7FE8';

    var wrap = document.createElement('div');
    wrap.className = 'pgw-card-wrap';

    var card = document.createElement('div');
    card.className = 'pgw-card';
    card.style.cssText = 'height:' + h + 'px !important; min-height:' + h + 'px !important;';

    /* Image */
    var img = document.createElement('img');
    img.className   = 'pgw-card-img';
    img.src         = project.image || '';
    img.alt         = project.title || '';
    img.loading     = 'lazy';
    card.appendChild(img);

    /* Badge top-left */
    var badge = document.createElement('span');
    badge.className     = 'pgw-badge';
    badge.textContent   = project.category || '';
    badge.style.borderColor = accent + '30';
    card.appendChild(badge);

    /* Year pill top-right */
    var year = document.createElement('span');
    year.className   = 'pgw-year';
    year.textContent = project.year || '';
    card.appendChild(year);

    /* Overlay */
    var overlay = document.createElement('div');
    overlay.className = 'pgw-overlay';
    overlay.style.setProperty('--pgw-overlay-mid', 'rgba(0,0,0,0.55)');
    overlay.style.setProperty('--pgw-overlay-top', 'rgba(0,0,0,0.1)');

    /* Accent line */
    var accentLine = document.createElement('div');
    accentLine.className      = 'pgw-accent-line';
    accentLine.style.backgroundColor = accent;
    overlay.appendChild(accentLine);

    /* Title */
    var title = document.createElement('h3');
    title.className   = 'pgw-card-title';
    title.textContent = project.title || '';
    overlay.appendChild(title);

    /* Subtitle */
    var subtitle = document.createElement('p');
    subtitle.className   = 'pgw-card-subtitle';
    subtitle.textContent = project.subtitle || '';
    overlay.appendChild(subtitle);

    /* Button / Link */
    var btn;
    if (project.link) {
      btn      = document.createElement('a');
      btn.href = project.link;
      if (project.external) { btn.target = '_blank'; btn.rel = 'noopener noreferrer'; }
      if (project.nofollow) { btn.rel = (btn.rel ? btn.rel + ' ' : '') + 'nofollow'; }
    } else {
      btn = document.createElement('button');
      btn.type = 'button';
    }
    btn.className         = 'pgw-btn';
    btn.style.backgroundColor = accent;
    btn.innerHTML = (project.btn || 'View Case Study') + ' ' + ARROW_SVG;
    overlay.appendChild(btn);

    card.appendChild(overlay);
    wrap.appendChild(card);
    return wrap;
  }

  /* ─── Masonry: distribute projects into 3 columns ───────────────── */
  function distributeToColumns(projects, colEls) {
    var heights = [0, 0, 0];
    var gap     = 20; // fallback; actual gap comes from CSS variable

    // Try to read actual gap from CSS
    var gridEl = colEls[0] && colEls[0].parentElement;
    if (gridEl) {
      var cs = window.getComputedStyle(gridEl);
      var gapVal = parseInt(cs.columnGap || cs.gap || '20', 10);
      if (!isNaN(gapVal)) gap = gapVal;
    }

    // Clear columns
    colEls.forEach(function (col) { col.innerHTML = ''; });

    projects.forEach(function (project, i) {
      var minIdx = 0;
      heights.forEach(function (h, idx) { if (h < heights[minIdx]) minIdx = idx; });

      var size  = getSize(i);
      var cardEl = buildCard(project, size);
      colEls[minIdx].appendChild(cardEl);
      heights[minIdx] += getHeight(size) + gap;
    });
  }

  /* ─── Update meta bar ────────────────────────────────────────────── */
  function updateMetaBar(root, count, activeCategory) {
    var numEl   = root.querySelector('.pgw-count-num');
    var labelEl = root.querySelector('.pgw-count-label');
    if (numEl)   numEl.textContent   = count;
    if (labelEl) labelEl.textContent = count === 1 ? 'project' : 'projects';
  }

  /* ─── Init a single grid ─────────────────────────────────────────── */
  function initGrid(root) {
    var rawProjects   = root.getAttribute('data-projects')   || '[]';
    var rawCategories = root.getAttribute('data-categories') || '[]';
    var showMeta      = root.getAttribute('data-show-meta')  !== 'no';
    var gridId        = root.getAttribute('data-grid-id')    || root.id;

    var allProjects, allCategories;
    try { allProjects   = JSON.parse(rawProjects);   } catch(e) { allProjects   = []; }
    try { allCategories = JSON.parse(rawCategories); } catch(e) { allCategories = []; }

    var colEls = root.querySelectorAll('.pgw-col');
    if (!colEls.length) return;

    var activeCategory = 'All';

    function renderGrid(category) {
      activeCategory = category;
      var filtered = category === 'All'
        ? allProjects
        : allProjects.filter(function(p) { return p.category === category; });

      distributeToColumns(filtered, colEls);
      if (showMeta) updateMetaBar(root, filtered.length, category);
    }

    /* Initial render */
    renderGrid('All');

    /* ── Inject filter bar for linked [pgw_filter] shortcodes ── */
    function injectFilterBars() {
      var bars = document.querySelectorAll('.pgw-filter-bar[data-grid-id="' + gridId + '"]');
      bars.forEach(function(bar) {
        var inner = bar.querySelector('.pgw-filter-inner');
        if (!inner || inner.dataset.initialized) return;
        inner.dataset.initialized = 'true';

        var allCats = ['All'].concat(allCategories);
        inner.innerHTML = '';

        allCats.forEach(function(cat) {
          var btn = document.createElement('button');
          btn.className   = 'pgw-filter-btn' + (cat === 'All' ? ' pgw-filter-btn--active' : '');
          btn.textContent = cat;
          btn.setAttribute('data-cat', cat);

          btn.addEventListener('click', function() {
            /* update active state across ALL bars linked to this grid */
            document.querySelectorAll('.pgw-filter-bar[data-grid-id="' + gridId + '"] .pgw-filter-btn')
              .forEach(function(b) {
                b.classList.toggle('pgw-filter-btn--active', b.getAttribute('data-cat') === cat);
              });
            renderGrid(cat);
          });

          inner.appendChild(btn);
        });
      });
    }

    /* Run immediately + re-run after short delay (for Elementor preview) */
    injectFilterBars();
    setTimeout(injectFilterBars, 300);

    /* Expose API so external code can trigger filter */
    root._pgwFilter = renderGrid;

    /* Listen for custom event */
    document.addEventListener('pgw:filter', function(e) {
      if (e.detail && e.detail.gridId === gridId) {
        renderGrid(e.detail.category || 'All');
      }
    });
  }

  /* ─── Boot ───────────────────────────────────────────────────────── */
  function boot() {
    document.querySelectorAll('.pgw-grid-root').forEach(initGrid);
  }

  /* Elementor frontend hook */
  if (window.elementorFrontend) {
    window.elementorFrontend.hooks.addAction('frontend/element_ready/pgw_portfolio_grid.default', function($el) {
      var root = $el[0] && $el[0].querySelector('.pgw-grid-root');
      if (root) initGrid(root);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
