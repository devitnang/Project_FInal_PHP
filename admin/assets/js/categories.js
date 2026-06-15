/**
 * SETEC Library — Categories Module
 * CRUD UI for managing book categories.
 */

let catsData=[];

async function renderCats(){
  document.getElementById('mainContent').innerHTML=`
  <div class="table-card">
    <div class="table-head"><h3>Categories</h3>
      <button class="btn-sm btn-green" onclick="openCatModal()">+ Add Category</button>
    </div>
    <table id="catsTable">
      <thead><tr><th data-sort="id">#</th><th data-sort="name_en">English Name</th><th data-sort="name_km">Khmer Name</th><th data-sort="book_count">Books</th><th>Actions</th></tr></thead>
      <tbody id="catsTbody"><tr class="empty-row"><td colspan="5">Loading…</td></tr></tbody>
    </table>
  </div>`;
  try{
    const d=await api(`${API}/categories.php`);
    catsData=d.categories||[];
    renderCatRows(catsData);
    initTableSort(
      document.getElementById('catsTable'),
      ()=>catsData,
      renderCatRows
    );
  }catch(e){toast(e.message,false)}
}

function renderCatRows(rows){
  document.getElementById('catsTbody').innerHTML=rows.length
    ?rows.map(c=>`<tr>
        <td>${c.id}</td>
        <td><strong>${esc(c.name_en)}</strong></td>
        <td>${esc(c.name_km)}</td>
        <td><span class="badge badge-gray">${c.book_count||0}</span></td>
        <td><div class="action-btns">
          <button class="btn-action btn-edit" onclick="openCatModal(${c.id},'${esc(c.name_en)}','${esc(c.name_km)}')" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
          <button class="btn-action btn-delete" onclick="delCat(${c.id},'${esc(c.name_en)}')" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
        </div></td>
      </tr>`).join('')
    :`<tr class="empty-row"><td colspan="5">No categories yet</td></tr>`;
}

function openCatModal(id='',en='',km=''){
  document.getElementById('catModalTitle').textContent=id?'Edit Category':'Add Category';
  document.getElementById('catId').value=id;
  document.getElementById('catEn').value=en;
  document.getElementById('catKm').value=km;
  openModal('catModal');
}

async function saveCat(){
  const id=document.getElementById('catId').value;
  const body={name_en:document.getElementById('catEn').value.trim(),name_km:document.getElementById('catKm').value.trim()};
  try{
    await api(id?`${API}/categories.php?id=${id}`:`${API}/categories.php`,{
      method:id?'PUT':'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)
    });
    toast(id?'Category updated':'Category created');
    closeModal('catModal');
    renderCats();
  }catch(e){toast(e.message,false)}
}

function delCat(id,name){
  confirm2(`Delete category "${name}"? Books in this category will be uncategorised.`,async()=>{
    try{await api(`${API}/categories.php?id=${id}`,{method:'DELETE'});toast('Category deleted');renderCats();}
    catch(e){toast(e.message,false)}
  });
}
