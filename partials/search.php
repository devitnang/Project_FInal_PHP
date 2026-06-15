<!-- ════════════════════════════════════════ SEARCH ════════════════════════ -->
<div class="search-wrap animate-on-scroll">
  <div class="search-box-pill">
    <div class="search-input-wrapper">
      <i class="fa-solid fa-magnifying-glass search-icon-left"></i>
      <input type="search" id="searchInput"
        data-en-placeholder="Search by title or author…"
        data-km-placeholder="ស្វែងរកតាមចំណងជើង ឬអ្នកនិពន្ធ…"
        placeholder="Search by title or author…"
        aria-label="Search books"
        autocomplete="off">
      <div class="search-right-elements">
        <kbd class="search-shortcut">⌘ K</kbd>
        <button class="search-action-btn" onclick="doSearch()" aria-label="Search">
          <i class="fa-solid fa-arrow-right"></i>
        </button>
      </div>
    </div>
  </div>
  <div class="search-suggestions" id="searchSuggestions"></div>
</div>
