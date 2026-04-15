<?php
function readData() {
    $file = "inventory.json";

    if (!file_exists($file)) file_put_contents($file, "[]");

    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

function saveData($data) {
    file_put_contents("inventory.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

$errors = [];
if (isset($_POST["simpan"])) {

$namabarang = $_POST["namabarang"];
$foto = $_POST["foto"];
$kategori = $_POST["kategori"];
$stok = $_POST["stok"];


if (isset($_POST["simpan"])) {

    if ($namabarang == "") {
        $errors[] = "Nama Barang Wajib Di Isi";
    }

    if ($foto == "") {
        $errors[] = "URL foto Wajib Diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    } else {
        $allowedExtensions = ["jpg"];
        $ext = strtolower(pathinfo(parse_url($foto, PHP_URL_PATH), PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg";
        }
    }
}

    if ($stok == "") {
        $errors[] = "Stok Wajib Di Isi";
    }

    if (empty($errors)) {
        $data = readData();
        $data[] = [
            "id" => time(),
            "namabarang" => $namabarang,
            "foto" => $foto,
            "kategori" => $kategori,
            "stok" => $stok
        ];

        saveData($data);
        header("location: index.php");
        exit;
    }
}


if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    $data = readData();

    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });

    saveData(array_values($data));
    header("location: index.php");
    exit;
}

$data = readData();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lab Inventory Manager</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.filter-btn.active {
    background-color: #0d6efd;
    color: white;
}
</style>
</head>

<body>

<div class="container py-5">

<div class="card mb-4">
<div class="card-body">

<h1 class="mb-3">Lab Inventory Manager</h1>

<?php if (!empty($errors)) : ?>
<div class="alert alert-danger">
<ul class="mb-0">
<?php foreach ($errors as $error) : ?>
<li><?= $error ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form action="" method="POST">

<div class="mb-3">
<input type="text" name="namabarang" class="form-control" placeholder="Nama Barang">
</div>

<div class="mb-3">
<input type="text" name="foto" class="form-control" placeholder="Link Foto JPG">
</div>

<div class="mb-3">
<select name="kategori" class="form-select">
<option value="alat praktikum">Alat Praktikum</option>
<option value="komputer">Komputer</option>
<option value="jaringan">Jaringan</option>
<option value="elektronik">Elektronik</option>
<option value="dan lain lain">Dan Lain Lain</option>
</select>
</div>

<div class="mb-3">
<input type="number" name="stok" class="form-control" placeholder="Jumlah Barang">
</div>

<button type="submit" name="simpan" class="btn btn-success">
Simpan Ke Stok
</button>

</form>
</div>
</div>

<div class="text-center mb-4">
<button class="btn btn-outline-primary filter-btn active" data-filter="semua">Semua</button>
<button class="btn btn-outline-primary filter-btn" data-filter="alat praktikum">Alat Praktikum</button>
<button class="btn btn-outline-primary filter-btn" data-filter="komputer">Komputer</button>
<button class="btn btn-outline-primary filter-btn" data-filter="jaringan">Jaringan</button>
<button class="btn btn-outline-primary filter-btn" data-filter="elektronik">Elektronik</button>
<button class="btn btn-outline-primary filter-btn" data-filter="dan lain lain">Dan Lain Lain</button>
</div>

<div class="row">
<?php foreach ($data as $item) : ?>
<div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

<div class="card h-100 shadow">
<img src="<?= $item["foto"] ?>" style="height:200px; object-fit:cover;">

<div class="card-body text-center">
<h5>Jenis Barang: <?= ucfirst($item["namabarang"]) ?></h5>
<h5 class="mb-3">Untuk: <?= ucfirst($item["kategori"]) ?></h5>
<h5 class="mb-3">Jumlah: <?= ($item["stok"]) ?></h5>

<a href="?hapus=<?= $item['id'] ?>" 
class="btn btn-danger"
onclick="return confirm('Yakin hapus?')">
Hapus
</a>
</div>

</div>
</div>
<?php endforeach; ?>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
// FILTER
document.querySelectorAll(".filter-btn").forEach(button => {
button.addEventListener("click", function () {
let kategori = this.dataset.filter;

document.querySelectorAll(".filter-btn").forEach(btn => btn.classList.remove("active"));
this.classList.add("active");

document.querySelectorAll(".card-item").forEach(card => {
if (kategori === "semua" || card.dataset.kategori.toLowerCase() === kategori.toLowerCase()) {
card.style.display = "block";
} else {
card.style.display = "none";
}
});
});
});
</script>

</body>
</html>