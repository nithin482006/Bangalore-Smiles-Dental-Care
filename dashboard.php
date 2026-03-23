<?php
// ============================================================
//  Admin Dashboard – Bangalore Smiles Dental Care
// ============================================================
session_start();
require_once __DIR__ . '/../backend/config.php';
require_once __DIR__ . '/../backend/db.php';

if (!isset($_SESSION[ADMIN_SESSION_KEY])) {
    header('Location: login.php');
    exit;
}

$db           = getDB();
$appointments = $db->query("SELECT * FROM appointments ORDER BY date ASC, time ASC")->fetchAll();
$stats = [
    'total'     => $db->query("SELECT COUNT(*) FROM appointments")->fetchColumn(),
    'pending'   => $db->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn(),
    'confirmed' => $db->query("SELECT COUNT(*) FROM appointments WHERE status='confirmed'")->fetchColumn(),
    'today'     => $db->query("SELECT COUNT(*) FROM appointments WHERE date=date('now','localtime')")->fetchColumn(),
];

// Monthly chart data (last 6 months)
$monthlyData = $db->query("
    SELECT strftime('%Y-%m', date) as month, COUNT(*) as total
    FROM appointments
    WHERE date >= date('now','-6 months')
    GROUP BY month ORDER BY month ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard – Bangalore Smiles Dental Care</title>
  <meta name="robots" content="noindex, nofollow"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="admin.css"/>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="../assets/images/logo.jpg" alt="Logo" onerror="this.style.display='none'"/>
    <div>
      <span class="brand-name">Bangalore Smiles</span>
      <span class="brand-sub">Admin Panel</span>
    </div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item active">📋 Appointments</a>
    <a href="settings.php" class="nav-item">⚙️ Settings</a>
    <a href="../index.html" class="nav-item" target="_blank">🌐 View Website</a>
    <a href="logout.php" class="nav-item nav-logout">🚪 Logout</a>
  </nav>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">
  <header class="dash-header">
    <div class="dash-header-left">
      <button class="sidebar-toggle" id="sidebarToggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
      <div>
        <h1>Appointments</h1>
        <p>Manage all patient appointment requests</p>
      </div>
    </div>
    <div class="header-actions">
      <button onclick="exportCSV()" class="btn-admin btn-outline-admin">⬇ Export CSV</button>
      <a href="logout.php" class="btn-admin btn-danger-admin">Logout</a>
    </div>
  </header>

  <!-- STAT CARDS -->
  <div class="stats-grid">
    <div class="stat-card stat-total">
      <span class="stat-number"><?= $stats['total'] ?></span>
      <span class="stat-label">Total Appointments</span>
    </div>
    <div class="stat-card stat-today">
      <span class="stat-number"><?= $stats['today'] ?></span>
      <span class="stat-label">Today's</span>
    </div>
    <div class="stat-card stat-pending">
      <span class="stat-number"><?= $stats['pending'] ?></span>
      <span class="stat-label">Pending</span>
    </div>
    <div class="stat-card stat-confirmed">
      <span class="stat-number"><?= $stats['confirmed'] ?></span>
      <span class="stat-label">Confirmed</span>
    </div>
  </div>

  <!-- CHART -->
  <?php if (!empty($monthlyData)): ?>
  <div class="chart-wrap">
    <h3 class="chart-title">Bookings – Last 6 Months</h3>
    <canvas id="bookingsChart" height="90"></canvas>
  </div>
  <?php endif; ?>

  <!-- FILTERS + SEARCH -->
  <div class="filter-bar">
    <div class="filter-group search-group">
      <label>Search</label>
      <input type="text" id="searchInput" placeholder="Name or phone…" oninput="filterTable()"/>
    </div>
    <div class="filter-group">
      <label>Status</label>
      <select id="filterStatus" onchange="filterTable()">
        <option value="">All</option>
        <option value="pending">Pending</option>
        <option value="confirmed">Confirmed</option>
        <option value="cancelled">Cancelled</option>
        <option value="completed">Completed</option>
      </select>
    </div>
    <div class="filter-group">
      <label>From</label>
      <input type="date" id="filterDateFrom" onchange="filterTable()"/>
    </div>
    <div class="filter-group">
      <label>To</label>
      <input type="date" id="filterDateTo" onchange="filterTable()"/>
    </div>
    <button onclick="resetFilters()" class="btn-admin btn-outline-admin">Reset</button>
  </div>

  <!-- APPOINTMENTS TABLE -->
  <div class="table-wrap">
    <table class="appt-table" id="apptTable">
      <thead>
        <tr>
          <th>#</th><th>Patient</th><th>Phone</th><th>Service</th>
          <th>Date</th><th>Time</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($appointments)): ?>
          <tr><td colspan="8" class="no-data">No appointments yet. They will appear here once patients book.</td></tr>
        <?php else: ?>
          <?php foreach ($appointments as $a): ?>
          <tr data-id="<?= $a['id'] ?>"
              data-status="<?= htmlspecialchars($a['status']) ?>"
              data-date="<?= htmlspecialchars($a['date']) ?>"
              data-name="<?= strtolower(htmlspecialchars($a['name'])) ?>"
              data-phone="<?= htmlspecialchars($a['phone']) ?>"
              onclick="openModal(<?= htmlspecialchars(json_encode($a)) ?>)"
              style="cursor:pointer" title="Click to view details">
            <td class="id-cell">#<?= $a['id'] ?></td>
            <td>
              <strong><?= htmlspecialchars($a['name']) ?></strong>
              <?php if ($a['email']): ?><br><small><?= htmlspecialchars($a['email']) ?></small><?php endif; ?>
            </td>
            <td><a href="tel:<?= htmlspecialchars($a['phone']) ?>" onclick="event.stopPropagation()"><?= htmlspecialchars($a['phone']) ?></a></td>
            <td><?= htmlspecialchars($a['service'] ?: '—') ?></td>
            <td><?= date('d M Y', strtotime($a['date'])) ?></td>
            <td><?= htmlspecialchars($a['time']) ?></td>
            <td><span class="badge badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
            <td class="actions-cell" onclick="event.stopPropagation()">
              <select class="status-select" onchange="updateStatus(<?= $a['id'] ?>, this.value)" title="Change status">
                <option value="pending"   <?= $a['status']==='pending'   ? 'selected':'' ?>>Pending</option>
                <option value="confirmed" <?= $a['status']==='confirmed' ? 'selected':'' ?>>Confirm</option>
                <option value="cancelled" <?= $a['status']==='cancelled' ? 'selected':'' ?>>Cancel</option>
                <option value="completed" <?= $a['status']==='completed' ? 'selected':'' ?>>Completed</option>
              </select>
              <button class="btn-icon btn-whatsapp"
                onclick="whatsApp('<?= htmlspecialchars($a['phone']) ?>','<?= htmlspecialchars($a['name']) ?>','<?= htmlspecialchars($a['date']) ?>','<?= htmlspecialchars($a['time']) ?>')"
                title="WhatsApp patient">📱</button>
              <button class="btn-icon btn-delete"
                onclick="deleteAppt(<?= $a['id'] ?>)"
                title="Delete">🗑</button>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <p class="table-footer">
    Showing <span id="rowCount"><?= count($appointments) ?></span> appointments
    &nbsp;·&nbsp; Last updated: <?= date('d M Y, h:i A') ?>
  </p>
</main>

<!-- ===== PATIENT DETAIL MODAL ===== -->
<div class="modal-backdrop" id="modalBackdrop" onclick="closeModal()"></div>
<div class="detail-modal" id="detailModal">
  <button class="modal-close" onclick="closeModal()">✕</button>
  <h3 class="modal-title">Appointment Details</h3>
  <div class="modal-body" id="modalBody"></div>
  <div class="modal-actions" id="modalActions"></div>
</div>

<!-- Toast -->
<div id="toast" class="toast" aria-live="polite"></div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ---- Monthly Chart ----
<?php if (!empty($monthlyData)): ?>
(function() {
  const labels = <?= json_encode(array_map(fn($r) => date('M Y', strtotime($r['month'].'-01')), $monthlyData)) ?>;
  const data   = <?= json_encode(array_map(fn($r) => (int)$r['total'], $monthlyData)) ?>;
  new Chart(document.getElementById('bookingsChart'), {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Appointments',
        data,
        backgroundColor: '#c9a96e',
        borderRadius: 6,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0ece3' } },
        x: { grid: { display: false } }
      }
    }
  });
})();
<?php endif; ?>

// ---- Update Status ----
async function updateStatus(id, status) {
  const fd = new FormData();
  fd.append('id', id); fd.append('status', status);
  const res  = await fetch('../backend/update.php', { method: 'POST', body: fd });
  const data = await res.json();
  showToast(data.success ? '✓ ' + data.message : '✗ ' + data.message, data.success);
  if (data.success) {
    const row = document.querySelector(`tr[data-id="${id}"]`);
    if (row) {
      const badge = row.querySelector('.badge');
      if (badge) { badge.className = 'badge badge-' + status; badge.textContent = status.charAt(0).toUpperCase() + status.slice(1); }
      row.dataset.status = status;
    }
  }
}

// ---- Delete ----
async function deleteAppt(id) {
  if (!confirm('Delete this appointment? This cannot be undone.')) return;
  const fd = new FormData(); fd.append('id', id);
  const res  = await fetch('../backend/delete.php', { method: 'POST', body: fd });
  const data = await res.json();
  if (data.success) {
    document.querySelector(`tr[data-id="${id}"]`)?.remove();
    updateRowCount();
    showToast('✓ Appointment deleted', true);
  } else { showToast('✗ ' + data.message, false); }
}

// ---- WhatsApp ----
function whatsApp(phone, name, date, time) {
  const ph  = phone.replace(/\D/g, '');
  const num = ph.startsWith('91') ? ph : '91' + ph;
  const msg = encodeURIComponent(`Hi ${name}, your appointment at Bangalore Smiles Dental Care on ${date} at ${time} is confirmed. Call 9731212098 for queries. Thank you! – Team Bangalore Smiles`);
  window.open(`https://wa.me/${num}?text=${msg}`, '_blank');
}

// ---- Modal ----
function openModal(appt) {
  const lines = [
    ['Patient',  appt.name],
    ['Phone',    `<a href="tel:${appt.phone}">${appt.phone}</a>`],
    ['Email',    appt.email || '—'],
    ['Service',  appt.service || '—'],
    ['Date',     appt.date],
    ['Time',     appt.time],
    ['Message',  appt.message || '—'],
    ['Status',   `<span class="badge badge-${appt.status}">${appt.status.charAt(0).toUpperCase()+appt.status.slice(1)}</span>`],
    ['Booked On',appt.created_at],
  ];
  document.getElementById('modalBody').innerHTML = lines.map(([l,v]) =>
    `<div class="modal-row"><span class="modal-label">${l}</span><span class="modal-val">${v}</span></div>`
  ).join('');
  document.getElementById('modalActions').innerHTML = `
    <button class="btn-admin btn-outline-admin" onclick="whatsApp('${appt.phone}','${appt.name}','${appt.date}','${appt.time}')">📱 WhatsApp</button>
    <button class="btn-admin btn-danger-admin" onclick="closeModal();deleteAppt(${appt.id})">🗑 Delete</button>
  `;
  document.getElementById('modalBackdrop').classList.add('active');
  document.getElementById('detailModal').classList.add('active');
}
function closeModal() {
  document.getElementById('modalBackdrop').classList.remove('active');
  document.getElementById('detailModal').classList.remove('active');
}
document.addEventListener('keydown', e => e.key === 'Escape' && closeModal());

// ---- Filter + Search ----
function filterTable() {
  const status   = document.getElementById('filterStatus').value;
  const dateFrom = document.getElementById('filterDateFrom').value;
  const dateTo   = document.getElementById('filterDateTo').value;
  const search   = document.getElementById('searchInput').value.toLowerCase().trim();
  const rows = document.querySelectorAll('#apptTable tbody tr[data-status]');
  let visible = 0;
  rows.forEach(row => {
    const show = (
      (!status   || row.dataset.status === status) &&
      (!dateFrom || row.dataset.date   >= dateFrom) &&
      (!dateTo   || row.dataset.date   <= dateTo) &&
      (!search   || row.dataset.name?.includes(search) || row.dataset.phone?.includes(search))
    );
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  document.getElementById('rowCount').textContent = visible;
}
function resetFilters() {
  ['filterStatus','filterDateFrom','filterDateTo','searchInput'].forEach(id => document.getElementById(id).value = '');
  filterTable();
}
function updateRowCount() {
  document.getElementById('rowCount').textContent = document.querySelectorAll('#apptTable tbody tr[data-status]:not([style*="none"])').length;
}

// ---- Export CSV ----
function exportCSV() {
  const rows = document.querySelectorAll('#apptTable tbody tr[data-status]');
  const headers = ['ID','Name','Phone','Service','Date','Time','Status'];
  const lines = [headers.join(',')];
  rows.forEach(row => {
    const cells = row.querySelectorAll('td');
    lines.push([
      cells[0]?.textContent.trim(),
      '"' + (cells[1]?.querySelector('strong')?.textContent.trim() ?? '') + '"',
      '"' + (cells[2]?.textContent.trim() ?? '') + '"',
      '"' + (cells[3]?.textContent.trim() ?? '') + '"',
      cells[4]?.textContent.trim(),
      cells[5]?.textContent.trim(),
      cells[6]?.textContent.trim(),
    ].join(','));
  });
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob([lines.join('\n')], { type: 'text/csv' }));
  a.download = 'appointments_' + new Date().toISOString().split('T')[0] + '.csv';
  a.click();
}

// ---- Toast ----
function showToast(msg, success = true) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'toast show ' + (success ? 'toast-success' : 'toast-error');
  setTimeout(() => t.className = 'toast', 3500);
}
</script>
</body>
</html>
