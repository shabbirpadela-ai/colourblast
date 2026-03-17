// document.addEventListener("DOMContentLoaded", function () {
//   const video = document.getElementById("video");
//   const playIcon = document.getElementById("play-icon");
//   const pauseIcon = document.getElementById("pause-icon");
//   const videoContainer = document.getElementById("video-container");

//   // Safety check
//   if (!video || !playIcon || !pauseIcon || !videoContainer) {
//     console.warn("One or more video elements not found.");
//     return;
//   }

//   playIcon.addEventListener("click", function () {
//     video.play();
//     playIcon.style.display = "none";
//     pauseIcon.style.display = "block";
//     videoContainer.classList.add("playing");
//   });

//   pauseIcon.addEventListener("click", function () {
//     video.pause();
//     playIcon.style.display = "block";
//     pauseIcon.style.display = "none";
//     videoContainer.classList.remove("playing");
//   });

//   video.addEventListener("playing", function () {
//     playIcon.style.display = "none";
//     pauseIcon.style.display = "block";
//     videoContainer.classList.add("playing");
//   });

//   video.addEventListener("pause", function () {
//     playIcon.style.display = "block";
//     pauseIcon.style.display = "none";
//     videoContainer.classList.remove("playing");
//   });

//   videoContainer.addEventListener("mouseleave", function () {
//     if (!video.paused) pauseIcon.style.display = "none";
//   });

//   videoContainer.addEventListener("mouseenter", function () {
//     if (!video.paused) pauseIcon.style.display = "block";
//   });
// });
// ======================================================================

document.addEventListener("DOMContentLoaded", function () {
    const playIcon = document.getElementById("play-icon");
    const poster = document.getElementById("poster");
    const iframe = document.getElementById("yt-video");

    playIcon.addEventListener("click", function () {
        // Hide poster + play icon
        playIcon.style.display = "none";
        poster.style.display = "none";

        // Load YouTube video with autoplay
        iframe.style.display = "block";
        iframe.src = "https://www.youtube.com/embed/ep2dfG9CBVQ?autoplay=1";
    });
});


// swiper

// var mySwiper = new Swiper(".swiper-container", {
//   loop: true,
//   slidesPerView: 2,
//   centeredSlides: true,
//   effect: "coverflow",
//   coverflow: {
//     rotate: 0,
//     stretch: 0,
//     depth: 300,
//     modifier: 3,
//     slideShadows: true,
//   },

//   // If we need pagination
//   pagination: ".swiper-pagination",

//   // Navigation arrows
//   nextButton: ".swiper-button-next",
//   prevButton: ".swiper-button-prev",
// });
