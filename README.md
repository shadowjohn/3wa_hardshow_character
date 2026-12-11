# 罕見寶 · 3WA Hardshow

一個 CSS、一個 class。瀏覽器自行下載需要的 WOFF2，不用 JavaScript 或安裝全字庫。

~~~html
<link rel="stylesheet" href="./hardshow.css">
<span class="hardshow">󹇡</span>
<!-- 或是 -->
<span class="hardshow">&#xF91E1;</span>
~~~

兩個 span 擇一即可。頁面用 UTF-8，直接貼字或使用十六進位 HTML 字元參照，瀏覽器都會顯示同一個字。

從 GitHub 下載後，把 hardshow.css、fonts/ 和 font-license.txt 一起放到自己的網站。若 HTML 與 CSS 在同一目錄，上面的相對路徑不用改；不需要連 3wa，也不使用 3wa 當 CDN。

在下載的資料夾執行 python -m http.server 8000 --bind 127.0.0.1，再開 http://127.0.0.1:8000/example.html，即可試用純 HTML 範例。基本顯示與試字無需 PHP、JavaScript 或 3wa 網路連線；「加入 200 字」使用本機的 try-more.js。

[純 HTML 範例](example.html) · [罕見寶展示頁](https://3wa.tw/demo/htm/hardshow_character/) · [罕見娘設計與提示詞](avatar_prompt.md)

- 可用在 span、div；中文基本區不換成補字字形。整段可用 CSS 變數 --hardshow-fallback 指定平常字體。
- 12-6170 是 CNS 編號，須先查到 Unicode U+F91E1。此為全字庫私用區對應，不保證在未載入本字型的其他系統得到同一字形。
- 支援範圍以 hardshow.css 的 unicode-range 為準，不包含來源字型沒有的字。
- index.php 是 3WA 的 sample.php 版型範例，須放在 /demo/htm/hardshow_character/；CSS 和 fonts/ 可獨立搬到其他站。原本的 ebas927.ttf 是小篆，不是這套補字來源。

## 重新產製

1. 從 [全字庫](https://www.cns11643.gov.tw/opendata/Fonts_Sung.zip) 取得正宋體三支 TTF。
2. 安裝 Python 套件：python -m pip install fonttools==4.58.0 brotli==1.2.1。
3. 執行：

~~~sh
python build-hardshow.py --out ./output TW-Sung-98_1.ttf TW-Sung-Ext-B-98_1.ttf TW-Sung-Plus-98_1.ttf
~~~

同時保留 font-license.txt。換版時先更新 fonts/ 再更新 CSS；檔名含內容雜湊，容許舊版快取平滑過渡。

字型來源：數位發展部，[CNS11643 中文標準交換碼全字庫](https://www.cns11643.gov.tw/)。詳細著作權與 OFL 1.1 見 [font-license.txt](font-license.txt)。

製作：阿寶（dots）｜點子：羽山