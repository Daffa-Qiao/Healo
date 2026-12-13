<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/includes/layout.php';

$admin = requireRole('Admin', '../');
$logs = array_reverse(readData('log_audit'));

renderAdminHeader($admin, 'audit', 'Metrik & Audit Sistem');
?>

<div class="card">
  <div class="card-header">
    <div>
      <h2 class="card-title">Log Audit Event Aman</h2>
      <div class="muted small">Mencatat aktivitas sistem tanpa menyimpan isi data kesehatan sensitif maupun IP mentah.</div>
    </div>
    <span class="badge"><?= count($logs) ?> Event</span>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Aktor ID</th>
          <th>Aksi</th>
          <th>Subjek</th>
          <th>ID Subjek</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (array_slice($logs, 0, 50) as $l): ?>
          <tr>
            <td><?= e($l['created_at']) ?></td>
            <td><code><?= e($l['aktor_id']) ?></code></td>
            <td><span class="badge badge-neutral"><?= e($l['aksi']) ?></span></td>
            <td><?= e($l['jenis_subjek']) ?></td>
            <td><code><?= e($l['id_subjek']) ?></code></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php renderAdminFooter('audit'); ?>
