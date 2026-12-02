<?php

require_once "functions.php";

$page = $_GET["page"] ?? "home";

$halaman = ["home", "catalog", "order", "queue", "return", "history"];

if (!in_array($page, $halaman)) {
    $page = "home";
}

$pesan = "";
$hasil = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $aksi = $_POST["aksi"] ?? "";

    if ($aksi == "sewa") {
        $hasil = buatTransaksi(
            $_POST["nama"],
            $_POST["telepon"],
            $_POST["produk_id"],
            $_POST["ukuran"],
            $_POST["durasi"]
        );
        $pesan = $hasil["pesan"];

    } elseif ($aksi == "antre") {
        $hasil = tambahAntrean(
            $_POST["nama"],
            $_POST["telepon"],
            $_POST["produk_id"],
            $_POST["ukuran"],
            $_POST["durasi"]
        );
        $pesan = $hasil["pesan"];

    } elseif ($aksi == "kembali") {
        $hasil = kembalikanSepatu($_POST["kode"]);
        $pesan = $hasil["pesan"];
    }
}

$produk = bacaJSON("products.json");

?>

<!DOCTYPE html>
<html>
<head>
    <title>RENTPACE - Sports Shoe Rental</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #F1F5F9;
            color: #1E293B;
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
        }

        .header {
            background-color: #172554;
            color: white;
            padding: 30px;
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 0;
        }

        .subtitle {
            color: #93C5FD;
            font-size: 13px;
            letter-spacing: 3px;
        }

        .navigation {
            background-color: #DBEAFE;
            padding: 15px;
            text-align: center;
        }

        .navigation a {
            color: #1E3A8A;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 14px;
            display: inline-block;
            border-radius: 6px;
        }

        .navigation a:hover {
            background-color: #2563EB;
            color: white;
        }

        .content {
            padding: 30px;
            min-height: 350px;
        }

        h2 {
            color: #172554;
            margin-top: 0;
        }

        h3 {
            color: #1E40AF;
        }

        .hero {
            background-color: #EFF6FF;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .hero h2 {
            font-size: 28px;
        }

        .button {
            background-color: #2563EB;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            display: inline-block;
            font-size: 13px;
        }

        .button:hover {
            background-color: #1D4ED8;
        }

        .button-dark {
            background-color: #172554;
        }

        .button-dark:hover {
            background-color: #1E40AF;
        }

        .button-light {
            background-color: #DBEAFE;
            color: #1E3A8A;
        }

        .button-light:hover {
            background-color: #BFDBFE;
        }

        .card {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            padding: 18px;
        }

        .category {
            background-color: #EFF6FF;
            color: #1E3A8A;
            text-align: center;
            padding: 18px;
            border-radius: 8px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #172554;
            color: white;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #E2E8F0;
        }

        tr:hover td {
            background-color: #F8FAFC;
        }

        input, select {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border: 1px solid #2563EB;
        }

        label {
            font-weight: bold;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        fieldset {
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 20px;
        }

        legend {
            color: #1E3A8A;
            font-weight: bold;
            padding: 0 8px;
        }

        .message {
            background-color: #EFF6FF;
            border-left: 5px solid #2563EB;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .footer {
            background-color: #172554;
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 13px;
        }

        .price {
            color: #2563EB;
            font-weight: bold;
            font-size: 17px;
        }

        .muted {
            color: #64748B;
            font-size: 13px;
        }

        .hero a {
            margin-top: 8px;
        }

        .product-image {
            width: 130px;
            height: 110px;
            object-fit: contain;
            background-color: white;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 6px;
        }

        .detail-image {
            width: 230px;
            max-width: 100%;
            height: 190px;
            object-fit: contain;
            background-color: white;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 8px;
        }

        @media (max-width: 650px) {
            .container {
                width: 100%;
                margin: 0;
                border-radius: 0;
            }

            .content {
                padding: 18px;
            }

            .navigation a {
                padding: 8px;
                font-size: 12px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <p class="logo">RENTPACE</p>
        <span class="subtitle">SPORTS SHOE RENTAL</span>
        <p>Find Your Shoes. Enjoy Your Game.</p>
    </div>

    <!-- NAVIGASI -->
    <div class="navigation">
        <a href="index.php">HOME</a>
        <a href="index.php?page=catalog">CATALOG</a>
        <a href="index.php?page=queue">QUEUE</a>
        <a href="index.php?page=return">RETURN</a>
        <a href="index.php?page=history">HISTORY</a>
    </div>

    <div class="content">

    <?php

    // PESAN HASIL PROSES
    if ($pesan != "") {

        echo "<div class='message'>";

        echo "<b>" . htmlspecialchars($pesan) . "</b>";

        if ($hasil["berhasil"] && isset($hasil["kode"])) {
            echo "<p>Kode: <b>" . htmlspecialchars($hasil["kode"]) . "</b></p>";
        }

        if ($hasil["berhasil"] && isset($hasil["total"])) {
            echo "<p>Total biaya: <b>Rp" . number_format($hasil["total"], 0, ",", ".") . "</b></p>";
        }

        echo "</div>";
    }


    // BERANDA
    if ($page == "home") {

        echo "<div class='hero'>";

        echo "<h2>WELCOME TO RENTPACE!</h2>";

        echo "<p>Temukan sepatu olahraga favoritmu dengan mudah, praktis, dan terjangkau.</p>";

        echo "<p class='muted'>Your game starts with the right shoes.</p>";

        echo "<a class='button' href='index.php?page=catalog'>EXPLORE COLLECTION</a>";

        echo "</div>";

        echo "<h2>OUR CATEGORIES</h2>";

        echo "<table>";

        echo "<tr>";
        echo "<td><div class='category'>RUNNING SHOES</div></td>";
        echo "<td><div class='category'>SOCCER SHOES</div></td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td><div class='category'>INDOOR SOCCER SHOES</div></td>";
        echo "<td><div class='category'>BASKETBALL SHOES</div></td>";
        echo "</tr>";

        echo "</table>";

        echo "<br>";

        echo "<h2>FEATURED PRODUCTS</h2>";

        echo "<table>";

        echo "<tr>
                <th>PHOTO</th>
                <th>SHOE NAME</th>
                <th>CATEGORY</th>
                <th>PRICE / DAY</th>
                <th>ACTION</th>
              </tr>";

        foreach ($produk as $item) {

            echo "<tr>";

            echo "<td><img class='product-image' src='images/" . htmlspecialchars($item["foto"]) . "' alt='" . htmlspecialchars($item["nama"]) . "'></td>";

            echo "<td><b>" . htmlspecialchars($item["nama"]) . "</b></td>";

            echo "<td>" . htmlspecialchars($item["kategori"]) . "</td>";

            echo "<td class='price'>Rp" . number_format($item["harga"], 0, ",", ".") . "</td>";

            echo "<td><a class='button' href='index.php?page=order&id=" . urlencode($item["id"]) . "'>RENT NOW</a></td>";

            echo "</tr>";
        }

        echo "</table>";
    }


    // KATALOG
    elseif ($page == "catalog") {

        echo "<h2>OUR SHOE COLLECTION</h2>";

        echo "<p class='muted'>Choose your favorite shoes for your next activity.</p>";

        echo "<fieldset>";
        echo "<legend>SEARCH PRODUCTS</legend>";

        echo "<form method='GET'>";

        echo "<input type='hidden' name='page' value='catalog'>";

        echo "<div class='form-group'>";
        echo "<label>Search by shoe name</label>";
        echo "<input type='text' name='cari' placeholder='Enter shoe name...' value='" . htmlspecialchars($_GET["cari"] ?? "") . "'>";
        echo "</div>";

        echo "<button class='button' type='submit'>SEARCH</button>";

        echo "</form>";

        echo "<br>";

        echo "<form method='GET'>";

        echo "<input type='hidden' name='page' value='catalog'>";

        echo "<div class='form-group'>";
        echo "<label>Filter by category</label>";

        echo "<select name='kategori'>";

        echo "<option value=''>All Categories</option>";

        $kategori = [
            "Running Shoes",
            "Soccer Shoes",
            "Indoor Soccer Shoes",
            "Basketball Shoes"
        ];

        foreach ($kategori as $k) {

            $selected = (($_GET["kategori"] ?? "") == $k) ? "selected" : "";

            echo "<option value='" . htmlspecialchars($k) . "' $selected>";
            echo htmlspecialchars($k);
            echo "</option>";
        }

        echo "</select>";
        echo "</div>";

        echo "<button class='button button-dark' type='submit'>FILTER</button>";

        echo "</form>";

        echo "</fieldset>";

        echo "<br>";

        echo "<table>";

        echo "<tr>
                <th>PHOTO</th>
                <th>PRODUCT</th>
                <th>BRAND</th>
                <th>CATEGORY</th>
                <th>PRICE / DAY</th>
                <th>STOCK</th>
                <th>ACTION</th>
              </tr>";

        $cari = strtolower(trim($_GET["cari"] ?? ""));
        $filter = $_GET["kategori"] ?? "";

        foreach ($produk as $item) {

            if ($cari != "" && strpos(strtolower($item["nama"]), $cari) === false) {
                continue;
            }

            if ($filter != "" && $item["kategori"] != $filter) {
                continue;
            }

            $totalStok = array_sum($item["ukuran"]);

            echo "<tr>";

            echo "<td><img class='product-image' src='images/" . htmlspecialchars($item["foto"]) . "' alt='" . htmlspecialchars($item["nama"]) . "'></td>";

            echo "<td><b>" . htmlspecialchars($item["nama"]) . "</b></td>";

            echo "<td>" . htmlspecialchars($item["merek"]) . "</td>";

            echo "<td>" . htmlspecialchars($item["kategori"]) . "</td>";

            echo "<td class='price'>Rp" . number_format($item["harga"], 0, ",", ".") . "</td>";

            echo "<td>" . $totalStok . "</td>";

            echo "<td><a class='button' href='index.php?page=order&id=" . urlencode($item["id"]) . "'>SELECT</a></td>";

            echo "</tr>";
        }

        echo "</table>";
    }


    // PENYEWAAN
    elseif ($page == "order") {

        $id = $_GET["id"] ?? "";
        $item = cariProduk($id);

        echo "<h2>RENT YOUR SHOES</h2>";

        if ($item == null) {

            echo "<p>Product not found.</p>";

        } else {

            echo "<div class='hero'>";

            echo "<img class='detail-image' src='images/" . htmlspecialchars($item["foto"]) . "' alt='" . htmlspecialchars($item["nama"]) . "'>";

            echo "<h2>" . htmlspecialchars($item["nama"]) . "</h2>";

            echo "<p>" . htmlspecialchars($item["kategori"]) . "</p>";

            echo "<p class='price'>Rp" . number_format($item["harga"], 0, ",", ".") . " / day</p>";

            echo "</div>";

            echo "<fieldset>";

            echo "<legend>CUSTOMER INFORMATION</legend>";

            echo "<form method='POST'>";

            echo "<input type='hidden' name='produk_id' value='" . htmlspecialchars($item["id"]) . "'>";

            echo "<div class='form-group'>";
            echo "<label>Full Name</label>";
            echo "<input type='text' name='nama' placeholder='Enter your full name' required>";
            echo "</div>";

            echo "<div class='form-group'>";
            echo "<label>Phone Number</label>";
            echo "<input type='tel' name='telepon' placeholder='Enter your phone number' required>";
            echo "</div>";

            echo "<div class='form-group'>";
            echo "<label>Shoe Size</label>";

            echo "<select name='ukuran' required>";

            foreach ($item["ukuran"] as $ukuran => $stok) {

                echo "<option value='" . htmlspecialchars($ukuran) . "'>";

                echo "Size " . htmlspecialchars($ukuran) . " - Stock: " . $stok;

                echo "</option>";
            }

            echo "</select>";
            echo "</div>";

            echo "<div class='form-group'>";
            echo "<label>Rental Duration (Days)</label>";
            echo "<input type='number' name='durasi' min='1' placeholder='Example: 3' required>";
            echo "</div>";

            echo "<button class='button' type='submit' name='aksi' value='sewa'>RENT NOW</button> ";

            echo "<button class='button button-dark' type='submit' name='aksi' value='antre'>JOIN QUEUE</button>";

            echo "</form>";

            echo "</fieldset>";

            echo "<p class='muted'>If your selected shoe size is out of stock, you can join the waiting queue.</p>";
        }
    }


    // ANTREAN
    elseif ($page == "queue") {

        echo "<h2>WAITING QUEUE</h2>";

        echo "<p class='muted'>Check customers waiting for shoe availability.</p>";

        $antrean = bacaJSON("queue.json");

        if (count($antrean) == 0) {

            echo "<div class='card'>There are currently no customers in the queue.</div>";

        } else {

            echo "<table>";

            echo "<tr>
                    <th>POSITION</th>
                    <th>QUEUE CODE</th>
                    <th>CUSTOMER</th>
                    <th>PRODUCT</th>
                    <th>SIZE</th>
                    <th>STATUS</th>
                  </tr>";

            foreach ($antrean as $i => $item) {

                echo "<tr>";

                echo "<td>" . ($i + 1) . "</td>";

                echo "<td>" . htmlspecialchars($item["kode"]) . "</td>";

                echo "<td>" . htmlspecialchars($item["nama"]) . "</td>";

                echo "<td>" . htmlspecialchars($item["nama_produk"]) . "</td>";

                echo "<td>" . htmlspecialchars($item["ukuran"]) . "</td>";

                echo "<td><b>" . htmlspecialchars($item["status"]) . "</b></td>";

                echo "</tr>";
            }

            echo "</table>";
        }
    }


    // PENGEMBALIAN
    elseif ($page == "return") {

        echo "<h2>SHOE RETURN</h2>";

        echo "<p class='muted'>Enter your transaction code to return rented shoes.</p>";

        echo "<fieldset>";

        echo "<legend>RETURN FORM</legend>";

        echo "<form method='POST'>";

        echo "<div class='form-group'>";
        echo "<label>Transaction Code</label>";
        echo "<input type='text' name='kode' placeholder='Enter transaction code' required>";
        echo "</div>";

        echo "<button class='button button-dark' type='submit' name='aksi' value='kembali'>RETURN SHOES</button>";

        echo "</form>";

        echo "</fieldset>";
    }


    // RIWAYAT
    elseif ($page == "history") {

        echo "<h2>RENTAL HISTORY</h2>";

        echo "<p class='muted'>Search your rental information using your transaction code.</p>";

        echo "<fieldset>";

        echo "<legend>SEARCH TRANSACTION</legend>";

        echo "<form method='GET'>";

        echo "<input type='hidden' name='page' value='history'>";

        echo "<div class='form-group'>";
        echo "<label>Transaction Code</label>";
        echo "<input type='text' name='kode' placeholder='Enter transaction code' required>";
        echo "</div>";

        echo "<button class='button' type='submit'>SEARCH</button>";

        echo "</form>";

        echo "</fieldset>";

        if (isset($_GET["kode"])) {

            $item = cariTransaksi($_GET["kode"]);

            if ($item == null) {

                echo "<p>Transaction not found.</p>";

            } else {

                echo "<h3>TRANSACTION DETAILS</h3>";

                echo "<table>";

                echo "<tr><th>INFORMATION</th><th>DETAILS</th></tr>";

                echo "<tr><td>Transaction Code</td><td>" . htmlspecialchars($item["kode"]) . "</td></tr>";

                echo "<tr><td>Customer Name</td><td>" . htmlspecialchars($item["nama"]) . "</td></tr>";

                echo "<tr><td>Phone Number</td><td>" . htmlspecialchars($item["telepon"]) . "</td></tr>";

                echo "<tr><td>Shoe Name</td><td>" . htmlspecialchars($item["nama_produk"]) . "</td></tr>";

                echo "<tr><td>Shoe Size</td><td>" . htmlspecialchars($item["ukuran"]) . "</td></tr>";

                echo "<tr><td>Start Date</td><td>" . htmlspecialchars($item["tanggal_mulai"]) . "</td></tr>";

                echo "<tr><td>Duration</td><td>" . $item["durasi"] . " days</td></tr>";

                echo "<tr><td>Total Price</td><td class='price'>Rp" . number_format($item["total"], 0, ",", ".") . "</td></tr>";

                echo "<tr><td>Status</td><td><b>" . htmlspecialchars($item["status"]) . "</b></td></tr>";

                echo "</table>";
            }
        }
    }

    ?>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        <b>RENTPACE</b>
        <br>
        SPORTS SHOE RENTAL
        <br>
        Find Your Shoes. Enjoy Your Game.
        <br><br>
        © 2026 RENTPACE. All Rights Reserved.
    </div>

</div>

</body>
</html>
