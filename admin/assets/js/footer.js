/**
 * SETEC Library — Footer Settings Module
 * Tabs: 1) Footer Content (bilingual)  2) Social Media Links Manager
 */

/* ── Icon catalogue ───────────────────────────────────────────────────────── */
const SOCIAL_ICONS = [
  { label:'Facebook',   icon:'fa-brands fa-facebook-f',   color:'#1877f2' },
  { label:'Instagram',  icon:'fa-brands fa-instagram',    color:'#e1306c' },
  { label:'Twitter / X',icon:'fa-brands fa-twitter',      color:'#1da1f2' },
  { label:'LinkedIn',   icon:'fa-brands fa-linkedin-in',  color:'#0077b5' },
  { label:'YouTube',    icon:'fa-brands fa-youtube',      color:'#ff0000' },
  { label:'GitHub',     icon:'fa-brands fa-github',       color:'#24292e' },
  { label:'TikTok',     icon:'fa-brands fa-tiktok',       color:'#010101' },
  { label:'Telegram',   icon:'fa-brands fa-telegram',     color:'#229ed9' },
  { label:'WhatsApp',   icon:'fa-brands fa-whatsapp',     color:'#25d366' },
  { label:'Pinterest',  icon:'fa-brands fa-pinterest',    color:'#e60023' },
  { label:'Discord',    icon:'fa-brands fa-discord',      color:'#5865f2' },
  { label:'Snapchat',   icon:'fa-brands fa-snapchat',     color:'#fffc00' },
  { label:'Reddit',     icon:'fa-brands fa-reddit-alien', color:'#ff4500' },
  { label:'Twitch',     icon:'fa-brands fa-twitch',       color:'#9146ff' },
  { label:'Dribbble',   icon:'fa-brands fa-dribbble',     color:'#ea4c89' },
  { label:'Behance',    icon:'fa-brands fa-behance',      color:'#1769ff' },
  { label:'Medium',     icon:'fa-brands fa-medium',       color:'#00ab6c' },
  { label:'Spotify',    icon:'fa-brands fa-spotify',      color:'#1db954' },
];

let _socialLinks   = [];   // current list
let _socialDragSrc = null; // drag-and-drop source index

/* ══════════════════════════════════════════════════════════════════════════════
   RENDER — main entry point
══════════════════════════════════════════════════════════════════════════════ */
async function renderFooter() {
  const mc = document.getElementById('mainContent');
  mc.innerHTML = `
  <div class="fs-page">

    <!-- ── Tab Bar ─────────────────────────────────────────────────────── -->
    <div class="fs-tabs">
      <button class="fs-tab active" id="ftab-content" onclick="fsTab('content')">
        <i class="fa-solid fa-file-lines"></i> Footer Content
      </button>
      <button class="fs-tab" id="ftab-social" onclick="fsTab('social')">
        <i class="fa-solid fa-share-nodes"></i> Social Media
      </button>
    </div>

    <!-- ── Tab: Footer Content ─────────────────────────────────────────── -->
    <div class="fs-panel" id="fs-content">
      <div class="fs-card">
        <div class="fs-card-header">
          <div class="fs-card-icon"><i class="fa-solid fa-align-left"></i></div>
          <div>
            <h3>About Text</h3>
            <p>Short description shown in the footer brand column</p>
          </div>
        </div>
        <div class="fs-grid2">
          <div class="fs-fg">
            <label class="fs-label"><span class="lang-badge en">EN</span> About</label>
            <textarea id="fAboutEn" class="fs-textarea" rows="3" placeholder="About the library…"></textarea>
          </div>
          <div class="fs-fg">
            <label class="fs-label"><span class="lang-badge km">ខ្មែរ</span> About</label>
            <textarea id="fAboutKm" class="fs-textarea" rows="3" placeholder="អំពីបណ្ណាល័យ…"></textarea>
          </div>
        </div>
      </div>

      <div class="fs-card">
        <div class="fs-card-header">
          <div class="fs-card-icon"><i class="fa-solid fa-address-card"></i></div>
          <div>
            <h3>Contact Information</h3>
            <p>Address, phone, and email displayed in the Contact column</p>
          </div>
        </div>
        <div class="fs-grid2">
          <div class="fs-fg">
            <label class="fs-label"><span class="lang-badge en">EN</span> Address</label>
            <input type="text" id="fAddrEn" class="fs-input" placeholder="No. 10, Street 2004, Phnom Penh">
          </div>
          <div class="fs-fg">
            <label class="fs-label"><span class="lang-badge km">ខ្មែរ</span> Address</label>
            <input type="text" id="fAddrKm" class="fs-input" placeholder="លេខ ១០, ផ្លូវ ២០០៤, ភ្នំពេញ">
          </div>
          <div class="fs-fg">
            <label class="fs-label"><i class="fa-solid fa-phone fs-ico"></i> Phone (EN)</label>
            <input type="text" id="fPhoneEn" class="fs-input" placeholder="+855 23 000 000">
          </div>
          <div class="fs-fg">
            <label class="fs-label"><i class="fa-solid fa-phone fs-ico"></i> Phone (KM)</label>
            <input type="text" id="fPhoneKm" class="fs-input" placeholder="+855 23 000 000">
          </div>
          <div class="fs-fg">
            <label class="fs-label"><i class="fa-solid fa-envelope fs-ico"></i> Email (EN)</label>
            <input type="text" id="fEmailEn" class="fs-input" placeholder="library@setec.edu.kh">
          </div>
          <div class="fs-fg">
            <label class="fs-label"><i class="fa-solid fa-envelope fs-ico"></i> Email (KM)</label>
            <input type="text" id="fEmailKm" class="fs-input" placeholder="library@setec.edu.kh">
          </div>
        </div>
      </div>

      <div class="fs-card">
        <div class="fs-card-header">
          <div class="fs-card-icon"><i class="fa-regular fa-copyright"></i></div>
          <div>
            <h3>Copyright Notice</h3>
            <p>Text displayed at the very bottom of the page</p>
          </div>
        </div>
        <div class="fs-grid2">
          <div class="fs-fg">
            <label class="fs-label"><span class="lang-badge en">EN</span> Copyright</label>
            <input type="text" id="fCpEn" class="fs-input" placeholder="© 2024 SETEC Library. All rights reserved.">
          </div>
          <div class="fs-fg">
            <label class="fs-label"><span class="lang-badge km">ខ្មែរ</span> Copyright</label>
            <input type="text" id="fCpKm" class="fs-input" placeholder="© ២០២៤ បណ្ណាល័យ SETEC។">
          </div>
        </div>
      </div>

      <div class="fs-actions">
        <button class="fs-btn-save" onclick="saveFooter()">
          <i class="fa-solid fa-floppy-disk"></i> Save Footer Content
        </button>
      </div>
    </div>

    <!-- ── Tab: Social Media ───────────────────────────────────────────── -->
    <div class="fs-panel hidden" id="fs-social">

      <!-- Live Preview Bar -->
      <div class="fs-preview-bar">
        <span class="fs-preview-label"><i class="fa-solid fa-eye"></i> Live Preview</span>
        <div id="socialPreview" class="fs-preview-icons"></div>
      </div>

      <!-- Links Table (uses shared admin table-card pattern) -->
      <div class="table-card">
        <div class="table-head">
          <h3><i class="fa-solid fa-share-nodes" style="color:var(--g);margin-right:8px"></i>Social Media Links</h3>
          <div class="table-filters">
            <span style="font-size:.8rem;color:var(--text-muted)"><i class="fa-solid fa-grip-vertical"></i> Drag rows to reorder</span>
            <button class="btn-sm btn-green" onclick="openSocialModal()">
              <i class="fa-solid fa-plus"></i> Add Link
            </button>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table id="socialTable">
            <thead>
              <tr>
                <th style="width:36px"></th>
                <th>Platform</th>
                <th>Icon</th>
                <th>URL</th>
                <th>Color</th>
                <th>Status</th>
                <th style="width:100px">Actions</th>
              </tr>
            </thead>
            <tbody id="socialList">
              <tr class="empty-row"><td colspan="7">Loading…</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="fs-actions" style="margin-top:4px">
        <button class="btn-sm btn-green" onclick="saveSocialOrder()">
          <i class="fa-solid fa-arrows-up-down"></i> Save Order
        </button>
      </div>
    </div>

  </div>

  <!-- ── Social Media Modal ─────────────────────────────────────────────── -->
  <div class="modal-ov" id="socialModal">
    <div class="fs-modal">
      <div class="fs-modal-head">
        <h3 id="socialModalTitle">Add Social Link</h3>
        <button class="fs-modal-close" onclick="closeModal('socialModal')">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="fs-modal-body">

        <!-- Quick-pick icons -->
        <div class="fs-fg">
          <label class="fs-label">Quick Pick Platform</label>
          <div class="fs-icon-grid" id="iconPickerGrid"></div>
        </div>

        <div class="fs-grid2">
          <div class="fs-fg">
            <label class="fs-label">Platform Name <span class="req">*</span></label>
            <input type="text" id="smPlatform" class="fs-input" placeholder="e.g. Facebook">
          </div>
          <div class="fs-fg">
            <label class="fs-label">Brand Color <span class="req">*</span></label>
            <div class="fs-color-wrap">
              <input type="color" id="smColor" class="fs-color-input" value="#1877f2">
              <input type="text"  id="smColorHex" class="fs-input" value="#1877f2" maxlength="7"
                     onchange="smSyncColor(this.value)" oninput="smSyncColor(this.value)">
            </div>
          </div>
        </div>

        <div class="fs-fg">
          <label class="fs-label">Font Awesome Icon Class <span class="req">*</span></label>
          <input type="text" id="smIcon" class="fs-input" placeholder="fa-brands fa-facebook-f">
          <span class="fs-hint">Find classes at <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com/icons</a></span>
        </div>

        <div class="fs-fg">
          <label class="fs-label">URL <span class="req">*</span></label>
          <input type="url" id="smUrl" class="fs-input" placeholder="https://facebook.com/yourpage">
        </div>

        <div class="fs-fg fs-toggle-row">
          <label class="fs-label">Active</label>
          <label class="fs-switch">
            <input type="checkbox" id="smActive" checked>
            <span class="fs-slider"></span>
          </label>
        </div>

        <!-- Icon preview -->
        <div class="fs-modal-preview">
          <span class="fs-preview-label">Preview</span>
          <div class="fs-preview-single" id="smPreview">
            <i class="fa-brands fa-facebook-f"></i>
          </div>
        </div>

      </div>
      <div class="fs-modal-foot">
        <button class="fs-btn-cancel" onclick="closeModal('socialModal')">Cancel</button>
        <button class="fs-btn-save" id="smSaveBtn" onclick="saveSocialLink()">
          <i class="fa-solid fa-floppy-disk"></i> Save
        </button>
      </div>
    </div>
  </div>`;

  /* populate icon picker */
  const grid = document.getElementById('iconPickerGrid');
  SOCIAL_ICONS.forEach(s => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'fs-icon-pick';
    btn.title = s.label;
    btn.style.setProperty('--sc', s.color);
    btn.innerHTML = `<i class="${s.icon}"></i><span>${s.label}</span>`;
    btn.onclick = () => smPickIcon(s);
    grid.appendChild(btn);
  });

  /* live modal preview sync */
  ['smIcon','smColor','smColorHex'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', smUpdatePreview);
  });
  document.getElementById('smColor').addEventListener('input', e => {
    document.getElementById('smColorHex').value = e.target.value;
    smUpdatePreview();
  });

  /* load data */
  await Promise.all([loadFooterContent(), loadSocialLinks()]);
}

/* ── Tab switching ────────────────────────────────────────────────────────── */
function fsTab(tab) {
  ['content','social'].forEach(t => {
    document.getElementById('ftab-' + t).classList.toggle('active', t === tab);
    document.getElementById('fs-' + t).classList.toggle('hidden', t !== tab);
  });
}

/* ══════════════════════════════════════════════════════════════════════════════
   FOOTER CONTENT
══════════════════════════════════════════════════════════════════════════════ */
async function loadFooterContent() {
  try {
    const d = await api(`${API}/footer.php`);
    const f = d.footer || {};
    const set = (id, key, lang) => {
      const el = document.getElementById(id);
      if (el && f[key]) el.value = f[key][lang] || '';
    };
    set('fAboutEn','about','en');   set('fAboutKm','about','km');
    set('fAddrEn','address','en');  set('fAddrKm','address','km');
    set('fPhoneEn','phone','en');   set('fPhoneKm','phone','km');
    set('fEmailEn','email','en');   set('fEmailKm','email','km');
    set('fCpEn','copyright','en');  set('fCpKm','copyright','km');
  } catch(e) { toast(e.message, false); }
}

async function saveFooter() {
  const g = id => document.getElementById(id)?.value || '';
  const body = {
    about_en:g('fAboutEn'), about_km:g('fAboutKm'),
    address_en:g('fAddrEn'), address_km:g('fAddrKm'),
    phone_en:g('fPhoneEn'), phone_km:g('fPhoneKm'),
    email_en:g('fEmailEn'), email_km:g('fEmailKm'),
    copyright_en:g('fCpEn'), copyright_km:g('fCpKm'),
  };
  try {
    await api(`${API}/footer.php`, {method:'PUT', headers:{'Content-Type':'application/json'}, body:JSON.stringify(body)});
    toast('✅ Footer content saved!');
  } catch(e) { toast(e.message, false); }
}

/* ══════════════════════════════════════════════════════════════════════════════
   SOCIAL MEDIA LINKS
══════════════════════════════════════════════════════════════════════════════ */
async function loadSocialLinks() {
  try {
    const d = await api(`${API}/social.php`);
    _socialLinks = d.links || [];
    renderSocialList();
    renderSocialPreview();
  } catch(e) { toast(e.message, false); }
}

function renderSocialList() {
  const tbody = document.getElementById('socialList');
  if (!tbody) return;

  if (!_socialLinks.length) {
    tbody.innerHTML = `<tr class="empty-row"><td colspan="7">No social links yet — click <strong>+ Add Link</strong> to get started.</td></tr>`;
    return;
  }

  tbody.innerHTML = _socialLinks.map((l, i) => `
    <tr draggable="true"
        ondragstart="smDragStart(${i})" ondragover="smDragOver(event,${i})" ondrop="smDrop(event,${i})"
        ondragend="smDragEnd()"
        style="cursor:default">
      <td style="text-align:center;cursor:grab;color:var(--text-muted)" title="Drag to reorder">
        <i class="fa-solid fa-grip-vertical"></i>
      </td>
      <td>
        <div style="display:flex;align-items:center;gap:8px">
          <span style="width:10px;height:10px;border-radius:50%;background:${esc(l.color)};display:inline-block;flex-shrink:0"></span>
          <strong>${esc(l.platform)}</strong>
        </div>
      </td>
      <td>
        <span style="display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:99px;font-size:.78rem;background:${esc(l.color)}18;color:${esc(l.color)};border:1px solid ${esc(l.color)}33">
          <i class="${esc(l.icon)}"></i>
          <code style="font-size:.7rem">${esc(l.icon)}</code>
        </span>
      </td>
      <td><a href="${esc(l.url)}" target="_blank" style="color:var(--g);font-size:.82rem;word-break:break-all">${esc(l.url)}</a></td>
      <td>
        <div style="width:22px;height:22px;border-radius:6px;background:${esc(l.color)};box-shadow:0 1px 4px rgba(0,0,0,.15)" title="${esc(l.color)}"></div>
      </td>
      <td>
        <span class="badge ${+l.is_active ? 'badge-green' : 'badge-red'}">${+l.is_active ? 'Active' : 'Inactive'}</span>
      </td>
      <td>
        <div class="action-btns">
          <button class="btn-action btn-edit" title="Edit" onclick="openSocialModal(${l.id})">
            <i class="fa-regular fa-pen-to-square"></i>
          </button>
          <button class="btn-action btn-delete" title="Delete" onclick="deleteSocialLink(${l.id},'${esc(l.platform)}')">
            <i class="fa-regular fa-trash-can"></i>
          </button>
        </div>
      </td>
    </tr>`).join('');
}

function renderSocialPreview() {
  const bar = document.getElementById('socialPreview');
  if (!bar) return;
  const active = _socialLinks.filter(l => +l.is_active);
  bar.innerHTML = active.length
    ? active.map(l => `
        <a class="fs-prev-icon" style="background:${esc(l.color)}" href="${esc(l.url)}" target="_blank" title="${esc(l.platform)}">
          <i class="${esc(l.icon)}"></i>
        </a>`).join('')
    : '<span style="color:var(--text-muted);font-size:.85rem">No active links</span>';
}

/* ── Drag & Drop reorder ──────────────────────────────────────────────────── */
function smDragStart(i)  { _socialDragSrc = i; }
function smDragEnd() {
  document.querySelectorAll('#socialList tr').forEach(r => { r.style.background = ''; r.style.outline = ''; });
}
function smDragOver(e, i) {
  e.preventDefault();
  document.querySelectorAll('#socialList tr').forEach((r, idx) => {
    r.style.background = idx === i ? 'rgba(0,166,81,.08)' : '';
    r.style.outline    = idx === i ? '2px dashed var(--g)' : '';
  });
}
function smDrop(e, i) {
  e.preventDefault();
  if (_socialDragSrc === null || _socialDragSrc === i) return;
  const moved = _socialLinks.splice(_socialDragSrc, 1)[0];
  _socialLinks.splice(i, 0, moved);
  _socialDragSrc = null;
  renderSocialList();
  renderSocialPreview();
}

async function saveSocialOrder() {
  try {
    await api(`${API}/social.php?action=reorder`, {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ order: _socialLinks.map(l => l.id) })
    });
    toast('✅ Order saved!');
  } catch(e) { toast(e.message, false); }
}

async function toggleSocialActive(id, active) {
  try {
    await api(`${API}/social.php?id=${id}`, {
      method: 'PUT',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ is_active: active ? 1 : 0 })
    });
    const link = _socialLinks.find(l => l.id == id);
    if (link) link.is_active = active ? 1 : 0;
    renderSocialPreview();
    toast(active ? '✅ Link enabled' : '⚠ Link disabled');
  } catch(e) { toast(e.message, false); }
}

async function deleteSocialLink(id, platform) {
  confirm2(`Delete "${platform}"? This cannot be undone.`, async () => {
    try {
      await api(`${API}/social.php?id=${id}`, { method:'DELETE' });
      _socialLinks = _socialLinks.filter(l => l.id != id);
      renderSocialList();
      renderSocialPreview();
      toast('🗑 Link deleted');
    } catch(e) { toast(e.message, false); }
  });
}

/* ── Add / Edit Modal ─────────────────────────────────────────────────────── */
let _editSocialId = null;

function openSocialModal(id = null) {
  _editSocialId = id;
  const title = document.getElementById('socialModalTitle');
  title.textContent = id ? 'Edit Social Link' : 'Add Social Link';

  // Reset form
  const clear = (el, val) => { const e = document.getElementById(el); if(e) e.value = val; };
  clear('smPlatform',''); clear('smIcon',''); clear('smUrl','');
  clear('smColor','#1877f2'); clear('smColorHex','#1877f2');
  document.getElementById('smActive').checked = true;
  document.querySelectorAll('.fs-icon-pick').forEach(b => b.classList.remove('selected'));

  if (id) {
    const link = _socialLinks.find(l => l.id == id);
    if (link) {
      clear('smPlatform', link.platform);
      clear('smIcon',     link.icon);
      clear('smUrl',      link.url);
      clear('smColor',    link.color);
      clear('smColorHex', link.color);
      document.getElementById('smActive').checked = !!+link.is_active;
      smUpdatePreview();
    }
  } else {
    smUpdatePreview();
  }

  openModal('socialModal');
}

function smPickIcon(s) {
  document.getElementById('smPlatform').value = s.label;
  document.getElementById('smIcon').value      = s.icon;
  document.getElementById('smColor').value     = s.color;
  document.getElementById('smColorHex').value  = s.color;
  document.querySelectorAll('.fs-icon-pick').forEach(b =>
    b.classList.toggle('selected', b.title === s.label));
  smUpdatePreview();
}

function smSyncColor(hex) {
  if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
    document.getElementById('smColor').value = hex;
    smUpdatePreview();
  }
}

function smUpdatePreview() {
  const icon   = document.getElementById('smIcon')?.value || 'fa-solid fa-link';
  const color  = document.getElementById('smColor')?.value || '#1877f2';
  const prev   = document.getElementById('smPreview');
  if (prev) {
    prev.style.background = color;
    prev.innerHTML = `<i class="${esc(icon)}"></i>`;
  }
}

async function saveSocialLink() {
  const g = id => document.getElementById(id)?.value?.trim() || '';
  const platform = g('smPlatform');
  const icon     = g('smIcon');
  const url      = g('smUrl');
  const color    = g('smColor');
  const is_active= document.getElementById('smActive').checked ? 1 : 0;

  if (!platform || !icon || !url) {
    toast('Platform, icon, and URL are required.', false);
    return;
  }

  const body = { platform, icon, url, color, is_active };

  try {
    if (_editSocialId) {
      await api(`${API}/social.php?id=${_editSocialId}`, {
        method:'PUT', headers:{'Content-Type':'application/json'}, body:JSON.stringify(body)
      });
      toast('✅ Link updated!');
    } else {
      await api(`${API}/social.php`, {
        method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(body)
      });
      toast('✅ Link added!');
    }
    closeModal('socialModal');
    await loadSocialLinks();
  } catch(e) { toast(e.message, false); }
}
