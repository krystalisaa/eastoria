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

    <link rel="stylesheet" href="index2.css">
    <title>Home</title>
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

    <!-- ini buat gambar yang geser geser -->
    <div class="index-container">
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner" >
                <div class="carousel-item active" >
                <img src="asset/gunung_bromo.png" class="d-block w-100" alt="gunung_bromo">
                </div>
                <div class="carousel-item">
                <img src="asset/kawah_ijen.png" class="d-block w-100" alt="kawah_ijen">
                </div>
                <div class="carousel-item">
                <img src="asset/pantai_papuma.png" class="d-block w-100" alt="pantai_papuma">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- ini kategori -->
        <div class="categories">
            <div class="cat-1">
                <a href=""> Natural Tourism</a>
            </div>
            <div class="cat-2">
                <a href="">Culture & History</a>
            </div>
            <div class="cat-3">
                <a href="">Education & Family</a>
            </div>
        </div>

        <!-- about ada 2 -->
        <div class="about">
            <!-- about eastoria -->
            <div class="east1 abt">
                <div class="info">
                    <div class="text">
                        <h2>Eastoria itu apa si?</h2>
                        <p>Eastoria adalah platform informasi wisata Jawa Timur yang menyajikan destinasi terbaik secara ringkas, akurat, dan mudah diakses. 
                        Kami menghadirkan berbagai rekomendasi tempat menarik mulai dari alam, budaya, hingga spot modern untuk membantu pengunjung merencanakan perjalanan dengan lebih praktis.
                        </p>
                    </div>
                </div>
                <div class="image">
                    <img src="asset/kawah_ijen.png" alt="kawah_ijen">
                </div>
            </div>
            <!-- about lagii -->
            <div class="east2 abt">
                <div class="image">
                    <img src="asset/pantai_papuma.png" alt="pantai_papuma">
                </div>
                <div class="info">
                    <div class="text">
                        <h2>Visi Misi Eastoria</h2>
                        <p>VISI: <br>
                            Menjadi platform informasi wisata Jawa Timur yang tepercaya, inovatif, dan mudah diakses oleh semua pengunjung. <br>
                            MISI: <br>
                            - Menyajikan informasi destinasi yang akurat. <br>
                            - Mempermudah perencanaan perjalanan. <br>
                            - Memperkenalkan potensi wisata Jawa Timur. <br>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="review">
            <h1>--review--</h1>

            <div class="user-review">
                <div class="review-card">
                    <div class="profile-review">
                        <div>
                            <p class="username-rev">Aniimupp</p>
                            <p class="review-date">00-00-0000</p>
                        </div>
                        <img src="asset/profile.jpeg" alt="" height="55px" width="55px" class="profile-rev">
                    </div>
                    <div class="text-review">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                            Sed et leo porta, consequat urna a, maximus nisi.
                            Fusce mattis ligula in pharetra hendrerit. Donec vel vestibulum enim.
                            Pellentesque elementum congue dui, id convallis ex imperdiet at. 
                        </p>
                    </div>   
                </div>

                <div class="review-card">
                    <div class="profile-review">
                        <div>
                            <p class="username-rev">Aniimupp</p>
                            <p class="review-date">00-00-0000</p>
                        </div>
                        <img src="asset/profile.jpeg" alt="" height="55px" width="55px" class="profile-rev">
                    </div>
                    <div class="text-review">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                            Sed et leo porta, consequat urna a, maximus nisi.
                        </p>
                    </div>   
                </div>

                <div class="review-card">
                    <div class="profile-review">
                        <div>
                            <p class="username-rev">Aniimupp</p>
                            <p class="review-date">00-00-0000</p>
                        </div>
                        <img src="asset/profile.jpeg" alt="" height="55px" width="55px" class="profile-rev">
                    </div>
                    <div class="text-review">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                            Sed et leo porta, consequat urna a, maximus nisi.
                            Fusce mattis ligula in pharetra hendrerit. 
                        </p>
                    </div>   
                </div>
            </div>
        </div>
    </div>
</body>
</html>