/**
 * SETEC Library — Users Module
 * CRUD UI for managing users: list, search, add, edit, delete.
 */

let usersData=[];

async function renderUsers(){
  document.getElementById('mainContent').innerHTML=`
  <div class="table-card">
    <div class="table-head"><h3>Users</h3>
      <div class="table-filters">
        <input class="search-inp" placeholder="Search users…" oninput="filterUsers(this.value)">
        <button class="btn-sm btn-green" onclick="openUserModal()">+ Add User</button>
      </div>
    </div>
    <div style="overflow-x:auto">
    <table id="usersTable">
      <thead><tr><th data-sort="id">ID</th><th data-sort="username">Username</th><th data-sort="email">Email</th><th data-sort="role">Role</th><th data-sort="status">Status</th><th data-sort="created_at">Joined</th><th>Actions</th></tr></thead>
      <tbody id="usersTbody"><tr class="empty-row"><td colspan="7">Loading…</td></tr></tbody>
    </table>
    </div>
  </div>`;
  try{
    const d=await api(`${API}/users.php`);
    usersData=d.users||[];
    renderUserRows(usersData);
    initTableSort(
      document.getElementById('usersTable'),
      ()=>usersData,
      renderUserRows
    );
  }catch(e){toast(e.message,false)}
}

function filterUsers(q){
  q=q.toLowerCase();
  renderUserRows(usersData.filter(u=>u.username.toLowerCase().includes(q)||u.email.toLowerCase().includes(q)));
}

function renderUserRows(rows){
  const tb=document.getElementById('usersTbody');
  if(!tb) return;
  tb.innerHTML=rows.length?rows.map(u=>`<tr>
    <td>${u.id}</td>
    <td><strong>${esc(u.username)}</strong></td>
    <td>${esc(u.email)}</td>
    <td><span class="badge ${u.role==='admin'?'badge-blue':'badge-gray'}">${u.role}</span></td>
    <td><span class="badge ${u.status==='active'?'badge-green':'badge-red'}">${u.status}</span></td>
    <td>${u.created_at?.slice(0,10)||''}</td>
    <td><div class="action-btns">
      <button class="btn-action btn-edit" onclick="openUserModal(${JSON.stringify(u).replace(/"/g,'&quot;')})" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
      <button class="btn-action btn-delete" onclick="delUser(${u.id},'${esc(u.username)}')" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
    </div></td>
  </tr>`).join(''):`<tr class="empty-row"><td colspan="7">No users found</td></tr>`;
}

function openUserModal(u=null){
  document.getElementById('userModalTitle').textContent=u?'Edit User':'Add User';
  document.getElementById('userId').value    = u?.id||'';
  document.getElementById('uUsername').value = u?.username||'';
  document.getElementById('uEmail').value    = u?.email||'';
  document.getElementById('uPass').value     = '';
  document.getElementById('uRole').value     = u?.role||'user';
  document.getElementById('uStatus').value   = u?.status||'active';
  document.getElementById('passNote').textContent = u?'(leave blank to keep)':'(required)';
  openModal('userModal');
}

async function saveUser(){
  const id=document.getElementById('userId').value;
  const body={
    username: document.getElementById('uUsername').value.trim(),
    email:    document.getElementById('uEmail').value.trim(),
    role:     document.getElementById('uRole').value,
    status:   document.getElementById('uStatus').value,
  };
  const pass=document.getElementById('uPass').value;
  if(pass) body.password=pass;
  if(!id&&!pass){toast('Password required for new user',false);return}
  try{
    await api(id?`${API}/users.php?id=${id}`:`${API}/users.php`,{
      method:id?'PUT':'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)
    });
    toast(id?'User updated':'User created');
    closeModal('userModal');
    renderUsers();
  }catch(e){toast(e.message,false)}
}

function delUser(id,name){
  confirm2(`Delete user "${name}"?`,async()=>{
    try{await api(`${API}/users.php?id=${id}`,{method:'DELETE'});toast('User deleted');renderUsers();}
    catch(e){toast(e.message,false)}
  });
}
