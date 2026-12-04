<?php get_header(); ?>
<div class="eyecatch">
  <?php if (has_post_thumbnail()): ?>
    <?php the_post_thumbnail(); ?>
  <?php else: ?>
  <?php endif; ?>
  <div>お問い合わせ</div>
</div>

<?php $slug_name = (string) get_post_field('post_name', null, 'raw'); ?>

<main class="<?php echo esc_attr($slug_name . '_page'); ?> bg_gray">
  <div class="container">
    <div class="breadcrumbs--wrap">
      <?php get_template_part('include/common', 'breadcrumb'); ?>
    </div>

    <section class="contact_corporate sec -sm contact_page">
      <div class="container -md" id="contact">
        <h1 class="ttl">
          お問い合わせ
          <span>CONTACT</span>
        </h1>
        <p class="u-mb30">
          メールでのお問い合わせは、下記のフォームにご入力ください。<br>
          内容を確認後、メールまたはお電話にてご連絡させていただきます。<br>
          メールの確認作業に時間を要する場合がございますので、お急ぎの場合はお電話にてお問い合わせください。<br>
          3営業日経っても連絡がない場合は、大変お手数ですが一度お電話にてご連絡をお願いいたします。
        </p>
        <div class="contact_corporate--tel">
          <a href="tel:052-932-5450">052-932-5450</a>
          <!-- FAXは発信できないためリンクにしない（アイコンのCSSを当てるためa要素のまま） -->
          <a><span class="screen-reader-text">FAX：</span>052-932-5451</a>
          <span class="contact_corporate--time"><span>受付時間</span>9:00〜18:00</span>
        </div>
        <?php echo apply_shortcodes('[contact-form-7 id="9a1f333" title="お問い合わせ（コーポレートサイト）" html_class="h-adr"]'); ?>
      </div>
    </section>
  </div>
</main>

<?php get_footer(); ?>