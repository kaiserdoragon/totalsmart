const swiper = new Swiper(".works .swiper", {
  centeredSlides: true,
  loop: true,
  speed: 1000,

  // 480px以下
  slidesPerView: 1.8,
  spaceBetween: 5,

  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },

  breakpoints: {
    // 481px以上
    481: {
      slidesPerView: 3,
    },
    // 1025px以上
    1025: {
      slidesPerView: 5,
    },
    // 1481px以上
    1481: {
      slidesPerView: 7,
    },
  },
});

const recruitslider = new Swiper(".recruit_lead .swiper", {
  loop: true,
  slidesPerView: 2.5,
  speed: 6000,
  allowTouchMove: false,
  autoplay: {
    delay: 0,
  },
  breakpoints: {
    // 481px以上
    481: {
      slidesPerView: 3,
    },
    // 1025px以上
    1025: {
      slidesPerView: 6,
    },
  },
});

// ---------------------------------------------
//  取り扱い商品のスライダー
// ---------------------------------------------
// 取り扱い商品
// 商品が少ないとループ表示が崩れるため、8件未満は最後から最初へ戻す動きにする
const isProductLoop = document.querySelectorAll(".product .swiper-slide").length >= 8;

const productslider = new Swiper(".product .swiper", {
  loop: isProductLoop,
  rewind: !isProductLoop,
  speed: 1000,

  // 480px以下（中央に1枚、左右のカードを見切れさせる）
  centeredSlides: true,
  slidesPerView: 1.2,
  spaceBetween: 15,

  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
    pauseOnMouseEnter: true,
  },

  navigation: {
    prevEl: ".product .swiper-button-prev",
    nextEl: ".product .swiper-button-next",
  },

  // スライダー下の点
  pagination: {
    el: ".product .swiper-pagination",
    clickable: true,
  },

  a11y: {
    prevSlideMessage: "前の商品",
    nextSlideMessage: "次の商品",
    paginationBulletMessage: "{{index}}番目の商品を表示",
  },

  breakpoints: {
    // 481px以上
    481: {
      slidesPerView: 1.3,
    },
    // 768px以上
    768: {
      centeredSlides: false,
      slidesPerView: 1.1,
    },
    // 1025px以上
    1025: {
      centeredSlides: false,
      slidesPerView: 3,
      spaceBetween: 20,
    },
    // 1481px以上
    1481: {
      centeredSlides: false,
      slidesPerView: 4,
      spaceBetween: 20,
    },
  },
});
