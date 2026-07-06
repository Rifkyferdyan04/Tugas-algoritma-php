<?php
/**
 * program belanja sederhana
 */

// Inisialisasi session untuk menyimpan daftar belanja
session_start();

// Inisialisasi array daftar belanja jika belum ada
if (!isset($_SESSION['daftar_belanja'])) {
    $_SESSION['daftar_belanja'] = [];
}

// Fungsi untuk format harga dengan titik ribuan
function formatRupiah($angka) {
    return number_format($angka, 0, ',', '.');
}

// Fungsi untuk mengubah format titik menjadi angka
function parseRupiah($rupiah) {
    // Hapus titik (pemisah ribuan)
    $angka = str_replace('.', '', $rupiah);
    // Hapus spasi
    $angka = trim($angka);
    return floatval($angka);
}

// Fungsi untuk menambahkan item belanja
function tambahItem($nama, $harga) {
    $item = [
        'nama' => htmlspecialchars($nama),
        'harga' => floatval($harga)
    ];
    $_SESSION['daftar_belanja'][] = $item;
    return true;
}

// Fungsi untuk menghapus item berdasarkan index
function hapusItem($index) {
    if (isset($_SESSION['daftar_belanja'][$index])) {
        unset($_SESSION['daftar_belanja'][$index]);
        // Reindex array
        $_SESSION['daftar_belanja'] = array_values($_SESSION['daftar_belanja']);
        return true;
    }
    return false;
}

// Fungsi untuk menghitung total belanja
function hitungTotal() {
    $total = 0;
    foreach ($_SESSION['daftar_belanja'] as $item) {
        $total += $item['harga'];
    }
    return $total;
}

// Fungsi untuk menghitung jumlah item
function hitungJumlahItem() {
    return count($_SESSION['daftar_belanja']);
}

// Proses form tambah item
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah'])) {
        $nama = trim($_POST['nama_item']);
        $harga_input = trim($_POST['harga_item']);
        
        // Konversi dari format titik ke angka
        $harga = parseRupiah($harga_input);
        
        if (!empty($nama) && is_numeric($harga) && $harga > 0) {
            tambahItem($nama, $harga);
            $pesan_sukses = "Item berhasil ditambahkan!";
        } else {
            $pesan_error = "Mohon isi nama item dan harga yang valid (harga harus angka positif)!";
        }
    }
    
    if (isset($_POST['hapus'])) {
        $index = $_POST['index_hapus'];
        if (hapusItem($index)) {
            $pesan_sukses = "Item berhasil dihapus!";
        } else {
            $pesan_error = "Gagal menghapus item!";
        }
    }
    
    if (isset($_POST['reset'])) {
        $_SESSION['daftar_belanja'] = [];
        $pesan_sukses = "Daftar belanja telah direset!";
    }
}

// Ambil data daftar belanja dari session
$daftar_belanja = $_SESSION['daftar_belanja'];
$total_belanja = hitungTotal();
$jumlah_item = hitungJumlahItem();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Belanja Sederhana</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 850px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-input {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        
        .form-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .form-group input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            min-width: 150px;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }
        
        .form-group .hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            width: 100%;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a6fd6;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: #f39c12;
            color: white;
        }
        
        .btn-warning:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }
        
        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        th:last-child,
        td:last-child {
            text-align: center;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .total-section {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .total-info {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }
        
        .total-info span {
            font-weight: 600;
            color: #333;
        }
        
        .total-info .amount {
            color: #667eea;
            font-size: 24px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        .empty-state .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .footer {
            margin-top: 25px;
            text-align: center;
            color: #999;
            font-size: 12px;
            border-top: 1px solid #e0e0e0;
            padding-top: 20px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-primary {
            background: #e8edfd;
            color: #667eea;
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
            
            .form-group {
                flex-direction: column;
            }
            
            .form-group input {
                width: 100%;
            }
            
            .total-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .total-info {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 Daftar Belanja Sederhana</h1>
        <p class="subtitle">Kelola daftar belanja Anda dengan mudah</p>
        
        <!-- Tampilkan pesan -->
        <?php if (isset($pesan_sukses)): ?>
            <div class="alert alert-success">✅ <?php echo $pesan_sukses; ?></div>
        <?php endif; ?>
        
        <?php if (isset($pesan_error)): ?>
            <div class="alert alert-danger">❌ <?php echo $pesan_error; ?></div>
        <?php endif; ?>
        
        <!-- Form Tambah Item -->
        <div class="form-input">
            <form method="POST" action="" id="formTambah">
                <div class="form-group">
                    <input type="text" name="nama_item" placeholder="Nama item (contoh: Beras)" required>
                    <div style="flex: 1; min-width: 150px;">
                        <input type="text" name="harga_item" id="harga_item" 
                               placeholder="Harga (contoh: 15000 atau 15.000)" 
                               oninput="formatInputRupiah(this)" required>
                        <div class="hint">💡 Bisa pakai titik (15.000) atau tanpa titik (15000)</div>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-primary">➕ Tambah</button>
                </div>
            </form>
        </div>
        
        <!-- Daftar Belanja -->
        <div class="table-container">
            <?php if (count($daftar_belanja) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Item</th>
                            <th style="text-align: right;">Harga</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($daftar_belanja as $index => $item): 
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $item['nama']; ?></td>
                                <td style="text-align: right; font-weight: 600; color: #667eea;">
                                    Rp <?php echo formatRupiah($item['harga']); ?>
                                </td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="index_hapus" value="<?php echo $index; ?>">
                                        <button type="submit" name="hapus" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Yakin ingin menghapus item ini?')">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <!-- Total dan Ringkasan -->
                <div class="total-section">
                    <div class="total-info">
                        <span>📦 Total Item: <strong><?php echo $jumlah_item; ?></strong></span>
                        <span>💰 Total Belanja: <span class="amount">Rp <?php echo formatRupiah($total_belanja); ?></span></span>
                    </div>
                    <div>
                        <form method="POST" action="" style="display: inline;">
                            <button type="submit" name="reset" class="btn btn-warning" 
                                    onclick="return confirm('Yakin ingin mereset semua daftar belanja?')">
                                🔄 Reset
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <!-- Tampilan kosong -->
                <div class="empty-state">
                    <div class="icon">🛍️</div>
                    <h3>Belum ada item belanja</h3>
                    <p>Tambahkan item belanja Anda di atas!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p>Dibuat dengan ❤️ menggunakan PHP | Tugas Algoritma dan Pemrograman</p>
            <p style="margin-top: 5px;">
                Format harga menggunakan <span class="badge badge-primary">titik (.)</span> sebagai pemisah ribuan
            </p>
        </div>
    </div>

    <script>
        // Fungsi untuk memformat input harga dengan titik ribuan
        // TANPA validasi pembatasan - semua angka tetap bisa dimasukkan
        function formatInputRupiah(element) {
            // Ambil posisi kursor
            let cursorPosition = element.selectionStart;
            let oldValue = element.value;
            
            // Hapus semua karakter non-digit dan titik (biarkan semua angka)
            let value = element.value.replace(/[^\d.]/g, '');
            
            // Jika ada titik, biarkan saja (tanpa validasi)
            // Hanya proses jika value berisi angka
            let digitOnly = value.replace(/\./g, '');
            
            if (digitOnly !== '') {
                // Parse angka
                let number = parseInt(digitOnly);
                if (!isNaN(number)) {
                    // Format dengan titik ribuan
                    let formatted = number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    element.value = formatted;
                    
                    // Sesuaikan posisi kursor
                    let newCursorPos = cursorPosition;
                    let diff = formatted.length - oldValue.length;
                    if (diff > 0) {
                        newCursorPos += diff;
                    }
                    element.setSelectionRange(newCursorPos, newCursorPos);
                }
            }
        }

        // Event listener untuk paste - tanpa validasi
        document.getElementById('harga_item').addEventListener('paste', function(e) {
            e.preventDefault();
            let pasted = (e.clipboardData || window.clipboardData).getData('text');
            // Hanya ambil angka dan titik
            let cleaned = pasted.replace(/[^\d.]/g, '');
            if (cleaned !== '') {
                let digitOnly = cleaned.replace(/\./g, '');
                let number = parseInt(digitOnly);
                if (!isNaN(number)) {
                    this.value = number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                }
            }
        });

        // Event listener untuk keydown - mencegah karakter tidak valid
        document.getElementById('harga_item').addEventListener('keydown', function(e) {
            // Izinkan backspace, delete, tab, escape, enter
            if (e.key === 'Backspace' || e.key === 'Delete' || e.key === 'Tab' || 
                e.key === 'Escape' || e.key === 'Enter') {
                return;
            }
            
            // Izinkan angka, titik, dan navigasi
            if (!/[\d.]/.test(e.key) && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
