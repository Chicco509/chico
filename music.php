<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Favorite Games</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- CONNECT CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include ('includes/nav.php'); ?>

<section>
    <h1>My Favorite Music</h1>
    <p>Music helps me relax and feel inspired every day.</p>

    <div class="slider-container">
        <div class="slider" id="slider">
            
            <div class="slide">
                <video src="images/tiktokio.com1772191729_QhnoYx7PYEReIJ1BKCpF.mp4" controls></video>
            </div>

            <div class="slide">
                <video src="images/tiktokio.com1772192248_qzIHmD3IB0u400M3HWdb.mp4" controls></video>
            </div>

            <div class="slide">
                <video src="videos/music3.mp4" controls></video>
            </div>

        </div>

        <button class="prev" onclick="prevSlide()">&#10094;</button>
        <button class="next" onclick="nextSlide()">&#10095;</button>
    </div>
</section>

<?php include ('includes/footer.php'); ?>

<script>
let currentIndex = 0;
const slider = document.getElementById("slider");
const slides = document.querySelectorAll(".slide");
const totalSlides = slides.length;

function updateSlide() {
    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
}

function nextSlide() {
    currentIndex++;
    if (currentIndex >= totalSlides) {
        currentIndex = 0;
    }
    updateSlide();
}

function prevSlide() {
    currentIndex--;
    if (currentIndex < 0) {
        currentIndex = totalSlides - 1;
    }
    updateSlide();
}
  
</script>

</body>
</html>