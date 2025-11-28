<?php
$hostname = "localhost";
$user = "root";
$pass = "";
$bancodedados   = "alfabetizacao";

$mysqli = new mysqli($hostname, $user, $pass, $bancodedados);

if ($mysqli->connect_errno) {
    echo "falha ao conectar:(" . $mysqli->connect_errno . ")" . $mysqli->connect_errno;
}
else
    echo ""
?>