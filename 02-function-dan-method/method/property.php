<?php
class Manusia {

    // PROPERTY
    public $nama;
    public $umur;
}

$orang = new Manusia();
$orang->nama = "Lili";
$orang->umur = 20;

echo $orang->nama . " - " . $orang->umur;
?>