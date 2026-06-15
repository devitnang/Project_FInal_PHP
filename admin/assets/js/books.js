/**
 * SETEC Library — Books Module
 * CRUD UI for managing books: list, search, add, edit, delete.
 */

let booksData=[], bSearch='';

async function renderBooks(){
  document.getElementById('mainContent').innerHTML=`
  <div class="table-card">
    <div class="table-head">
      <h3>All Books</h3>
      <div class="table-filters">
        <input class="search-inp" id="bSearchInp" placeholder="Search…" oninput="filterBooks(this.value)">
        <button class="btn-sm btn-green" onclick="openBookModal()">+ Add Book</button>
      </div>
    </div>
    <div style="overflow-x:auto">
    <table id="booksTable">
      <thead><tr><th style="width:44px"></th><th data-sort="title">Title</th><th data-sort="author">Author</th><th data-sort="category_en">Category</th><th data-sort="published_year">Year</th><th data-sort="views">Views</th><th>PDF</th><th data-sort="status">Status</th><th>Actions</th></tr></thead>
      <tbody id="booksTbody"><tr class="empty-row"><td colspan="9">Loading…</td></tr></tbody>
    </table>
    </div>
  </div>`;
  await loadCatsForSelect();
  try{
    const d=await api(`${API}/books.php?all=1&limit=200`);
    booksData=d.books||[];
    renderBookRows(booksData);
    initTableSort(
      document.getElementById('booksTable'),
      ()=>booksData.filter(b=>!bSearch||(b.title.toLowerCase().includes(bSearch)||b.author.toLowerCase().includes(bSearch))),
      renderBookRows
    );
  }catch(e){toast(e.message,false)}
}

function filterBooks(q){
  bSearch=q.toLowerCase();
  renderBookRows(booksData.filter(b=>b.title.toLowerCase().includes(bSearch)||b.author.toLowerCase().includes(bSearch)));
}

function renderBookRows(rows){
  const tb=document.getElementById('booksTbody');
  if(!tb) return;
  if(!rows.length){tb.innerHTML=`<tr class="empty-row"><td colspan="9">No books found</td></tr>`;return}
  tb.innerHTML=rows.map(b=>{
    let pdfBadge;
    if(b.pdf_file){
      pdfBadge=`<span class="badge badge-green">📄 File</span>`;
    } else if(b.pdf_url){
      pdfBadge=`<a class="badge badge-blue" href="${esc(b.pdf_url)}" target="_blank" rel="noopener" title="Open PDF URL">🔗 URL</a>`;
    } else {
      pdfBadge=`<span class="badge badge-gray">None</span>`;
    }
    return `<tr>
    <td>${b.cover_image?`<img class="cover-thumb" src="../uploads/covers/${esc(b.cover_image)}">`:`<div class="cover-none">📖</div>`}</td>
    <td><strong>${esc(b.title)}</strong></td>
    <td>${esc(b.author)}</td>
    <td>${esc(b.category_en||'—')}</td>
    <td>${b.published_year||'—'}</td>
    <td>👁 ${b.views}</td>
    <td>${pdfBadge}</td>
    <td><span class="badge ${b.status==='active'?'badge-green':'badge-red'}">${b.status}</span></td>
    <td><div class="action-btns">
      <button class="btn-action btn-edit" onclick="editBook(${b.id})" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
      <button class="btn-action btn-delete" onclick="delBook(${b.id},'${esc(b.title)}')" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
    </div></td>
  </tr>`;
  }).join('');
}

/** Switch between Upload-File tab and URL tab in the book modal */
function switchPdfTab(mode){
  const isUpload = mode === 'upload';
  document.getElementById('tabUpload').classList.toggle('active', isUpload);
  document.getElementById('tabUrl').classList.toggle('active', !isUpload);
  document.getElementById('pdfUploadPanel').style.display = isUpload ? '' : 'none';
  document.getElementById('pdfUrlPanel').style.display   = isUpload ? 'none' : '';
  if(isUpload) document.getElementById('bPdfUrl').value = '';
  else         document.getElementById('bPdf').value    = '';
}

async function loadCatsForSelect(){
  try{
    const d=await api(`${API}/categories.php`);
    const sel=document.getElementById('bCategory');
    if(sel) sel.innerHTML=`<option value="">— Select —</option>`+(d.categories||[]).map(c=>`<option value="${c.id}">${esc(c.name_en)}</option>`).join('');
  }catch(e){}
}

function openBookModal(book=null){
  document.getElementById('bookModalTitle').textContent=book?'Edit Book':'Add Book';
  document.getElementById('bookId').value   = book?.id||'';
  document.getElementById('bTitle').value   = book?.title||'';
  document.getElementById('bAuthor').value  = book?.author||'';
  document.getElementById('bYear').value    = book?.published_year||'';
  document.getElementById('bDesc').value    = book?.description||'';
  document.getElementById('bStatus').value  = book?.status||'active';
  const sel=document.getElementById('bCategory');
  if(sel) sel.value=book?.category_id||'';
  document.getElementById('bPdf').value='';
  document.getElementById('bCover').value='';
  const prev=document.getElementById('coverPreview');
  if(book?.cover_image){prev.querySelector('img').src=`../uploads/covers/${book.cover_image}`;prev.style.display='block';}
  else{prev.style.display='none';}
  // Restore PDF tab state
  const hasPdfUrl = book?.pdf_url && !book?.pdf_file;
  switchPdfTab(hasPdfUrl ? 'url' : 'upload');
  document.getElementById('bPdfUrl').value = book?.pdf_url||'';
  document.getElementById('pdfName').textContent = book?.pdf_file?`Current: ${book.pdf_file}`:'No file chosen';
  openModal('bookModal');
}

async function editBook(id){
  try{const d=await api(`${API}/books.php?id=${id}`);openBookModal(d.book);}catch(e){toast(e.message,false)}
}

async function saveBook(){
  const id=document.getElementById('bookId').value;
  const fd=new FormData();
  fd.append('title',   document.getElementById('bTitle').value.trim());
  fd.append('author',  document.getElementById('bAuthor').value.trim());
  fd.append('category_id', document.getElementById('bCategory').value);
  fd.append('published_year', document.getElementById('bYear').value);
  fd.append('description', document.getElementById('bDesc').value);
  fd.append('status',  document.getElementById('bStatus').value);
  const isUrlTab = document.getElementById('pdfUrlPanel').style.display !== 'none';
  const pdf  = document.getElementById('bPdf').files[0];
  const cover= document.getElementById('bCover').files[0];
  if(!isUrlTab && pdf) fd.append('pdf_file', pdf);
  if(isUrlTab)         fd.append('pdf_url', document.getElementById('bPdfUrl').value.trim());
  if(cover)            fd.append('cover_image', cover);
  if(id) fd.append('_method','PUT');
  try{
    await api(id?`${API}/books.php?id=${id}`:`${API}/books.php`,{method:'POST',body:fd});
    toast(id?'Book updated':'Book created');
    closeModal('bookModal');
    renderBooks();
  }catch(e){toast(e.message,false)}
}

function delBook(id,title){
  confirm2(`Delete "${title}"? This cannot be undone.`,async()=>{
    try{await api(`${API}/books.php?id=${id}`,{method:'DELETE'});toast('Book deleted');renderBooks();}
    catch(e){toast(e.message,false)}
  });
}
