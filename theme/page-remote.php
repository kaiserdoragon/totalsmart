<?php get_header(); ?>
<div class="eyecatch">
  <?php if (has_post_thumbnail()) : // サムネイルを持っているとき
  ?><?php the_post_thumbnail(); ?><?php else : // サムネイルを持っていない
                                  ?><?php endif; ?>
  <h1><?php the_title(); ?></h1>
</div>

<div class="breadcrumbs--wrap">
  <?php get_template_part('include/common', 'breadcrumb'); ?>
</div>

<?php $slug_name = (string) get_post_field('post_name', null, 'raw'); ?>
<main class="<?php echo esc_attr($slug_name . '_page'); ?>">
  <section class="sec">
    <div class="container">
      <h2 class="ttl">
        リモートサポート
        <span>REMOTE</span>
      </h2>
      <p>
        弊社からのサービス提供後、お困りのことがございましたら、訪問または遠隔操作にてサポートさせていただきます。
      </p>
      <!-- ▼▼ リモートサポート（ここから）　この かたまりを そのまま ページに 貼って ください。中は 直さないで ください ▼▼ -->
      <div class="tsr-sp" id="tsrSp">
        <style>
          .tsr-sp {
            --tsr: #0a8f5b;
            max-width: 980px;
            margin: 0 auto;
            padding: 0 16px;
            font-family: inherit;
            color: #12232b;
            box-sizing: border-box
          }

          .tsr-sp * {
            box-sizing: border-box
          }

          .tsr-sp .tsr-box {
            background: #fff;
            border: 1px solid #e3e8ea;
            border-radius: 24px;
            padding: 32px 28px;
            box-shadow: 0 10px 40px rgba(20, 40, 50, .07)
          }

          .tsr-sp ol.tsr-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 0 0 28px;
            padding: 0;
            list-style: none;
            counter-reset: tsr
          }

          .tsr-sp ol.tsr-steps li {
            counter-increment: tsr;
            background: #f4f8f6;
            border-radius: 18px;
            padding: 20px 18px 18px;
            margin: 0;
            list-style: none
          }

          .tsr-sp ol.tsr-steps li::before {
            content: counter(tsr);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--tsr);
            color: #fff;
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 10px
          }

          .tsr-sp ol.tsr-steps b {
            display: block;
            font-size: 19px;
            line-height: 1.4;
            margin-bottom: 6px
          }

          .tsr-sp ol.tsr-steps span {
            font-size: 15px;
            line-height: 1.7;
            color: #4a5a62
          }

          .tsr-sp ol.tsr-steps li.on {
            background: #fff7e0;
            outline: 2px solid #e2a100
          }

          .tsr-sp .tsr-go {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: flex-end;
            justify-content: center
          }

          .tsr-sp .tsr-num {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #4a5a62
          }

          .tsr-sp .tsr-num input {
            width: 230px;
            height: 60px;
            border: 2px solid #c9d3d7;
            border-radius: 14px;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: .06em;
            text-align: center;
            font-family: inherit;
            color: #12232b;
            background: #fff;
            margin: 0;
            padding: 0 8px
          }

          .tsr-sp .tsr-num input:focus {
            outline: 0;
            border-color: var(--tsr)
          }

          .tsr-sp .tsr-dl {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 60px;
            padding: 0 34px;
            border: 0;
            border-radius: 60px;
            background: var(--tsr);
            color: #fff;
            font-size: 19px;
            font-weight: 700;
            font-family: inherit;
            box-shadow: 0 6px 22px rgba(10, 143, 91, .3);
            cursor: pointer
          }

          .tsr-sp .tsr-dl:hover {
            filter: brightness(1.08)
          }

          .tsr-sp .tsr-dl:disabled {
            background: #b8c4c9;
            box-shadow: none;
            cursor: not-allowed;
            filter: none
          }

          .tsr-sp .tsr-msg {
            margin: 16px 0 0;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
            color: #8a5a00;
            min-height: 1.6em
          }

          .tsr-sp .tsr-msg.bad {
            color: #b3261e
          }

          .tsr-sp ul.tsr-notes {
            margin: 26px 0 0;
            padding: 0;
            list-style: none;
            font-size: 15px;
            line-height: 1.9;
            color: #4a5a62
          }

          .tsr-sp ul.tsr-notes li {
            padding-left: 1.2em;
            text-indent: -1.2em;
            margin: 0;
            list-style: none
          }

          .tsr-sp ul.tsr-notes li::before {
            content: "・"
          }

          .tsr-sp .tsr-ver {
            display: block;
            text-align: right;
            font-size: 12px;
            color: #7b8b92;
            margin-top: 10px
          }

          @media (max-width:760px) {
            .tsr-sp ol.tsr-steps {
              grid-template-columns: 1fr
            }

            .tsr-sp .tsr-box {
              padding: 24px 16px
            }

            .tsr-sp .tsr-dl {
              width: 100%
            }

            .tsr-sp .tsr-num,
            .tsr-sp .tsr-num input {
              width: 100%
            }
          }
        </style>
        <div class="tsr-box">
          <ol class="tsr-steps">
            <li id="tsrS1"><b>番号を入れてダウンロード</b><span>お電話で聞いた番号を入れて、ボタンを押します。</span></li>
            <li id="tsrS2"><b>開く</b><span>ダウンロードした「TS-Remote」を開きます。</span></li>
            <li id="tsrS3"><b>「はい、はじめる」</b><span>押すと、担当者に画面が映ります。</span></li>
          </ol>
          <div class="tsr-go">
            <label class="tsr-num">お電話で聞いた番号（9けた）
              <input id="tsrCode" inputmode="numeric" autocomplete="off" maxlength="11" placeholder="000 000 000"></label>
            <button class="tsr-dl" id="tsrDl" type="button" disabled>⬇ ダウンロードする</button>
          </div>
          <p class="tsr-msg" id="tsrMsg" role="status"></p>
          <ul class="tsr-notes">
            <li>ダウンロードには、担当者がお伝えする番号が要ります。番号はお電話でお聞きください。</li>
            <li>番号は1回だけ使えます。サポートが終わると使えなくなります。</li>
            <li>「■ 終わる」を押すと、いつでもお客様の側で止められます。パソコンには何も残りません。</li>
            <li>対応はWindows 10・11のパソコンです。株式会社トータルスマートのサポート用プログラムです。</li>
            <li>トータルスマート以外の人から言われた番号は入れないでください。</li>
          </ul>
          <span class="tsr-ver">プログラムの版 v1.10.0</span>
        </div>
        <script>
          (function() {
            var FS = 'https://firestore.googleapis.com/v1/projects/work-tool-64308/databases/(default)/documents/rs_sess/';
            var DL = 'https://ts-support.web.app/dl/TS-Remote.exe',
              NAME = 'TS-Remote';
            var c = document.getElementById('tsrCode'),
              a = document.getElementById('tsrDl'),
              m = document.getElementById('tsrMsg'),
              busy = false;
            if (!c || !a || !m) return;

            function dg() {
              return (c.value || '').replace(/[\uFF10-\uFF19]/g, function(x) {
                return String.fromCharCode(x.charCodeAt(0) - 65248)
              }).replace(/[^0-9]/g, '').slice(0, 9)
            }

            function fm(d) {
              return [d.slice(0, 3), d.slice(3, 6), d.slice(6, 9)].filter(Boolean).join(' ')
            }

            function say(t, bad) {
              m.textContent = t || '';
              m.className = 'tsr-msg' + (bad ? ' bad' : '')
            }

            function up() {
              a.disabled = busy || dg().length !== 9
            }
            var win = /Windows/i.test(navigator.userAgent);
            c.addEventListener('input', function() {
              c.value = fm(dg());
              up();
              if (win) say('')
            });
            c.addEventListener('keydown', function(e) {
              if (e.key === 'Enter') {
                e.preventDefault();
                go()
              }
            });
            try {
              var n = (new URLSearchParams(location.search).get('n') || '').replace(/[^0-9]/g, '');
              if (n.length === 9) {
                c.value = fm(n)
              }
            } catch (e) {}
            if (!win) {
              say('このページはWindowsのパソコンで開いてください（スマホ・Macには対応していません）。', true)
            }

            function go() {
              var d = dg();
              if (d.length !== 9 || busy) return;
              busy = true;
              up();
              say('番号を確かめています…');
              fetch(FS + d, {
                cache: 'no-store'
              }).then(function(r) {
                return r.ok ? r.json() : null
              }).then(function(j) {
                busy = false;
                up();
                var f = j && j.fields,
                  st = f && f.st && f.st.stringValue;
                if (st !== 'wait') {
                  say('この番号は使えません（まちがい・時間切れ・使用ずみ）。番号をもう一度お聞きください。', true);
                  c.focus();
                  c.select();
                  return
                }
                busy = true;
                up();
                say('ダウンロードしています…');
                return fetch(DL, {
                  cache: 'no-store'
                }).then(function(r) {
                  if (!r.ok) throw 0;
                  return r.blob()
                }).then(function(b) {
                  var u = URL.createObjectURL(new Blob([b], {
                      type: 'application/octet-stream'
                    })),
                    l = document.createElement('a');
                  l.href = u;
                  l.download = NAME + '-' + d + '.exe';
                  document.body.appendChild(l);
                  l.click();
                  l.remove();
                  setTimeout(function() {
                    URL.revokeObjectURL(u)
                  }, 60000);
                  busy = false;
                  up();
                  document.getElementById('tsrS1').classList.remove('on');
                  document.getElementById('tsrS2').classList.add('on');
                  say('ダウンロードしました。画面の右上（または下）に出た「' + NAME + '」を開いてください。安全確認の表示が出たら、数秒待つと保存されます。');
                });
              }).catch(function() {
                busy = false;
                up();
                say('インターネットにつながらないようです。もう一度押してください。', true)
              });
            }
            a.addEventListener('click', go);
            document.getElementById('tsrS1').classList.add('on');
            up();
          })();
        </script>
      </div>
      <!-- ▲▲ リモートサポート（ここまで） ▲▲ -->

      <!-- <img src="<//?php echo esc_url(get_template_directory_uri() . '/img/remote/teamviewer.png'); ?>" alt="" width="900" height="652" loading="lazy" decoding="async">
      <a class="btn_link" href="https://download.teamviewer.com/download/TeamViewerQS.exe">こちらからダウンロードできます</a> -->
    </div>
  </section>
</main>

<?php get_footer(); ?>