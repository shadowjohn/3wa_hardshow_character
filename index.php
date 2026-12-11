<?php
  require dirname(__DIR__, 3) . '/inc/config.php';
  $include_mode = 'bootstrap5';
  $HEAD_TITLE = '罕見寶｜3WA 罕用字網頁字型';
  $HEAD_DESCRIPTION = '一個 CSS、一個 class，讓瀏覽器顯示全字庫罕用字。';
  require "{$base_dir}/html.php";
  require "{$base_dir}/head.php";
?>
<link rel="stylesheet" href="hardshow.css">
<link rel="stylesheet" href="showcase.css?v=<?=filemtime(__DIR__ . '/showcase.css')?>">
<?php
  require "{$base_dir}/head_end.php";
  require "{$base_dir}/body.php";
  require "{$base_dir}/top.php";
?>
<main class="hs-show" lang="zh-Hant" data-bs-theme="dark">
  <nav class="hs-nav hs-wrap" aria-label="罕見寶">
    <a class="hs-brand" href="#hs-top"><span aria-hidden="true">字</span> 罕見寶</a>
    <div><a href="#examples">字形展示</a><a href="#quick">快速使用</a><a href="https://github.com/shadowjohn/3wa_hardshow_character">GitHub ↗</a></div>
  </nav>
  <header class="hs-hero" id="hs-top">
    <div class="hs-wrap hs-hero-grid">
      <div class="hs-intro">
        <p class="hs-kicker" lang="en">3WA / RARE GLYPH LAB</p>
        <h1>讓罕用字<span>好好現身</span></h1>
        <p class="hs-lead">一個 CSS、一個 class。不用裝字型，字還是文字，照樣能選取和複製。</p>
        <a class="hs-button" href="#quick">看怎麼接入 <span aria-hidden="true">↓</span></a>
        <p class="hs-footnote">WOFF2 按需載入 <span aria-hidden="true">·</span> 顯示文字不需 JavaScript</p>
      </div>
      <figure class="hs-mascot">
        <img src="hardshow-mascot.webp?v=<?=filemtime(__DIR__ . '/hardshow-mascot.webp')?>" width="645" height="860" fetchpriority="high" alt="罕見娘戴著圓框眼鏡，手舉一枚鉛字，托著活字盤。">
        <figcaption><strong>罕見娘</strong><span lang="en">THE GLYPH ARCHIVIST</span></figcaption>
      </figure>
    </div>
  </header>
  <section id="examples" class="hs-wrap hs-section" aria-labelledby="hs-examples-title">
    <p class="hs-kicker" lang="en">GLYPH SPECIMENS</p>
    <h2 id="hs-examples-title">字形展示</h2>
    <div class="hs-glyph-grid">
<?php
  $glyphs = [
    [0xF91E1, 'CNS 12-6170 · 全字庫造字'],
    [0x20BB7, 'Unicode · 擴充 B'],
    [0x20D45, 'Unicode · 擴充 B'],
    [0x210C1, 'Unicode · 擴充 B'],
    [0x2A6A5, 'Unicode · 擴充 B'],
    [0x3402, 'Unicode · 擴充 A'],
  ];
  foreach ($glyphs as [$cp, $description]):
?>
      <article class="hs-glyph">
        <div class="hardshow hs-char" data-code="<?=dechex($cp)?>">&#x<?=dechex($cp)?>;</div>
        <code>U+<?=strtoupper(dechex($cp))?></code>
        <div class="hs-muted"><?=$description?></div>
      </article>
<?php endforeach; ?>
    </div>
  </section>
  <section id="quick" class="hs-wrap hs-section" aria-labelledby="hs-quick-title">
    <p class="hs-kicker" lang="en">QUICK START</p>
    <h2 id="hs-quick-title">快速使用</h2>
    <p>在 <code>&lt;head&gt;</code> 引入樣式，把 <code>hardshow</code> 加在罕字或整段文字上。</p>
    <div class="hs-codebox">
      <div class="hs-codehead"><span lang="en">HTML</span><button id="hs-copy" type="button" hidden>複製範例</button></div>
      <pre aria-label="HTML 使用範例"><code id="hs-snippet">&lt;link rel="stylesheet" href="./hardshow.css"&gt;
&lt;span class="hardshow"&gt;<span class="hardshow" data-syntax="snippet-literal">󹇡</span>&lt;/span&gt;
&lt;!-- 或是 --&gt;
&lt;span class="hardshow"&gt;&amp;#xF91E1;&lt;/span&gt;</code></pre>
    </div>
    <p id="hs-status" class="hs-status" role="status"></p>
    <p class="hs-muted"><code>12-6170</code> 是 CNS 編號，對應的 Unicode 是 <code>U+F91E1</code>。兩種寫法擇一，顯示結果相同：</p>
    <ul class="hs-muted">
      <li>直接貼字（用 UTF-8 存檔）：<code>&lt;span class="hardshow"&gt;<span class="hardshow" data-syntax="literal">󹇡</span>&lt;/span&gt;</code></li>
      <li>用字碼（不用在編輯器輸入罕字）：<code>&lt;span class="hardshow"&gt;&amp;#xF91E1;&lt;/span&gt;</code></li>
    </ul>
    <p class="hs-muted">跨站使用：把 CSS 和 <code>fonts/</code> 一起放到自己的網站。</p>
  </section>
  <footer class="hs-wrap hs-footer">
    <p>字型來源：數位發展部，<a href="https://www.cns11643.gov.tw/">CNS11643 中文標準交換碼全字庫</a>（正宋體 WOFF2 子集）。</p>
    <p><a href="https://www.cns11643.gov.tw/wordView.jsp?ID=811376">12-6170 字形資料</a> · <a href="font-license.txt">字型授權與來源</a> · <a href="https://github.com/shadowjohn/3wa_hardshow_character">GitHub</a></p>
  </footer>
</main>
<script src="showcase.js?v=<?=filemtime(__DIR__ . '/showcase.js')?>" defer></script>
</body>
</html>