

<?php

class hero {
    public $nama;
    public $attackpower;
    public $health;
    public $serangan;

    public function __construct($nama, $attackpower, $health, $serangan) {
        $this->nama = $nama;
        $this->attackpower = $attackpower;
        $this->health = $health;
        $this->serangan = $serangan;
    }

    public function menyerang() {
        echo $this->nama . " menyerang dengan " . $this->serangan . "<br>";
    }
}

// objek 1
$hero1 = new hero("yorichi", '100', '500', "pedang");

// objek 2
$hero2 = new hero("toji", '90', '450', "pisau");

// memanggil method
$hero1->menyerang();
$hero2->menyerang();

?>
