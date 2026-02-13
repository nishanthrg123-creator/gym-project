<?php
require "config/db.php";
$plans = $pdo->query("SELECT * FROM plans ORDER BY duration ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitKit Gym</title>
    <meta name="description" content="Welcare Fitness Center in Kulasekharam - Premium gym with modern equipment and expert trainers.">
    <meta name="keywords" content="Gym in Kulasekharam, Welcare Fitness, Best Gym Near Me">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">WELCARE <span>FITNESS</span></div>
        <nav>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#pricing">Plans</a>
            <a href="#contact">Contact</a>
        </nav>
        <a href="login.php" class="btn-small">Admin</a>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="glow glow1"></div>
        <div class="glow glow2"></div>

        <div class="overlay"></div>
        <div class="hero-content">
            <h1>Welcare Fitness Center</h1>
            <p>Premium gym in Kulasekharam with expert training and transformation programs.</p>
            <div class="hero-buttons">
                <a href="#pricing" class="btn-primary">Join Now</a>
                <a href="#about" class="btn-outline">Explore</a>
            </div>

            <div class="hero-stats">
                <div>
                    <h3 class="counter" data-target="10">0</h3><span>Years</span>
                </div>
                <div>
                    <h3 class="counter" data-target="500">0</h3><span>Members</span>
                </div>
                <div>
                    <h3 class="counter" data-target="20">0</h3><span>Trainers</span>
                </div>
            </div>
        </div>
    </section>
<section class="gym-master reveal" id="master">
    <div class="master-container">

        <!-- LEFT IMAGE -->
        <div class="master-image">
            <div class="image-glow">
                <img src="assets/images/gym-master.PNG" alt="Gym Master">
            </div>
        </div>

        <!-- RIGHT CONTENT -->
        <div class="master-content">

            <h2>Fitness & Body Building Trainer</h2>
            <h3>Mr. Tamil Nadu Champion</h3>
            <p class="designation">Professional Fitness Enthusiast</p>

            <div class="divider"></div>

            <div class="achievement-cards">
                <div class="ach-card">
                    <h1>3+</h1>
                    <p class="medal gold">🥇 Mr. Tamil Nadu</p>
                </div>

                <div class="ach-card">
                    <h1>5+</h1>
                    <p class="medal silver">🥈 Silver Titles</p>
                </div>

                <div class="ach-card">
                    <h1>10+</h1>
                    <p class="medal gold">🥇 District Wins</p>
                </div>
            </div>

            <ul class="achievements-list">
                <li>🏆 3 Times Mr. Tamil Nadu Gold Medalist</li>
                <li>🥈 Multiple Mr. Tamil Nadu Silver Titles</li>
                <li>🥇 Mr. K.K – 10+ District Champion</li>
                <li>💪 Dedicated Fitness Enthusiast</li>
            </ul>

        </div>

    </div>
</section>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-left" data-aos="fade-up">
                <img src="assets/images/about.jpg">
            </div>
            <div class="about-right" data-aos="fade-up" data-aos-delay="200">
                <h2>About Our Gym</h2>
                <p>
                    We provide world class equipment, expert trainers,
                    and a motivating environment for transformation.
                </p>
                <a href="#pricing" class="btn-primary">View Plans</a>
            </div>
        </div>
    </section>


</section>
    <!-- PRICING -->
    <section class="pricing" id="pricing">
        <h2>Membership Plans</h2>

        <div class="pricing-cards">

            <?php foreach ($plans as $p): ?>
                <div class="card">
                    <h3><?= $p['plan_name'] ?></h3>
                    <h1>₹<?= $p['price'] ?></h1>
                    <p><?= $p['duration'] ?> Month<?= $p['duration'] > 1 ? 's' : '' ?> Access</p>

                    <a href="join.php?plan=<?= $p['id'] ?>" class="choose-btn">
                        Choose
                    </a> </a>
                </div>
            <?php endforeach; ?>

        </div>
    </section>


    <!-- CTA -->
    <section class="cta">
        <h2>Ready To Transform?</h2>
        <a href="#pricing" class="btn-primary">Join Today</a>
    </section>
    <section class="map">
        <iframe
            src="https://www.google.com/maps?q=Welcare+Fitness+Center+Kulasekharam&output=embed"
            width="100%" height="400" style="border:0;" allowfullscreen="">
        </iframe>
    </section>

    <!-- FOOTER -->
    <footer id="contact">
        <p>© 2026 FitKit Gym | All Rights Reserved</p>
    </footer>

    <script src="./assets/js/script.js"></script>
    <a href="https://wa.me/919442287728" class="whatsapp" target="_blank">
        💬
    </a>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200,
            easing: 'ease-out-cubic',
            once: true
        });
    </script>
    <script>
        const counters = document.querySelectorAll('.counter');

        counters.forEach(counter => {
            counter.innerText = '0';

            const updateCounter = () => {
                const target = +counter.getAttribute('data-target');
                const c = +counter.innerText;
                const increment = target / 100;

                if (c < target) {
                    counter.innerText = Math.ceil(c + increment);
                    setTimeout(updateCounter, 20);
                } else {
                    counter.innerText = target;
                }
            };

            updateCounter();
        });
    </script>
<script>
function reveal(){
    var reveals = document.querySelectorAll(".reveal");

    for(var i = 0; i < reveals.length; i++){
        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        var elementVisible = 100;

        if(elementTop < windowHeight - elementVisible){
            reveals[i].classList.add("active");
        }
    }
}

window.addEventListener("scroll", reveal);
</script>


</body>

</html>