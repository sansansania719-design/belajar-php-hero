

<?php

class Hero {
    public $nama;
    protected $attackpower;
    private $health;

    public static $jumlah_hero = 0;

    public function __construct($nama, $attackpower, $health) {
        $this->nama = $nama;
        $this->attackpower = $attackpower;
        $this->health = $health;

        self::$jumlah_hero++;

        echo "Hero {$this->nama} berhasil dibuat.<br>";
    }

    public function __destruct() {
        echo "Objek hero {$this->nama} telah dihapus.<br>";
    }

    public function menyerang() {
        echo $this->nama . " sedang menyerang.<br>";
    }

    public function tampilkanInfo() {
        echo "Nama: " . $this->nama . "<br>";
        echo "Attackpower: " . $this->attackpower . "<br>";
    }

    public static function getJumlahHero() {
        return self::$jumlah_hero;
    }
}

class Yorichi extends Hero {

    public function tampilkanInfoYorichi() {
        echo "<b>Informasi Yorichi</b><br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Attackpower: " . $this->attackpower . "<br>";
    }
}

// Membuat objek
$yorichi = new Yorichi("yorichi", 25, 500);
$toji = new Hero("toji", 29, 450);

echo "<hr>";

$yorichi->tampilkanInfoYorichi();

echo "<hr>";

$yorichi->menyerang();
$toji->menyerang();

echo "<hr>";

echo "Nama yorichi: " . $yorichi->nama;

echo "<hr>";

echo "Total hero yang berhasil dibuat: "
. Hero::getJumlahHero() . " hero.<br>";

echo "<hr>";

unset($toji);

if (isset($toji)) {
    echo "Objek masih ada di memori.<br>";
} else {
    echo "Objek toji sudah tidak ada di memori.<br>";
}

echo "<hr>";

unset($yorichi);

if (isset($yorichi)) {
    echo "Objek masih ada di memori.<br>";
} else {
    echo "Objek yorichi sudah tidak ada di memori.<br>";
}

?>
