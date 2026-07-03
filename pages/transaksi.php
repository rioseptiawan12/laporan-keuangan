<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

function fmt_rp($n) {
    if ($n < 0) return '−Rp ' . number_format(abs($n), 0, ',', '.');
    return 'Rp ' . number_format($n, 0, ',', '.');
}

$jenis_labels = [
    'pemasukan'         => 'Pemasukan',
    'hpp'               => 'HPP',
    'beban_operasional' => 'Beban Ops',
];

$mode_edit = false;
$data_edit = ['id' => '', 'tanggal' => date('Y-m-d'), 'kategori_id' => '', 'deskripsi' => '', 'jumlah' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah') {
    $tanggal     = $_POST['tanggal'];
    $kategori_id = (int)$_POST['kategori_id'];
    $deskripsi   = trim($_POST['deskripsi']);
    $jumlah      = (float)$_POST['jumlah'];

    try {
        $stmt = $koneksi->prepare("INSERT INTO transaksi (tanggal, kategori_id, user_id, deskripsi, jumlah) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$tanggal, $kategori_id, $_SESSION['user_id'], $deskripsi, $jumlah]);
        $_SESSION['pesan_sukses'] = "Transaksi berhasil ditambahkan.";
    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Gagal menambah transaksi: " . $e->getMessage();
    }
    header('Location: transaksi.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'update') {
    $id          = (int)$_POST['id'];
    $tanggal     = $_POST['tanggal'];
    $kategori_id = (int)$_POST['kategori_id'];
    $deskripsi   = trim($_POST['deskripsi']);
    $jumlah      = (float)$_POST['jumlah'];

    try {
        $stmt = $koneksi->prepare("UPDATE transaksi SET tanggal=?, kategori_id=?, deskripsi=?, jumlah=? WHERE id=?");
        $stmt->execute([$tanggal, $kategori_id, $deskripsi, $jumlah, $id]);
        $_SESSION['pesan_sukses'] = "Transaksi berhasil diperbarui.";
    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Gagal memperbarui: " . $e->getMessage();
    }
    header('Location: transaksi.php');
    exit;
}

if (isset($_GET['hapus'])) {
    try {
        $stmt = $koneksi->prepare("DELETE FROM transaksi WHERE id=?");
        $stmt->execute([(int)$_GET['hapus']]);
        $_SESSION['pesan_sukses'] = "Transaksi berhasil dihapus.";
    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Gagal menghapus transaksi.";
    }
    header('Location: transaksi.php');
    exit;
}

if (isset($_GET['edit'])) {
    $stmt = $koneksi->prepare("SELECT * FROM transaksi WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $row = $stmt->fetch();
    if ($row) {
        $data_edit = $row;
        $mode_edit = true;
    }
}

$stmt = $koneksi->prepare("
    SELECT t.*, k.nama_kategori, k.jenis
    FROM transaksi t JOIN kategori k ON t.kategori_id = k.id
    WHERE t.user_id = ?
    ORDER BY t.tanggal DESC, t.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$daftar = $stmt->fetchAll();

$stmt_kat = $koneksi->query("SELECT id, nama_kategori, jenis FROM kategori ORDER BY jenis, nama_kategori");
$daftar_kategori = $stmt_kat->fetchAll();

$pesan_sukses = $_SESSION['pesan_sukses'] ?? '';
$pesan_error  = $_SESSION['pesan_error']  ?? '';
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error']);

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Transaksi</h1>
        <p class="page-subtitle">Catat pemasukan dan pengeluaran</p>
    </div>
</div>

<?php if ($pesan_sukses): ?>
    <div class="alert alert-success"><?= htmlspecialchars($pesan_sukses) ?></div>
<?php endif; ?>
<?php if ($pesan_error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($pesan_error) ?></div>
<?php endif; ?>

<?php if (empty($daftar_kategori)): ?>
    <div class="card">
        <div class="empty-state">
            <p>Belum ada kategori. Tambahkan kategori terlebih dahulu sebelum mencatat transaksi.</p>
            <a href="kategori.php" class="btn btn-primary" style="margin-top:var(--space-4);">Tambah Kategori</a>
        </div>
    </div>
<?php else: ?>

<div class="card">
    <p class="card-title"><?= $mode_edit ? 'Edit Transaksi' : 'Tambah Transaksi' ?></p>
    <form action="transaksi.php" method="POST">
        <input type="hidden" name="aksi" value="<?= $mode_edit ? 'update' : 'tambah' ?>">
        <?php if ($mode_edit): ?>
            <input type="hidden" name="id" value="<?= $data_edit['id'] ?>">
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);">
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" required
                       value="<?= htmlspecialchars($data_edit['tanggal'] ?: date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
                <label for="jumlah">Jumlah (Rp)</label>
                <input type="number" id="jumlah" name="jumlah" min="0" step="1" required
                       value="<?= $data_edit['jumlah'] ? (int)$data_edit['jumlah'] : '' ?>"
                       placeholder="Contoh: 500000">
            </div>
        </div>

        <div class="form-group">
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">Pilih kategori...</option>
                <?php foreach ($daftar_kategori as $kat): ?>
                    <option value="<?= $kat['id'] ?>"
                        <?= (string)($data_edit['kategori_id'] ?? '') === (string)$kat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($kat['nama_kategori']) ?>
                        (<?= $jenis_labels[$kat['jenis']] ?? $kat['jenis'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="2"
                      placeholder="Keterangan transaksi"><?= htmlspecialchars($data_edit['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?= $mode_edit ? 'Simpan Perubahan' : 'Tambah Transaksi' ?>
            </button>
            <?php if ($mode_edit): ?>
                <a href="transaksi.php" class="btn btn-ghost">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php endif; ?>

<div class="card">
    <p class="card-title">Riwayat Transaksi <span style="font-weight:400;font-size:var(--text-sm);color:var(--color-text-muted);"><?= count($daftar) ?> data</span></p>

    <?php if (empty($daftar)): ?>
        <div class="empty-state">
            <p>Belum ada transaksi tercatat.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table aria-label="Daftar transaksi">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th class="numeric">Jumlah</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($daftar as $t): ?>
                    <tr>
                        <td style="color:var(--color-text-muted)"><?= $no++ ?></td>
                        <td><?= date('d/m/Y', strtotime($t['tanggal'])) ?></td>
                        <td style="font-family:var(--font-sans)"><?= htmlspecialchars($t['nama_kategori']) ?></td>
                        <td>
                            <span class="badge badge-<?= $t['jenis'] ?>">
                                <?= $jenis_labels[$t['jenis']] ?? $t['jenis'] ?>
                            </span>
                        </td>
                        <td class="numeric"><?= fmt_rp($t['jumlah']) ?></td>
                        <td style="color:var(--color-text-secondary);font-family:var(--font-sans)">
                            <?= $t['deskripsi'] ? htmlspecialchars($t['deskripsi']) : '<span style="color:var(--color-text-muted)">—</span>' ?>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="?edit=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?hapus=<?= $t['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus transaksi ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

    </main>
</div>
</body>
</html>
