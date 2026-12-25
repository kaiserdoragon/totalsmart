if (typeof Swiper !== 'undefined') {
  document.querySelectorAll('.ts-gallery').forEach(gallery => {
    const main = gallery.querySelector('.ts-gallery--main');
    const buttons = gallery.querySelectorAll('.ts-gallery--thumbs button');
    if (!main || main.swiper || !buttons.length) return;

    const slider = new Swiper(main, {
      speed: 650,
      effect: 'fade',
      fadeEffect: { crossFade: true },
      rewind: true,
      autoplay: { delay: 4000, disableOnInteraction: false },
      navigation: {
        prevEl: gallery.querySelector('.ts-prev'),
        nextEl: gallery.querySelector('.ts-next'),
      },
      a11y: { prevSlideMessage: '前の画像', nextSlideMessage: '次の画像' },
    });

    function syncSelection() {
      buttons.forEach((button, index) => {
        const selected = slider.activeIndex === index;
        button.setAttribute('aria-current', String(selected));
        slider.slides[index].setAttribute('aria-hidden', String(!selected));
      });
    }

    buttons.forEach((button, index) => {
      button.addEventListener('click', () => slider.slideTo(index));
    });
    slider.on('slideChange', syncSelection);
    syncSelection();
  });
}
