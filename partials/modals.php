<!-- ════════════════════════════════════ AUTH MODAL ════════════════════════ -->
<div class="modal-overlay" id="authModal" role="dialog" aria-modal="true" aria-label="Sign in">
  <div class="modal-box auth-modal-box">
    <div class="modal-head">
      <h3 data-en="Account" data-km="គណនី">Account</h3>
      <button class="modal-close" onclick="closeAuth()" aria-label="Close">✕</button>
    </div>

    <div class="modal-tabs-wrapper">
      <div class="modal-tabs">
        <button class="modal-tab active" data-tab="login" onclick="showTab('login')">
          <span data-en="Sign In" data-km="ចូល">Sign In</span>
        </button>
        <button class="modal-tab" data-tab="register" onclick="showTab('register')">
          <span data-en="Register" data-km="ចុះឈ្មោះ">Register</span>
        </button>
      </div>
    </div>

    <!-- Login panel -->
    <div id="loginPanel" class="modal-body">
      <div class="form-group">
        <label data-en="Email or Username" data-km="អ៊ីម៉ែល ឬឈ្មោះអ្នកប្រើ">Email or Username</label>
        <div class="input-with-icon">
          <i class="fa-regular fa-envelope"></i>
          <input type="text" id="loginEmail" placeholder="you@example.com">
        </div>
      </div>
      <div class="form-group">
        <label data-en="Password" data-km="ពាក្យសម្ងាត់">Password</label>
        <div class="input-with-icon">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="loginPass" placeholder="••••••••" onkeydown="if(event.key==='Enter')doLogin()">
        </div>
      </div>
      <button class="btn-primary" onclick="doLogin()">
        <span data-en="Sign In" data-km="ចូល">Sign In</span>
      </button>
      <p class="form-msg" id="loginMsg"></p>
    </div>

    <!-- Register panel -->
    <div id="regPanel" class="modal-body" style="display:none">
      <div class="form-group">
        <label data-en="Username" data-km="ឈ្មោះអ្នកប្រើ">Username</label>
        <div class="input-with-icon">
          <i class="fa-regular fa-user"></i>
          <input type="text" id="regUsername" placeholder="johndoe">
        </div>
      </div>
      <div class="form-group">
        <label data-en="Email" data-km="អ៊ីម៉ែល">Email</label>
        <div class="input-with-icon">
          <i class="fa-regular fa-envelope"></i>
          <input type="email" id="regEmail" placeholder="you@example.com">
        </div>
      </div>
      <div class="form-group">
        <label data-en="Password (min 6 chars)" data-km="ពាក្យសម្ងាត់ (យ៉ាងតិច ៦ អក្សរ)">Password (min 6 chars)</label>
        <div class="input-with-icon">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="regPass" placeholder="••••••••" onkeydown="if(event.key==='Enter')doRegister()">
        </div>
      </div>
      <button class="btn-primary" onclick="doRegister()">
        <span data-en="Create Account" data-km="បង្កើតគណនី">Create Account</span>
      </button>
      <p class="form-msg" id="regMsg"></p>
    </div>

  </div>
</div>

<!-- ══════════════════════════════════ BOOK DETAIL MODAL ══════════════════ -->
<div class="modal-overlay" id="bookModal" role="dialog" aria-modal="true" aria-label="Book details">
  <div class="modal-box" style="max-width:560px">
    <div class="modal-head">
      <h3 data-en="Book Details" data-km="ព័ត៌មានសៀវភៅ">Book Details</h3>
      <button class="modal-close" onclick="closeBookModal()" aria-label="Close">✕</button>
    </div>
    <div class="modal-body" id="bookModalContent"></div>
  </div>
</div>

<!-- ══════════════════════════════════ PROFILE DETAIL MODAL ══════════════════ -->
<div class="modal-overlay" id="profileModal" role="dialog" aria-modal="true" aria-label="My Profile">
  <div class="modal-box" style="max-width: 420px;">
    <div class="modal-head">
      <h3 data-en="My Profile" data-km="ប្រវត្តិរូបខ្ញុំ">My Profile</h3>
      <button class="modal-close" onclick="closeProfileModal()" aria-label="Close">✕</button>
    </div>
    <div class="modal-body" style="padding: 24px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
      <!-- Profile Avatar Circle -->
      <div class="profile-avatar-large" id="profileAvatarLarge">-</div>
      
      <!-- User Information Details -->
      <div class="profile-details-list" style="width: 100%; display: flex; flex-direction: column; gap: 14px;">
        <div class="profile-detail-item">
          <div class="detail-label" data-en="Username" data-km="ឈ្មោះអ្នកប្រើ">Username</div>
          <div class="detail-value" id="profileUsernameVal">-</div>
        </div>
        <div class="profile-detail-item">
          <div class="detail-label" data-en="Email Address" data-km="អាសយដ្ឋានអ៊ីម៉ែល">Email Address</div>
          <div class="detail-value" id="profileEmailVal">-</div>
        </div>
        <div class="profile-detail-item">
          <div class="detail-label" data-en="Account Role" data-km="តួនាទីគណនី">Account Role</div>
          <div class="detail-value" id="profileRoleVal">-</div>
        </div>
        <div class="profile-detail-item">
          <div class="detail-label" data-en="Status" data-km="ស្ថានភាព">Status</div>
          <div class="detail-value" id="profileStatusVal">-</div>
        </div>
        <div class="profile-detail-item">
          <div class="detail-label" data-en="Member Since" data-km="កាលបរិច្ឆេទចូលរួម">Member Since</div>
          <div class="detail-value" id="profileJoinedVal">-</div>
        </div>
      </div>
      
      <!-- Close Button -->
      <button class="btn-primary w-full" onclick="closeProfileModal()" style="margin-top: 10px;">
        <span data-en="Close" data-km="បិទ">Close</span>
      </button>
    </div>
  </div>
</div>

<!-- Toast notification -->
<div class="toast" id="toast" role="alert" aria-live="polite"></div>
