<!-- ═══════════════════════════════════ BOOK MODAL ═════════════════════════════ -->
<div class="modal-ov" id="bookModal">
  <div class="modal-bx wide">
    <div class="modal-hd">
      <h3 id="bookModalTitle">Add Book</h3>
      <button class="modal-cl" onclick="closeModal('bookModal')">✕</button>
    </div>
    <div class="modal-bd">
      <input type="hidden" id="bookId">
      <div class="fg-row">
        <div class="fg"><label>Title *</label><input type="text" id="bTitle" placeholder="Book title"></div>
        <div class="fg"><label>Author *</label><input type="text" id="bAuthor" placeholder="Author name"></div>
      </div>
      <div class="fg-row">
        <div class="fg"><label>Category</label>
          <select id="bCategory"><option value="">— Select —</option></select>
        </div>
        <div class="fg"><label>Published Year</label><input type="number" id="bYear" placeholder="2024" min="1800" max="2099"></div>
      </div>
      <div class="fg"><label>Description</label><textarea id="bDesc" placeholder="Brief description…"></textarea></div>

      <!-- ── PDF Source (tab switcher) ── -->
      <div class="fg">
        <label>PDF Source</label>
        <div class="pdf-tabs">
          <button type="button" class="pdf-tab active" id="tabUpload" onclick="switchPdfTab('upload')">
            <i class="fa-solid fa-upload"></i> Upload File
          </button>
          <button type="button" class="pdf-tab" id="tabUrl" onclick="switchPdfTab('url')">
            <i class="fa-solid fa-link"></i> URL (Google Drive / Direct)
          </button>
        </div>
        <!-- Upload panel -->
        <div id="pdfUploadPanel">
          <input type="file" id="bPdf" accept=".pdf" onchange="previewFile(this,'pdfName')">
          <div class="file-hint" id="pdfName">No file chosen</div>
        </div>
        <!-- URL panel -->
        <div id="pdfUrlPanel" style="display:none">
          <input type="url" id="bPdfUrl" placeholder="https://drive.google.com/file/d/…  or direct PDF link" style="width:100%">
          <div class="file-hint">Paste a Google Drive share link or any direct PDF URL</div>
        </div>
      </div>

      <div class="fg">
        <label>Cover Image</label>
        <input type="file" id="bCover" accept="image/*" onchange="previewImg(this,'coverPreview')">
        <div class="file-hint">JPG, PNG, WEBP</div>
        <div class="img-preview" id="coverPreview"><img src="" alt="cover"></div>
      </div>

      <div class="fg"><label>Status</label>
        <select id="bStatus"><option value="active">Active</option><option value="inactive">Inactive</option></select>
      </div>
    </div>
    <div class="modal-ft">
      <button class="btn-sm btn-gray" onclick="closeModal('bookModal')">Cancel</button>
      <button class="btn-sm btn-green" onclick="saveBook()">Save Book</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════ CATEGORY MODAL ═════════════════════════ -->
<div class="modal-ov" id="catModal">
  <div class="modal-bx">
    <div class="modal-hd">
      <h3 id="catModalTitle">Add Category</h3>
      <button class="modal-cl" onclick="closeModal('catModal')">✕</button>
    </div>
    <div class="modal-bd">
      <input type="hidden" id="catId">
      <div class="fg"><label>Name (English) *</label><input type="text" id="catEn" placeholder="Technology"></div>
      <div class="fg"><label>Name (Khmer) *</label><input type="text" id="catKm" placeholder="បច្ចេកវិទ្យា"></div>
    </div>
    <div class="modal-ft">
      <button class="btn-sm btn-gray" onclick="closeModal('catModal')">Cancel</button>
      <button class="btn-sm btn-green" onclick="saveCat()">Save</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════ USER MODAL ═════════════════════════════ -->
<div class="modal-ov" id="userModal">
  <div class="modal-bx">
    <div class="modal-hd">
      <h3 id="userModalTitle">Add User</h3>
      <button class="modal-cl" onclick="closeModal('userModal')">✕</button>
    </div>
    <div class="modal-bd">
      <input type="hidden" id="userId">
      <div class="fg"><label>Username *</label><input type="text" id="uUsername" placeholder="johndoe"></div>
      <div class="fg"><label>Email *</label><input type="email" id="uEmail" placeholder="user@example.com"></div>
      <div class="fg"><label>Password <span id="passNote">(required)</span></label>
        <input type="password" id="uPass" placeholder="Min 6 characters">
      </div>
      <div class="fg-row">
        <div class="fg"><label>Role</label>
          <select id="uRole"><option value="user">User</option><option value="admin">Admin</option></select>
        </div>
        <div class="fg"><label>Status</label>
          <select id="uStatus"><option value="active">Active</option><option value="inactive">Inactive</option></select>
        </div>
      </div>
    </div>
    <div class="modal-ft">
      <button class="btn-sm btn-gray" onclick="closeModal('userModal')">Cancel</button>
      <button class="btn-sm btn-green" onclick="saveUser()">Save</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════ SLIDE MODAL ════════════════════════════ -->
<div class="modal-ov" id="slideModal">
  <div class="modal-bx wide">
    <div class="modal-hd">
      <h3 id="slideModalTitle">Add Slide</h3>
      <button class="modal-cl" onclick="closeModal('slideModal')">✕</button>
    </div>
    <div class="modal-bd">
      <input type="hidden" id="slideId">
      <div class="fg-row">
        <div class="fg"><label>Title (English)</label><input type="text" id="slTitleEn" placeholder="Welcome to SETEC"></div>
        <div class="fg"><label>Title (Khmer)</label><input type="text" id="slTitleKm" placeholder="សូមស្វាគមន៍"></div>
      </div>
      <div class="fg-row">
        <div class="fg"><label>Subtitle (English)</label><input type="text" id="slSubEn" placeholder="Subtitle text…"></div>
        <div class="fg"><label>Subtitle (Khmer)</label><input type="text" id="slSubKm" placeholder="អត្ថបទ…"></div>
      </div>
      <div class="fg-row">
        <div class="fg"><label>Background Image</label>
          <input type="file" id="slImg" accept="image/*" onchange="previewImg(this,'slideImgPrev')">
          <div class="img-preview" id="slideImgPrev"><img src="" alt=""></div>
        </div>
        <div class="fg">
          <label>Link URL (optional)</label><input type="text" id="slLink" placeholder="https://…">
          <label style="margin-top:10px">Sort Order</label><input type="number" id="slOrder" value="0" min="0">
          <label style="margin-top:10px">Status</label>
          <select id="slStatus"><option value="active">Active</option><option value="inactive">Inactive</option></select>
          <label style="margin-top:10px">Display Placement</label>
          <select id="slType">
            <option value="user">Homepage (User Side)</option>
            <option value="admin">Login Screen (Admin Panel)</option>
          </select>
        </div>
      </div>
    </div>
    <div class="modal-ft">
      <button class="btn-sm btn-gray" onclick="closeModal('slideModal')">Cancel</button>
      <button class="btn-sm btn-green" onclick="saveSlide()">Save Slide</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════ CONFIRM DIALOG ═════════════════════════ -->
<div class="confirm-ov" id="confirmOv">
  <div class="confirm-bx">
    <h4>Confirm Delete</h4>
    <p id="confirmMsg">Are you sure you want to delete this item?</p>
    <div class="confirm-btns">
      <button class="btn-sm btn-gray" onclick="closeConfirm()">Cancel</button>
      <button class="btn-sm btn-red"  id="confirmOkBtn">Delete</button>
    </div>
  </div>
</div>

<!-- Toast -->
<div class="toast" id="toast"></div>
