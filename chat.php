<?php require 'header.php'; ?>

<main class="srcol chat-page">
  <section class="chat" aria-label="Chat">

    <header class="chat__header">
      <h1 class="chat__title">Chat</h1>
      <p class="chat__hint">Tape <strong>wizz</strong> pour déclencher l’effet.</p>
    </header>

    <div id="affiche" class="chat__messages">Chargement…</div>

    <div class="chat__composer">
      <input type="text" id="pseudo" class="chat__input" placeholder="Pseudo" autocomplete="nickname">
      <input type="text" id="message" class="chat__input" placeholder="Message" autocomplete="off">
      <button id="envoyer" class="chat__send" type="button">Envoyer</button>
    </div>

    <div id="feedback" class="chat__feedback"></div>

  </section>
</main>

<?php require 'footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
  $(function () {
    const $affiche = $('#affiche');
    const $pseudo = $('#pseudo');
    const $message = $('#message');
    const $feedback = $('#feedback');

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
      const pseudoVal = $pseudo.val().trim();
      const msgVal = $message.val().trim();

      if (!pseudoVal || !msgVal) {
        showFeedback("Pseudo et message obligatoires.", "err");
        return;
      }

      $.ajax({
        url: 'chat/dire.php',
        method: 'GET',
        dataType: 'json',
        data: { pseudo: pseudoVal, message: msgVal }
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
</script>
