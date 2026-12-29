<?php
//pw percobaan hps stl pkai
$password = 'admin';

//1. membuat hasil dari password
$hash =  password_hash($password, PASSWORD_DEFAULT);
echo "Password : $password <br>";
echo "Hash     : $hash <br>";
echo "Panjang  :  " . strlen($hash) . " karakter <br><br>";

//2. memeriksa password dengan hash
echo "Cek 'admin' : ";
var_dump(password_verify('admin', $hash));
echo "<br>Cek 'salah'   : ";
var_dump(password_verify('salah', $hash));
