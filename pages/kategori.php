<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

$mode_edit = false;
$data_edit = ['id' => '', 'nama_kategori' => '', 'jenis' => '', 'deskripsi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $nama = trim($_POST['nama_kategori']);
    $jenis = $_POST['jenis'];
    $deskripsi = trim($_POST['deskripsi']);

    try {
        $stmt = $koneksi->prepare("INSERT INTO kategori (nama_kategori, jenis, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $jenis, $deskripsi]);
        $_SESSION['pesan_sukses'] = "Kategori '$nama' berhasil ditambahkan.";
    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Gagal menambah kategori: " . $e->getMessage();
    }

    header('Location: kategori.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'update') {
    $id = $_POST['id'];
    $nama = trim($_POST['nama_kategori']);
    $jenis = $_POST['jenis'];
    $deskripsi = trim($_POST['deskripsi']);

    try {
        $stmt = $koneksi->prepare("UPDATE kategori SET nama_kategori = ?, jenis = ?, deskripsi = ? WHERE id = ?");
        $stmt->execute([$nama, $jenis, $deskripsi, $id]);
        $_SESSION['pesan_sukses'] = "Kategori '$nama' berhasil diperbarui.";
    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Gagal memperbarui: " . $e->getMessage();
    }

    header('Location: kategori.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    try {
        $stmt = $koneksi->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['pesan_sukses'] = "Kategori berhasil dihapus.";
    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Gagal hapus: kategori ini sedang digunakan di transaksi.";
    }

    header('Location: kategori.php');
    exit;
}

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM kategori WHERE id = ?");
    $stmt->execute([$id]);
    $data_edit = $stmt->fetch();

    if ($data_edit) {
        $mode_edit = true;
    }
}

$stmt = $koneksi->query("SELECT * FROM kategori ORDER BY jenis ASC, nama_kategori ASC");
$daftar_kategori = $stmt->fetchAll();

$pesan_sukses = $_SESSION['pesan_sukses'] ?? '';
$pesan_error  = $_SESSION['pesan_error']  ?? '';
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error']);

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Kategori</h1>
        <p class="page-subtitle">Kelola kategori transaksi keuangan</p>
    </div>
</div>

<?php if ($pesan_sukses): ?>
    <div class="alert alert-success"><?= htmlspecialchars($pesan_sukses) ?></div>
<?php endif; ?>

<?php if ($pesan_error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($pesan_error) ?></div>
<?php endif; ?>

<div class="card">
    <p class="card-title"><?= $mode_edit ? 'Edit Kategori' : 'Tambah Kategori' ?></p>

    <form action="kategori.php" method="POST">
        <input type="hidden" name="aksi" value="<?= $mode_edit ? 'update' : 'tambah' ?>">
        <?php if ($mode_edit): ?>
            <input type="hidden" name="id" value="<?= $data_edit['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" required
                   value="<?= htmlspecialchars($data_edit['nama_kategori']) ?>"
                   placeholder="Contoh: Penjualan Online">
        </div>

        <div class="form-group">
            <label for="jenis">Jenis Kategori</label>
            <select id="jenis" name="jenis" required>
                <option value="">Pilih jenis...</option>
                <option value="pemasukan"         <?= $data_edit['jenis'] === 'pemasukan'         ? 'selected' : '' ?>>Pemasukan</option>
                <option value="hpp"               <?= $data_edit['jenis'] === 'hpp'               ? 'selected' : '' ?>>HPP (Harga Pokok Penjualan)</option>
                <option value="beban_operasional" <?= $data_edit['jenis'] === 'beban_operasional' ? 'selected' : '' ?>>Beban Operasional</option>
            </select>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                      placeholder="Penjelasan singkat tentang kategori ini"><?= htmlspecialchars($data_edit['deskripsi']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?= $mode_edit ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
            </button>
            <?php if ($mode_edit): ?>
                <a href="kategori.php" class="btn btn-ghost">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <p class="card-title">Daftar Kategori <span style="font-weight:400; font-size:var(--text-sm); color:var(--color-text-muted);"><?= count($daftar_kategori) ?> data</span></p>

    <?php if (count($daftar_kategori) === 0): ?>
        <div class="empty-state">
            <p>Belum ada kategori. Tambahkan kategori di atas.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table aria-label="Daftar kategori transaksi">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Kategori</th>
                        <th>Jenis</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($daftar_kategori as $kategori): ?>
                        <tr>
                            <td style="color:var(--color-text-muted)"><?= $no++ ?></td>
                            <td style="font-family:var(--font-sans); font-weight:500;"><?= htmlspecialchars($kategori['nama_kategori']) ?></td>
                            <td>
                                <?php
                                    $label = [
                                        'pemasukan'         => 'Pemasukan',
                                        'hpp'               => 'HPP',
                                        'beban_operasional' => 'Beban Operasional',
                                    ];
                                ?>
                                <span class="badge badge-<?= $kategori['jenis'] ?>">
                                    <?= $label[$kategori['jenis']] ?? $kategori['jenis'] ?>
                                </span>
                            </td>
                            <td style="color:var(--color-text-secondary)">
                                <?= $kategori['deskripsi'] ? htmlspecialchars($kategori['deskripsi']) : '<span style="color:var(--color-text-muted)">—</span>' ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="kategori.php?edit=<?= $kategori['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="kategori.php?hapus=<?= $kategori['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin hapus kategori ini?')">Hapus</a>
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
