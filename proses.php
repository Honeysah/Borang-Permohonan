<?php 
//Fasa 1

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}


// 1. Ambil data daripada borang

$fields = [
    'nama',
    'ic',
    'tarikh_lahir',
    'jantina',
    'telefon',
    'email',
    'alamat',
    'sekolah',
    'program',
    'nama_penjaga',
    'telefon_penjaga'
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}


// 2. Validation PHP

$errors = [];

if ($data['nama'] == '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

if ($data['ic'] == '') {
    $errors['ic'] = 'Sila isi nombor kad pengenalan.';
}
elseif (!ctype_digit($data['ic'])) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
}
elseif (strlen($data['ic']) != 12) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['tarikh_lahir'] == '') {
    $errors['tarikh_lahir'] = 'Sila isi tarikh lahir.';
}

if (!in_array($data['jantina'], ['Lelaki', 'Perempuan'])) {
    $errors['jantina'] = 'Sila pilih jantina.';
}

if ($data['telefon'] == '') {
    $errors['telefon'] = 'Sila isi nombor telefon.';
}
elseif (!ctype_digit($data['telefon'])) {
    $errors['telefon'] = 'Nombor telefon mestilah angka sahaja.';
}

if ($data['email'] == '') {
    $errors['email'] = 'Sila isi alamat e-mel.';
}
elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'E-mel anda tidak lengkap.';
}

if ($data['alamat'] == '') {
    $errors['alamat'] = 'Sila isi alamat.';
}

if ($data['sekolah'] == '') {
    $errors['sekolah'] = 'Sila isi nama sekolah.';
}

if ($data['program'] == '') {
    $errors['program'] = 'Sila pilih program.';
}

if ($data['nama_penjaga'] == '') {
    $errors['nama_penjaga'] = 'Sila isi nama penjaga.';
}

if ($data['telefon_penjaga'] == '') {
    $errors['telefon_penjaga'] = 'Sila isi nombor telefon penjaga.';
}
elseif (!ctype_digit($data['telefon_penjaga'])) {
    $errors['telefon_penjaga'] = 'Nombor telefon mestilah angka sahaja.';
}


// 3. Jika terdapat error

if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header("Location: index.php");
    exit;
}


// 4. Simpan data dalam SESSION

$_SESSION['permohonan'] = $data;


// 5. Simpan data dalam COOKIES

setcookie(
    'permohonan',
    json_encode($data),
    [
        'expires' => time() + (7 * 24 * 60 * 60),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]
);


// 6. Sambungkan ke MYSQL

$conn = new mysqli("localhost", "root", "", "db_kv");

if ($conn->connect_error) {
    die("Database connection failed.");
}


// 7. Semak sama ada rekod sudah wujud

$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);


if ($check->num_rows == 0) {

    // INSERT jika rekod belum wujud

    $sql = "INSERT INTO permohonan
    (id, nama, ic, tarikh_lahir, jantina, telefon,
    email, alamat, sekolah, program, nama_penjaga,
    telefon_penjaga)

    VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

} else {

    // UPDATE jika rekod sudah wujud

    $sql = "UPDATE permohonan SET
    nama = ?, ic = ?, tarikh_lahir = ?, jantina = ?,
    telefon = ?, email = ?, alamat = ?, sekolah = ?,
    program = ?, nama_penjaga = ?, telefon_penjaga = ?
    WHERE id = 1";

}


$stmt = $conn->prepare($sql);

$values = array_values($data);

$types = str_repeat('s', count($values));

$stmt->bind_param($types, ...$values);

$stmt->execute();

$stmt->close();

$conn->close();


// 8. Kembali ke index.php

header("Location: index.php?source=session");

exit;

?>