<?php
// includes/navbar.php
// Usage: include 'includes/navbar.php';
// Set $active_page before including, e.g. $active_page = 'home';
$active_page = $active_page ?? '';
?>
<style>
/* ── Shared Navbar Styles ── */
.navbar {
    background:#1a2a4a;
    padding:0px 28px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    position:sticky; top:0; z-index:500;
    box-shadow:0 3px 12px rgba(0,0,0,25);
}
/* Left: logo + brand */
.navbar-left { display:flex; align-items:center; gap:12px; }
.navbar-left img.logo {
    height: 80px; width: 80px;
    object-fit: contain;
    filter: drop-shadow(0 0 4px rgba(255,255,255,0.15));
    flex-shrink: 0;
}
.brand-wrap { line-height: 1.25; }
.brand-main  { font-size:18px; font-weight:800; color:#efcb33; letter-spacing:.3px; }
.brand-sub   { font-size:10px; font-weight:500; color:#8ab0d4; letter-spacing:.5px; }

/* Center: nav links */
.navbar-center { display:flex; gap:2px; }
.navbar-center a {
    color: #c8dff0;
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    transition: .15s;
    display: flex; align-items: center; gap: 5px;
}
.navbar-center a:hover  { background:rgba(255,255,255,.1); color:#fff; }
.navbar-center a.active { background:#efcb33; color:#1a2a4a; }

/* Wishlist badge */
.wl-badge {
    background: #efcb33; color: #1a2a4a;
    font-size: 10px; font-weight: 800;
    padding: 1px 6px; border-radius: 10px;
}
.navbar-center a.active .wl-badge {
    background: #1a2a4a; color: #efcb33;
}

/* Right: profile + logout */
.navbar-right { display:flex; align-items:center; gap:10px; }
.profile-btn {
    display: flex; align-items: center; gap: 9px;
    background: rgba(255,255,255,.08);
    border: 1.5px solid rgba(255,255,255,.15);
    border-radius: 24px;
    padding: 6px 14px 6px 7px;
    cursor: pointer;
    font-family: 'Segoe UI', sans-serif;
    font-size: 13px; font-weight: 700;
    color: #efcb33;
    text-decoration: none;
    transition: .15s;
}
.profile-btn:hover {
    background: rgba(239,203,51,.15);
    border-color: #efcb33;
}
.profile-btn .avatar {
    width: 32px; height: 32px; border-radius: 50%;
    background: #efcb33; color: #1a2a4a;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 900; flex-shrink: 0;
}

/* Logout button (separate, beside profile) */
.logout-btn {
    display: flex; align-items: center; justify-content: center;
    width: 40px; height: 40px;
    background: rgba(255,255,255,.08);
    border: 1.5px solid rgba(255,255,255,.15);
    border-radius: 50%;
    text-decoration: none;
    font-size: 17px;
    transition: .15s;
}
.logout-btn:hover {
    background: rgba(229,57,53,.18);
    border-color: #e53935;
}
.dd-icon { font-size:16px; width:20px; text-align:center; }
</style>

<nav class="navbar">

  <!-- Left: logo + brand -->
  <div class="navbar-left">
    <img src="logo.png" alt="UUM Logo" class="logo">
    <div class="brand-wrap">
      <div class="brand-main">SmartTimetable UUM</div>
      <div class="brand-sub">UNIVERSITI UTARA MALAYSIA</div>
    </div>
  </div>

<!-- Center: nav links -->
<div class="navbar-center">
    <a href="index.php" class="<?= $active_page==='home' ? 'active':'' ?>">
      Home
    </a>
    <a href="course_list.php" class="<?= $active_page==='course_list' ? 'active':'' ?>">
      Course List
    </a>
    <a href="wishlist.php" class="<?= $active_page==='wishlist' ? 'active':'' ?>">
      Wishlist
      <?php if (!empty($_SESSION['wishlist'])): ?>
        <span class="wl-badge"><?= count($_SESSION['wishlist']) ?></span>
      <?php endif; ?>
    </a>
    <a href="timetable.php" class="<?= $active_page==='timetable' ? 'active':'' ?>">
      Timetable
    </a>
</div>

  <!-- Right: profile + logout -->
  <div class="navbar-right">
    <a href="profile.php" class="profile-btn" title="My Profile">
      <div class="avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'S', 0, 1)) ?></div>
      <?= htmlspecialchars(explode(' ', $_SESSION['full_name'] ?? 'Student')[0]) ?>
    </a>

    <a href="logout.php" class="logout-btn" title="Log Out">
      <span class="dd-icon">🚪</span>
    </a>
  </div>
</nav>

