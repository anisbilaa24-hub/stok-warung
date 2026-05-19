<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Warung</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background-color: #f5f6fa;
        }

        .sidebar{
            width: 240px;
            height: 100vh;
            background: #198754;
            position: fixed;
            color: white;
            padding-top: 20px;
        }

        .sidebar h3{
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a{
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            transition: 0.3s;
        }

        .sidebar a:hover{
            background: #157347;
        }

        .content{
            margin-left: 240px;
            padding: 30px;
        }

        .card-box{
            border-radius: 15px;
            color: white;
            padding: 25px;
        }

        .footer{
            margin-top: 50px;
            text-align: center;
            color: gray;
        }

    </style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">

    <h3>STOK WARUNG</h3>

    <a href="/produk">
        <i class="bi bi-box-seam"></i>
        Data Produk
    </a>

    <a href="/produk/create">
        <i class="bi bi-plus-circle"></i>
        Tambah Produk
    </a>

</div>

<!-- Content -->
<div class="content">

    @yield('content')

    <div class="footer">
        <hr>

        <p>
            Dibuat Oleh Annisa Holifatul Nabila
        </p>

        <p>
            Web Sistem Data Stok Produk Warung
        </p>
    </div>

</div>

</body>
</html>