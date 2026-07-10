<?php 
// Panggil file koneksi database
include 'koneksi.php'; 

// Ambil semua data dari tabel cars
$query  = "SELECT * FROM cars";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
...
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagani Hypercars</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome for Social Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
        }
        footer {
            background-color: #212529; /* Matches Bootstrap dark */
            padding-top: 50px;
        }
        h3 {
            font-size: 24px;
            margin-bottom: 15px;
            text-align: center;
            color: white;
        }
        .footer-content {
            padding: 7px;
        }
        .footer-content ul {
            text-align: center;
        }
        .list {
            padding: 0;
        }
        .list li {
            width: auto;
            text-align: center;
            list-style-type: none;
            padding: 7px;
            position: relative;
        }
        .list li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .list li::before {
            content: '';
            position: absolute;
            transform: translate(-50%, -50%);
            left: 50%;
            top: 100%;
            width: 0;
            height: 2px;
            background: #f18930;
            transition-duration: .5s;
        }
        .list li:hover::before {
            width: 70px;
        }
        .list li a:hover {
            color: #f18930;
        }
        .social-icons {
            text-align: center;
            padding: 0px;
            list-style: none;
        }
        .social-icons li {
            display: inline-block;
            padding: 10px;
        }
        .social-icons i {
            color: white;
            font-size: 25px;
            transition: color 0.3s ease;
        }
        .social-icons i:hover {
            color: #f18930;
        }
        .bottom-bar {
            background-color: #1a1a1a;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
        }
        .bottom-bar p {
            color: #aaa; /* Fixed: Changed from dark grey to light gray so it is visible */
            margin: 0;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">PAGANI</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cars">Cars</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">
                            <img src="../img/user-profile-icon-vector-1_666870-1779.avif" alt="Profile" style="height: 30px; width: auto; border-radius: 50%;">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h1 class="display-2 fw-bold text-dark">Pagani Hypercars</h1>
                    <p class="lead text-muted mb-4">Where Art Meets Engineering</p>
                    
                    <div class="my-4">
                        <!-- Removed max-height and object-fit to prevent cropping -->
                        <img src="../img/908398.jpg" alt="Pagani Hypercar Hero" class="img-fluid rounded shadow">
                    </div>

                    <a href="#cars" class="btn btn-warning btn-lg mt-2 px-4">
                        Explore Models
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4fw-bold">About Pagani</h2>
            <p class="text-center mx-auto text-secondary" style="max-width: 700px;">
                Founded by Horacio Pagani in 1992, Pagani Automobili
                creates some of the world's most exclusive hypercars.
                Combining advanced engineering with handcrafted artistry,
                every Pagani is a masterpiece.
            </p>
        </div>
    </section>

    <!-- Featured Models Section -->
    <section id="cars" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Featured Models</h2>

    <section id="cars" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Featured Models</h2>

            <div class="row g-4">
                <?php 
                // Cek apakah ada data di dalam tabel
                if ($result->num_rows > 0) {
                    // Lakukan perulangan untuk setiap baris data yang ditemukan
                    while($row = $result->fetch_assoc()) { 
                ?>
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <img src="<?php echo $row['image_url']; ?>" class="card-img-top" alt="Pagani <?php echo $row['name']; ?>" style="height: 220px; object-fit: cover;">
                            
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?php echo $row['name']; ?></h5>
                                
                                    <p class="card-text text-muted">
                                        <?php echo $row['description']; ?>
                                </p>
                                </div>
                            </div>
                        </div>
                <?php 
                    }
                } else {
                    echo "<p class='text-center text-muted'>Tidak ada data mobil saat ini.</p>";
                }
                ?>
            </div>
        </div>
    </section>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 text-center">
        <div class="container">
            <h2 class="fw-bold mb-3">Contact Us</h2>
            <p class="text-muted mb-4">Interested in the world of Pagani?</p>
            <button class="btn btn-dark btn-lg px-4">
                Learn More
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white">
        <div class="container">
            <div class="row g-4 justify-content-center text-center text-md-start">
                <div class="col-md-4 footer-content text-center">
                    <h3>Contact Us</h3>
                    <p class="text-secondary mb-1">Email: Info@example.com</p>
                    <p class="text-secondary mb-1">Phone: +1 123 456 7890</p>
                    <p class="text-secondary">Address: 123 Pagani Street, Venice, Italy</p>
                </div>
                
                <div class="col-md-4 footer-content text-center">
                    <h3>Quick Links</h3>
                    <ul class="list">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#cars">Models</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4 footer-content text-center">
                    <h3>Follow Us</h3>
                    <ul class="social-icons">
                        <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
            
        <div class="bottom-bar">
            <div class="container">
                <p>&copy; 2026 Pagani Hypercars. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>