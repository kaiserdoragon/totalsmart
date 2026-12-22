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

// 取り扱い商品
const productSlider = document.querySelector(".product-slider");

if (productSlider) {
  const container = productSlider.querySelector(".swiper");
  const prevEl = productSlider.querySelector(".swiper-button-prev");
  const nextEl = productSlider.querySelector(".swiper-button-next");
  const count = container.querySelectorAll(".swiper-slide").length;
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const pc = window.matchMedia("(min-width: 1025px)");
  const tablet = window.matchMedia("(min-width: 600px)");
  let slider;

  // 商品数が表示枚数以下の場合はループ・自動再生・矢印を無効化
  function initProductSlider() {
    const slidesPerView = pc.matches ? 4 : tablet.matches ? 2 : 1;
    const movable = count > slidesPerView;
    const initialSlide = slider ? slider.realIndex : 0;

    if (slider) slider.destroy(true, true);
    prevEl.hidden = nextEl.hidden = !movable;

    slider = new Swiper(container, {
      initialSlide: movable ? initialSlide : 0,
      loop: movable,
      speed: reducedMotion.matches ? 0 : 600,
      slidesPerView,
      spaceBetween: pc.matches ? 32 : 24,
      autoplay: movable && {
        delay: 5000,
        disableOnInteraction: false,
        waitForTransition: !reducedMotion.matches,
      },
      navigation: { prevEl, nextEl },
      a11y: {
        prevSlideMessage: "前の商品",
        nextSlideMessage: "次の商品",
      },
    });
  }

  initProductSlider();
  [pc, tablet, reducedMotion].forEach((query) => {
    query.addEventListener("change", initProductSlider);
  });
}
