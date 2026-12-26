<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {
    const heroSection = $('.hero-section');
    let animationDone = false;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !animationDone) {
                animationDone = true;

                // 1. Wait for 2 seconds while only the Main Card is visible
                setTimeout(() => {
                    // 2. Trigger the "Explosion" Fly-out
                    heroSection.addClass('started');

                    // 3. Start the continuous pulse loop
                    setInterval(() => {
                        heroSection.removeClass('started'); // Fly back in
                        setTimeout(() => {
                            heroSection.addClass('started'); // Fly back out
                        }, 2000); 
                    }, 6000);
                }, 2000); // This is your 2-second initial hide delay
            }
        });
    }, { threshold: 0.5 });

    observer.observe(heroSection[0]);
});
</script>