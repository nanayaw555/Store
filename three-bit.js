(() => {
  const css = document.createElement('link');
  css.rel = 'stylesheet';
  css.href = '/assets/three-bit.css';
  document.head.appendChild(css);

  const root = document.createElement('div');
  root.id = 'three-bit-widget';
  root.innerHTML = `
    <button class="tb-launch" type="button" aria-label="Open 3-Bit support chat">3-Bit <span>●</span></button>
    <section class="tb-panel" hidden aria-label="3-Bit support chat">
      <header><div><strong>3-Bit Assistant</strong><small>ICEMAN STORE support</small></div><button class="tb-close" type="button" aria-label="Close chat">×</button></header>
      <div class="tb-messages" aria-live="polite"><p class="tb-bot">Hi! I'm 3-Bit. Ask me about buying, selling, MoMo payments, or orders.</p></div>
      <form class="tb-form"><input maxlength="600" autocomplete="off" placeholder="Type your question..." aria-label="Your message" required><button type="submit">Send</button></form>
      <small class="tb-note">Never share passwords, PINs, or OTPs. Payments require admin verification.</small>
    </section>`;
  document.body.appendChild(root);

  const panel = root.querySelector('.tb-panel');
  const messages = root.querySelector('.tb-messages');
  const form = root.querySelector('.tb-form');
  const input = form.querySelector('input');
  let csrf = '';

  root.querySelector('.tb-launch').addEventListener('click', async () => {
    panel.hidden = !panel.hidden;
    if (!panel.hidden && !csrf) {
      try {
        const r = await fetch('/three-bit.php', {credentials: 'same-origin'});
        const j = await r.json();
        csrf = j.csrf || '';
      } catch (_) {
        addMessage('Could not connect. Please refresh and try again.', 'bot');
      }
    }
  });
  root.querySelector('.tb-close').addEventListener('click', () => panel.hidden = true);

  function addMessage(text, who) {
    const p = document.createElement('p');
    p.className = who === 'user' ? 'tb-user' : 'tb-bot';
    p.textContent = text;
    messages.appendChild(p);
    messages.scrollTop = messages.scrollHeight;
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const message = input.value.trim();
    if (!message) return;
    addMessage(message, 'user');
    input.value = '';
    const send = form.querySelector('button');
    send.disabled = true;
    try {
      if (!csrf) {
        const init = await fetch('/three-bit.php', {credentials: 'same-origin'});
        csrf = (await init.json()).csrf || '';
      }
      const response = await fetch('/three-bit.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {'Content-Type': 'application/json', 'X-CSRF-Token': csrf},
        body: JSON.stringify({message})
      });
      const result = await response.json();
      addMessage(result.reply || result.error || 'Sorry, something went wrong.', 'bot');
    } catch (_) {
      addMessage('Connection problem. Please try again.', 'bot');
    } finally {
      send.disabled = false;
      input.focus();
    }
  });
})();
