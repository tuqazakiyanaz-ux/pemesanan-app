<?php
function koneksi() {
    return mysqli_connect("localhost", "root", "", "resto");
}

// HARGA MENU
function getHargaMenu($menu) {
    $harga = [
        "Seblak Cuanki" => 10000,
        "Seblak Ceker" => 12000,
        "Seblak Komplit" => 15000,
        "Seblak Bakso Aci" => 13000
    ];
    return $harga[$menu];
}

// TAMBAH PESANAN (support multiple item)
function tambahPesanan($data) {
    $conn = koneksi();

    $nama = $data["nama"];
    $menus = $data["menu"];
    $levels = $data["level"];
    $jumlahs = $data["jumlah"];
    $notes = $data["notes"];

    for ($i = 0; $i < count($menus); $i++) {

        if ($menus[$i] == "") continue;

        $menu = $menus[$i];
        $level = (int)$levels[$i];
        $jumlah = (int)$jumlahs[$i];

        $harga = getHargaMenu($menu);
        $total = $harga * $jumlah;

        $query = "INSERT INTO pesanan 
        (nama, menu, level, jumlah, harga, total, notes)
        VALUES 
        ('$nama','$menu','$level','$jumlah','$harga','$total','$notes')";

        mysqli_query($conn, $query);
    }
}

function getPesanan() {
    $conn = koneksi();
    $result = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id ASC");

    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $nama = $row["nama"];
        $data[$nama][] = $row;
    }

    return $data;
}

// HAPUS
function hapusPesanan($nama) {
    $conn = koneksi();
    $nama = mysqli_real_escape_string($conn, $nama);
    mysqli_query($conn, "DELETE FROM pesanan WHERE nama='$nama'");
}

// PROSES
if (isset($_POST["submit"])) {
    tambahPesanan($_POST);
    header("Location: index.php");
}

if (isset($_GET["selesai"])) {
    hapusPesanan($_GET["selesai"]);
    header("Location: index.php");
}

$pesanan = getPesanan();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seblak Resto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1> Seblak Cinta Bunda </h1>

<form method="POST">

<input type="text" name="nama" placeholder="Nama Pemesan" required>

<div id="order-list">

<div class="item">
    <select name="menu[]">
        <option value="">-- Menu --</option>
        <option value="Seblak Cuanki">Cuanki (10k)</option>
        <option value="Seblak Ceker">Ceker (12k)</option>
        <option value="Seblak Komplit">Komplit (15k)</option>
        <option value="Seblak Bakso Aci">Bakso Aci (13k)</option>
    </select>

    <select name="level[]">
        <?php for($i=1;$i<=5;$i++): ?>
            <option value="<?= $i ?>">Lvl <?= $i ?></option>
        <?php endfor; ?>
    </select>

    <input type="number" name="jumlah[]" placeholder="Jumlah">
</div>

</div>

<button type="button" onclick="tambahItem()">+ Tambah Menu</button>

<textarea name="notes" placeholder="Notes (misal: nyemek / berkuah)"></textarea>

<button type="submit" name="submit">Pesan</button>

</form>

<h2>Daftar Pesanan</h2>

<?php if (empty($pesanan)): ?>
    <p class="empty">Oops! Order is empty</p>
<?php else: ?>

    //tabel
<table>

<?php foreach ($pesanan as $nama => $items): ?>

<tr class="row1">
    <td colspan="5"><b><?= $nama ?></b></td>
    <td rowspan="<?= count($items) + 1 ?>">
       <a href="?selesai=<?= urlencode($nama) ?>" class="done">✔</a>
    </td>
</tr>

<?php foreach ($items as $p): ?>
<tr class="row2">
    <td><?= $p["menu"] ?></td>
    <td>Lvl <?= $p["level"] ?></td>
    <td>x<?= $p["jumlah"] ?></td>
    <td>Rp<?= $p["total"] ?></td>
</tr>
<?php endforeach; ?>

<tr class="row3">
    <td colspan="3">
        Notes: <?= $items[0]["notes"] ?>
    </td>
    <td colspan="2">
        <?php 
        $grandTotal = 0;
        foreach ($items as $it) {
            $grandTotal += $it["total"];
        }
        ?>
        <b>Total: Rp<?= $grandTotal ?></b>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php endif; ?>

<script>
function tambahItem() {
    var div = document.createElement("div");
    div.classList.add("item");

    div.innerHTML = `
    <select name="menu[]">
        <option value="">-- Menu --</option>
        <option value="Seblak Cuanki">Cuanki</option>
        <option value="Seblak Ceker">Ceker</option>
        <option value="Seblak Komplit">Komplit</option>
        <option value="Seblak Bakso Aci">Bakso Aci</option>
    </select>

    <select name="level[]">
        <option value="1">Lvl 1</option>
        <option value="2">Lvl 2</option>
        <option value="3">Lvl 3</option>
        <option value="4">Lvl 4</option>
        <option value="5">Lvl 5</option>
    </select>

    <input type="number" name="jumlah[]" placeholder="Jumlah">
    `;

    document.getElementById("order-list").appendChild(div);
}
</script>

</body>
</html>