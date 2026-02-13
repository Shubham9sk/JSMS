
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const totalSlides = slides.length;

document.querySelector('.next').addEventListener('click', () => {
  moveToNextSlide();
});
document.querySelector('.prev').addEventListener('click', () => {
  moveToPrevSlide();
});

function updateSlides() {
  slides.forEach((slide, index) => {
    slide.style.transform = `translateX(-${currentSlide * 100}%)`;
  });
}

function moveToNextSlide() {
  currentSlide = (currentSlide + 1) % totalSlides;
  updateSlides();
}

function moveToPrevSlide() {
  currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
  updateSlides();
}

// Optional: auto-slide every 5 seconds
setInterval(moveToNextSlide, 5000);

