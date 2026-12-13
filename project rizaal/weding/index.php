<?php
// Dynamic wedding date (you can change this)
$weddingDate = date('F j, Y', strtotime('2024-12-31')); // Example: December 31, 2024
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Wedding - John & Jane</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#details">Details</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#rsvp">RSVP</a></li>
            </ul>
        </nav>
    </header>

    <section id="home">
        <div class="hero">
            <h1>We're Getting Married!</h1>
            <p>John & Jane</p>
            <p><?php echo $weddingDate; ?></p>
        </div>
    </section>

    <section id="about">
        <h2>About Us</h2>
        <div class="couple">
            <img src="images/couple.jpg" alt="Couple Photo" width="300">
            <p>John and Jane met in college and have been inseparable ever since. After years of adventures together, we're excited to tie the knot!</p>
        </div>
    </section>

    <section id="details">
        <h2>Wedding Details</h2>
        <div class="venue">
            <img src="images/venue.jpg" alt="Venue Photo" width="400">
            <p><strong>Date:</strong> <?php echo $weddingDate; ?><br>
               <strong>Time:</strong> 4:00 PM<br>
               <strong>Venue:</strong> Beautiful Garden Hall, City, Country<br>
               <strong>Dress Code:</strong> Formal</p>
        </div>
    </section>

    <section id="gallery">
        <h2>Gallery</h2>
        <div class="photo-grid">
            <!-- Add more images as needed -->
            <img src="images/couple.jpg" alt="Photo 1">
            <img src="images/venue.jpg" alt="Photo 2">
        </div>
    </section>

    <section id="rsvp">
        <h2>RSVP</h2>
        <form id="rsvpForm" action="rsvp.php" method="POST">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="attending">Will you attend?</label>
            <select id="attending" name="attending" required>
                <option value="">Select...</option>
                <option value="yes">Yes, with pleasure!</option>
                <option value="no">Sorry, can't make it</option>
            </select>

            <label for="guests">Number of Guests:</label>
            <input type="number" id="guests" name="guests" min="1" max="10" value="1">

            <button type="submit">Submit RSVP</button>
        </form>
        <div id="message"></div> <!-- JS will show messages here -->
    </section>

    <footer>
        <p>&copy; 2024 John & Jane's Wedding. Made with ❤️</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>