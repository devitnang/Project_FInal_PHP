<!-- ════════════════════════════════════════ BOOKS ════════════════════════ -->
<main class="container books-section animate-on-scroll" id="booksSection">
  <div class="section-head">
    <h2 data-en="All Books" data-km="សៀវភៅទាំងអស់">All Books</h2>
    <div class="cat-tabs" id="catTabs">
      <button class="cat-tab active" id="tab-all" onclick="filterCat(null)">
        <span data-en="All" data-km="ទាំងអស់">All</span>
      </button>
    </div>
  </div>

  <!-- Books grid -->
  <div class="books-grid" id="booksGrid">
    <!-- Skeleton placeholders -->
    <?php for($i=0;$i<8;$i++): ?>
    <div class="book-card skeleton-card">
      <div class="book-cover skeleton"></div>
      <div class="book-info">
        <div class="skeleton" style="height: 18px; width: 85%; border-radius: 4px; margin-bottom: 8px"></div>
        <div class="skeleton" style="height: 12px; width: 60%; border-radius: 4px; margin-bottom: 12px"></div>
        <div style="display: flex; justify-content: space-between; margin-top: auto; padding-top: 10px;">
          <div class="skeleton" style="height: 11px; width: 30%; border-radius: 4px"></div>
          <div class="skeleton" style="height: 11px; width: 40%; border-radius: 4px"></div>
        </div>
      </div>
    </div>
    <?php endfor; ?>
  </div>

  <!-- Load more -->
  <div class="load-more">
    <button class="btn-outline" id="loadMoreBtn" onclick="loadMore()" style="display:none"
      data-en="Load More" data-km="ផ្ទុកបន្ថែម">Load More</button> 
  </div>
</main>
