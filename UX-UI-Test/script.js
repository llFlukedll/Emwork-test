let autoPlay = true;
let autoTimer;
let currentColumns = 3;
let currentSlideIndex = 0;
let totalSlides = 2;

function setColumns(num) {
    currentColumns = num;
    const gallery = document.getElementById('templeGallery');
    gallery.className = 'temple-gallery columns-' + num;
    
    // Update total slides based on columns
    if (num === 2) totalSlides = 3;
    else if (num === 3) totalSlides = 3;
    else if (num === 4) totalSlides = 2;
    
    // Update pagination dots visibility
    updatePaginationDots();
    
    // Reset to first slide
    currentSlideIndex = 0;
    showSlide(0);
    
    // Update button active state
    const buttons = document.querySelectorAll('.controls button');
    buttons.forEach(function(btn) {
        btn.classList.remove('active');
    });
    
    const activeBtn = Array.from(buttons).find(function(btn) {
        return btn.textContent.includes(num + ' คอลัมภ์');
    });
    if (activeBtn) {
        activeBtn.classList.add('active');
    }
}

function updatePaginationDots() {
    const dots = document.querySelectorAll('.dot');
    dots.forEach(function(dot, index) {
        if (index < totalSlides) {
            dot.style.display = 'block';
        } else {
            dot.style.display = 'none';
        }
    });
}

function toggleAutoPlay() {
    autoPlay = !autoPlay;
    const btn = document.getElementById('autoPlayBtn');
    btn.textContent = 'Auto Play: ' + (autoPlay ? 'ON' : 'OFF');
    
    if (autoPlay) {
        startAutoPlay();
    } else {
        stopAutoPlay();
    }
}

function startAutoPlay() {
    if (!autoPlay) return;
    autoTimer = setInterval(function() {
        nextSlide();
    }, 3000);
}

function stopAutoPlay() {
    if (autoTimer) {
        clearInterval(autoTimer);
    }
}

function nextSlide() {
    currentSlideIndex++;
    if (currentSlideIndex >= totalSlides) {
        currentSlideIndex = 0;
    }
    showSlide(currentSlideIndex);
}

function showSlide(slideIndex) {
    const gallery = document.getElementById('templeGallery');
    let movePercent = 0;
    
    if (currentColumns === 2) {
        movePercent = -(slideIndex * 33.333); // Show 2 items per slide
    } else if (currentColumns === 3) {
        movePercent = -(slideIndex * 33.333); // Show 3 items per slide
    } else if (currentColumns === 4) {
        movePercent = -(slideIndex * 66.666); // Show 4 items per slide
    }
    
    gallery.style.transform = 'translateX(' + movePercent + '%)';
    
    // Update dots
    const dots = document.querySelectorAll('.dot');
    dots.forEach(function(dot, index) {
        if (index === slideIndex) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

function currentSlide(n) {
    currentSlideIndex = n - 1;
    showSlide(currentSlideIndex);
    
    // Restart autoplay if it was running
    if (autoPlay) {
        stopAutoPlay();
        startAutoPlay();
    }
}

// Initialize
setColumns(3);
if (autoPlay) {
    startAutoPlay();
}