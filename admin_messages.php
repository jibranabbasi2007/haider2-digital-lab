<?php
// ==============================================
// HAIDER-2 DIGITAL LAB — ADMIN: VIEW MESSAGES
// ==============================================
session_start();
$ADMIN_PASSWORD = 'haider2lab2025'; // CHANGE THIS!
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_bookings.php'); exit; }
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin_bookings.php'); exit; }

require_once 'db.php';
$pdo = getDB();

// Mark as read
if (isset($_GET['read'])) {
    $pdo->prepare("UPDATE contact_messages SET status='read' WHERE id=:id")->execute([':id' => intval($_GET['read'])]);
    header('Location: admin_messages.php');
    exit;
}
// Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id=:id")->execute([':id' => intval($_GET['delete'])]);
    header('Location: admin_messages.php');
    exit;
}

$msgs = $pdo->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC")->fetchAll();
$newCount = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='new'")->fetchColumn();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"/><title>Messages | H2 Admin</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#080808;color:#f2ede4;font-family:'Segoe UI',sans-serif;font-size:14px}
.topbar{background:#111;border-bottom:1px solid #222;padding:14px 28px;display:flex;align-items:center;justify-content:space-between}
.topbar h1{color:#c8a252;font-size:20px;letter-spacing:.1em}
.topbar a{color:#888;font-size:13px;text-decoration:none}
.topbar a:hover{color:#c8a252}
.main{padding:28px}
.msg-card{background:#1c1c1c;border:1px solid #2a2a2a;border-radius:12px;padding:22px;margin-bottom:16px;position:relative}
.msg-card.unread{border-left:3px solid #c8a252}
.msg-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;flex-wrap:wrap;gap:10px}
.msg-name{font-weight:600;font-size:15px}
.msg-meta{font-size:12px;color:#666}
.msg-service{background:rgba(200,162,82,.15);color:#c8a252;padding:3px 10px;border-radius:100px;font-size:11px;font-weight:600}
.msg-body{color:#aaa;line-height:1.7;margin-bottom:14px}
.msg-actions{display:flex;gap:10px}
.msg-actions a{font-size:12px;padding:5px 14px;border-radius:6px;text-decoration:none;font-weight:600}
.btn-read{background:rgba(34,197,94,.15);color:#22c55e;border:1px solid rgba(34,197,94,.3)}
.btn-del{background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.3)}
.no-data{text-align:center;padding:60px;color:#555}
</style></head><body>
<div class="topbar">
  <h1>H² Digital Lab — Messages <?php if($newCount): ?><span style="background:#c8a252;color:#080808;border-radius:100px;padding:2px 9px;font-size:12px;margin-left:8px"><?= $newCount ?> new</span><?php endif; ?></h1>
  <div style="display:flex;gap:20px">
    <a href="admin_bookings.php">📅 Bookings</a>
    <a href="../index.html" target="_blank">🌐 View Site</a>
    <a href="?logout=1">Logout →</a>
  </div>
</div>
<div class="main">
  <?php if (empty($msgs)): ?>
    <div class="no-data">No messages yet.</div>
  <?php else: ?>
    <?php foreach ($msgs as $m): ?>
    <div class="msg-card <?= $m['status']==='new'?'unread':'' ?>">
      <div class="msg-header">
        <div>
          <div class="msg-name"><?= htmlspecialchars($m['name']) ?> — <?= htmlspecialchars($m['phone']) ?></div>
          <div class="msg-meta"><?= htmlspecialchars($m['email'] ?: 'No email') ?> &nbsp;·&nbsp; <?= date('d M Y, H:i', strtotime($m['submitted_at'])) ?></div>
        </div>
        <?php if ($m['service']): ?><span class="msg-service"><?= htmlspecialchars($m['service']) ?></span><?php endif; ?>
      </div>
      <div class="msg-body"><?= nl2br(htmlspecialchars($m['message'])) ?></div>
      <div class="msg-actions">
        <?php if ($m['status']==='new'): ?><a href="?read=<?= $m['id'] ?>" class="btn-read">✓ Mark Read</a><?php endif; ?>
        <a href="?delete=<?= $m['id'] ?>" class="btn-del" onclick="return confirm('Delete this message?')">🗑 Delete</a>
        <?php if ($m['phone']): ?><a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$m['phone']) ?>" target="_blank" style="background:rgba(37,211,102,.15);color:#25d366;border:1px solid rgba(37,211,102,.3);font-size:12px;padding:5px 14px;border-radius:6px;font-weight:600">💬 WhatsApp</a><?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
</body></html>
