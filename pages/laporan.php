<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

function fmt_rp($n) {
    if ($n < 0) return '−Rp ' . number_format(abs($n), 0, ',', '.');
    return 'Rp ' . number_format($n, 0, ',', '.');
}

$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

try {
    $stmt = $koneksi->prepare("SELECT DISTINCT YEAR(tanggal) as tahun FROM transaksi WHERE user_id = ? ORDER BY tahun DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $tahun_list = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $tahun_list = [];
}
if (empty($tahun_list)) $tahun_list = [(int)date('Y')];
if (!in_array($tahun, $tahun_list)) $tahun = $tahun_list[0];

$monthly = [];
for ($i = 1; $i <= 12; $i++) {
    $monthly[$i] = ['pemasukan' => 0, 'hpp' => 0, 'beban_operasional' => 0];
}

try {
    $stmt = $koneksi->prepare("
        SELECT MONTH(t.tanggal) as bln, k.jenis, SUM(t.jumlah) as total
        FROM transaksi t JOIN kategori k ON t.kategori_id = k.id
        WHERE YEAR(t.tanggal) = ? AND t.user_id = ?
        GROUP BY MONTH(t.tanggal), k.jenis
    ");
    $stmt->execute([$tahun, $_SESSION['user_id']]);
    foreach ($stmt->fetchAll() as $row) {
        $monthly[(int)$row['bln']][$row['jenis']] = (float)$row['total'];
    }
} catch (PDOException $e) {}

$bln_labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$c_pemasukan = $c_hpp = $c_beban = $c_biaya = $c_laba = [];

for ($i = 1; $i <= 12; $i++) {
    $p = $monthly[$i]['pemasukan'];
    $h = $monthly[$i]['hpp'];
    $b = $monthly[$i]['beban_operasional'];
    $c_pemasukan[] = $p;
    $c_hpp[]       = $h;
    $c_beban[]     = $b;
    $c_biaya[]     = $h + $b;
    $c_laba[]      = $p - $h - $b;
}

$total_pemasukan = array_sum($c_pemasukan);
$total_hpp       = array_sum($c_hpp);
$total_beban     = array_sum($c_beban);
$total_laba      = $total_pemasukan - $total_hpp - $total_beban;
$has_data        = ($total_pemasukan + $total_hpp + $total_beban) > 0;

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Keuangan</h1>
        <p class="page-subtitle">Ringkasan keuangan tahun <?= $tahun ?></p>
    </div>
    <form method="GET" style="display:flex;align-items:center;gap:var(--space-3);">
        <select name="tahun" onchange="this.form.submit()"
                style="background:var(--color-bg-subtle);border:1px solid var(--color-border-default);border-radius:6px;padding:var(--space-2) var(--space-3);color:var(--color-text-primary);font-family:var(--font-sans);font-size:var(--text-sm);">
            <?php foreach ($tahun_list as $t): ?>
                <option value="<?= $t ?>" <?= $t == $tahun ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card card--glow">
        <h3>Total Pemasukan</h3>
        <div class="value"><?= fmt_rp($total_pemasukan) ?></div>
    </div>
    <div class="stat-card">
        <h3>Total HPP</h3>
        <div class="value" style="color:var(--color-warning);text-shadow:none;"><?= fmt_rp($total_hpp) ?></div>
    </div>
    <div class="stat-card">
        <h3>Beban Operasional</h3>
        <div class="value" style="color:var(--color-negative);text-shadow:none;"><?= fmt_rp($total_beban) ?></div>
    </div>
    <div class="stat-card <?= $total_laba >= 0 ? 'card--glow' : '' ?>">
        <h3>Laba Bersih</h3>
        <div class="value" style="<?= $total_laba < 0 ? 'color:var(--color-negative);text-shadow:none;' : '' ?>"><?= fmt_rp($total_laba) ?></div>
    </div>
</div>

<?php if (!$has_data): ?>
    <div class="card">
        <div class="empty-state">
            <p>Belum ada data transaksi di tahun <?= $tahun ?>.</p>
            <a href="transaksi.php" class="btn btn-primary" style="margin-top:var(--space-4);">Tambah Transaksi</a>
        </div>
    </div>
<?php else: ?>

<div class="card">
    <p class="card-title">Tren Bulanan <?= $tahun ?></p>
    <div style="position:relative;height:300px;">
        <canvas id="chartTrend"></canvas>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:var(--space-6);margin-bottom:var(--space-6);">
    <div class="card" style="margin-bottom:0;">
        <p class="card-title">Komposisi Biaya</p>
        <div style="position:relative;height:260px;">
            <canvas id="chartDonut"></canvas>
        </div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <p class="card-title">Laba Bersih per Bulan</p>
        <div style="position:relative;height:260px;">
            <canvas id="chartLaba"></canvas>
        </div>
    </div>
</div>

<?php endif; ?>

<div class="card">
    <p class="card-title">Rekap Bulanan <?= $tahun ?></p>
    <div class="table-wrapper">
        <table aria-label="Rekap keuangan bulanan">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th class="numeric">Pemasukan</th>
                    <th class="numeric">HPP</th>
                    <th class="numeric">Beban Ops</th>
                    <th class="numeric">Laba Bersih</th>
                </tr>
            </thead>
            <tbody>
                <?php for ($i = 0; $i < 12; $i++): ?>
                <?php $l = $c_laba[$i]; ?>
                <tr>
                    <td style="font-family:var(--font-sans)"><?= $bln_labels[$i] ?></td>
                    <td class="numeric"><?= fmt_rp($c_pemasukan[$i]) ?></td>
                    <td class="numeric"><?= fmt_rp($c_hpp[$i]) ?></td>
                    <td class="numeric"><?= fmt_rp($c_beban[$i]) ?></td>
                    <td class="numeric" style="<?= $l < 0 ? 'color:var(--color-negative)' : 'color:var(--color-positive)' ?>">
                        <?= fmt_rp($l) ?>
                    </td>
                </tr>
                <?php endfor; ?>
            </tbody>
            <tfoot>
                <tr style="border-top:2px solid var(--color-border-default);font-weight:700;">
                    <td style="font-family:var(--font-sans)">Total</td>
                    <td class="numeric"><?= fmt_rp($total_pemasukan) ?></td>
                    <td class="numeric"><?= fmt_rp($total_hpp) ?></td>
                    <td class="numeric"><?= fmt_rp($total_beban) ?></td>
                    <td class="numeric" style="<?= $total_laba < 0 ? 'color:var(--color-negative)' : 'color:var(--color-positive)' ?>">
                        <?= fmt_rp($total_laba) ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

    </main>
</div>

<?php if ($has_data): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const fmt = v => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(v));

const ttip = {
    backgroundColor: '#1a1a1a', borderColor: '#2a2a2a', borderWidth: 1,
    titleColor: '#f1f5f9', bodyColor: '#94a3b8', padding: 10,
    callbacks: { label: ctx => ' ' + ctx.dataset.label + ': ' + fmt(ctx.raw) }
};
const scX = { grid: { color: '#1e1e1e' }, ticks: { color: '#475569', font: { size: 11 } } };
const scY = {
    grid: { color: '#1e1e1e' },
    ticks: { color: '#475569', font: { size: 11 },
        callback: function(v) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(v); }
    }
};

new Chart(document.getElementById('chartTrend'), {
    type: 'line',
    data: {
        labels: <?= json_encode($bln_labels) ?>,
        datasets: [
            {
                label: 'Pemasukan', data: <?= json_encode($c_pemasukan) ?>,
                borderColor: '#3ecf8e', backgroundColor: 'rgba(62,207,142,0.08)',
                fill: true, tension: 0.4, pointRadius: 3, pointBackgroundColor: '#3ecf8e',
            },
            {
                label: 'Total Biaya', data: <?= json_encode($c_biaya) ?>,
                borderColor: '#f87171', backgroundColor: 'rgba(248,113,113,0.05)',
                fill: true, tension: 0.4, pointRadius: 3, pointBackgroundColor: '#f87171',
            },
            {
                label: 'Laba Bersih', data: <?= json_encode($c_laba) ?>,
                borderColor: '#60a5fa', backgroundColor: 'transparent',
                fill: false, tension: 0.4, pointRadius: 3,
                pointBackgroundColor: '#60a5fa', borderWidth: 2.5,
            },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#94a3b8', font: { size: 12 }, usePointStyle: true } },
            tooltip: ttip
        },
        scales: { x: scX, y: scY }
    }
});

new Chart(document.getElementById('chartDonut'), {
    type: 'doughnut',
    data: {
        labels: ['HPP', 'Beban Operasional'],
        datasets: [{
            data: [<?= $total_hpp ?>, <?= $total_beban ?>],
            backgroundColor: ['rgba(251,191,36,0.8)', 'rgba(107,114,128,0.8)'],
            borderColor: '#111111', borderWidth: 2,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { color: '#94a3b8', font: { size: 12 }, padding: 16 } },
            tooltip: {
                backgroundColor: '#1a1a1a', borderColor: '#2a2a2a', borderWidth: 1,
                titleColor: '#f1f5f9', bodyColor: '#94a3b8', padding: 10,
                callbacks: { label: ctx => ' ' + ctx.label + ': ' + fmt(ctx.raw) }
            }
        }
    }
});

const labaData = <?= json_encode($c_laba) ?>;
new Chart(document.getElementById('chartLaba'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($bln_labels) ?>,
        datasets: [{
            label: 'Laba Bersih', data: labaData,
            backgroundColor: labaData.map(v => v >= 0 ? 'rgba(62,207,142,0.7)' : 'rgba(248,113,113,0.7)'),
            borderColor: labaData.map(v => v >= 0 ? '#3ecf8e' : '#f87171'),
            borderWidth: 1, borderRadius: 4,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: ttip },
        scales: { x: scX, y: scY }
    }
});
</script>
<?php endif; ?>
</body>
</html>
