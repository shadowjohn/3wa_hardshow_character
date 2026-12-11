(() => {
  const editor = document.getElementById('hs-editor');
  const button = document.getElementById('hs-load-samples');
  const bank = document.getElementById('hs-sample-bank');
  const status = document.getElementById('hs-load-status');
  if (!editor || !button || !bank || !status) return;
  button.hidden = false;
  button.addEventListener('click', () => {
    if (button.disabled) return;
    const separator = editor.textContent.trim() ? '\n\n' : '';
    editor.append(document.createTextNode(separator + bank.content.textContent.trim()));
    button.disabled = true;
    status.textContent = '已加入 200 個罕字。';
  });
})();
