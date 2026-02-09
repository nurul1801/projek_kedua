
<?php

include "koneksi.php";
$username = $koneksi->real_escape_string($_POST['username']); 
$password = $koneksi->real_escape_string($_POST['password']); 
$tempat_lahir = $koneksi->real_escape_string($_POST['tempat_lahir']); 
$tanggal_lahir = $koneksi->real_escape_string($_POST['tanggal_lahir']); 
$no_hp = $koneksi->real_escape_string($_POST['no_hp']); 
$alamat = $koneksi->real_escape_string($_POST['alamat']); 
$email = $koneksi->real_escape_string($_POST['email']); 
$layanan= $koneksi->real_escape_string($_POST['layanan']); 


$simpan=$koneksi->query("insert into registrasi(id_reg,username,password,tempat_lahir,tanggal_lahir,no_hp,alamat,email,layanan)
                        values ('','$username','$password','$tempat_lahir','$tanggal_lahir','$no_hp','$alamat','$email','$layanan')");

if($simpan==true){

    header("location:registrasi.php?pesan=inputBerhasil");
} else{
    echo "Error";
}

?>