<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Invitation of Hapid & Febby</title>
    <link rel="stylesheet" href="fonts.css">
    <link rel="stylesheet" href="style2.css?v=888">

    <style>
        .story-collapse {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            margin-bottom: 0;
            width: 95%;
            margin-left: auto;
            margin-right: auto;
            border-radius: 15px;
            background-image: url('cupid_bg.jpg');
            background-size: cover;
            background-position: center;
            /* Rahasia smooth: pakai cubic-bezier ala Apple */
            transition: max-height 0.6s cubic-bezier(0.25, 1, 0.5, 1),
                opacity 0.5s ease-out,
                margin-bottom 0.6s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .story-content-inner {
            background: rgba(255, 255, 255, 0.85);
            margin: 15px;
            padding: 25px 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .story-title-inline {
            font-family: 'island moment', cursive;
            font-size: 50px;
            color: #c9a650;
            margin-bottom: 10px;
            text-shadow: 1px 1px 0 #fff;
        }

        .story-text-inline {
            font-family: 'Lora', serif;
            font-size: 14px;
            line-height: 1.7;
            color: #333;
            text-align: justify;
        }
    </style>
</head>

<body class="no-scroll">

    <div id="cover-undangan" class="cover-section">
        <div class="cover-content">
            <img src="mawar_tengah.png" alt="Rose" class="mawar-satu" style="margin-bottom: 20px;">
            <h1 style="font-family: 'island moment', cursive; font-size: 60px; color: #c9a650; margin-bottom: 10px;">
                Hapid & Febby</h1>
            <p style="font-family: 'jersey', serif; font-size: 20px; color: #c9a650;">to the honorable. Mr./Mrs./Family
            </p>
            <button class="btn-buka-cover" onclick="bukaUndangan()">
                🎵 Open invitation
            </button>
        </div>
    </div>

    <div class="music-control" id="musicBtn" onclick="toggleMusic()">
        <span id="musicIcon">🔊</span>
    </div>
    <audio id="myAudio" loop>
        <source src="input_lagu.aac" type="audio/mp4">
        Your browser tidak support audio.
    </audio>

    <div class="mobile-container">

        <section class="section hero-section">
            <div class="inisial">
                <span class="huruf huruf-l">H</span>
                <img src="mawar_tengah.png" alt="Rose" class="mawar-dua">
                <span class="huruf huruf-s">F</span>
            </div>
            <img src="bunga_bulat.png" alt="Flower Border" class="border-bunga">
            <div class="nama-pasangan">
                <h1>Hapid</h1>
                <h2 class="dan">&</h2>
                <h1>Febby</h1>
            </div>
            <img src="kissing.png" alt="Bride and Groom Illustration" class="hero-image">
        </section>

        <section class="section photo-section">
            <img src="serasi.jpeg" alt="Couple Photo" class="full-image reveal">
        </section>

        <section class="section torn-section">
            <div class="inisial-simple reveal">
                <img src="mawar_tengah.png" class="mawar-tengah">
                <p>Hapid & Febby</p>
            </div>
            <video class="full-image photo-danau reveal" autoplay loop muted playsinline>
                <source src="fix-final.mp4" type="video/mp4">
            </video>

            <div style="text-align: center; margin-top: 20px; padding-bottom: 20px;" class="reveal">

                <div id="story-expandable" class="story-collapse">
                    <div class="story-content-inner">
                        <h1 class="story-title-inline">Our Story</h1>
                        <p class="story-text-inline">
                            It all started with a serendipitous meeting at a local coffee shop. He accidentally spilled
                            his coffee, and she gently offered him a napkin. What began as an awkward apology quickly
                            turned into hours of endless conversation.
                            <br><br>
                            Through years of shared laughter, supporting each other's dreams, and unforgettable
                            adventures, we realized we couldn't imagine life without one another.
                        </p>
                    </div>
                </div>

                <button id="btn-story" onclick="toggleStory(event)" class="btn-lokasi"
                    style="border: none; cursor: pointer; padding: 10px 25px; border-radius: 20px; font-family: 'Poppins', sans-serif; font-size: 16px; font-weight: bold; transition: all 0.3s ease;">
                    Read Our Story
                </button>
            </div>
        </section>

        <section class="section schedule-section">
            <h3 class="title-acara reveal">Event Schedule</h3>
            <ul class="list-acara reveal">
                <li>2.00 PM: Wedding Ceremony</li>
                <li>4.00 PM: Reception</li>
                <li>5.00 PM: Dinner</li>
                <li>6.00 PM: Photo Session</li>
            </ul>
            <video class="full-image reveal" autoplay loop muted playsinline>
                <source src="fix-final2.mp4" type="video/mp4">
            </video>
            <p class="quote reveal">
                "Two different hearts now share one destination. May this love always grow, strengthen, and lead us to
                endless happiness."
            </p>
        </section>

        <section class="section location-section">
            <p class="intro-lokasi reveal">
                Finally, our happy day is approaching!<br>
                We invite you to come and celebrate this special moment with us.<br>
                Your prayers and presence will make our day even more meaningful ✨
            </p>

            <h3 class="subtitle reveal">Our Wedding Location</h3>

            <div class="map-container reveal">
                <iframe src="https://www.google.com/maps?q=-6.8354416,107.9238455&z=18&output=embed" allowfullscreen
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <p class="pesan-hati reveal">
                Drive Safely<br>&<br>Have a Safe Trip ❤️
            </p>

            <a href="https://maps.google.com/?q=-6.8354416,107.9238455" target="_blank" rel="noopener"
                class="btn-lokasi reveal">
                📍 Get Directions
            </a>

            <img src="bunga.png" alt="Flower Decoration" class="bunga-dekorasi-bawah">
        </section>

        <section class="section rsvp-section">
            <img src="bunga3.png" alt="Pink Flower" class="bunga-atas-rsvp">
            <h2 class="reveal">WEDDING WISHES<br>FOR THE COUPLE</h2>
            <div class="form-container reveal">
                <form action="simpan_tamu.php" method="POST">
                    <div class="input-group">
                        <label>Your Name:</label>
                        <input type="text" name="nama" placeholder="John Doe" required>
                    </div>
                    <div class="input-group">
                        <label>Address:</label>
                        <input type="text" name="alamat" placeholder="Your City" required>
                    </div>
                    <div class="input-group">
                        <label>Message:</label>
                        <textarea name="ucapan" rows="4" placeholder="Write your wishes..." required></textarea>
                    </div>
                    <div style="text-align: center; margin-bottom: 20px;">
                        <a href="QR.php" class="btn-gift" style="text-decoration: none;">Gift</a>
                    </div>
                    <div class="button-group">
                        <button type="reset" class="btn-reset">Reset</button>
                        <button type="submit" class="btn-kirim">Submit</button>
                    </div>
                </form>
            </div>
        </section>

    </div>

    <script>
        const reveals = document.querySelectorAll(".reveal");
        const audio = document.getElementById("myAudio");
        const musicIcon = document.getElementById("musicIcon");
        const cover = document.getElementById("cover-undangan");
        let isPlaying = false;

        function bukaUndangan() {
            audio.play().then(() => {
                isPlaying = true;
                musicIcon.innerHTML = "🔊";
            }).catch(err => console.log("Audio diblokir: ", err));

            cover.classList.add("cover-sembunyi");
            document.body.classList.remove("no-scroll");

            setTimeout(() => { revealElements(); }, 500);
        }

        function revealElements() {
            const windowHeight = window.innerHeight;
            reveals.forEach(el => {
                const elementTop = el.getBoundingClientRect().top;
                if (elementTop < windowHeight - 100) {
                    el.classList.add("active");
                } else {
                    el.classList.remove("active");
                }
            });
        }
        window.addEventListener("scroll", revealElements, { passive: true });

        function toggleMusic() {
            if (isPlaying) {
                audio.pause();
                musicIcon.innerHTML = "🔇";
                isPlaying = false;
            } else {
                audio.play();
                musicIcon.innerHTML = "🔊";
                isPlaying = true;
            }
        }

        // =========================================================
        // SCRIPT ACCORDION SMART HEIGHT
        // =========================================================
        function toggleStory(event) {
            if (event) event.preventDefault();

            const storyDiv = document.getElementById('story-expandable');
            const btnStory = document.getElementById('btn-story');

            if (storyDiv.classList.contains('expanded')) {
                // TUTUP: Kembalikan tinggi ke 0
                storyDiv.style.maxHeight = '0px';
                storyDiv.style.opacity = '0';
                storyDiv.style.marginBottom = '0px';
                storyDiv.classList.remove('expanded');

                btnStory.innerHTML = "Read Our Story";
                btnStory.style.backgroundColor = "#e3bc83";
            } else {
                // BUKA: Hitung tinggi konten aslinya secara otomatis
                storyDiv.classList.add('expanded');
                storyDiv.style.maxHeight = storyDiv.scrollHeight + 'px'; // Kunci smooth-nya di sini!
                storyDiv.style.opacity = '1';
                storyDiv.style.marginBottom = '20px';

                btnStory.innerHTML = "Close Story";
                btnStory.style.backgroundColor = "#c9a650";
            }
        }
    </script>

</body>

</html>