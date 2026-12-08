<?php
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Kolej Vokasional</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?source=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?source=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?source=mysql"
           class="btn btn-warning">
            MySQL
        </a>

    </div>


    <div class="card shadow">

        <div class="card-header bg-primary text-white text-center">

            <h3>BORANG PERMOHONAN</h3>

            <h5>KOLEJ VOKASIONAL</h5>

        </div>


        <div class="card-body">

            <form action="proses.php" method="POST">

                <h5 class="mb-3">A. Maklumat Pemohon</h5>

                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama"
                    class="form-control"
                    value="<?= value('nama') ?>">

                    <?php error('nama'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Nombor Kad Pengenalan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="ic"
                    class="form-control"
                    value="<?= value('ic') ?>">

                    <?php error('ic'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Lahir <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="tarikh_lahir"
                    class="form-control"
                    value="<?= value('tarikh_lahir') ?>">

                    <?php error('tarikh_lahir'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Jantina <span class="text-danger">*</span>
                    </label>

                    <select name="jantina" class="form-select">

                        <option value="">-- Pilih Jantina --</option>

                        <option value="Lelaki"
                        <?= value('jantina') == 'Lelaki' ? 'selected' : '' ?>>
                            Lelaki
                        </option>

                        <option value="Perempuan"
                        <?= value('jantina') == 'Perempuan' ? 'selected' : '' ?>>
                            Perempuan
                        </option>

                    </select>

                    <?php error('jantina'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Nombor Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="telefon"
                    class="form-control"
                    value="<?= value('telefon') ?>">

                    <?php error('telefon'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        E-mel <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="email"
                    class="form-control"
                    value="<?= value('email') ?>">

                    <?php error('email'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Alamat <span class="text-danger">*</span>
                    </label>

                    <textarea name="alamat"
                    class="form-control"
                    rows="3"><?= value('alamat') ?></textarea>

                    <?php error('alamat'); ?>

                </div>


                <h5 class="mb-3 mt-4">B. Maklumat Akademik</h5>


                <div class="mb-3">

                    <label class="form-label">
                        Nama Sekolah <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="sekolah"
                    class="form-control"
                    value="<?= value('sekolah') ?>">

                    <?php error('sekolah'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Pilihan Program <span class="text-danger">*</span>
                    </label>

                    <select name="program" class="form-select">

                        <option value="">-- Pilih Program --</option>

                        <?php
                        $programs = [
                            'Teknologi Maklumat',
                            'Teknologi Elektrik',
                            'Teknologi Automotif',
                            'Seni Kulinari'
                        ];

                        foreach ($programs as $p) {
                            $selected = value('program') == $p
                                ? 'selected' : '';

                            echo "<option value='$p' $selected>$p</option>";
                        }
                        ?>

                    </select>

                    <?php error('program'); ?>

                </div>


                <h5 class="mb-3 mt-4">C. Maklumat Penjaga</h5>


                <div class="mb-3">

                    <label class="form-label">
                        Nama Penjaga <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama_penjaga"
                    class="form-control"
                    value="<?= value('nama_penjaga') ?>">

                    <?php error('nama_penjaga'); ?>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Telefon Penjaga
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="telefon_penjaga"
                    class="form-control"
                    value="<?= value('telefon_penjaga') ?>">

                    <?php error('telefon_penjaga'); ?>

                </div>


                <button type="submit" class="btn btn-primary w-100 mt-3">
                    SUBMIT
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>