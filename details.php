<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Meera+Inimai&family=Metamorphous&family=Monomaniac+One&family=Montaga&family=MonteCarlo&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="details.css">

    <title>Detail Wisata</title>
</head>
<body>

<header class="navbar">
        <h1 class="nav-logo">Eastoria</h1>
        <ul class="nav-link">
            <li><a href="index.php">Home</a></li>
            <li><a href="destination.php">Destination</a></li>
            <li><a href="review.php">Review</a></li>
            <div class="src">
                <input type="search" name="search" id="search" class="search-input" placeholder=" Search :">
            </div>
        </ul>
        <div class="profile">
            <img src="asset/profile.jpeg" alt="" height="50px" width="50px" class="profile-img">
        </div>
    </header>

<div class="detail-container">
    <!-- kiri -->
    <div class="left-box">
        <a href="destination.php" class="back-btn"><i class="fa-solid fa-angle-left"></i> Back</a>

        <img src="asset/kawah_ijen.png" class="detail-img" alt="">
        
        <div class="info-row">
            <p><i class="fa-solid fa-tag"></i> Rp 10.000</p>
            <p><i class="fa-solid fa-location-dot"></i> Jl. Kemana ya</p>
        </div>
    </div>

    <!-- kanan -->
    <div class="right-box">
        <h2 class="title">Nama Wisata</h2>
        <p class="desc">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
            Sed et leo porta, consequat urna a, maximus nisi. Fusce 
            mattis ligula in pharetra hendrerit. Donec vel vestibulum enim. 
            Pellentesque elementum congue dui, id convallis ex imperdiet at. 
            Nulla viverra vitae erat semper porttitor.
        </p>
    </div>
</div>

<hr>

<!-- rekomendasi -->
<h3 class="rec-title">Destinasi Lainnya</h3>

<div class="recommend-wrapper">
    
    <div class="card">
        <div>
            <img src="asset/kawah_ijen.png" alt="Kawah Ijen" height="200px" width="200px" class="img-des">
        </div>
        <div class="info" style="text-align: left;">
            <p class="dest-name"> Kawah Ijen</p>
            <p class="dest-categories"> Alam</p>
        </div>
        <div class="btn-details">
            <button><a href="details.php">Details</a></button>
            <i class="fa-regular fa-heart heart"></i>
        </div>
    </div>

    <div class="card">
        <div>
            <img src="asset/kawah_ijen.png" alt="Kawah Ijen" height="200px" width="200px" class="img-des">
        </div>
        <div class="info" style="text-align: left;">
            <p class="dest-name"> Kawah Ijen</p>
            <p class="dest-categories"> Alam</p>
        </div>
        <div class="btn-details">
            <button><a href="details.php">Details</a></button>
            <i class="fa-regular fa-heart heart"></i>
        </div>
    </div>

    <div class="card">
        <div>
            <img src="asset/kawah_ijen.png" alt="Kawah Ijen" height="200px" width="200px" class="img-des">
        </div>
        <div class="info" style="text-align: left;">
            <p class="dest-name"> Kawah Ijen</p>
            <p class="dest-categories"> Alam</p>
        </div>
        <div class="btn-details">
            <button><a href="details.php">Details</a></button>
            <i class="fa-regular fa-heart heart"></i>
        </div>
    </div>

</div>

</body>
</html>
