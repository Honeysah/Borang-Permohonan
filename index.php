<?php
//Fasa 1
session_start();

$data = [
    'nama' => '',
    'ic' => '',
    'tarikh_lahir' => '',
    'jantina' => '',
    'telefon' => '',
    'email' => '',
    'alamat' => '',
    'sekolah' => '',
    'program' => '',
    'nama_penjaga' => '',
    'telefon_penjaga' => ''
];

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

$source = $_GET['source'] ?? '';

if ($source == 'session') {
    $data = $_SESSION['permohonan'] ?? $data;
}

elseif ($source == 'cookies') {
    if (isset($_COOKIE['permohonan'])) {
        $data = array_merge(
            $data,
            json_decode($_COOKIE['permohonan'], true) ?? []
        );
    }
}

elseif ($source == 'mysql') {

    $conn = new mysqli("localhost", "root", "", "db_kv");

    if (!$conn->connect_error) {
        $result = $conn->query(
            "SELECT * FROM permohonan WHERE id = 1"
        );

        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }

        $conn->close();
    }
}

$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

$data = array_merge($data, $old);

function value($field) {
    global $data;
    return htmlspecialchars($data[$field] ?? '');
}

function error($field) {
    global $errors;

    if (isset($errors[$field])) {
        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars($errors[$field]) .
            '</div>';
    }
}

require 'borang.view.php';