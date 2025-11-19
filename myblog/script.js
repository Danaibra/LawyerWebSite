// Query for all images with class 'service-image'
document.querySelectorAll('.service-image').forEach(function(img) {
    img.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default behavior (e.g., navigating to a link)

        // Add class 'clicked' for animation
        this.classList.add('clicked'); // Add the 'clicked' class to trigger the animation

        // Optionally, remove the 'clicked' class after 0.3 seconds
        setTimeout(() => this.classList.remove('clicked'), 300); // Remove the 'clicked' class after 0.3 seconds

        // Change the image source when clicked
        if (this.src.includes('civil.jpg')) {
            this.src = 'images/civil-clicked.jpg'; // Change the image source if it's 'civil.jpg'
        } else if (this.src.includes('criminal.jpg')) {
            this.src = 'images/criminal-clicked.jpg'; // Change the image source if it's 'criminal.jpg'
        }
    });
});
