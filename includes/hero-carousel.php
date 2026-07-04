<?php
$hero_slides = [
    [
        'title' => 'Welcome to Spicy Hut — Taste the Spice.',
        'subtitle' => 'Authentic spice blends, bold recipes, and a great dining experience.',
        'button' => 'Explore Our Menu',
        'button_link' => '#menu',
        'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=80',
    ],
    [
        'title' => 'Ignite Your Taste Buds with Our Signature Dishes.',
        'subtitle' => 'Every dish is crafted for those who love layers of flavors.',
        'button' => 'Experience the Heat',
        'button_link' => '#menu',
        'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&q=80',
    ],
    [
        'title' => 'Savor the Spice in Every Bite.',
        'subtitle' => 'Crafted with care, served with passion.',
        'button' => 'Grab your dish',
        'button_link' => '#menu',
        'image' => 'https://plus.unsplash.com/premium_photo-1670984940113-f3aa1cd1309a?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D?auto=format&fit=crop&w=1400&q=80',
    ],
];
?>

<section class="hero-carousel" aria-label="Hero carousel">
    <div class="hero-carousel__slides">
        <?php foreach ($hero_slides as $index => $slide): ?>
            <article class="hero-carousel__slide<?php echo $index === 0 ? ' active' : ''; ?>" style="background-image: url('<?php echo htmlspecialchars($slide['image']); ?>');" aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>">
                <div class="hero-carousel__overlay"></div>
                <div class="hero-carousel__content">
                    
                    <h1><?php echo htmlspecialchars($slide['title']); ?></h1>
                    <p class="hero-carousel__subtitle"><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                    <a href="<?php echo htmlspecialchars($slide['button_link']); ?>" class="btn-primary"><?php echo htmlspecialchars($slide['button']); ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="hero-carousel__controls" role="tablist" aria-label="Hero slide navigation">
        <?php foreach ($hero_slides as $index => $slide): ?>
            <button type="button" class="carousel-dot<?php echo $index === 0 ? ' active' : ''; ?>" data-slide="<?php echo $index; ?>" aria-label="Show slide <?php echo $index + 1; ?>"></button>
        <?php endforeach; ?>
    </div>

    <div class="hero-carousel__arrows" role="group" aria-label="Hero slide controls">
        <button type="button" class="carousel-arrow carousel-arrow--prev" aria-label="Previous slide">&#10094;</button>
        <button type="button" class="carousel-arrow carousel-arrow--next" aria-label="Next slide">&#10095;</button>
    </div>
</section>

<script>
(function() {
    const slides = document.querySelectorAll('.hero-carousel__slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevButton = document.querySelector('.carousel-arrow--prev');
    const nextButton = document.querySelector('.carousel-arrow--next');
    let currentSlide = 0;
    let autoPlayTimer = 5000;

    function setActiveSlide(index) {
        if (index < 0) {
            index = slides.length - 1;
        } else if (index >= slides.length) {
            index = 0;
        }
        slides.forEach((slide, i) => {
            const isActive = i === index;
            slide.classList.toggle('active', isActive);
            slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        });
        dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
        currentSlide = index;
    }

    function nextSlide() {
        setActiveSlide(currentSlide + 1);
    }

    function prevSlide() {
        setActiveSlide(currentSlide - 1);
    }

    dots.forEach(dot => {
        dot.addEventListener('click', function () {
            setActiveSlide(parseInt(this.dataset.slide, 10));
            resetAutoPlay();
        });
    });

    prevButton.addEventListener('click', function() {
        prevSlide();
        resetAutoPlay();
    });

    nextButton.addEventListener('click', function() {
        nextSlide();
        resetAutoPlay();
    });

    function resetAutoPlay() {
        clearInterval(autoPlayTimer);
        autoPlayTimer = setInterval(nextSlide, 7000);
    }

    const carousel = document.querySelector('.hero-carousel');
    carousel.addEventListener('mouseenter', () => clearInterval(autoPlayTimer));
    carousel.addEventListener('mouseleave', resetAutoPlay);

    resetAutoPlay();
})();
</script>
