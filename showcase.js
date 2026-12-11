(() => {
  const button = document.getElementById('hs-copy');
  const snippet = document.getElementById('hs-snippet');
  const status = document.getElementById('hs-status');
  if (!button || !snippet || !status) return;
  button.hidden = false;
  button.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(snippet.textContent);
      status.textContent = '已複製 HTML 範例。';
    } catch {
      const selection = window.getSelection();
      if (selection) {
        const range = document.createRange();
        range.selectNodeContents(snippet);
        selection.removeAllRanges();
        selection.addRange(range);
      }
      status.textContent = '無法直接寫入剪貼簿，請手動複製程式碼。';
    }
  });
})();