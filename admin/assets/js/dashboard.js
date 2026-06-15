/**
 * SETEC Library — Dashboard Module
 * Renders the admin dashboard with stats cards and recent data tables.
 */

async function renderDashboard(){
  document.getElementById('mainContent').innerHTML=`<div class="stats-grid">
    ${['books','users','slides','categories'].map(k=>`
      <div class="stat-card stat-${k}">
        <div class="stat-card-body">
          <div class="stat-card-info">
            <div class="val" id="stat-${k}">…</div>
            <div class="lbl">${k === 'slides' ? 'Slideshow' : k.charAt(0).toUpperCase()+k.slice(1)}</div>
          </div>
          <div class="stat-card-icon">
            <i class="${{books:'fa-solid fa-book',users:'fa-solid fa-users',slides:'fa-solid fa-images',categories:'fa-solid fa-layer-group'}[k]}"></i>
          </div>
        </div>
      </div>
    `).join('')}
  </div>
  <div class="dashboard-grid">
    <div class="table-card">
      <div class="table-head">
        <h3>Recent Books</h3>
        <button class="btn-outline-sm" onclick="show('books')">View all</button>
      </div>
      <div id="recentBooks">
        <table>
          <thead>
            <tr>
              <th>Title</th>
              <th>Author</th>
              <th>Views</th>
            </tr>
          </thead>
          <tbody id="rbTbody">
            <tr class="empty-row">
              <td colspan="3">Loading…</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="table-card">
      <div class="table-head">
        <h3>Recent Users</h3>
        <button class="btn-outline-sm" onclick="show('users')">View all</button>
      </div>
      <table>
        <thead>
          <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Joined</th>
          </tr>
        </thead>
        <tbody id="ruTbody">
          <tr class="empty-row">
            <td colspan="3">Loading…</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>`;
  
  try{
    const [b,u,s,c]=await Promise.all([
      api(`${API}/books.php?all=1&limit=100`),
      api(`${API}/users.php`),
      api(`${API}/slides.php?all=1`),
      api(`${API}/categories.php`)
    ]);
    animateCounter('stat-books', b.total||0, 1400, 100);
    animateCounter('stat-users', (u.users||[]).length, 1400, 250);
    animateCounter('stat-slides', (s.slides||[]).length, 1400, 400);
    animateCounter('stat-categories', (c.categories||[]).length, 1400, 550);
    
    document.getElementById('rbTbody').innerHTML = (b.books||[]).slice(0,5).map(bk=>`
      <tr>
        <td>${esc(bk.title)}</td>
        <td>${esc(bk.author)}</td>
        <td><i class="fa-regular fa-eye" style="margin-right: 4px; color: #9CA3AF;"></i>${bk.views}</td>
      </tr>
    `).join('')||`<tr class="empty-row"><td colspan="3">No books yet</td></tr>`;
    
    document.getElementById('ruTbody').innerHTML = (u.users||[]).slice(0,5).map(us=>`
      <tr>
        <td>${esc(us.username)}</td>
        <td><span class="badge badge-${us.role==='admin'?'blue':'gray'}">${us.role}</span></td>
        <td>${us.created_at?.slice(0,10)||''}</td>
      </tr>
    `).join('')||`<tr class="empty-row"><td colspan="3">No users yet</td></tr>`;
  }catch(e){
    toast('Failed to load stats','err');
  }
}

/**
 * Animated counter that counts from 0 to the target value using requestAnimationFrame.
 * Supports a delayed start to align with CSS entrance transitions.
 */
function animateCounter(id, targetVal, duration = 1400, delay = 0) {
  const el = document.getElementById(id);
  if (!el) return;
  
  el.textContent = "0";
  
  setTimeout(() => {
    const startVal = 0;
    const startTime = performance.now();
    
    function update(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      
      // Ease-out quadratic function
      const easeProgress = progress * (2 - progress);
      const currentVal = Math.floor(startVal + (targetVal - startVal) * easeProgress);
      
      el.textContent = currentVal;
      
      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        el.textContent = targetVal;
      }
    }
    
    requestAnimationFrame(update);
  }, delay);
}
