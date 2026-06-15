/**
 * SETEC Library — Slides Module
 * CRUD UI for managing homepage slideshow slides.
 */

let slidesData=[];

async function renderSlides(){
  document.getElementById('mainContent').innerHTML=`
  <div class="table-card">
    <div class="table-head"><h3>Slideshow</h3>
      <button class="btn-sm btn-green" onclick="openSlideModal()">+ Add Slide</button>
    </div>
    <table id="slidesTable">
      <thead><tr><th>Image</th><th data-sort="title_en">English Title</th><th data-sort="title_km">Khmer Title</th><th data-sort="type">Placement</th><th data-sort="sort_order">Order</th><th data-sort="status">Status</th><th>Actions</th></tr></thead>
      <tbody id="slidesTbody"><tr class="empty-row"><td colspan="7">Loading…</td></tr></tbody>
    </table>
  </div>`;
  try{
    const d=await api(`${API}/slides.php?all=1`);
    slidesData=d.slides||[];
    renderSlideRows(slidesData);
    initTableSort(
      document.getElementById('slidesTable'),
      ()=>slidesData,
      renderSlideRows
    );
  }catch(e){toast(e.message,false)}
}

function renderSlideRows(rows){
  document.getElementById('slidesTbody').innerHTML=rows.length
    ?rows.map(s=>`<tr>
        <td>${s.image?`<img class="cover-thumb" src="../uploads/slides/${esc(s.image)}" style="width:60px;height:36px;object-fit:cover">`:'<div class="cover-none">🖼</div>'}</td>
        <td><strong>${esc(s.title_en||'—')}</strong><br><small style="color:#6B7280">${esc(s.subtitle_en||'')}</small></td>
        <td>${esc(s.title_km||'—')}</td>
        <td><span class="badge ${s.type==='admin'?'badge-blue':'badge-gray'}">${s.type==='admin'?'Login Screen':'Homepage'}</span></td>
        <td>${s.sort_order}</td>
        <td><span class="badge ${s.status==='active'?'badge-green':'badge-red'}">${s.status}</span></td>
        <td><div class="action-btns">
          <button class="btn-action btn-edit" onclick="openSlideModal(${s.id})" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
          <button class="btn-action btn-delete" onclick="delSlide(${s.id})" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
        </div></td>
      </tr>`).join('')
    :`<tr class="empty-row"><td colspan="7">No slides yet</td></tr>`;
}

function openSlideModal(id=null){
  const s=id?slidesData.find(x=>x.id===id):null;
  document.getElementById('slideModalTitle').textContent=s?'Edit Slide':'Add Slide';
  document.getElementById('slideId').value   = s?.id||'';
  document.getElementById('slTitleEn').value = s?.title_en||'';
  document.getElementById('slTitleKm').value = s?.title_km||'';
  document.getElementById('slSubEn').value   = s?.subtitle_en||'';
  document.getElementById('slSubKm').value   = s?.subtitle_km||'';
  document.getElementById('slLink').value    = s?.link||'';
  document.getElementById('slOrder').value   = s?.sort_order||0;
  document.getElementById('slStatus').value  = s?.status||'active';
  document.getElementById('slType').value    = s?.type||'user';
  document.getElementById('slImg').value     = '';
  const prev=document.getElementById('slideImgPrev');
  if(s?.image){prev.querySelector('img').src=`../uploads/slides/${s.image}`;prev.style.display='block';}
  else prev.style.display='none';
  openModal('slideModal');
}

async function saveSlide(){
  const id=document.getElementById('slideId').value;
  const fd=new FormData();
  fd.append('title_en',   document.getElementById('slTitleEn').value);
  fd.append('title_km',   document.getElementById('slTitleKm').value);
  fd.append('subtitle_en',document.getElementById('slSubEn').value);
  fd.append('subtitle_km',document.getElementById('slSubKm').value);
  fd.append('link',       document.getElementById('slLink').value);
  fd.append('sort_order', document.getElementById('slOrder').value);
  fd.append('status',     document.getElementById('slStatus').value);
  fd.append('type',       document.getElementById('slType').value);
  const img=document.getElementById('slImg').files[0];
  if(img) fd.append('image',img);
  if(id) fd.append('_method','PUT');
  try{
    await api(id?`${API}/slides.php?id=${id}`:`${API}/slides.php`,{method:'POST',body:fd});
    toast(id?'Slide updated':'Slide created');
    closeModal('slideModal');
    renderSlides();
  }catch(e){toast(e.message,false)}
}

function delSlide(id){
  confirm2('Delete this slide?',async()=>{
    try{await api(`${API}/slides.php?id=${id}`,{method:'DELETE'});toast('Slide deleted');renderSlides();}
    catch(e){toast(e.message,false)}
  });
}
