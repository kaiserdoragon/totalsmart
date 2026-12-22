(() => {
  // 調整用。画面幅は大きい順、時間はミリ秒、間隔はpx。
  const settings = {
    delay: 5000,
    speed: 600,
    loop: true,
    layouts: [
      { min: 1025, slidesPerView: 4, spaceBetween: 32 },
      { min: 600, slidesPerView: 2, spaceBetween: 24 },
      { min: 0, slidesPerView: 1, spaceBetween: 24 },
    ],
  };

  const root = document.querySelector('.product-slider');
  if (!root || typeof Swiper === 'undefined') return;

  const container = root.querySelector('.swiper');
  const prevEl = root.querySelector('.swiper-button-prev');
  const nextEl = root.querySelector('.swiper-button-next');
  const count = container.querySelectorAll('.swiper-slide').length;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const layouts = settings.layouts.map(layout => ({
    ...layout,
    query: window.matchMedia('(min-width: ' + layout.min + 'px)'),
  }));
  let slider;

  // 表示枚数以下なら自動再生と矢印を無効化。幅が変わったら再判定する。
  function init() {
    const { slidesPerView, spaceBetween } = layouts.find(layout => layout.query.matches);
    const movable = count > slidesPerView;
    const initialSlide = slider ? slider.realIndex : 0;
    if (slider) slider.destroy(true, true);
    prevEl.hidden = nextEl.hidden = !movable;
    slider = new Swiper(container, {
      initialSlide: movable ? initialSlide : 0,
      slidesPerView,
      spaceBetween,
      speed: reducedMotion.matches ? 0 : settings.speed,
      loop: movable && settings.loop,
      allowTouchMove: movable,
      navigation: { prevEl, nextEl },
      a11y: { prevSlideMessage: '前の商品', nextSlideMessage: '次の商品' },
      // 動きを減らす設定では横移動の演出だけを省き、商品は自動で切り替える。
      autoplay: movable ? {
        waitForTransition: !reducedMotion.matches,
        delay: settings.delay,
        disableOnInteraction: false,
      } : false,
    });
  }

  init();
  layouts.forEach(layout => layout.query.addEventListener('change', init));
  reducedMotion.addEventListener('change', init);
})();
