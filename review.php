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
    <link rel="stylesheet" href="review.css">

    <title>Detail Wisata</title>
</head>
<body>

    <header class="navbar">
        <h1 class="nav-logo">Eastoria</h1>
        <ul class="nav-link">
            <li><a href="index.php">Home</a></li>
            <li><a href="destination.php">Destination</a></li>
            <li><a href="">Review</a></li>
            <div class="src">
                <input type="search" name="search" id="search" class="search-input" placeholder=" Search :">
            </div>
        </ul>
        <div class="profile">
            <img src="asset/profile.jpeg" alt="" height="50px" width="50px" class="profile-img">
        </div>
    </header>
    
    <div class="container">
        <!-- review box -->
        <div class="review-box">

            <div class="left-area">
                <div class="user-head">
                    <h3>Username</h3>
                    <img src="asset/profile.jpeg" class="user-photo">
                </div>

                <textarea placeholder="Message" class="review-text"></textarea>
                <button class="send-btn">Send</button>
            </div>

            <div class="right-area">
                <img src="asset/kawah_ijen.png" class="preview-img" alt="">
            </div>

        </div>

        <!-- review list -->
        <div class="review">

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
