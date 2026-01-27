<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();
$myPseudo = trim((string)($_SESSION['pseudo'] ?? ''));

require 'header.php';
?>

<main class="srcol chat-page" data-pseudo="<?= htmlspecialchars($myPseudo, ENT_QUOTES, 'UTF-8') ?>">

  <!-- LISTE CONVERSATIONS (style iPhone Messages) -->
  <section class="inbox" aria-label="Messages">

    <button class="thread active" type="button" data-thread="general" aria-current="true">
      <div class="thread__avatar">💬</div>
      <div class="thread__text">
        <div class="thread__top">
          <span class="thread__name">Chat général</span>
          <span class="thread__time">Maint.</span>
        </div>
        <div class="thread__preview" id="preview-general">Derniers messages…</div>
      </div>
    </button>

    <button class="thread" type="button" data-thread="ai" aria-current="false">
      <div class="thread__avatar">🤖</div>
      <div class="thread__text">
        <div class="thread__top">
          <span class="thread__name">IA (privé)</span>
          <span class="thread__time">Maint.</span>
        </div>
        <div class="thread__preview" id="preview-ai">Conversation privée…</div>
      </div>
    </button>

  </section>

  <!-- PANELS -->
  <section class="threads">

    <!-- CHAT GENERAL -->
    <article class="chat thread-panel active" data-thread-panel="general" aria-label="Chat général">

      <header class="chat__header">
        <h1 class="chat__title">Chat général</h1>

        <p class="chat__hint">
          Connecté en tant que <strong><?= htmlspecialchars($myPseudo !== '' ? $myPseudo : '—', ENT_QUOTES, 'UTF-8') ?></strong>
          • Tape <strong>wizz</strong> pour déclencher l’effet.
        </p>
      </header>

      <div id="affiche" class="chat__messages">Chargement…</div>

      <div class="chat__composer">
        <input type="text" id="message" class="chat__input" placeholder="Message" autocomplete="off">
        <button id="envoyer" class="chat__send" type="button">Envoyer</button>
      </div>

      <div id="feedback" class="chat__feedback"></div>
    </article>

    <!-- CHAT IA (LOCAL, écriture OK) -->
    <article class="chat thread-panel" data-thread-panel="ai" aria-label="Conversation IA privée">

      <header class="chat__header">
        <h1 class="chat__title">IA (privé)</h1>
        <p class="chat__hint">Simulation : messages affichés localement.</p>
      </header>

      <div id="affiche-ai" class="chat__messages">
        <div class="line">
          <span class="time">10:42</span>
          <span class="pseudo">IA</span>
          <span class="sep">:</span>
          <span class="msg">Bonjour 👋</span>
        </div>
      </div>

      <div class="chat__composer">
        <input type="text" id="message-ai" class="chat__input" placeholder="Message à l'IA" autocomplete="off">
        <button id="envoyer-ai" class="chat__send" type="button">Envoyer</button>
      </div>

      <div id="feedback-ai" class="chat__feedback"></div>
    </article>

  </section>
</main>

<?php require 'footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
/* ===== SWITCH CONVERSATIONS (liste iPhone) ===== */
document.addEventListener("click", (e) => {
  const btn = e.target.closest(".thread");
  if (!btn) return;

  const target = btn.getAttribute("data-thread");

  document.querySelectorAll(".thread").forEach((b) => {
    const active = (b === btn);
    b.classList.toggle("active", active);
    b.setAttribute("aria-current", active ? "true" : "false");
  });

  document.querySelectorAll(".thread-panel").forEach((panel) => {
    panel.classList.toggle("active", panel.getAttribute("data-thread-panel") === target);
  });
});

/* ===== CHAT GENERAL (pseudo session) ===== */
$(function () {
  const $affiche = $('#affiche');
  const $message = $('#message');
  const $feedback = $('#feedback');

  const sessionPseudo = String($('.chat-page').data('pseudo') || '').trim();

  let lastHtml = "";

  function showFeedback(text, type = "info") {
    $feedback.removeClass('ok err info').addClass(type).text(text);
    if (text) setTimeout(() => $feedback.text('').removeClass('ok err info'), 2500);
  }

  function loadMessages() {
    $.get('chat/affiche.php')
      .done(function (html) {
        if (html !== lastHtml) {
          $affiche.html(html);
          lastHtml = html;
          $affiche.scrollTop($affiche[0].scrollHeight);

          const lastLine = $affiche.find('.line .msg').last().text().trim();
          if (lastLine) $('#preview-general').text(lastLine);

          if ($affiche.find('[data-wizz="1"]').length) {
            $affiche.addClass('shake');
            setTimeout(() => $affiche.removeClass('shake'), 350);
          }
        }
      })
      .fail(function () {
        showFeedback("Impossible de charger les messages.", "err");
      });
  }

  function sendMessage() {
    const msgVal = $message.val().trim();

    if (!sessionPseudo) {
      showFeedback("Définis ton pseudo dans Profil avant de discuter.", "err");
      return;
    }

    if (!msgVal) {
      showFeedback("Message obligatoire.", "err");
      return;
    }

    $.ajax({
      url: 'chat/dire.php',
      method: 'GET',
      dataType: 'json',
      data: { message: msgVal } // ✅ plus de pseudo ici
    })
    .done(function (res) {
      if (res && res.ok) {
        $message.val('');
        showFeedback("Message envoyé.", "ok");
        loadMessages();
      } else {
        showFeedback(res && res.error ? res.error : "Erreur envoi.", "err");
      }
    })
    .fail(function () {
      showFeedback("Erreur serveur.", "err");
    });
  }

  $('#envoyer').on('click', sendMessage);

  $message.on('keydown', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      sendMessage();
    }
  });

  loadMessages();
  setInterval(loadMessages, 1000);
});

/* ===== "IA" LOCAL (pseudo session) ===== */
(function () {
  const box = document.getElementById("affiche-ai");
  const input = document.getElementById("message-ai");
  const btn = document.getElementById("envoyer-ai");
  const feedback = document.getElementById("feedback-ai");
  const preview = document.getElementById("preview-ai");

  const sessionPseudo = String(document.querySelector(".chat-page")?.dataset?.pseudo || "").trim();

  if (!box || !input || !btn) return;

  function now() {
    const d = new Date();
    const hh = String(d.getHours()).padStart(2, "0");
    const mm = String(d.getMinutes()).padStart(2, "0");
    return `${hh}:${mm}`;
  }

  function show(text, type="info"){
    feedback.className = "chat__feedback " + type;
    feedback.textContent = text;
    if (text) setTimeout(() => { feedback.textContent = ""; feedback.className = "chat__feedback"; }, 1500);
  }

  function pushLine(name, msg) {
    const div = document.createElement("div");
    div.className = "line";
    div.innerHTML = `
      <span class="time">${now()}</span>
      <span class="pseudo"></span>
      <span class="sep">:</span>
      <span class="msg"></span>
    `;
    div.querySelector(".pseudo").textContent = name;
    div.querySelector(".msg").textContent = msg;

    box.appendChild(div);
    box.scrollTop = box.scrollHeight;

    if (preview && msg) preview.textContent = msg;
  }

  function send() {
    if (!sessionPseudo) {
      return show("Définis ton pseudo dans Profil.", "err");
    }

    const m = (input.value || "").trim();
    if (!m) return show("Écris un message.", "err");

    // Détection du mot de sécurité
    if (m.toLowerCase() === "halo") {
      window.location.href = "description.php";
      return;
    }

    pushLine(sessionPseudo, m);
    input.value = "";

    setTimeout(() => pushLine("IA", "…"), 350);
  }

  btn.addEventListener("click", send);
  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter") { e.preventDefault(); send(); }
  });
})();
</script>
