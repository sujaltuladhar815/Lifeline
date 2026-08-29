<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeLine</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Patrick+Hand&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="shortcut icon" href="image/icon.png" type="image/x-icon">
</head>
<body>
    <?php include 'nav.php'; ?>
    <div class="landing">
        <img src="image/poster.jpg" alt="">
        <a href="registration.php"><button>DONATE NOW</button></a>
    </div>
    <div class="information">
        <div class="row">
            <div class="col-3">
                    <div class="icon">
                        <img src="image/drop.png" alt="">
                    </div>
                    <div class="content">
                        <div class="first">
                            <h1>Make an appointment</h1>
                            <p>
                                Enter your zip code to find the nearest donation center or blood drive near you.
                            </p>
                        </div>
                        <div class="second">
                            <a href="registration.php">    <button class="one">Donate</button> </a>
                        </div>
                    </div>
            </div>
            <div class="col-3">
                <div class="icon">
                    <img src="image/second.png" alt="">
                </div>
                <div class="content">
                    <div class="first">
                        <h1>Learn about donating</h1>
                        <p>Learn about every step in our simple blood donation process and what to expect.</p>

                    </div>
                    <div class="second">
                        <button class="two">Learn more</button>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="icon">
                    <img src="image/third.png " alt="">
                </div>
                <div class="content">
                    <div class="first">
                        <h1>Are you eligible?</h1>
                        <p>Donating blood is safe and easy to do. Find out the general eligibility criteria.</p>
                    </div>
                    <div class="second">
                        <a href="eligibility.php"><button class="three">Eligibility</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="banner">
        <img src="image/banner.png" alt="">
    </div>
    <div class="blood-types">
        <div class="types">
            <h3>BLOOD TYPES NEEDED</h3>
            <hr>
            <img src="image/types.png" alt="">
        </div>
        <div class="schedule">
            <a href="registration.html"><button>Schedule Now</button></a>
        </div>
    </div>
    <div class="footer">
        <div class="footer-row">
            <div class="col-4">
                <img src="image/white.png" alt="" width="100px">
                <p>Every donor counts, every live matters</p>
            </div>
            <div class="col-4">
                <h3>Quick Links</h3>
                <hr>
                <ul>
                    <li>Home</li>
                    <li>Donate Now</li>
                    <li>Register</li>
                    <li>Events</li>
                </ul>
            </div>
            <div class="col-4">
                <h3>Contact Us</h3>
                <hr>
                <p>Email: info@lifeline.com</p>
                <p>Phone: +977 9812345678</p>
                <p>Phone: +977 9876543219</p>
            </div>
            <div class="col-4">
                <h3>Follow us on:</h3>
                <hr>
                <div class="icons">
                    <a href="https://tiktok.com" target="_blank"><i class="fab fa-tiktok"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <hr class="long">
        <h4>© 2025 Lifeline. All rights reserved</h4>
    </div>
</body>
</html>