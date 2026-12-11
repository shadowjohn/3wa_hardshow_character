<?php
  require dirname(__DIR__, 3) . '/inc/config.php';
  $include_mode = "bootstrap5";
  require "{$base_dir}/html.php";
  require "{$base_dir}/head.php";
?>
<title>罕見寶｜3WA 罕用字網頁字型</title>
<link rel="stylesheet" href="hardshow.css">
<?php
  require "{$base_dir}/head_end.php";
  require "{$base_dir}/body.php";
  require "{$base_dir}/top.php";
?>
<main class="container py-5" style="max-width: 58rem">
  <header class="mb-4">
    <h1 class="display-5 fw-bold">罕見寶</h1>
    <p class="lead mb-1">一個 CSS、一個 class，讓網頁上的罕用字現形。</p>
    <p class="text-body-secondary mb-0">不用裝字型、不靠 JavaScript。字還是文字，可以選取和複製。</p>
  </header>
  <section aria-labelledby="examples" class="mb-5">
    <h2 id="examples" class="h4 mb-3">字形展示</h2>
    <div class="row g-3">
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
      <div class="col-6 col-md-4">
        <div class="border rounded-3 p-3 text-center h-100">
          <div class="hardshow display-4 lh-sm" data-code="<?=dechex($cp)?>">&#x<?=dechex($cp)?>;</div>
          <code>U+<?=strtoupper(dechex($cp))?></code>
          <div class="small text-body-secondary"><?=$description?></div>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </section>
  <section aria-labelledby="quick" class="mb-5">
    <h2 id="quick" class="h4">快速使用</h2>
    <p>在 <code>&lt;head&gt;</code> 引入樣式，再把 <code>hardshow</code> 加在罕字上。也可以套在整段，只有支援清單內的字會用到補充字型。</p>
    <pre class="bg-body-tertiary border rounded-3 p-3"><code>&lt;link rel="stylesheet" href="/demo/htm/hardshow_character/hardshow.css"&gt;
&lt;span class="hardshow"&gt;&amp;#xF91E1;&lt;/span&gt;</code></pre>
    <p class="mb-0">不確定編輯器能不能貼入造字時，寫十六進位字元參照最方便；例如 <code>&amp;#xF91E1;</code>。<code>12-6170</code> 是 CNS 編號，要先查到對應的 Unicode 字碼，不能直接貼編號。</p>
  </section>
  <footer class="border-top pt-3 small text-body-secondary">
    字型來源：數位發展部，<a href="https://www.cns11643.gov.tw/">CNS11643 中文標準交換碼全字庫</a>（正宋體，轉為 WOFF2 子集）。
    <a href="https://www.cns11643.gov.tw/wordView.jsp?ID=811376">12-6170 字形資料</a> · <a href="font-license.txt">字型授權與來源</a>
  </footer>
</main>
</body>
</html>