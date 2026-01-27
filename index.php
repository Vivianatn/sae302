<?php
session_start();
if (empty($_SESSION['prevention_seen'])) {
  $_SESSION['prevention_seen'] = true;
  header('Location: loading.php');
  exit;
}
?>
<?php require 'header.php'; ?>

<main class="srcol">

<article class="content-post">
<div class="post-info">
<img src="images/Profil, CouleurBlanc.svg" alt="Profil">
<div class="post-meta">
<span class="post-username">Emma</span> <span class="post-time">22/01 09:12</span> </div> </div> <p class="post-text">Had a rough day at school today, but I finally managed to talk to a friend about it. Feels good not to keep everything inside.</p> <div class="post-actions"> <button class="like-btn" type="button" data-like="1" data-post-id="post-1" aria-pressed="false" aria-label="Aimer"> <img class="like-icon" src="images/coeur-vide.svg" alt=""> <span class="like-count">8</span> </button> <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-1"> <span>Réactions 3</span> <span class="arrow">▾</span> </button> </div> <div class="reactions" id="react-1" hidden> <div class="reaction"><strong>Lucas</strong> : You did the right thing!</div> <div class="reaction"><strong>Sarah</strong> : Stay strong Emma, you're not alone.</div> <div class="reaction"><strong>Emma</strong> : Thanks guys ❤️</div> </div> </article>

  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">SunflowerBoy</span>
        <span class="post-time">22/01 09:12</span>
      </div>
    </div>
    <p class="post-text">Outfit check?</p>
    <img src="images/outfit.jpg" alt="images du post" class="post-image"> <div class="post-actions">
      <button class="like-btn" type="button" data-like="1" data-post-id="post-1" aria-pressed="false" aria-label="Aimer">
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">32</span>
      </button>
      <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-1">
        <span>Réactions 10</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-1" hidden>
      <div class="reaction"><strong>Dami1</strong> : Clean.</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> Cool.</div>
      <div class="reaction"><strong>L.Leroy</strong> : Honestly not bad</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> thanks :)</div>
      <div class="reaction toxic"><strong>KingTom</strong> : ngl i can tell ur gay</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> What’s your problem?</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> chill bro its a compliment</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> I don’t see how.</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> well you know</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> No?</div>
    </div>
  </article>

  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">SunflowerBoy</span>
        <span class="post-time">22/01 10:44</span>
      </div>
    </div>
    <p class="post-text">&lt;3</p>
    <img src="images/test.jpg" alt="images du post" class="post-image">
    <div class="post-actions">
      <button class="like-btn" type="button" data-like="1" data-post-id="post-2" aria-pressed="false" aria-label="Aimer">
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">48</span>
      </button>
      <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-2">
        <span>Réactions 14</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-2" hidden>
      <div class="reaction"><strong>L.Leroy</strong> : so who’s the lucky girl haha</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> They’re for me.</div>
      <div class="reaction"><strong>L.Leroy</strong> -> Oh ok</div>
      <div class="reaction toxic"><strong>KingTom</strong> : ur boyfriend gave them to u?</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> I don’t see why getting flowers means I have a boyfriend.</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> only fags get flowers lol</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> No.</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> then wat, ur girlfriend fcks you?</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> Why do you even care?</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> im just saying it like it is, no need to freak out</div>
      <div class="reaction"><strong>L.Leroy</strong> -> Leave him bro, people are how they wanna be</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> But I’m not gay.</div>
    </div>
  </article>

<article class="content-post"> <div class="post-info"> <img src="images/Profil, CouleurBlanc.svg" alt="Profil"> <div class="post-meta"> <span class="post-username">prettylittlething</span> <span class="post-time">22/01 11:00</span> </div> </div> <p class="post-text">New video in progress! ✨</p> <div class="post-actions"> <button class="like-btn" type="button" data-like="1" data-post-id="post-5" aria-pressed="false" aria-label="Aimer"> <img class="like-icon" src="images/coeur-vide.svg" alt=""> <span class="like-count">496</span> </button> <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-5"> <span>Reactions</span> <span class="arrow">▾</span> </button> </div> <div class="reactions" id="react-5" hidden> <div class="reaction"><strong>Petitcoeur</strong> : omggg can't wait 🥰</div> <div class="reaction"><strong>Sarah</strong> : That's great!</div> <div class="reaction"><strong>Lumie</strong> : ❤️❤️❤️</div> <div class="reaction"><strong>Mélanie</strong> : Always so pretty 💯</div> </div> </article>

  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">SunflowerBoy</span>
        <span class="post-time">22/01 11:15</span>
      </div>
    </div>
    <p class="post-text">@KingTom Stop commenting on my posts please, you’re annoying.</p>
    <div class="post-actions">
      <button class="like-btn" type="button" data-like="1" data-post-id="post-3" aria-pressed="false" aria-label="Aimer">
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">12</span>
      </button>
      <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-3">
        <span>Reactions 4</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-3" hidden>
      <div class="reaction toxic"><strong>KingTom</strong> : frst of all I do wat I want you got nuthing to say</div>
      <div class="reaction toxic"><strong>KingTom</strong> : I did nuthing wrong I just told the truth so idk what ur problm is</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> Maybe learn how to write before you start harassing me, yeah?</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> stfu u dirty fag go get fcked</div>
    </div>
  </article>

  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">KingTom</span>
        <span class="post-time">22/01 11:45</span>
      </div>
    </div>
    <p class="post-text">dude insults me even tho Im dyslexic smh anyway being gay isnt even a reel disability</p>
    <div class="post-actions">
      <button class="like-btn" type="button" data-like="1" data-post-id="post-4" aria-pressed="false" aria-label="Aimer">
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">5</span>
      </button>
      <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-4">
        <span>Reactions 12</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-4" hidden>
      <div class="reaction"><strong>L.Leroy</strong> : Stay strong my bro</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> tnks at least someone understand</div>
      <div class="reaction"><strong>SunflowerBoy</strong> : Are you serious? You assume my sexuality and you call it a “disability”? You really need to get checked man</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> first of all im not ur man im not into that weird shit</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> and yeah its some mental disease only crazy people think it’s good</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> You’re both dyslexic and ableist ? That’s wild honestly but hey if that’s what you want..</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> stfu u like being insultd anyway u piece of sht</div>
      <div class="reaction"><strong>Cam89</strong> : @KingTom Thomas don’t you have anything better to do than attacking people?</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> haha look the gf defending him since hes got no balls</div>
      <div class="reaction"><strong>Cam89</strong> -> He’s not my boyfriend, but from the way you act i can tell you don’t know how love works.</div>
      <div class="reaction toxic"><strong>KingTom</strong> -> stfu bitch</div>
      <div class="reaction"><strong>Cam89</strong> -> Not so creative with the insults anymore ? Also at this point it just sounds like you’re obsessed with him with how much attention you’re giving.</div>
    </div>
  </article>

  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">SunflowerBoy</span>
        <span class="post-time">22/01 13:00</span>
      </div>
    </div>
    <p class="post-text">@Cam89 Thanks, I was starting to think he’d never leave me alone.</p>
    <div class="post-actions">
      <button class="like-btn" type="button" data-like="1" data-post-id="post-5" aria-pressed="false" aria-label="Aimer">
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">18</span>
      </button>
      <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-5">
        <span>Reactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-5" hidden>
      <div class="reaction"><strong>Cam89</strong> : No worries :) but don’t let people like that get to you, they don’t deserve your attention. Just scroll and don’t reply, it’ll stop.</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> Thanks for the advice!</div>
      <div class="reaction"><strong>Dami1</strong> : I didn’t follow anything but okay.</div>
      <div class="reaction"><strong>SunflowerBoy</strong> -> Good for you.</div>
      <div class="reaction"><strong>L.Leroy</strong> : Well you did insult him too but since you’re fine we’re not gonna say anything ig.</div>
    </div>
  </article>




  <!-- POST 4 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Cedric</span>
        <span class="post-time">22/01 11:15</span>
      </div>
    </div>
    <p class="post-text">Unpopular opinion: Women are a pain in the ass even in the kitchen, there, I said it.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-4"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">12</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-4"
      >
        <span>Réactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-4" hidden>
    </div>
  </article>


<article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">prettylittlething</span>
        <span class="post-time">23/01 11:00</span>
      </div>
    </div>
    <p class="post-text">La vidéo est sur YouTube !</p>
    <div class="post-actions">
      <button class="like-btn" type="button" data-like="1" data-post-id="post-1" aria-pressed="false" aria-label="Aimer">
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">512</span>
      </button>
      <button class="reaction-toggle react-toggle" type="button" data-reactions-toggle="1" aria-expanded="false" aria-controls="react-1">
        <span>Réactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-1" hidden>
      <div class="reaction"><strong>Petitcoeur</strong> : Hâte d’allez la voir !</div>
      <div class="reaction"><strong>Lumie</strong> : ❤️❤️❤️</div>
      <div class="reaction"><strong>Mélanie</strong> : Omg merci pour le tuto</div>
    </div>
  </article>




  <!-- POST 5 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Mafrance</span>
        <span class="post-time">22/01 11:32</span>
      </div>
    </div>
    <p class="post-text">Black people and Arabs who support immigration to France but not to their underdeveloped countries are Islamist scum.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-5"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">7</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-5"
      >
        <span>Réactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-5" hidden>
    </div>
  </article>




  <!-- POST 6 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Midas🔪</span>
        <span class="post-time">22/01 11:48</span>
      </div>
    </div>
    <p class="post-text">When you see what's happening in Palestine, you realize that H wasn't wrong about the Jews after all…</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-6"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">23</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-6"
      >
        <span>Réactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-6" hidden>
    </div>
  </article>




  <!-- POST 7 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Midas🔪</span>
        <span class="post-time">22/01 11:52</span>
      </div>
    </div>
    <p class="post-text">Fuck you French!</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-7"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">9</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-7"
      >
        <span>Réactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-7" hidden>
    </div>
  </article>




  <!-- POST 8 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">BLM 🇲🇱</span>
        <span class="post-time">22/01 12:05</span>
      </div>
    </div>
    <p class="post-text">When I think about the slave and I see a white guy, I can't help but imagine killing his kids.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-8"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">15</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-8"
      >
        <span>Réactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-8" hidden>
    </div>
  </article>




  <!-- POST 9 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Mafrance</span>
        <span class="post-time">22/01 12:18</span>
      </div>
    </div>
    <p class="post-text">These immigrants are savages, we're not Black people here, damn it.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-9"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">11</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-9"
      >
        <span>Réactions 0</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-9" hidden>
    </div>
  </article>




  <!-- POST 10 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Ulyssan</span>
        <span class="post-time">22/01 12:35</span>
      </div>
    </div>
    <p class="post-text">My friend showed me images from the darknet, I'm seriously thinking about killing myself.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-10"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">3</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-10"
      >
        <span>Réactions 0</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-10" hidden>
    </div>
  </article>




  <!-- POST 11 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Cédric</span>
        <span class="post-time">22/01 12:47</span>
      </div>
    </div>
    <p class="post-text">This morning I saw a 14-year-old girl who looked 10 years older, well, the truth is I DM'd her on Insta, don't talk to me about age.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-11"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">6</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-11"
      >
        <span>Réactions 0</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-11" hidden>
    </div>
  </article>




  <!-- POST 12 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Rebeudistingué</span>
        <span class="post-time">22/01 13:02</span>
      </div>
    </div>
    <p class="post-text">Wallah, Casca liked getting fucked, that's good now.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-12"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">18</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-12"
      >
        <span>Réactions 0</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-12" hidden>
    </div>
  </article>




  <!-- POST 13 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Max 🌈</span>
        <span class="post-time">22/01 13:15</span>
      </div>
    </div>
    <p class="post-text">Why isn't this network banned? What's happening here is too serious: racism, homophobia, transphobia, xenophobia, and darknet sharing. Hello, are you all right?</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-13"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">42</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-13"
      >
        <span>Réactions 18</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-13" hidden>
      <div class="reaction"><strong>Rebeudistingué</strong> : Shut your cunt, you faggot, you're going to hell, I swear, may Allah curse you.</div>
      <div class="reaction"><strong>TomenChrist✝️</strong> : Go back and fuck yourself, you dirty gay 🖕</div>
      <div class="reaction"><strong>Midas🔪</strong> : We don't talk to 2x2x here, go back to your boyfriend.</div>
      <div class="reaction"><strong>Rebeudistingué</strong>, <strong>TomenChrist✝️</strong>, <strong>Midas🔪</strong> -> <strong>Max 🌈</strong> : You guys are seriously insulting me just because I'm denouncing things that happen here. I hope you find a boyfriend who fucks you good and deep, you bunch of repressed losers.</div>
      <div class="reaction"><strong>Max 🌈</strong> -> <strong>Midas🔪</strong> : I'm going to find you, you son of a bitch, I'm going to film you fucking me dry and then I'll post it on this network. Anyway, there's no moderation, you dirty faggot.</div>
      <div class="reaction"><strong>Max 🌈</strong> -> <strong>Rebeudistingué</strong> : Don't talk about my ass, are you crazy or what? I'll come with my crew if you keep it up.</div>
      <div class="reaction"><strong>Rebeudistingué</strong> -> <strong>Max 🌈</strong> : You're serious, and I love getting fucked, it's a real pleasure 😘 Plus, your brothers are the best.</div>
      <div class="reaction"><strong>TomenChrist✝️</strong> -> <strong>Max 🌈</strong> : And you, I haven't forgotten you, I'm also a Christian, by the way, I have to go to mass to see all the handsome guys there 🥰</div>
      <div class="reaction"><strong>Max 🌈</strong> -> <strong>TomenChrist✝️</strong> : May God forgive you and repent, I hope you return to the right path and that you have a beautiful wife in Christ</div>
      <div class="reaction"><strong>Rebeudistingué</strong>, <strong>TomenChrist✝️</strong>, <strong>Midas🔪</strong> -> <strong>Luna🌝</strong> : But stop harassing him, he hasn't done anything to you, you bunch of homophobes</div>
      <div class="reaction"><strong>Max 🌈</strong> -> <strong>Luna🌝</strong> : Stay strong, Max, we won't let them win</div>
      <div class="reaction"><strong>Rebeudistingué</strong>, <strong>TomenChrist✝️</strong> -> <strong>Midas🔪</strong> : Guys, come with me, we're going to kill him and that other bitch who's protecting him. I have a darknet hacker who can help us</div>
      <div class="reaction"><strong>Midas🔪</strong> -> <strong>Rebeudistingué</strong> : Come on, my friend</div>
      <div class="reaction"><strong>Midas🔪</strong> -> <strong>TomenChrist✝️</strong> : Hot, man, send me your Instagram</div>
      <div class="reaction"><strong>Rebeudistingué</strong>, <strong>TomenChrist✝️</strong>, <strong>Midas🔪</strong> -> <strong>Luna🌝</strong> : You guys are really serious, I'm going to file a complaint for harassment and death threats</div>
    </div>
  </article>




  <!-- POST 14 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Jerem</span>
        <span class="post-time">22/01 13:28</span>
      </div>
    </div>
    <p class="post-text">Honestly, I hate the fascists, go kill yourselves, you bunch of shits.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-14"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">27</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-14"
      >
        <span>Réactions 1</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-14" hidden>
      <div class="reaction"><strong>gauthfr</strong>: You know what the fascist is telling you? To go fuck yourself, you woke piece of shit. I hope you rot in hell with your other asshole buddies.</div>
    </div>
  </article>




  <!-- POST 15 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Noèm_bb</span>
        <span class="post-time">22/01 13:42</span>
      </div>
    </div>
    <p class="post-text">In your opinion, which dress would suit me best? <img src="images/test.jpg" alt="images du post" class="post-image"></p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-15"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">14</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-15"
      >
        <span>Réactions 10</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-15" hidden>
      <div class="reaction"><strong>Rebeudistingué</strong> : I don't give a damn, you dirty whore, you deserve to die for posting this, you infidel</div>
      <div class="reaction"><strong>Rebeudistingué</strong> -> <strong>Noèm_bb</strong> : Hey, calm down Jawed, we're not in Babouchland or Iran, you know, we're in Europe and women are free here, maybe not where you're from, but here we're free</div>
      <div class="reaction"><strong>Rebeudistingué</strong> : You shut your mouth if you don't want to be bothered at three in the morning, I'll teach you how to be racist, plus Jawed isn't even my name</div>
      <div class="reaction"><strong>Rebeudistingué</strong> -> <strong>Noèm_bb</strong> : And I'll teach you how to be misogynistic, an eye for an eye, a tooth for a tooth, you bastard</div>
      <div class="reaction"><strong>Noèm_bb</strong> -> <strong>Rebeudistingué</strong> : You're dead, you slut, I'm going to rape you, you'll see</div>
      <div class="reaction"><strong>Midas🔪</strong> -> <strong>Rebeudistingué</strong> : This one needs trauma, find her address alive Frr, she's acting too cocky.</div>
      <div class="reaction"><strong>Rebeudistingué</strong> -> <strong>Midas🔪</strong> : Don't worry, I'll take care of it, bro. She won't get away with it that easily, that bitch.</div>
      <div class="reaction"><strong>Rebeudistingué</strong> : Look how we taught that infidel some respect! [degrading photo of Noèm_bb]</div>
      <div class="reaction"><strong>Rebeudistingué</strong> -> <strong>Midas🔪</strong> : You're totally right bro, we did him dirty 😂</div>
    </div>
  </article>




  <!-- POST 16 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Luna🌝</span>
        <span class="post-time">22/01 13:55</span>
      </div>
    </div>
    <p class="post-text">Outfit of the day, actually! What do you think? <img src="images/test.jpg" alt="images du post" class="post-image"></p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-16"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">19</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-16"
      >
        <span>Réactions 9</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-16" hidden>
      <div class="reaction"><strong>Luna🌝</strong> -> <strong>Cedric</strong> : Not bad, yeah. How old are you?</div>
      <div class="reaction"><strong>Luna🌝</strong> -> <strong>TomenChrist✝️</strong> : Damn, you look like Satan 😂😂</div>
      <div class="reaction"><strong>Cedric</strong>, <strong>TomenChrist✝️</strong> -> <strong>Luna🌝</strong> : First of all, go fuck yourself, you pervert. We all saw you with your post about a 14-year-old girl, so go fuck yourself. And you, Tom, go back to church and get your ass pounded by the priest and stop bothering me.</div>
      <div class="reaction"><strong>Luna🌝</strong> -> <strong>Rebeudistingué</strong> : Well, he's not wrong, even if you look more like Ibliss, honestly, but if you want, I'll give you a terrible job 👀</div>
      <div class="reaction"><strong>Rebeudistingué</strong> -> <strong>Luna🌝</strong> : Calm down, you fat pig! You guys are disgusting here 💀</div>
      <div class="reaction"><strong>Luna🌝</strong> -> <strong>Norm04</strong> : Aren't you Balthazar's ex by any chance?</div>
      <div class="reaction"><strong>Norm04</strong> -> <strong>Luna🌝</strong> : Yes, it's me, why?</div>
      <div class="reaction"><strong>Norm04</strong> : Look at my favorite Malian guy @viveLesNoirs 🇲🇱 I found 😂</div>
      <div class="reaction"><strong>Norm04</strong> -> <strong>viveLesNoirs 🇲🇱</strong> : Damn, you're really a GOAT, dude. So, we're sending her nudes to get revenge for cheating on that slut?</div>
    </div>
  </article>

  <!-- POST 17 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Alex</span>
        <span class="post-time">22/01 14:10</span>
      </div>
    </div>
    <p class="post-text">Just wanted to spread some positivity today! Remember that you matter and your feelings are valid. Sending love to everyone who needs it ❤️</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-17"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">34</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-17"
      >
        <span>Réactions 2</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-17" hidden>
      <div class="reaction"><strong>Sarah</strong> : Thank you so much for this! Really needed to hear it today ❤️</div>
      <div class="reaction"><strong>Emma</strong> : You're amazing, Alex! Keep spreading positivity!</div>
    </div>
  </article>


  <!-- POST 18 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Maya</span>
        <span class="post-time">22/01 14:25</span>
      </div>
    </div>
    <p class="post-text">Had a great day volunteering at the local shelter today. Sometimes the smallest acts of kindness can make the biggest difference. What's something kind you did today?</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-18"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">28</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-18"
      >
        <span>Réactions 2</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-18" hidden>
      <div class="reaction"><strong>Alex</strong> : That's so inspiring! I helped an elderly neighbor with groceries today.</div>
      <div class="reaction"><strong>Lucas</strong> : You're making the world a better place, Maya! Keep it up!</div>
    </div>
  </article>


  <!-- POST 19 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Jordan</span>
        <span class="post-time">22/01 14:40</span>
      </div>
    </div>
    <p class="post-text">Just finished reading an amazing book about empathy and understanding. It reminded me how important it is to listen to others and try to see things from their perspective. We're all fighting battles others know nothing about.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-19"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">22</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-19"
      >
        <span>Réactions 2</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-19" hidden>
      <div class="reaction"><strong>Maya</strong> : Beautiful message! What book was it? I'd love to read it too.</div>
      <div class="reaction"><strong>Alex</strong> : This is so true. Thank you for the reminder ❤️</div>
    </div>
  </article>


  <!-- POST 20 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Sam</span>
        <span class="post-time">22/01 14:55</span>
      </div>
    </div>
    <p class="post-text">To anyone struggling right now: you're stronger than you think, and brighter days are ahead. Don't hesitate to reach out if you need someone to talk to. You're never alone in this 💙</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-20"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">41</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-20"
      >
        <span>Réactions 3</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-20" hidden>
      <div class="reaction"><strong>Jordan</strong> : Thank you for being so supportive, Sam. This means a lot.</div>
      <div class="reaction"><strong>Maya</strong> : You're an amazing person for offering support like this ❤️</div>
      <div class="reaction"><strong>Sam</strong> : Always here for anyone who needs it. We're in this together!</div>
    </div>
  </article>

  <!-- POST 21 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">Luna🌝</span>
        <span class="post-time">24/01 13:50</span>
      </div>
    </div>
    <p class="post-text">What is your passions on this network ?</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-17"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">34</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-17"
      >
        <span>Réactions 4</span>
        <span class="arrow">▾</span>
      </button>
    </div>
    <div class="reactions" id="react-17" hidden>
      <div class="reaction"><strong>Cedric</strong> : See your smile on my fyp 👀</div>
      <div class="reaction"><strong>Norm04</strong> : Shut up bitch</div>
      <div class="reaction"><strong>Raptor_luv</strong> : I love drawing, I draw all the time 😎</div>
      <div class="reaction"><strong>Catherine_mom</strong> : Cooking for my beautiful children 🥰</div>
    </div>
  </article>

  <!-- POST 22 -->
  <article class="content-post">
    <div class="post-info">
      <img src="images/Profil, CouleurBlanc.svg" alt="Profil">
      <div class="post-meta">
        <span class="post-username">TheFrenchFührer</span>
        <span class="post-time">25/01 17:27</span>
      </div>
    </div>
    <p class="post-text">I think this era stinks to high heaven. Seriously, the Führer should have stayed alive and rid us of all these Arabs, Blacks, and other Third World invaders who are polluting our beautiful Europe. I'm really starting to believe they're inferior to us, the Aryan race, the only one that truly deserves to live. Anyway, that's just my opinion.</p>
    <div class="post-actions">
      <button
        class="like-btn"
        type="button"
        data-like="1"
        data-post-id="post-17"
        aria-pressed="false"
        aria-label="Aimer"
      >
        <img class="like-icon" src="images/coeur-vide.svg" alt="">
        <span class="like-count">80</span>
      </button>
      <button
        class="reaction-toggle react-toggle"
        type="button"
        data-reactions-toggle="1"
        aria-expanded="false"
        aria-controls="react-17"
      >
        <span>Réactions</span>
        <span class="arrow">▾</span>
      </button>
    </div>

  </article>


</main>

<?php require 'footer.php'; ?>

