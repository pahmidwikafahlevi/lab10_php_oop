?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true, "2006-01-01");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], true, "L");
$form->addField("agama", "Agama", "select", ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"], false, ["Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Cikarang, Bekasi");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 2 Form</title></head>
<body>
    <h2>Form Input Mahasiswa</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <hr>
        <h3>Hasil Input POST:</h3>
        <ul>
            <li>Nama: <?= htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Tanggal Lahir: <?= htmlspecialchars($_POST["tgl_lahir"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Jenis Kelamin: <?= htmlspecialchars($_POST["jenis_kelamin"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Agama: <?= htmlspecialchars($_POST["agama"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Hobi: <?= htmlspecialchars(implode(", ", $_POST["hobi"] ?? []), ENT_QUOTES, "UTF-8") ?></li>
            <li>Alamat: <?= nl2br(htmlspecialchars($_POST["alamat"] ?? "", ENT_QUOTES, "UTF-8")) ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>
