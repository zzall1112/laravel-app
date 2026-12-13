// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// RSVP form validation
document.getElementById('rsvpForm').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const attending = document.getElementById('attending').value;

    if (!name || !email || !attending) {
        e.preventDefault();
        document.getElementById('message').innerHTML = '<p style="color: red;">Please fill in all fields!</p>';
        return false;
    }

    // Show success message (before PHP processes)
    document.getElementById('message').innerHTML = '<p style="color: green;">Thank you! Your RSVP is being submitted...</p>';
});

// Add a simple animation on scroll (fade in sections)
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
});

document.querySelectorAll('section').forEach(section => {
    section.style.opacity = '0';
    section.style.transform = 'translateY(20px)';
    section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(section);
});