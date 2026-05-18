<?php require 'connect1.php';?>
// Fetch images
$sql = "SELECT address,image FROM upload";
$result = $conn->query($sql);

$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = [
        'address' => $row['address'],
        'image' => base64_encode($row['image']),
        'type' => 'image/jpeg', // Add the image type
    ];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Slideshow</title>
    <style>
        .slideshow-container {
            position: relative;
            max-width: 100%;
            margin: auto;
            overflow: hidden;
        }
        .slides {
            display: none;
            position: absolute;
            width: 100%;
            height: 100%;
        }
        .slides img {
            width: 100%;
            height: auto;
        }
        .prev, .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            width: auto;
            padding: 16px;
            margin-top: -22px;
            color: white;
            font-weight: bold;
            font-size: 18px;
            transition: 0.6s ease;
            border-radius: 3px;
            user-select: none;
            background-color: rgba(0,0,0,0.5);
        }
        .prev {
            left: 0;
        }
        .next {
            right: 0;
        }
        .prev:hover, .next:hover {
            background-color: rgba(0,0,0,0.8);
        }
    </style>
</head>
<body>

<div class="slideshow-container">
    <?php foreach ($images as $image): ?>
        <div class="slides">
            <img src="data:<?= $image['type']; ?>;base64,<?= $image['image']; ?>" ">
        </div>
    <?php endforeach; ?>
    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>

<script>
    let slideIndex = 0;
    let timeoutId;
    showSlides();

    function showSlides() {
        let i;
        const slides = document.getElementsByClassName("slides");
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) { slideIndex = 1 }
        slides[slideIndex - 1].style.display = "block";
        timeoutId = setTimeout(showSlides, 3000); // Change image every 3 seconds
    }

    function plusSlides(n) {
        clearTimeout(timeoutId);
        slideIndex += n;
        if (slideIndex > document.getElementsByClassName("slides").length) { slideIndex = 1 }
        if (slideIndex < 1) { slideIndex = document.getElementsByClassName("slides").length }
        showSlides();
    }
</script>

</body>
</html>