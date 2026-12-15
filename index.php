<?php
// Load configuration
$config = require_once 'config.php';
$base_url = $config['base_url'];
$contact_email = $config['contact_email'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo htmlspecialchars($config['site_title']); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($config['site_description']); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;600;800&family=Hind:wght@400;500;600&family=Caveat:wght@500&display=swap" rel="stylesheet">
<style>
:root{--ink:#111;--paper:#fff;--soft:#f2f2f0;--muted:#6f6f6f;--line:#d8d8d8;--accent:#c98a10;--slab:'Roboto Slab',Georgia,serif;--sans:'Hind',system-ui,sans-serif;--hand:'Caveat',cursive}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;width:100%;background:var(--paper);color:var(--ink);font-family:var(--sans);font-size:16px;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
.frame{width:92%;margin:0 auto;border-left:1px solid var(--line);border-right:1px solid var(--line)}
.inner{width:min(880px,calc(100% - 48px));margin:0 auto}
.bar{height:72px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #999;width:100%;padding:0 24px;box-sizing:border-box}
.intro{position:fixed;inset:0;background:#fff;display:grid;place-items:center;z-index:50;transition:opacity .6s ease,visibility .6s}
.intro p{font:400 clamp(18px,2.4vw,24px)/1.35 var(--slab);color:#9a9a9a;text-align:center;margin:0;padding:0 24px}
.intro p::after{content:"_";animation:blink 1s steps(1) infinite;margin-left:2px}
.intro.gone{opacity:0;visibility:hidden}
@keyframes blink{50%{opacity:0}}

/* header */
header{position:sticky;top:0;background:#fffffff2;backdrop-filter:blur(6px);z-index:10;width:100%;border-left:1px solid #d8d8d8;border-right:1px solid #d8d8d8}
.bar{height:72px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #d8d8d8;width:100%;padding:0 32px;box-sizing:border-box;margin:0}
.name{font-size:15px;font-weight:500}
nav{display:flex;gap:26px;font-size:15px}nav a{position:relative}
nav a::after{content:"";position:absolute;left:0;right:100%;bottom:-3px;height:1.5px;background:var(--accent);transition:right .25s}
nav a:hover::after{right:0}

/* hero */
.hero{text-align:center;padding:54px 0 0}
.hero h1{font:400 clamp(36px,5.4vw,52px)/1.1 var(--slab);margin:0;letter-spacing:-.01em}
.hero .at{color:var(--accent);font-size:22px;margin:18px 0 0;letter-spacing:.02em}
.avatar{display:block;width:min(340px,78vw);height:auto;margin:27px auto 0}
.avatar-container{position:relative;display:block;width:fit-content;margin:0 auto;cursor:pointer;-webkit-tap-highlight-color:transparent}
.avatar-container:focus-visible{outline:2px solid var(--accent);outline-offset:4px;border-radius:8px}
.tooltip{position:absolute;top:-50px;left:50%;transform:translateX(-50%);background:#fff;padding:12px 16px;border-radius:12px;font-size:14px;font-weight:500;white-space:nowrap;opacity:0;visibility:hidden;transition:opacity .3s,visibility .3s;box-shadow:0 2px 8px rgba(0,0,0,.12);z-index:10;border:1px solid #d0d0d0}
.tooltip::before{content:"";position:absolute;width:8px;height:8px;background:#fff;border:1px solid #d0d0d0;border-radius:50%;bottom:-18px;left:20%;box-shadow:0 2px 8px rgba(0,0,0,.08)}
.tooltip::after{content:"";position:absolute;width:5px;height:5px;background:#fff;border:1px solid #d0d0d0;border-radius:50%;bottom:-26px;left:14%;box-shadow:0 2px 6px rgba(0,0,0,.06)}
.avatar-container:hover .tooltip{opacity:1;visibility:visible}
@media(min-width:900px){
 .hero{min-height:calc(88vh - 73px);min-height:calc(88svh - 73px);display:flex;flex-direction:column;align-items:center;padding-top:clamp(42px,7.7vh,97px)}
 .avatar-container{margin-top:auto}
 .avatar{width:auto;height:min(52.8vh,528px);margin-top:0;padding-top:35px;box-sizing:content-box}
}

/* about (dark) */
.about{background:var(--ink);color:#fff;padding:54px 0 63px;transition:background .4s,color .4s}
.about h2{font:400 clamp(34px,4.5vw,44px) var(--slab);margin:0}
.switch{margin:18px 0 44px;width:56px;height:32px;border-radius:30px;background:#777;border:0;padding:0;position:relative;cursor:pointer;transition:background .3s}
.switch::after{content:"";position:absolute;top:4px;left:4px;width:24px;height:24px;border-radius:50%;background:#fff;transition:transform .3s}
.switch[aria-checked="true"]{background:var(--accent)}
.switch[aria-checked="true"]::after{transform:translateX(24px)}
.cols{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;align-items:start}
.cols p{margin:0;line-height:1.65;color:#ddd;font-size:15.5px}
.cols p:nth-child(2){margin-top:70px}.cols p:nth-child(3){margin-top:150px}
.about.light{background:var(--soft);color:var(--ink)}.about.light .cols p{color:#333}
.mode-note{font:500 22px var(--hand);color:var(--accent);margin:-30px 0 30px;min-height:28px}

/* journey */
.journey{padding:54px 0 45px}
.journey h2{font:400 clamp(30px,4vw,38px) var(--slab);margin:0 0 30px}
.role{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:22px 0;border-bottom:1px solid #e4e4e4}
.role:last-child{border-bottom:0}
.role b{display:block;font-weight:500;font-size:16px}
.role span{display:block;color:var(--accent);font-size:15px;margin-top:4px}
.btn{background:var(--ink);color:#fff;font-size:13px;font-weight:600;padding:10px 14px;border-radius:4px;white-space:nowrap;transition:transform .2s}
.btn:hover{transform:translateY(-2px)}
.now{font-size:12px;border:1px solid var(--accent);color:var(--accent);padding:4px 10px;border-radius:20px}

/* moments */
.moments{background:var(--soft);padding:45px 0 54px;overflow:hidden}
.moments h2{font:800 clamp(46px,8vw,90px)/1 var(--slab);text-align:center;margin:0 0 50px;letter-spacing:-.02em}
.strip{display:flex;gap:26px;width:max-content;animation:slide 45s linear infinite}
.moments:hover .strip{animation-play-state:paused}
.polaroid{background:#fff;padding:12px 12px 0;width:210px;box-shadow:0 8px 22px #0000001a;flex:none}
.polaroid:nth-child(odd){transform:rotate(-3deg)}.polaroid:nth-child(even){transform:rotate(2.5deg) translateY(12px)}
.photo{height:210px;display:grid;place-items:center;color:#0006;font-size:13px;text-align:center;padding:10px}
.polaroid figcaption{font:500 21px/1.1 var(--hand);text-align:center;padding:14px 4px 16px}
@keyframes slide{to{transform:translateX(-50%)}}

/* contact */
.contact{padding:63px 0 0;position:relative}
.contact h2{font:800 clamp(44px,7vw,72px)/1 var(--slab);margin:0}
.contact-row{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-top:16px;flex-wrap:wrap}
.contact-row p{margin:0;color:var(--muted);font-size:20px}
.icons{display:flex;gap:10px}
.icons a{width:34px;height:34px;border:1.5px solid var(--accent);color:var(--accent);border-radius:6px;display:grid;place-items:center;transition:background .2s,color .2s}
.icons a:hover{background:var(--accent);color:#fff}
.icons svg{width:18px;height:18px}
.sea{display:block;width:100%;height:170px;margin-top:80px}
.sea path{animation:bob 6s ease-in-out infinite}
.sea path:nth-child(2){animation-delay:-2s}.sea path:nth-child(3){animation-delay:-4s}
@keyframes bob{50%{transform:translateY(6px)}}
.foot{background:#2f4fa8;color:#dfe6ff;font-size:13px;text-align:center;padding:0 0 26px;margin-top:-2px}
.foot span{opacity:.8}

@media(max-width:720px){
 .frame{width:100%;border:0}
 .hero{padding-top:64px}
 .cols{grid-template-columns:1fr;gap:20px}.cols p:nth-child(n){margin-top:0}
 .role{flex-wrap:wrap}
 .polaroid{width:170px}.photo{height:170px}
}
@media(prefers-reduced-motion:reduce){.strip,.sea path,.intro p::after{animation:none}html{scroll-behavior:auto}}
</style>
</head>
<body>

<div class="intro" id="intro" aria-hidden="true"><p>I design things so that<br>life makes a little more sense</p></div>

<header>
  <div class="inner bar">
    <a class="name" href="#top">Suman Sahu</a>
    <nav aria-label="Main"><a href="#journey">Work</a><a href="#about">About</a><a href="#contact">Contact</a></nav>
  </div>
</header>

<div class="frame">

  <main id="top">
    <section class="hero inner">
      <h1>Product Designer</h1>
      <div class="avatar-container" role="button" tabindex="0" aria-label="Pet my puppy">
        <img class="avatar" src="suman-puppy-v2.gif" width="560" height="592" alt="Illustration of Suman holding her puppy">
        <div class="tooltip">pet my puppy</div>
      </div>
    </section>

    <section class="about" id="about">
      <div class="inner">
        <h2>Who am I?</h2>
        <button class="switch" id="mode" role="switch" aria-checked="false" aria-label="Switch to the off-screen side"></button>
        <p class="mode-note" id="modeNote"></p>
        <div class="cols">
          <p>Hi, I'm Suman. [Where you're from and how you got into design: two or three lines about your path so far.]</p>
          <p>[What you love about the work: the problems you enjoy, how you think, the kind of products you like building.]</p>
          <p>[What you're like to work with, and what you care about in a team. Keep it honest and a little personal.]</p>
        </div>
      </div>
    </section>

    <section class="journey inner" id="journey">
      <h2>The journey so far</h2>
      <div class="role"><div><b><?php echo htmlspecialchars($config['current_role']); ?></b><span><?php echo htmlspecialchars($config['current_company']); ?></span></div><span class="now">Now</span></div>
      <div class="role"><div><b>[Role title]</b><span>[Previous company]</span></div><a class="btn" href="#contact">View projects</a></div>
      <div class="role"><div><b>[Role title]</b><span>[Earlier company]</span></div><a class="btn" href="#contact">View projects</a></div>
      <div class="role"><div><b>[Role title]</b><span>[First company]</span></div><a class="btn" href="#contact">View projects</a></div>
    </section>

    <section class="moments" aria-label="Moments">
      <h2>Off the screen</h2>
      <div class="strip" id="strip">
        <figure class="polaroid"><div class="photo" style="background:#f3d9a4">your photo here</div><figcaption>first design job</figcaption></figure>
        <figure class="polaroid"><div class="photo" style="background:#cfe0d2">your photo here</div><figcaption>the team</figcaption></figure>
        <figure class="polaroid"><div class="photo" style="background:#d6d9ef">your photo here</div><figcaption>a talk I gave</figcaption></figure>
        <figure class="polaroid"><div class="photo" style="background:#efd0c4">your photo here</div><figcaption>weekend sketches</figcaption></figure>
        <figure class="polaroid"><div class="photo" style="background:#e4e0b8">your photo here</div><figcaption>somewhere new</figcaption></figure>
        <figure class="polaroid"><div class="photo" style="background:#d4e6ea">your photo here</div><figcaption>good people</figcaption></figure>
      </div>
    </section>

    <section class="contact" id="contact">
      <div class="inner">
        <h2>Let's talk</h2>
        <div class="contact-row">
          <p>Got an idea, a role or just a hello?</p>
          <div class="icons">
            <a href="mailto:<?php echo htmlspecialchars($contact_email); ?>" aria-label="Email"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></a>
            <a href="#" aria-label="LinkedIn (add link)"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M5 9h3v10H5zM6.5 4a1.75 1.75 0 1 1 0 3.5 1.75 1.75 0 0 1 0-3.5zM10 9h3v1.5c.5-.9 1.6-1.7 3.2-1.7 3 0 3.8 1.9 3.8 4.6V19h-3v-5c0-1.4-.3-2.4-1.6-2.4-1.4 0-2.4.9-2.4 2.5V19h-3z"/></svg></a>
            <a href="#" aria-label="Instagram (add link)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
            <a href="#" aria-label="Behance or Dribbble (add link)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M4 9c6 1 12-1 15-4M5 17c3-5 9-7 15-5M9 3c4 5 6 11 6 18"/></svg></a>
          </div>
        </div>
      </div>
      <svg class="sea" viewBox="0 0 1040 170" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 60c90-30 170 30 260 0s170-30 260 0 170 30 260 0 170-30 260 0v120H0z" fill="#9fb4ec"/>
        <path d="M0 95c80-25 160 25 260 0s180-25 260 0 160 25 260 0 180-25 260 0v80H0z" fill="#5f7fd6"/>
        <path d="M0 130c100-20 160 20 260 0s160-20 260 0 160 20 260 0 160-20 260 0v40H0z" fill="#2f4fa8"/>
      </svg>
      <div class="foot"><span>© 2026 Suman Sahu</span></div>
    </section>
  </main>
</div>

<script>
// intro screen: show briefly once per visit
(function(){
  var intro=document.getElementById('intro');
  if(sessionStorage.getItem('seenIntro')){intro.remove();return;}
  setTimeout(function(){intro.classList.add('gone');sessionStorage.setItem('seenIntro','1');},1800);
  intro.addEventListener('click',function(){intro.classList.add('gone');});
})();
// "Who am I?" switch
(function(){
  var b=document.getElementById('mode'),s=document.getElementById('about'),n=document.getElementById('modeNote');
  b.addEventListener('click',function(){
    var on=b.getAttribute('aria-checked')!=='true';
    b.setAttribute('aria-checked',on);s.classList.toggle('light',on);
    n.textContent=on?'the off-screen version':'';
  });
})();
// tooltip follows mouse cursor
(function(){
  var container=document.querySelector('.avatar-container'),tooltip=document.querySelector('.tooltip');
  if(container&&tooltip){
    container.addEventListener('mousemove',function(e){
      var rect=container.getBoundingClientRect();
      var x=e.clientX-rect.left;
      var y=e.clientY-rect.top;
      tooltip.style.left=x+'px';
      tooltip.style.top=(y-60)+'px';
      tooltip.style.transform='translateX(-50%)';
    });
    container.addEventListener('mouseleave',function(){
      tooltip.style.left='50%';
      tooltip.style.top='-50px';
      tooltip.style.transform='translateX(-50%)';
    });
  }
})();
// pet the puppy: play the 3-second happy animation, then go back
(function(){
  var box=document.querySelector('.avatar-container'),img=box&&box.querySelector('.avatar');
  if(!img)return;
  var normal=img.getAttribute('src'),happy='suman-puppy-happy.gif',blob=null,busy=false,timer;
  // load the happy GIF once, so every pet plays from memory and starts at its first frame
  if(window.fetch&&window.URL)fetch(happy).then(function(r){return r.ok?r.blob():null}).then(function(b){blob=b}).catch(function(){});
  else new Image().src=happy;
  function pet(){
    if(busy)return;busy=true;
    var url=blob?URL.createObjectURL(blob):happy+'?t='+Date.now();
    img.src=url;
    timer=setTimeout(function(){
      img.src=normal;busy=false;
      if(blob)URL.revokeObjectURL(url);
    },3000);
  }
  box.addEventListener('click',pet);
  box.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();pet();}});
})();
// duplicate polaroids for a seamless loop
(function(){var st=document.getElementById('strip');st.innerHTML+=st.innerHTML;})();
</script>
</body>
</html>
