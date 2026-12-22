jQuery(function ($) {
  const box = $("#ts-product-gallery");
  const list = box.find(".ts-gallery-list");
  if (!list.length) return;

  function sync() {
    const items = list.children();
    const ids = items.map(function () { return this.dataset.id; }).get();
    const field = box.find('[name="ts_gallery_ids"]');
    const value = ids.join(",");
    if (field.val() !== value) field.val(value).trigger("change");
    items.each(function (i) {
      const buttons = $(this).find("button");
      buttons.eq(0).prop("disabled", i === 0);
      buttons.eq(1).prop("disabled", i === items.length - 1);
      buttons.each(function () {
        this.setAttribute("aria-label", "追加画像" + (i + 1) + "を" + this.textContent);
      });
    });
    box.find('[role="status"]').text("追加画像 " + ids.length + "枚");
  }

  function controls() {
    const item = $(this);
    ["前へ", "後へ", "外す"].forEach(function (label, index) {
      $("<button>", { type: "button", class: "button", text: label }).on("click", function () {
        if (index === 2) {
          item.remove();
          box.find(".ts-gallery-add").trigger("focus");
        } else {
          if (index === 0) item.insertBefore(item.prev());
          else item.insertAfter(item.next());
          sync();
          // 端に到達したときだけ反対の移動ボタンに切り替える。
          item.find("button").eq(this.disabled ? 1 - index : index).trigger("focus");
          return;
        }
        sync();
      }).appendTo(item);
    });
  }

  list.children().each(controls);
  list.sortable({ handle: "img", update: sync });
  sync();

  box.find(".ts-gallery-add").on("click", function () {
    const frame = wp.media({
      title: "商品画像を選択",
      button: { text: "選択した画像を追加" },
      library: { type: "image" },
      multiple: "add"
    });
    frame.on("select", function () {
      const editor = wp.data && wp.data.select("core/editor");
      const cover = Number(editor && editor.getCurrentPostId()
        ? editor.getEditedPostAttribute("featured_media")
        : $("#_thumbnail_id").val());
      frame.state().get("selection").each(function (model) {
        const image = model.toJSON();
        const id = Number(image.id);
        if (!id || id === cover || list.children('[data-id="' + id + '"]').length) return;
        const thumb = image.sizes && image.sizes.thumbnail;
        const item = $("<li>").attr("data-id", id).appendTo(list);
        $("<img>", { src: thumb ? thumb.url : image.url, alt: image.alt || image.title || "" }).appendTo(item);
        controls.call(item[0]);
      });
      list.sortable("refresh");
      sync();
    });
    frame.open();
  });
});
