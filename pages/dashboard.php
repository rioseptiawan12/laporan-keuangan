<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

function fmt_rp($n) {
    if ($n < 0) return '−Rp ' . number_format(abs($n), 0, ',', '.');
    return 'Rp ' . number_format($n, 0, ',', '.');
}

$totals = ['pemasukan' => 0, 'hpp' => 0, 'beban_operasional' => 0];
try {
    $stmt = $koneksi->prepare("
        SELECT k.jenis, SUM(t.jumlah) as total
        FROM transaksi t JOIN kategori k ON t.kategori_id = k.id
        WHERE t.user_id = ?
        GROUP BY k.jenis
    ");
    $stmt->execute([$_SESSION['user_id']]);
    foreach ($stmt->fetchAll() as $row) {
        $totals[$row['jenis']] = (float)$row['total'];
    }
} catch (PDOException $e) {}

$pemasukan = $totals['pemasukan'];
$hpp       = $totals['hpp'];
$beban     = $totals['beban_operasional'];
$laba      = $pemasukan - $hpp - $beban;

$bulan_map = [];
$labels    = [];
for ($i = 5; $i >= 0; $i--) {
    $key      = date('Y-m', strtotime("-{$i} months"));
    $labels[] = date("M 'y", strtotime("-{$i} months"));
    $bulan_map[$key] = ['pemasukan' => 0, 'hpp' => 0, 'beban_operasional' => 0];
}

try {
    $cutoff = date('Y-m-01', strtotime('-5 months'));
    $stmt   = $koneksi->prepare("
        SELECT DATE_FORMAT(t.tanggal,'%Y-%m') AS bln, k.jenis, SUM(t.jumlah) AS total
        FROM transaksi t JOIN kategori k ON t.kategori_id = k.id
        WHERE t.tanggal >= ? AND t.user_id = ?
        GROUP BY bln, k.jenis
    ");
    $stmt->execute([$cutoff, $_SESSION['user_id']]);
    foreach ($stmt->fetchAll() as $row) {
        if (isset($bulan_map[$row['bln']])) {
            $bulan_map[$row['bln']][$row['jenis']] = (float)$row['total'];
        }
    }
} catch (PDOException $e) {}

$c_pemasukan = $c_biaya = $c_laba = [];
foreach ($bulan_map as $d) {
    $p = $d['pemasukan'];
    $b = $d['hpp'] + $d['beban_operasional'];
    $c_pemasukan[] = $p;
    $c_biaya[]     = $b;
    $c_laba[]      = $p - $b;
}

$jumlah_transaksi = 0;
try {
    $stmt = $koneksi->prepare("SELECT COUNT(*) FROM transaksi WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $jumlah_transaksi = (int)$stmt->fetchColumn();
} catch (PDOException $e) {}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong></p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card card--glow">
        <h3>Total Pemasukan</h3>
        <div class="value"><?= fmt_rp($pemasukan) ?></div>
    </div>
    <div class="stat-card">
        <h3>Total HPP</h3>
        <div class="value" style="color:var(--color-warning);text-shadow:none;"><?= fmt_rp($hpp) ?></div>
    </div>
    <div class="stat-card">
        <h3>Beban Operasional</h3>
        <div class="value" style="color:var(--color-negative);text-shadow:none;"><?= fmt_rp($beban) ?></div>
    </div>
    <div class="stat-card <?= $laba >= 0 ? 'card--glow' : '' ?>">
        <h3>Laba Bersih</h3>
        <div class="value" style="<?= $laba < 0 ? 'color:var(--color-negative);text-shadow:none;' : '' ?>"><?= fmt_rp($laba) ?></div>
    </div>
</div>

<div class="card">
    <p class="card-title">Tren 6 Bulan Terakhir</p>
    <?php if ($jumlah_transaksi === 0): ?>
        <div class="empty-state">
            <p>Belum ada data transaksi.</p>
            <a href="transaksi.php" class="btn btn-primary" style="margin-top:var(--space-4);">Tambah Transaksi</a>
        </div>
    <?php else: ?>
        <div style="position:relative;height:280px;">
            <canvas id="chartDashboard"></canvas>
        </div>
    <?php endif; ?>
</div>

    </main>
</div>

<?php if ($jumlah_transaksi > 0): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartDashboard'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {
                label: 'Pemasukan',
                data: <?= json_encode($c_pemasukan) ?>,
                borderColor: '#3ecf8e',
                backgroundColor: 'rgba(62,207,142,0.08)',
                fill: true, tension: 0.4, pointRadius: 4,
                pointBackgroundColor: '#3ecf8e',
            },
            {
                label: 'Total Biaya',
                data: <?= json_encode($c_biaya) ?>,
                borderColor: '#f87171',
                backgroundColor: 'rgba(248,113,113,0.05)',
                fill: true, tension: 0.4, pointRadius: 4,
                pointBackgroundColor: '#f87171',
            },
            {
                label: 'Laba Bersih',
                data: <?= json_encode($c_laba) ?>,
                borderColor: '#60a5fa',
                backgroundColor: 'transparent',
                fill: false, tension: 0.4, pointRadius: 4,
                pointBackgroundColor: '#60a5fa', borderWidth: 2.5,
            },
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#94a3b8', font: { size: 12 }, usePointStyle: true } },
            tooltip: {
                backgroundColor: '#1a1a1a', borderColor: '#2a2a2a', borderWidth: 1,
                titleColor: '#f1f5f9', bodyColor: '#94a3b8', padding: 10,
                callbacks: {
                    label: ctx => ' ' + ctx.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(ctx.raw))
                }
            }
        },
        scales: {
            x: { grid: { color: '#1e1e1e' }, ticks: { color: '#475569', font: { size: 11 } } },
            y: {
                grid: { color: '#1e1e1e' },
                ticks: { color: '#475569', font: { size: 11 },
                    callback: function(v) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(v); }
                }
            }
        }
    }
});
</script>
<?php endif; ?>
</body>
</html>
