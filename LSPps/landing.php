<?php
$rentalps = [
    ["Playstation 3", "Deskripsi playstation 3", 7000, "ps3.png"],
    ["Playstation 4", "Deskripsi playstation 4", 10000, "ps4.png"],
    ["Playstation 5", "Deskripsi playstation 5", 15000, "ps5.png"],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        .carousel-item img {
            height: 50vh;
            object-fit: cover;
        }

        .produk-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 20px;
        }
    </style>
</head>

<body>
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg bg-secondary-subtle">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">transaksi</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- carousel -->
    <div id="carouselExampleCaptions" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/ps3.png" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Some representative placeholder content for the first slide.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/ps4.png" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Second slide label</h5>
                    <p>Some representative placeholder content for the second slide.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/ps5.png" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Third slide label</h5>
                    <p>Some representative placeholder content for the third slide.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- card produk -->
    <section id="produk">
        <div class="container mt-5">
            <h2 class="text-center">Daftar Rental playstation</h2>
            <div class="row justify-content-center">
                <?php foreach ($rentalps as $index => $tampil) { ?>
                    <div class="col-md-3 mb-3 d-flex justify-content-center">
                        <div class="card" style="width: 18rem;">
                            <img src="img/<?= $tampil[3] ?>" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title"><?= $tampil[0] ?></h5>
                                <p class="card-text"><?= $tampil[1] ?></p>
                                <p class="card-text mt-5"><?= $tampil[2] ?></p>
                                <a href="transaksi.php?ps=<?= $index ?>" class="btn btn-primary">Transaksi</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- footer -->
    <footer class="bg-dark text-light mt-5 pt-4 pb-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>Rental Playstation</h5>
                    <p>
                        Usaha rental playstation yang menyediakan PS3, PS4, dan PS5
                        dengan harga terjangkau dan kualitas terbaik.
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5>Alamat Rental</h5>
                    <p>
                        Jl. Contoh No. 123<br>
                        Kota Contoh, Indonesia
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5>Kontak</h5>
                    <p>
                        📞 0812-3456-7890 <br>
                        📧 rentalps@email.com
                    </p>
                </div>
            </div>

            <hr class="border-light">

            <div class="text-center">
                <small>© 2026 Rental Playstation. All Rights Reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>