<?php
// Aplikasi inventaris kantor (CLI, PHP + MySQL)
// Jalankan: php inventaris.php setup (menyiapkan akun awal)
//           php inventaris.php       (menjalankan aplikasi)

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'inventaris';

// ---------- fungsi bantu ----------

function koneksi($host, $user, $pass, $dbname = null) {
    $dsn = "mysql:host=$host;charset=utf8mb4" . ($dbname ? ";dbname=$dbname" : "");
    return new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

function tanya($teks) {
    echo $teks . ": ";
    $baris = fgets(STDIN);
    if ($baris === false) exit(0);   // input habis
    return trim($baris);
}

function tampil($data) {
    if (count($data) == 0) {
        echo "(tidak ada data)\n";
        return;
    }
    foreach ($data as $row) {
        echo implode(" | ", $row) . "\n";
    }
}

function catat_log($db, $user_id, $aksi, $detail = null) {
    $st = $db->prepare(
        "INSERT INTO activity_logs (user_id, aksi, detail) VALUES (?, ?, ?)"
    );
    $st->execute([$user_id, $aksi, $detail]);
}

if (isset($argv[1]) && $argv[1] == 'setup') {
    try {
        $db = koneksi($host, $user, $pass, $dbname);
        $akun = [
            ['admin', 'admin123', 'Administrator', 'admin'],
            ['petugas', 'petugas123', 'Petugas Inventaris', 'petugas'],
            ['staf', 'staf123', 'Staf', 'staff']
        ];

        $st = $db->prepare(
            "INSERT INTO users (username, password_hash, nama, role)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                password_hash = VALUES(password_hash),
                nama = VALUES(nama),
                role = VALUES(role)"
        );

        foreach ($akun as $a) {
            $st->execute([
                $a[0],
                password_hash($a[1], PASSWORD_DEFAULT),
                $a[2],
                $a[3]
            ]);
        }

        echo "Akun awal berhasil disiapkan.\n";
        echo "admin/admin123, petugas/petugas123, staf/staf123\n";
    } catch (PDOException $e) {
        echo "Setup akun gagal: " . $e->getMessage() . "\n";
        exit(1);
    }
    exit;
}

// ---------- login ----------

try {
    $db = koneksi($host, $user, $pass, $dbname);
} catch (PDOException $e) {
    echo "Gagal konek database. Sudah jalankan 'php inventaris.php setup'?\n";
    exit(1);
}

echo "\n=== APLIKASI INVENTARIS KANTOR ===\n";
$u = tanya("Username");
$p = tanya("Password");

$st = $db->prepare("SELECT * FROM users WHERE username = ?");
$st->execute([$u]);
$me = $st->fetch(PDO::FETCH_ASSOC);

if (!$me || !password_verify($p, $me['password_hash'])) {
    echo "Login gagal.\n";
    exit;
}
$role = $me['role'];
$uid = $me['id'];
$kelola = in_array($role, ['petugas', 'admin']);   // boleh kelola barang & pinjaman
catat_log($db, $uid, "login");
echo "Halo, $u ($role)\n";

// ---------- menu utama ----------

while (true) {
    echo "\n1. Lihat / cari barang\n";
    echo "2. Ajukan peminjaman\n";
    echo "3. Peminjaman saya\n";
    if ($kelola) {
        echo "4. Tambah barang\n";
        echo "5. Edit barang\n";
        echo "6. Hapus barang\n";
        echo "7. Proses permintaan pinjam\n";
        echo "8. Proses pengembalian\n";
        echo "9. Proses perbaikan barang\n";
    }
    if ($role == 'admin') {
        echo "10. Laporan\n";
        echo "11. Log aktivitas\n";
    }
    echo "0. Keluar\n";
    $pilih = tanya("Pilih");

    if ($pilih == '0') {
        break;
    }

    // cek hak akses
    if (in_array($pilih, ['4', '5', '6', '7', '8', '9']) && !$kelola) {
        echo "Kamu tidak punya akses.\n";
        continue;
    }
    if (in_array($pilih, ['10', '11']) && $role != 'admin') {
        echo "Kamu tidak punya akses.\n";
        continue;
    }

    if ($pilih == '1') {
        $kw = tanya("Kata kunci (kosong = semua)");
        $st = $db->prepare("SELECT id, kode, nama, kategori, status FROM items WHERE kode LIKE ? OR nama LIKE ? OR kategori LIKE ?");
        $st->execute(["%$kw%", "%$kw%", "%$kw%"]);
        tampil($st->fetchAll(PDO::FETCH_NUM));

    } elseif ($pilih == '2') {
        $id = (int)tanya("ID barang");
        $tgl = tanya("Tanggal kembali (YYYY-MM-DD)");
        $st = $db->prepare("SELECT status FROM items WHERE id = ?");
        $st->execute([$id]);
        $item = $st->fetch(PDO::FETCH_ASSOC);
        if (!$item) {
            echo "Barang tidak ditemukan.\n";
        } elseif ($item['status'] != 'tersedia') {
            echo "Barang sedang " . $item['status'] . ", tidak bisa dipinjam.\n";
        } else {
            $st = $db->prepare("INSERT INTO loans (item_id, user_id, tgl_kembali_rencana) VALUES (?, ?, ?)");
            $st->execute([$id, $uid, $tgl]);
            catat_log($db, $uid, "ajukan pinjam barang $id");
            echo "Permintaan dikirim, tunggu persetujuan petugas.\n";
        }

    } elseif ($pilih == '3') {
        $st = $db->prepare("SELECT l.id, i.kode, i.nama, l.tgl_kembali_rencana, l.status FROM loans l JOIN items i ON i.id = l.item_id WHERE l.user_id = ?");
        $st->execute([$uid]);
        tampil($st->fetchAll(PDO::FETCH_NUM));

    } elseif ($pilih == '4') {
        $kode = tanya("Kode barang (contoh: KOM-004)");
        $nama = tanya("Nama barang");
        $kat = tanya("Kategori");
        if ($kode == '' || $nama == '' || $kat == '') {
            echo "Kode, nama, dan kategori wajib diisi.\n";
        } else {
            $st = $db->prepare("INSERT INTO items (kode, nama, kategori) VALUES (?, ?, ?)");
            $st->execute([$kode, $nama, $kat]);
            catat_log($db, $uid, "tambah barang $nama");
            echo "Barang ditambahkan.\n";
        }

    } elseif ($pilih == '5') {
        $id = (int)tanya("ID barang");
        $kode = tanya("Kode barang baru");
        $nama = tanya("Nama baru");
        $kat = tanya("Kategori baru");
        $st = $db->prepare("UPDATE items SET kode = ?, nama = ?, kategori = ? WHERE id = ?");
        $st->execute([$kode, $nama, $kat, $id]);    
        catat_log($db, $uid, "edit barang $id");
        echo $st->rowCount() ? "Barang diubah.\n" : "Barang tidak ditemukan / tidak ada perubahan.\n";

    } elseif ($pilih == '6') {
        $id = (int)tanya("ID barang");
        $st = $db->prepare("DELETE FROM items WHERE id = ? AND status != 'dipinjam' AND NOT EXISTS (SELECT 1 FROM loans WHERE loans.item_id = items.id)");
        $st->execute([$id]);
        catat_log($db, $uid, "hapus barang $id");
        echo $st->rowCount() ? "Barang dihapus.\n" : "Gagal (barang tidak ada, sedang dipinjam, atau memiliki riwayat peminjaman).\n";

    } elseif ($pilih == '7') {
        $st = $db->query("SELECT l.id, i.kode, i.nama, u.username, l.tgl_kembali_rencana FROM loans l JOIN items i ON i.id = l.item_id JOIN users u ON u.id = l.user_id WHERE l.status = 'menunggu'");
        tampil($st->fetchAll(PDO::FETCH_NUM));
        $id = (int)tanya("ID peminjaman");
        $aksi = tanya("s = setujui, t = tolak");
        if ($aksi == 's') {
            $st = $db->prepare("SELECT item_id FROM loans WHERE id = ? AND status = 'menunggu'");
            $st->execute([$id]);
            $loan = $st->fetch(PDO::FETCH_ASSOC);
            if ($loan) {
                $db->prepare("UPDATE loans SET status = 'disetujui', approved_by = ?, tgl_disetujui = NOW() WHERE id = ?")->execute([$uid, $id]);
                $db->prepare("UPDATE items SET status = 'dipinjam' WHERE id = ?")->execute([$loan['item_id']]);
                catat_log($db, $uid, "setujui pinjaman $id");
                echo "Disetujui.\n";
            } else {
                echo "Peminjaman tidak ditemukan.\n";
            }
        } elseif ($aksi == 't') {
            $db->prepare("UPDATE loans SET status = 'ditolak' WHERE id = ? AND status = 'menunggu'")->execute([$id]);
            catat_log($db, $uid, "tolak pinjaman $id");
            echo "Ditolak.\n";
        }

    } elseif ($pilih == '8') {
        $st = $db->query("SELECT l.id, i.kode, i.nama, u.username FROM loans l JOIN items i ON i.id = l.item_id JOIN users u ON u.id = l.user_id WHERE l.status = 'disetujui'");
        tampil($st->fetchAll(PDO::FETCH_NUM));
        $id = (int)tanya("ID peminjaman yang dikembalikan");
        $rusak = tanya("Barang rusak? (y/n)");
        $st = $db->prepare("SELECT item_id FROM loans WHERE id = ? AND status = 'disetujui'");
        $st->execute([$id]);
        $loan = $st->fetch(PDO::FETCH_ASSOC);
        if ($loan) {
            $statusBaru = ($rusak == 'y') ? 'rusak' : 'tersedia';
            $db->prepare("UPDATE loans SET status = 'dikembalikan', tgl_dikembalikan = NOW() WHERE id = ?")->execute([$id]);
            $db->prepare("UPDATE items SET status = ? WHERE id = ?")->execute([$statusBaru, $loan['item_id']]);
            catat_log($db, $uid, "pengembalian pinjaman $id");
            echo "Pengembalian dicatat.\n";
        } else {
            echo "Peminjaman tidak ditemukan.\n";
        }

    } elseif ($pilih == '9') {
        echo "\n-- Daftar barang rusak --\n";
        $st = $db->query(
            "SELECT id, kode, nama, kategori FROM items WHERE status = 'rusak' ORDER BY kode"
        );
        $barangRusak = $st->fetchAll(PDO::FETCH_NUM);
        tampil($barangRusak);

        if (count($barangRusak) > 0) {
            $id = (int)tanya("ID barang yang selesai diperbaiki (0 = batal)");

            if ($id !== 0) {
                $st = $db->prepare(
                    "SELECT kode, nama FROM items WHERE id = ? AND status = 'rusak'"
                );
                $st->execute([$id]);
                $barang = $st->fetch(PDO::FETCH_ASSOC);

                if (!$barang) {
                    echo "Barang tidak ditemukan atau statusnya bukan rusak.\n";
                } else {
                    $konfirmasi = strtolower(tanya(
                        "Konfirmasi barang " . $barang['kode'] .
                        " sudah selesai diperbaiki? (y/n)"
                    ));

                    if ($konfirmasi === 'y') {
                        $st = $db->prepare(
                            "UPDATE items SET status = 'tersedia' WHERE id = ? AND status = 'rusak'"
                        );
                        $st->execute([$id]);

                        if ($st->rowCount() > 0) {
                            catat_log(
                                $db,
                                $uid,
                                "perbaikan barang",
                                $barang['kode'] . " - " . $barang['nama'] .
                                " diubah dari rusak menjadi tersedia"
                            );
                            echo "Perbaikan dicatat. Status barang sekarang tersedia.\n";
                        } else {
                            echo "Status barang gagal diperbarui. Silakan coba lagi.\n";
                        }
                    } else {
                        echo "Perubahan dibatalkan.\n";
                    }
                }
            } else {
                echo "Proses perbaikan dibatalkan.\n";
            }
        }

    } elseif ($pilih == '10') {
        echo "\n-- Jumlah barang per status --\n";
        $rows = $db->query("SELECT status, COUNT(*) FROM items GROUP BY status")->fetchAll(PDO::FETCH_NUM);
        foreach ($rows as $r) {
            echo str_pad($r[0], 10) . str_repeat('#', $r[1]) . " " . $r[1] . "\n";
        }
        echo "\n-- Jumlah peminjaman per status --\n";
        tampil($db->query("SELECT status, COUNT(*) FROM loans GROUP BY status")->fetchAll(PDO::FETCH_NUM));
        echo "\n-- Barang paling sering dipinjam --\n";
        tampil($db->query("SELECT i.nama, COUNT(*) FROM loans l JOIN items i ON i.id = l.item_id GROUP BY i.id ORDER BY COUNT(*) DESC LIMIT 5")->fetchAll(PDO::FETCH_NUM));

    } elseif ($pilih == '11') {
        tampil($db->query("SELECT created_at, user_id, aksi, detail FROM activity_logs ORDER BY id DESC LIMIT 20")->fetchAll(PDO::FETCH_NUM));

    } else {
        echo "Pilihan tidak valid.\n";
    }
}

catat_log($db, $uid, "logout");
echo "Sampai jumpa.\n";
