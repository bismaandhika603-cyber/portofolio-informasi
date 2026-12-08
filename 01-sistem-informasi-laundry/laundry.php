<?php

class Pelanggan {
    private $nama;
    private $telepon;

    public function __construct($nama, $telepon) {
        $this->nama = $nama;
        $this->telepon = $telepon;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getTelepon() {
        return $this->telepon;
    }
}

class LayananLaundry {
    private $nama;
    private $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getHarga() {
        return $this->harga;
    }
}

class DetailLaundry {
    private $layanan;
    private $berat;

    public function __construct($layanan, $berat) {
        if ($berat <= 0) {
            throw new InvalidArgumentException(
                "Berat harus lebih dari 0 kg."
            );
        }

        $this->layanan = $layanan;
        $this->berat = $berat;
    }

    public function getSubtotal() {
        return $this->layanan->getHarga() * $this->berat;
    }

    public function tampilkan() {
        return $this->layanan->getNama()
            . " - " . $this->berat . " kg - Rp"
            . number_format($this->getSubtotal(), 0, ',', '.');
    }
}

class LayananNotifikasi {
    public function kirimPesan($pelanggan, $pesan) {
        return "Notifikasi untuk " . $pelanggan->getNama()
            . ": " . $pesan;
    }
}

class TransaksiLaundry {
    private $pelanggan;
    private $tanggal;
    private $detail = array();

    public function __construct($pelanggan, $tanggal) {
        $this->pelanggan = $pelanggan;
        $this->tanggal = $tanggal;
    }

    public function tambahLayanan($layanan, $berat) {
        $this->detail[] = new DetailLaundry($layanan, $berat);
    }

    public function hitungTotal() {
        $total = 0;

        foreach ($this->detail as $item) {
            $total += $item->getSubtotal();
        }

        return $total;
    }

    public function tampilkanStruk() {
        if (count($this->detail) == 0) {
            echo "Transaksi belum memiliki layanan.\n";
            return;
        }

        echo "====================================\n";
        echo "       STRUK TRANSAKSI LAUNDRY\n";
        echo "====================================\n";
        echo "Pelanggan : " . $this->pelanggan->getNama() . "\n";
        echo "Telepon   : " . $this->pelanggan->getTelepon() . "\n";
        echo "Tanggal   : " . $this->tanggal . "\n";
        echo "------------------------------------\n";
        echo "RINCIAN LAYANAN\n";

        foreach ($this->detail as $i => $item) {
            echo ($i + 1) . ". " . $item->tampilkan() . "\n";
        }

        echo "------------------------------------\n";
        echo "TOTAL: Rp"
            . number_format($this->hitungTotal(), 0, ',', '.')
            . "\n";
        echo "====================================\n";
    }

    public function kirimNotifikasi($notifikasi) {
        if (count($this->detail) == 0) {
            echo "Notifikasi tidak dikirim: transaksi kosong.\n";
            return;
        }

        echo $notifikasi->kirimPesan(
            $this->pelanggan,
            "Pesanan laundry berhasil dicatat."
        ) . "\n";
    }
}

// Membuat objek pelanggan
$pelanggan = new Pelanggan("Sari", "081234567890");

// Membuat objek layanan
$cuci = new LayananLaundry("Cuci kering", 7000);
$setrika = new LayananLaundry("Setrika", 4000);

// Membuat transaksi
$transaksi = new TransaksiLaundry(
    $pelanggan,
    "28-10-2026"
);

// Menambahkan detail layanan
$transaksi->tambahLayanan($cuci, 3.5);
$transaksi->tambahLayanan($setrika, 2);

// Menampilkan struk di browser
echo "<pre>";
$transaksi->tampilkanStruk();

$notifikasi = new LayananNotifikasi();
$transaksi->kirimNotifikasi($notifikasi);
echo "</pre>";

?>
