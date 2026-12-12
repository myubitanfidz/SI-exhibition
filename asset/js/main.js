console.log("Script loaded");

window.onload = function () {
  setTimeout(function () {
    document.getElementById("popup").style.display = "block";
    setTimeout(function () {
      document.getElementById("popup").style.display = "none";
    }, 3000);
  }, 10);
};

// Nav
document.addEventListener("DOMContentLoaded", () => {
  const navBtn = document.querySelector(".nav-btn");
  const mainMenu = document.querySelector(".main-menu");
  const navBar = document.querySelector(".navbar");
  const nav = document.querySelector("nav");

  // Toggle menu on button click
  navBtn.addEventListener("click", () => {
    navBar.classList.toggle("active");
    navBtn.classList.toggle("active");
    mainMenu.classList.toggle("active");
    nav.classList.toggle("active");
    document.body.classList.toggle("menu-active");
  });

  // Close menu when a menu item is clicked
  const menuItems = document.querySelectorAll(".main-menu li a");
  menuItems.forEach((item) => {
    item.addEventListener("click", () => {
      // Hapus semua class active
      navBar.classList.remove("active");
      navBtn.classList.remove("active");
      mainMenu.classList.remove("active");
      nav.classList.remove("active");
      document.body.classList.remove("menu-active");

      // Force close menu dengan mengatur style
      mainMenu.style.clipPath = "circle(0% at calc(100% - 45px) 45px)";

      // Reset style setelah animasi selesai
      setTimeout(() => {
        mainMenu.style.clipPath = "";
      }, 800);
    });
  });
});

// Swiper
let swiper = new Swiper(".slide-content", {
  slidesPerView: 3,
  spaceBetween: 25,
  loop: true,
  centeredSlides: true,
  grabCursor: true, // Memperbaiki nilai boolean
  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
    dynamicBullets: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 2,
    },
    950: {
      slidesPerView: 3,
    },
  },
});

// Event listener untuk mengubah warna latar belakang kartu
swiper.on("slideChange", function () {
  const cards = document.querySelectorAll(".card");
  cards.forEach((card) => {
    card.classList.remove("active");
  });

  const activeIndex = swiper.realIndex;
  const activeCard = cards[activeIndex];
  if (activeCard) {
    activeCard.classList.add("active");
  }
});

swiper.on("init", function () {
  const activeCard = swiper.slides[swiper.activeIndex];
  if (activeCard) {
    activeCard.classList.add("active");
  }
});

// Mengubah warna bullet pagination setelah Swiper diinisialisasi
swiper.on("init", function () {
  const bullets = document.querySelectorAll(".swiper-pagination-bullet");
  bullets.forEach((bullet) => {
    bullet.style.backgroundColor = "#b8e801";
  });
});

// Timeline
const elH = document.querySelectorAll(".timeline li > div");

window.addEventListener("load", init);

function init() {
  setEqualHeights(elH);
}

function setEqualHeights(el) {
  let counter = 0;
  for (let i = 0; i < el.length; i++) {
    const singleHeight = el[i].offsetHeight;
    if (counter < singleHeight) {
      counter = singleHeight;
    }
  }

  for (let i = 0; i < el.length; i++) {
    el[i].style.height = `${counter}px`;
  }
}
