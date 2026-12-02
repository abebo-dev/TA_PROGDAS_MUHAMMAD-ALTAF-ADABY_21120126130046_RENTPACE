
<?php

date_default_timezone_set("Asia/Jakarta");

// 1. Membaca file JSON
function bacaJSON($namaFile) {
    $lokasi = __DIR__ . "/data/" . $namaFile;
    $isi = file_get_contents($lokasi);

    if ($isi === false) {
        return [];
    }

    $data = json_decode($isi, true);

    if (!is_array($data)) {
        return [];
    }

    return $data;
}

// 2. Menyimpan data ke file JSON
function simpanJSON($namaFile, $data) {
    $lokasi = __DIR__ . "/data/" . $namaFile;

    $isi = json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    if ($isi === false) {
        return false;
    }

    return file_put_contents($lokasi, $isi, LOCK_EX) !== false;
}

// 3. Mencari produk berdasarkan ID
function cariProduk($id) {
    $produk = bacaJSON("products.json");

    foreach ($produk as $item) {
        if ($item["id"] == $id) {
            return $item;
        }
    }

    return null;
}

// 4. Menghitung total biaya sewa
function hitungTotal($harga, $durasi) {
    return $harga * $durasi;
}

// 5. Membuat transaksi penyewaan
function buatTransaksi($nama, $telepon, $idProduk, $ukuran, $durasi) {

    $nama = trim($nama);
    $telepon = trim($telepon);

    if ($nama == "" || $telepon == "" || !is_numeric($durasi) || $durasi < 1) {
        return ["berhasil" => false, "pesan" => "Data penyewaan tidak valid."];
    }

    $produk = bacaJSON("products.json");
    $transaksi = bacaJSON("transactions.json");

    foreach ($produk as $i => $item) {

        if ($item["id"] == $idProduk) {

            if (!isset($item["ukuran"][$ukuran]) || $item["ukuran"][$ukuran] < 1) {
                return ["berhasil" => false, "pesan" => "Stok sepatu habis."];
            }

            $total = hitungTotal($item["harga"], $durasi);

            $kode = "TRX" . date("YmdHis");

            $dataBaru = [
                "kode" => $kode,
                "nama" => $nama,
                "telepon" => $telepon,
                "produk_id" => $idProduk,
                "nama_produk" => $item["nama"],
                "ukuran" => $ukuran,
                "tanggal_mulai" => date("Y-m-d"),
                "durasi" => (int)$durasi,
                "total" => $total,
                "status" => "Disewa"
            ];

            $produkLama = $produk;

            $produk[$i]["ukuran"][$ukuran]--;

            if (!simpanJSON("products.json", $produk)) {
                return ["berhasil" => false, "pesan" => "Gagal memperbarui stok."];
            }

            $transaksi[] = $dataBaru;

            if (!simpanJSON("transactions.json", $transaksi)) {
                simpanJSON("products.json", $produkLama);
                return ["berhasil" => false, "pesan" => "Gagal menyimpan transaksi."];
            }

            return [
                "berhasil" => true,
                "pesan" => "Penyewaan berhasil!",
                "kode" => $kode,
                "total" => $total
            ];
        }
    }

    return ["berhasil" => false, "pesan" => "Produk tidak ditemukan."];
}

// 6. Menambahkan pelanggan ke antrean
function tambahAntrean($nama, $telepon, $idProduk, $ukuran, $durasi) {

    $nama = trim($nama);
    $telepon = trim($telepon);

    if ($nama == "" || $telepon == "" || !is_numeric($durasi) || $durasi < 1) {
        return ["berhasil" => false, "pesan" => "Data antrean tidak valid."];
    }

    $produk = cariProduk($idProduk);

    if ($produk == null) {
        return ["berhasil" => false, "pesan" => "Produk tidak ditemukan."];
    }

    if (!isset($produk["ukuran"][$ukuran]) || $produk["ukuran"][$ukuran] > 0) {
        return ["berhasil" => false, "pesan" => "Antrean hanya tersedia jika stok habis."];
    }

    $antrean = bacaJSON("queue.json");

    $kode = "ANT" . date("YmdHis");

    $dataBaru = [
        "kode" => $kode,
        "nama" => $nama,
        "telepon" => $telepon,
        "produk_id" => $idProduk,
        "nama_produk" => $produk["nama"],
        "ukuran" => $ukuran,
        "durasi" => (int)$durasi,
        "status" => "Menunggu"
    ];

    $antrean[] = $dataBaru;

    if (!simpanJSON("queue.json", $antrean)) {
        return ["berhasil" => false, "pesan" => "Gagal menyimpan antrean."];
    }

    return [
        "berhasil" => true,
        "pesan" => "Berhasil masuk antrean!",
        "kode" => $kode
    ];
}

// 7. Mengembalikan sepatu
function kembalikanSepatu($kode) {

    $transaksi = bacaJSON("transactions.json");
    $produk = bacaJSON("products.json");

    foreach ($transaksi as $i => $item) {

        if ($item["kode"] == $kode) {

            if ($item["status"] != "Disewa") {
                return ["berhasil" => false, "pesan" => "Transaksi sudah selesai atau tidak aktif."];
            }

            foreach ($produk as $j => $barang) {

                if ($barang["id"] == $item["produk_id"]) {

                    $produkLama = $produk;
                    $transaksiLama = $transaksi;

                    $ukuran = $item["ukuran"];

                    $produk[$j]["ukuran"][$ukuran]++;
                    $transaksi[$i]["status"] = "Selesai";

                    if (!simpanJSON("products.json", $produk)) {
                        return ["berhasil" => false, "pesan" => "Gagal memperbarui stok."];
                    }

                    if (!simpanJSON("transactions.json", $transaksi)) {
                        simpanJSON("products.json", $produkLama);
                        simpanJSON("transactions.json", $transaksiLama);

                        return ["berhasil" => false, "pesan" => "Gagal memperbarui transaksi."];
                    }

                    return [
                        "berhasil" => true,
                        "pesan" => "Sepatu berhasil dikembalikan."
                    ];
                }
            }

            return ["berhasil" => false, "pesan" => "Produk tidak ditemukan."];
        }
    }

    return ["berhasil" => false, "pesan" => "Kode transaksi tidak ditemukan."];
}

// 8. Mencari transaksi berdasarkan kode
function cariTransaksi($kode) {

    $transaksi = bacaJSON("transactions.json");

    foreach ($transaksi as $item) {
        if ($item["kode"] == $kode) {
            return $item;
        }
    }

    return null;
}
?>
