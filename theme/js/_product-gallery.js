(() => {
  if (typeof Swiper === "undefined") return;
  document.querySelectorAll(".ts-gallery").forEach((root) => {
    const strip = root.querySelector(".ts-gallery__thumbs");
    if (!strip || strip.swiper) return;

    const buttons = strip.querySelectorAll("button");
    const speed = window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 300;
    const thumbs = new Swiper(strip, {
      slidesPerView: 4,
      spaceBetween: 10,
      watchSlidesProgress: true,
      speed,
      breakpoints: { 768: { slidesPerView: 5 } },
      a11y: { enabled: false },
    });
    const main = new Swiper(root.querySelector(".ts-gallery__main"), {
      speed,
      thumbs: { swiper: thumbs },
      navigation: {
        prevEl: root.querySelector(".ts-prev"),
        nextEl: root.querySelector(".ts-next"),
      },
      a11y: { prevSlideMessage: "前の画像", nextSlideMessage: "次の画像" },
    });

    function update() {
      buttons.forEach((button, i) => {
        button.setAttribute("aria-current", String(main.activeIndex === i));
        main.slides[i].setAttribute("aria-hidden", String(main.activeIndex !== i));
      });
      root.querySelector(".ts-count").textContent = (main.activeIndex + 1) + " / " + buttons.length;
    }
    buttons.forEach((button, i) => {
      button.addEventListener("click", () => main.slideTo(i));
      button.addEventListener("focus", () => {
        if (!thumbs.visibleSlidesIndexes.includes(i)) thumbs.slideTo(i);
      });
    });
    main.on("slideChange", update);
    update();
  });
})();
