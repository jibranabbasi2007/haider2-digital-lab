<?php
// ==============================================
// HAIDER-2 DIGITAL LAB — ADMIN: VIEW BOOKINGS
// Password-protect this file on your server!
// ==============================================

session_start();

// ── Simple Password Protection ──
$ADMIN_PASSWORD = 'haider2lab2025'; // CHANGE THIS!

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if ($_POST['password'] === $ADMIN_PASSWORD) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $loginError = 'Incorrect password.';
        }
    }
    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html><head><meta charset="UTF-8"><title>Admin Login</title>
        <style>
          body{background:#080808;color:#f2ede4;font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}
          .box{background:#1c1c1c;border:1px solid #333;border-radius:14px;padding:40px;width:340px;text-align:center}
          h2{color:#c8a252;margin-bottom:24px;font-size:24px}
          input{width:100%;background:#242424;border:1px solid #333;color:#f2ede4;padding:12px 16px;border-radius:8px;font-size:15px;margin-bottom:16px;outline:none;box-sizing:border-box}
          input:focus{border-color:#c8a252}
          button{width:100%;background:#c8a252;color:#080808;border:none;padding:13px;border-radius:100px;font-size:15px;font-weight:700;cursor:pointer}
          .err{color:#f87171;font-size:14px;margin-bottom:12px}
        </style></head><body>
        <div class="box">
          <h2>🔐 Admin Login</h2>
          <?php if (isset($loginError)) echo "<p class='err'>$loginError</p>"; ?>
          <form method="POST">
            <input type="password" name="password" placeholder="Enter admin password" autofocus/>
            <button type="submit">Login</button>
          </form>
        </div></body></html>
        <?php
        exit;
    }
}

// ── Logout ──
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_bookings.php');
    exit;
}

require_once 'db.php';
$pdo = getDB();

// ── Update Status ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE bookings SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $_POST['status'], ':id' => intval($_POST['booking_id'])]);
    header('Location: admin_bookings.php');
    exit;
}

// ── Fetch Bookings ──
$filter = $_GET['status'] ?? 'all';
$search = trim($_GET['search'] ?? '');
$whereClause = '1=1';
$params = [];
if ($filter !== 'all') { $whereClause .= ' AND status = :status'; $params[':status'] = $filter; }
if ($search) { $whereClause .= ' AND (client_name LIKE :s OR client_phone LIKE :s2 OR booking_ref LIKE :s3)'; $params[':s'] = "%$search%"; $params[':s2'] = "%$search%"; $params[':s3'] = "%$search%"; }

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE $whereClause ORDER BY submitted_at DESC");
$stmt->execute($params);
$bookings = $stmt->fetchAll();

$counts = $pdo->query("SELECT status, COUNT(*) as c FROM bookings GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Admin — Bookings | Haider-2 Digital Lab</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#080808;color:#f2ede4;font-family:'Segoe UI',sans-serif;font-size:14px}
.topbar{background:#111;border-bottom:1px solid #222;padding:14px 28px;display:flex;align-items:center;justify-content:space-between}
.topbar h1{color:#c8a252;font-size:20px;letter-spacing:.1em}
.topbar a{color:#888;font-size:13px;text-decoration:none}
.topbar a:hover{color:#c8a252}
.main{padding:28px}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px}
.stat-box{background:#1c1c1c;border:1px solid #2a2a2a;border-radius:10px;padding:18px;text-align:center}
.stat-box .n{font-size:30px;font-weight:700;color:#c8a252}
.stat-box .l{font-size:11px;color:#888;text-transform:uppercase;letter-spacing:.1em}
.controls{display:flex;gap:12px;margin-bottom:22px;flex-wrap:wrap}
.controls select,.controls input{background:#1c1c1c;border:1px solid #333;color:#f2ede4;padding:9px 14px;border-radius:8px;font-size:13px;outline:none}
.controls select:focus,.controls input:focus{border-color:#c8a252}
table{width:100%;border-collapse:collapse}
th{background:#141414;color:#888;font-size:11px;text-transform:uppercase;letter-spacing:.1em;padding:12px 14px;text-align:left;border-bottom:1px solid #222}
td{padding:12px 14px;border-bottom:1px solid #1a1a1a;vertical-align:top}
tr:hover td{background:#111}
.ref{color:#c8a252;font-weight:700;font-size:12px}
.badge{display:inline-block;padding:3px 10px;border-radius:100px;font-size:11px;font-weight:600;letter-spacing:.05em}
.badge.pending{background:rgba(234,179,8,.15);color:#eab308}
.badge.confirmed{background:rgba(34,197,94,.15);color:#22c55e}
.badge.completed{background:rgba(99,102,241,.15);color:#818cf8}
.badge.cancelled{background:rgba(239,68,68,.15);color:#f87171}
.badge.new{background:rgba(14,165,233,.15);color:#38bdf8}
select.status-sel{background:#1c1c1c;border:1px solid #333;color:#f2ede4;padding:5px 10px;border-radius:6px;font-size:12px;cursor:pointer}
.upd-btn{background:#c8a252;color:#080808;border:none;padding:5px 14px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer}
.no-data{text-align:center;padding:60px;color:#555}
</style>
</head>
<body>
<div class="topbar">
  <h1>H² Digital Lab — Admin Panel</h1>
  <div style="display:flex;gap:20px;align-items:center">
    <a href="admin_messages.php">📩 Messages</a>
    <a href="../index.html" target="_blank">🌐 View Site</a>
    <a href="?logout=1">Logout →</a>
  </div>
</div>
<div class="main">
  <div class="stats">
    <div class="stat-box"><div class="n"><?= array_sum($counts) ?></div><div class="l">Total Bookings</div></div>
    <div class="stat-box"><div class="n" style="color:#eab308"><?= $counts['pending'] ?? 0 ?></div><div class="l">Pending</div></div>
    <div class="stat-box"><div class="n" style="color:#22c55e"><?= $counts['confirmed'] ?? 0 ?></div><div class="l">Confirmed</div></div>
    <div class="stat-box"><div class="n" style="color:#818cf8"><?= $counts['completed'] ?? 0 ?></div><div class="l">Completed</div></div>
  </div>

  <div class="controls">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap">
      <select name="status" onchange="this.form.submit()">
        <option value="all" <?= $filter==='all'?'selected':'' ?>>All Status</option>
        <option value="pending"   <?= $filter==='pending'?'selected':''   ?>>Pending</option>
        <option value="confirmed" <?= $filter==='confirmed'?'selected':'' ?>>Confirmed</option>
        <option value="completed" <?= $filter==='completed'?'selected':'' ?>>Completed</option>
        <option value="cancelled" <?= $filter==='cancelled'?'selected':'' ?>>Cancelled</option>
      </select>
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search name / phone / ref…"/>
      <button type="submit" style="background:#c8a252;color:#080808;border:none;padding:9px 18px;border-radius:8px;font-weight:700;cursor:pointer">Search</button>
    </form>
  </div>

  <?php if (empty($bookings)): ?>
    <div class="no-data">No bookings found.</div>
  <?php else: ?>
  <div style="overflow-x:auto">
  <table>
    <thead>
      <tr>
        <th>Ref</th><th>Client</th><th>Phone</th><th>Event</th><th>Date</th><th>Location</th><th>Services</th><th>Package</th><th>Guests</th><th>Status</th><th>Submitted</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($bookings as $b): ?>
      <tr>
        <td><span class="ref"><?= htmlspecialchars($b['booking_ref']) ?></span></td>
        <td><?= htmlspecialchars($b['client_name']) ?><br><small style="color:#666"><?= htmlspecialchars($b['client_email']) ?></small></td>
        <td><?= htmlspecialchars($b['client_phone']) ?></td>
        <td><?= htmlspecialchars($b['event_type']) ?></td>
        <td><?= htmlspecialchars($b['event_date']) ?></td>
        <td><?= htmlspecialchars($b['event_location']) ?></td>
        <td><?= htmlspecialchars(str_replace(',', ', ', $b['services'])) ?></td>
        <td><?= htmlspecialchars($b['package'] ?: '—') ?></td>
        <td><?= $b['guest_count'] ?: '—' ?></td>
        <td><span class="badge <?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
        <td style="color:#666;font-size:12px"><?= date('d M Y H:i', strtotime($b['submitted_at'])) ?></td>
        <td>
          <form method="POST" style="display:flex;gap:6px;align-items:center">
            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>"/>
            <select name="status" class="status-sel">
              <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $b['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" name="update_status" class="upd-btn">Save</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
</div>
</body></html>
