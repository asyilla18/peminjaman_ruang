<?php
require 'vendor/autoload.php';

use Aws\S3\S3Client;

/* koneksi database */

$host = 'localhost';
$user = 'roselina';
$pass = 'Roselina@123';
$db   = 'PEMINJAMAN_RUANG';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

/* konfigurasi S3 */

$s3 = new S3Client([
    'version' => 'latest',
    'region'  => 'us-east-1'
]);

$bucket = "peminjaman-foto-ruang";
$s3_folder = "uploads/";

/* debug error */

ini_set('display_errors', 1);
error_reporting(E_ALL);
?>