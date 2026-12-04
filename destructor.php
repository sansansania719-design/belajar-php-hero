

<?php

class hero {
    public $nama;
    public $attackpower;
    public $health;

    public static $jumlah_hero = 0;

    public function __construct($nama, $attackpower, $health) {
        $this->nama = $nama;
        $this->attackpower = $attackpower;
        $this->health = $health;

        self::$jumlah_hero++;
    }

    public function menyerang() {
        echo $this->nama . " sedang menyerang.<br>";
    }

    public function __destruct() {
        echo "Objek hero <b>{$this->nama}</b> telah dihapus dari memori komputer.<br>";
    }
}

// Membuat objek
$yorichi = new hero("yorichi", 100, 500);
$toji = new hero("toji", 90, 450);

// Menghitung jumlah hero
echo "Total jumlah yang berhasil dibuat: " . hero::$jumlah_hero . " hero.<br>";

// Menghapus objek
unset($yorichi);

// Mengecek objek
if (isset($yorichi)) {
    echo "Status: objek masih ada di memori.<br>";
} else {
    echo "Sudah tidak ada di memori.<br>";
}

$toji->menyerang();

?>
