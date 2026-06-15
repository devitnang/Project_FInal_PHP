/**
 * SETEC Library — Admin App Core
 * Navigation, API helper, toast, confirm, modal, and utility functions.
 */

/* ════════════════════════ CONFIG ══════════════════════════════════════════ */
const API = '../api';
let _confirmCb = null;

/* ════════════════════════ NAVIGATION ══════════════════════════════════════ */
const sections = ['dashboard','books','categories','users','slides','footer'];
const titles   = {dashboard:'Dashboard',books:'Books',categories:'Categories',users:'Users',slides:'Slideshow',footer:'Footer Settings'};

function show(sec){
  sections.forEach(s=>{
    const item = document.getElementById('nav-'+s);
    if(item) {
      const isActive = s === sec;
      item.classList.toggle('active', isActive);
      if(isActive) {
        // Automatically expand the parent dropdown containing the active item
        const parentDropdown = item.closest('.sb-dropdown');
        if(parentDropdown) {
          parentDropdown.classList.add('open');
        }
      }
    }
  });
  // Use the current language's translation for the page title
  const lang = (typeof adminLang !== 'undefined') ? adminLang : 'en';
  const t = (typeof ADMIN_TRANSLATIONS !== 'undefined') ? (ADMIN_TRANSLATIONS[lang] || ADMIN_TRANSLATIONS['en']) : {};
  document.getElementById('pageTitle').textContent = t[sec] || titles[sec] || sec;
  
  const main = document.getElementById('mainContent');
  if (main) {
    main.classList.remove('animate-section-entrance');
    void main.offsetWidth; // Force layout reflow to reset keyframe sequence
    main.classList.add('animate-section-entrance');
  }

  const fn = {dashboard:renderDashboard,books:renderBooks,categories:renderCats,users:renderUsers,slides:renderSlides,footer:renderFooter};
  if(fn[sec]) fn[sec]();

  // Close sidebar on mobile
  if (window.innerWidth <= 768) {
    closeSidebar();
  }
}

function toggleSidebarDropdown(id) {
  const el = document.getElementById(id);
  if (!el) return;
  const isOpen = el.classList.contains('open');
  // Collapse other dropdowns for accordion effect
  document.querySelectorAll('.sb-dropdown').forEach(d => {
    if (d !== el) d.classList.remove('open');
  });
  el.classList.toggle('open', !isOpen);
}

function toggleSidebar(e) {
  if (e) e.stopPropagation();
  const sb = document.querySelector('.sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  if (sb && overlay) {
    const isOpen = sb.classList.toggle('open-mobile');
    overlay.classList.toggle('show', isOpen);
  }
}

function closeSidebar() {
  const sb = document.querySelector('.sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  if (sb && overlay) {
    sb.classList.remove('open-mobile');
    overlay.classList.remove('show');
  }
}

function toggleProfileMenu(e) {
  e.stopPropagation();
  const dp = document.getElementById('profileDropdown');
  if (dp) dp.classList.toggle('open');
}

/* ════════════════════════ API HELPER ══════════════════════════════════════ */
async function api(url, opts={}){
  const r = await fetch(url, opts);
  const j = await r.json().catch(()=>({}));
  if(!r.ok) throw new Error(j.error||'Request failed');
  return j;
}

/* ════════════════════════ TOAST ════════════════════════════════════════════ */
function toast(msg, ok=true){
  const t=document.getElementById('toast');
  t.textContent=msg; t.className=`toast show ${ok?'ok':'err'}`;
  setTimeout(()=>t.className='toast',2500);
}

/* ════════════════════════ CONFIRM ══════════════════════════════════════════ */
function confirm2(msg, cb){
  _confirmCb=cb;
  document.getElementById('confirmMsg').textContent=msg;
  document.getElementById('confirmOv').classList.add('open');
  document.getElementById('confirmOkBtn').onclick=()=>{closeConfirm();cb()};
}
function closeConfirm(){ document.getElementById('confirmOv').classList.remove('open'); }

/* ════════════════════════ MODALS ════════════════════════════════════════════ */
function openModal(id){  document.getElementById(id).classList.add('open');}
function closeModal(id){ document.getElementById(id).classList.remove('open');}
document.addEventListener('click',e=>{
  if(e.target.classList.contains('modal-ov')) e.target.classList.remove('open');
  
  // Close topbar profile menu if clicking outside of it
  const dp = document.getElementById('profileDropdown');
  if (dp && !dp.contains(e.target)) {
    dp.classList.remove('open');
  }
});

/* ════════════════════════ FILE HELPERS ════════════════════════════════════ */
function previewFile(inp, labelId){
  const lbl=document.getElementById(labelId);
  if(lbl) lbl.textContent = inp.files[0]?.name||'No file chosen';
}
function previewImg(inp, prevId){
  const prev=document.getElementById(prevId);
  if(!prev) return;
  if(inp.files[0]){
    const url=URL.createObjectURL(inp.files[0]);
    prev.querySelector('img').src=url;
    prev.style.display='block';
  }
}

/* ════════════════════════ UTILITIES ════════════════════════════════════════ */
function esc(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

/* ════════════════════════ ADMIN THEME ══════════════════════════════════════ */
const ADMIN_THEME_KEY = 'admin-theme';
const ADMIN_LANG_KEY  = 'admin-lang';

function adminApplyTheme(theme) {
  document.documentElement.setAttribute('data-admin-theme', theme);
  localStorage.setItem(ADMIN_THEME_KEY, theme);

  // Update toggle buttons
  document.querySelectorAll('[data-admin-theme-btn]').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-admin-theme-btn') === theme);
  });
}

function adminToggleTheme(theme) {
  adminApplyTheme(theme);
}

/* ════════════════════════ ADMIN LANGUAGE ═══════════════════════════════════ */
const ADMIN_TRANSLATIONS = {
  en: {
    dashboard: 'Dashboard',
    books: 'Books',
    categories: 'Categories',
    users: 'Users',
    slides: 'Slideshow',
    footer: 'Footer Settings',
    overview: 'Overview',
    management: 'Management',
    catalog: 'Catalog',
    appearance: 'Appearance',
    appearanceSettings: 'Appearance Settings',
    adminPanel: 'Admin Panel',
    administrator: 'Administrator',
    viewSite: 'View Site',
    signOut: 'Sign out',
  },
  km: {
    dashboard: 'ផ្ទាំងគ្រប់គ្រង',
    books: 'សៀវភៅ',
    categories: 'ប្រភេទ',
    users: 'អ្នកប្រើប្រាស់',
    slides: 'គ្លីប',
    footer: 'ការកំណត់បាតកម្ម',
    overview: 'ទិដ្ឋភាពទូទៅ',
    management: 'ការគ្រប់គ្រង',
    catalog: 'តារាងសៀវភៅ',
    appearance: 'រូបរាង',
    appearanceSettings: 'ការកំណត់រូបរាង',
    adminPanel: 'គ្រប់គ្រងប្រព័ន្ធ',
    administrator: 'អ្នកគ្រប់គ្រង',
    viewSite: 'មើលគេហទំព័រ',
    signOut: 'ចាកចេញ',
  }
};

let adminLang = localStorage.getItem(ADMIN_LANG_KEY) || 'en';

function adminApplyLang(lang) {
  adminLang = lang;
  localStorage.setItem(ADMIN_LANG_KEY, lang);
  const t = ADMIN_TRANSLATIONS[lang] || ADMIN_TRANSLATIONS['en'];

  // Update navigation titles map
  Object.assign(titles, {
    dashboard: t.dashboard,
    books: t.books,
    categories: t.categories,
    users: t.users,
    slides: t.slides,
    footer: t.footer
  });

  // Update currently shown page title
  const pageTitle = document.getElementById('pageTitle');
  if (pageTitle) {
    const currentSection = sections.find(s => document.getElementById('nav-'+s)?.classList.contains('active'));
    if (currentSection) pageTitle.textContent = titles[currentSection];
  }

  // Update all elements with data-admin-i18n attribute
  document.querySelectorAll('[data-admin-i18n]').forEach(el => {
    const key = el.getAttribute('data-admin-i18n');
    if (t[key]) el.textContent = t[key];
  });

  // Update language toggle buttons
  document.querySelectorAll('[data-admin-lang-btn]').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-admin-lang-btn') === lang);
  });
}

function adminToggleLang(lang) {
  adminApplyLang(lang);
}

/* ════════════════════════ INIT ═════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  // Restore theme
  const savedTheme = localStorage.getItem(ADMIN_THEME_KEY) || 'light';
  adminApplyTheme(savedTheme);

  // Restore language
  const savedLang = localStorage.getItem(ADMIN_LANG_KEY) || 'en';
  adminApplyLang(savedLang);
});
