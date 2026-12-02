<?php
$farmName = "Mushroom";
$whatsappNumber = "917982440029";
$wa = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode("Hi! I'd like to order fresh oyster mushrooms.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $farmName; ?> — Fresh Oyster Mushrooms, Delhi NCR</title>
  <meta name="description" content="Organic oyster mushrooms hand-picked at 4 AM and delivered within 24 hours across Delhi NCR.">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍄</text></svg>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Montserrat:wght@400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,800;1,9..144,400&family=DM+Sans:wght@400;500;700&family=Limelight&family=Linden+Hill:ital@0;1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    :root{
      /* ==========================================================================
         🎨 MASTER DESIGN SYSTEM & THEME CONTROL CENTER
         Aap yahan se pure website ke Colors, Fonts aur Layout control kar sakte hain!
         ========================================================================== */

      /* --- 1. BRAND COLORS --- */
      --forest: #33423B;               /* Primary Dark Forest (Hero, CTA, Process, Main Headings) */
      --earth: #673815;                /* Warm Earthy Brown (Buttons, Badges, Highlights, Accents) */
      --amber: #FCFCFC;                /* Glowing Amber (Italic highlights, icons, active elements) */
      --star-color: #f59e0b;           /* Review stars gold color */

      /* --- 2. BASE & TEXT COLORS --- */
      --white: #FCFCFC;                /* Luminous off-white (Text on dark backgrounds) */
      --white-pure: #ffffff;           /* Pure white (Card backgrounds, buttons) */
      --card-bg: #ffffff;              /* Standard card background */
      --text-dark: var(--forest);      /* Primary dark text color */
      --text-muted: rgba(51,66,59,.8); /* Muted body text on light backgrounds */
      --text-light-muted: rgba(252,252,252,.82); /* Muted text on dark backgrounds */

      /* --- 3. SECTION BACKGROUND COLORS --- */
      --bg-hero: var(--forest);        /* Hero section background */
      --bg-oyster: #ffffff;            /* Section 2 (Oyster Details) background */
      --bg-collection-top: #f2e2dd;    /* Collection section top gradient tone */
      --bg-collection-bot: #fdf9f6;    /* Collection section bottom gradient tone */
      --bg-process: var(--forest);     /* Our Process section background */
      --bg-plate: #f4efe9;             /* From Pan to Plate warm organic linen */
      --bg-vedyra-top: var(--earth);   /* Vedyra Natural top earthy brown */
      --bg-vedyra-bot: var(--forest);  /* Vedyra Natural bottom dark forest */
      --vedyra-btn-bg: var(--earth);   /* Vedyra Explore More button background */
      --bg-story: #ffffff;             /* Our Story (frames-story) background */
      --bg-reviews: #f6f5f1;           /* Reviews & Testimonials section */
      --bg-cta: #32413A;               /* CTA / Order section */
      --bg-footer: #f6f4ee;            /* Footer background */

      /* --- 4. COLLECTION STAGE & CARDS --- */
      --col-ink: #3a2f2c;              /* Collection section text ink */
      --col-eyebrow: #935845;          /* Collection eyebrow copper tone */
      --tile-elm-top: #f7ede8;         /* Elm Oyster card top gradient */
      --tile-elm-bot: #ecdcd5;         /* Elm Oyster card bottom gradient */
      --tile-pearl-top: #ffffff;       /* Pearl Oyster card top gradient */
      --tile-pearl-bot: #f4efe9;       /* Pearl Oyster card bottom gradient */
      --tile-king-top: #f2f6f4;        /* King Oyster card top gradient */
      --tile-king-bot: #dce8e3;        /* King Oyster card bottom gradient */
      --col-shadow: rgba(120,80,70,.22);
      --col-bg-top: var(--bg-collection-top);
      --col-bg-bot: var(--bg-collection-bot);
      --col-cloud: var(--forest);

      /* --- 5. TYPOGRAPHY & FONTS --- */
      --font-serif: 'Fraunces', Georgia, serif;            /* Main Headings & Brand Logo */
      --font-sans: 'DM Sans', system-ui, sans-serif;       /* Main Body, UI, Buttons & Descriptions */
      --font-luxury: 'Cormorant Garamond', Georgia, serif; /* Luxury Collection Heading */
      --font-accent: 'Montserrat', system-ui, sans-serif;  /* Collection Sub-text, Eyebrow & Button */
      --font-cta: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", "Noto Sans", "Liberation Sans", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"; /* CTA Section Font */
      --font-vedyra-title: 'Limelight', sans-serif;       /* Vedyra Natural Heading Font */
      --font-vedyra-sub: 'Linden Hill', Georgia, serif;    /* Vedyra Natural Subtitle Font */

      /* Global aliases */
      --serif: var(--font-serif);
      --sans: var(--font-sans);

      /* --- 6. GLOBAL LAYOUT & RESPONSIVE METRICS --- */
      --site-max: 1600px;                  /* Global container maximum width */
      --site-pad: clamp(20px, 4vw, 48px);  /* Responsive side padding across all screen sizes */

      /* --- 7. OVERLAYS & TRANSPARENCIES --- */
      --f-a: rgba(51,66,59,.12);
      --w-a: rgba(252,252,252,.14);
      --w-b: rgba(252,252,252,.72);
      --hero-bg: var(--bg-hero);
    }
    *{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    /* Lenis takes over smooth scrolling; native smooth would fight it */
    html.lenis{scroll-behavior:auto}
    html.lenis,html.lenis body{height:auto}
    .lenis.lenis-smooth{scroll-behavior:auto!important}
    .lenis.lenis-stopped{overflow:hidden}
    body{background:var(--forest);color:var(--white);font:400 1.05rem/1.65 var(--sans);overflow-x:clip}
    img{max-width:100%;display:block}
    a{color:inherit;text-decoration:none}
    :focus-visible{outline:2px solid var(--white);outline-offset:3px}
    .wrap{max-width:var(--site-max);margin:0 auto;padding:0 var(--site-pad);box-sizing:border-box}
    .h2{font:600 clamp(2.5rem,5vw,4.2rem)/1.15 var(--serif);letter-spacing:-.01em;margin:0 0 1rem}
    .body{font-size:1.1rem;max-width:34rem;color:inherit;opacity:.85}

    .btn-solid{display:inline-flex;gap:.5rem;align-items:center;background:#ffffff;color:var(--forest);padding:.65rem 1.3rem;border-radius:5px;font-weight:700;border:1px solid rgba(255,255,255,.3);box-shadow:0 4px 14px rgba(0,0,0,.12);transition:transform .2s,background .2s,box-shadow .2s,color .2s}
    .btn-solid:hover{transform:translateY(-2px);background:#f6f4ee;color:var(--earth);box-shadow:0 8px 22px rgba(0,0,0,.18)}
    .btn-solid.big{padding:1rem 2rem;font-size:1.15rem}

    /* nav */
    .nav{position:fixed;top:0;left:0;right:0;z-index:50;display:flex;justify-content:space-between;align-items:center;padding:14px var(--site-pad);width:100%;transition:background .3s;box-sizing:border-box}
    .nav.scrolled{background:rgba(51,66,59,.92);backdrop-filter:blur(10px);border-bottom:1px solid var(--w-a)}
    .nav-inner{max-width:var(--site-max);margin:0 auto;width:100%;display:flex;justify-content:space-between;align-items:center}
    .nav-brand{font:800 1.4rem var(--serif);display:flex;gap:.5rem;align-items:center}
    .nav-right{display:flex;gap:clamp(1rem,1.8vw,1.6rem);align-items:center;font-weight:500}
    .nav-right a:not(.btn-solid):hover{opacity:.7}
    @media(max-width:768px){.nav-right a:not(.btn-solid){display:none}}

    /* hero */
    .scrolly{height:500vh;position:relative}
    .sticky{position:sticky;top:0;height:100vh;overflow:hidden;background:var(--hero-bg)}
    #mushroomCanvas{position:absolute;inset:0;width:100%;height:100%}
    .sticky::after{content:"";position:absolute;inset:0;background:radial-gradient(ellipse at center,transparent 60%,rgba(26,35,31,.22));pointer-events:none}
    .beats{position:absolute;inset:0;z-index:5;display:flex;align-items:center;padding:0 var(--site-pad);max-width:var(--site-max);margin:0 auto;pointer-events:none}
    .beat{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;padding:0 clamp(16px,6vw,90px);opacity:0;transform:translateY(24px);transition:opacity .5s,transform .5s}
    .beat.active{opacity:1;transform:none;pointer-events:auto}
    .beat.center{align-items:center;text-align:center}
    .beat.left{align-items:flex-start}
    .beat.right{align-items:flex-end}
    .mega{font:800 clamp(4.5rem,18vw,15rem)/.9 var(--serif);letter-spacing:-.03em;text-shadow:0 6px 40px rgba(0,0,0,.4)}
    .lead{font:italic 400 clamp(1.2rem,2.6vw,1.9rem) var(--serif);margin-top:1rem;color:var(--white)}

    /* hero text cards (responsive big typography) */
    .hcard{
      display:block;
      max-width:min(90vw,900px);
      width:auto;
      padding:0;
      text-align:inherit;
    }
    .beat.left .hcard{text-align:left}
    .beat.right .hcard{text-align:right}
    .beat.center .hcard{text-align:center}

    .hcard h2{
      font-family:var(--serif);
      font-weight:800;
      font-size:clamp(2.8rem, 8vw, 7.5rem);
      line-height:0.95;
      letter-spacing:-.03em;
      color:var(--white);
      margin-bottom:.3rem;
      word-break:normal;
      overflow-wrap:break-word;
    }
    .hcard p{font-size:clamp(1rem,2vw,1.25rem);line-height:1.45;color:var(--w-b)}
    .hcard ul{list-style:none;display:flex;flex-wrap:wrap;gap:6px;margin-top:.7rem}
    .hcard li{font-size:.8rem;padding:.2rem .7rem;border-radius:99px;background:var(--earth)}
    .hcard-cta .btn-solid{margin-top:.8rem}

    @media(max-width:600px){
      .beat{padding:0 24px}
      .hcard h2{
        font-size:clamp(2.4rem, 10vw, 4rem);
        line-height:1.05;
      }
    }
    .hint{position:absolute;bottom:26px;left:50%;transform:translateX(-50%);z-index:6;font-size:.9rem;display:flex;gap:.5rem;align-items:center;animation:bob 1.8s infinite;transition:opacity .4s}
    .hint.gone{opacity:0}
    @keyframes bob{50%{transform:translate(-50%,6px)}}
    .vbar{position:absolute;right:18px;top:20vh;bottom:20vh;width:3px;background:var(--w-a);z-index:6;border-radius:3px}
    .vbar i{display:block;width:100%;height:0;background:var(--white);border-radius:3px}

    /* Traveling scroll-driven Mushroom actor */
    #travelMushroom{
      position:fixed;
      z-index:40;
      pointer-events:none;
      width: 232px;
      height: 161px;
      object-fit: contain;
      will-change: transform, opacity, width, height, filter;
      opacity: 0;
      left: 0;
      top: 0;
      filter: none;
    }
    /* oyster */
    .oyster{background:var(--bg-oyster);color:var(--forest);padding:clamp(70px,12vw,140px) 0;box-sizing:border-box}
    .oyster *{box-sizing:border-box}
    .oyster-grid{display:grid;grid-template-columns:1fr 1.15fr;gap:clamp(30px,6vw,80px);align-items:center}
    .oyster-visual{display:flex;flex-direction:column;align-items:center}
    .oyster-art{position:relative;width:clamp(240px,24vw,295px);height:clamp(210px,21vw,255px);margin:0 auto;background:transparent;overflow:visible;box-shadow:none;border:none;display:flex;align-items:center;justify-content:center}
    .oyster-art img{width:100%;height:100%;object-fit:contain;filter:drop-shadow(0 14px 24px rgba(31,39,35,.12))}
    .ring{display:none}
    .oyster-thumbs{display:flex;gap:12px;margin-top:1.5rem;justify-content:center;flex-wrap:wrap}
    .thumb-btn{width:58px;height:58px;border-radius:50%;border:1.5px solid rgba(51,66,59,.12);background:#ffffff;padding:6px;cursor:pointer;transition:transform .28s cubic-bezier(.2,.8,.3,1),border-color .28s,box-shadow .28s;overflow:hidden;outline:none;display:grid;place-items:center;box-shadow:0 3px 8px rgba(0,0,0,.06)}
    .thumb-btn img{width:100%;height:100%;object-fit:contain;transition:transform .25s ease}
    .thumb-btn:hover{transform:translateY(-3px) scale(1.05);border-color:var(--earth);box-shadow:0 8px 18px rgba(163,92,57,.2)}
    .thumb-btn.active{border-color:var(--earth);box-shadow:0 0 0 3px rgba(163,92,57,.35),0 6px 14px rgba(0,0,0,.08);transform:scale(1.1)}
    .thumb-btn.active img{transform:scale(1.06)}

    /* oyster right side (premium modern card design) */
    .oyster-content{display:flex;flex-direction:column;}
    .oyster-tag{display:inline-flex;align-items:center;gap:.5rem;font:700 .78rem var(--sans);color:var(--forest);border-radius:99px;margin-bottom:1rem;letter-spacing:.06em;text-transform:uppercase;width:max-content;}
    .oyster-tag i{color:var(--earth);font-size:.95rem}
    .highlight-earth{color:var(--earth)}
    
    .oyster-content .h2{font:600 clamp(2.4rem,4.5vw,4.2rem)/1.15 var(--serif);letter-spacing:-.02em;margin:1.4rem 0 1.2rem}
    .oyster-content .body{font-size:1.15rem;line-height:1.7;color:rgba(51,66,59,.85);margin-bottom:2rem;padding-top:.4rem}

    /* 3 stat cards as luxury floating pill-boxes */
    .stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:1.8rem}
    @media(max-width:540px){.stats-grid{grid-template-columns:1fr;gap:10px}}
    .stat-box{position:relative;background:#fbfaf8;border:1px solid rgba(51,66,59,.08);border-radius:18px;padding:16px 16px 14px;box-shadow:0 4px 16px rgba(31,39,35,.04);transition:all .28s cubic-bezier(.2,.8,.3,1);overflow:hidden}
    .stat-box::before{content:"";position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--earth),var(--amber));opacity:0;transition:opacity .25s ease}
    .stat-box:hover{transform:translateY(-3px);background:#ffffff;border-color:rgba(103,56,21,.25);box-shadow:0 12px 28px rgba(31,39,35,.08)}
    .stat-box:hover::before{opacity:1}
    .stat-num{display:flex;align-items:baseline;gap:3px;margin-bottom:2px}
    .stat-num b{font:800 clamp(1.85rem,2.8vw,2.35rem)/1 var(--serif);color:var(--forest);letter-spacing:-.02em}
    .stat-unit{font:700 1.05rem var(--sans);color:var(--earth)}
    .stat-lbl{display:flex;gap:.4rem;align-items:center;font-size:.8rem;color:rgba(51,66,59,.78);font-weight:600;margin-top:.4rem;letter-spacing:.01em}
    .stat-lbl i{color:var(--earth);font-size:.9rem}

    /* highlights pill badges with soft icons */
    .oyster-highlights{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:1.8rem}
    .hl-item{display:inline-flex;align-items:center;gap:.55rem;font-size:.86rem;font-weight:600;color:var(--forest);background:#f5f3ec;border:1px solid rgba(51,66,59,.08);padding:.42rem .95rem;border-radius:99px;transition:all .2s ease}
    .hl-item:hover{background:#ede8dd;border-color:rgba(103,56,21,.2);transform:translateY(-1px)}
    .hl-item i{color:var(--earth);font-size:.95rem}

    /* best cooked culinary bar */
    .uses-card{background:linear-gradient(145deg,#fbfaf7,#f4efe6);border:1px solid rgba(103,56,21,.14);border-radius:20px;padding:18px 20px;box-shadow:0 6px 20px rgba(31,39,35,.04)}
    .uses-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:.85rem;padding-bottom:.65rem;border-bottom:1px solid rgba(51,66,59,.08)}
    .uses-title{display:flex;align-items:center;gap:.5rem;font:700 .86rem var(--sans);color:var(--forest);text-transform:uppercase;letter-spacing:.07em;margin:0}
    .uses-title i{color:var(--earth);font-size:1.05rem}
    .uses-hint{font-size:.76rem;color:rgba(51,66,59,.6);font-style:italic}
    .uses{display:flex;flex-wrap:wrap;gap:8px}
    .uses span{display:inline-flex;align-items:center;gap:.4rem;padding:.42rem 1.05rem;background:#ffffff;border:1px solid rgba(51,66,59,.12);border-radius:99px;font-weight:600;font-size:.85rem;color:var(--forest);box-shadow:0 2px 6px rgba(0,0,0,.03);transition:all .22s cubic-bezier(.2,.8,.3,1);cursor:default}
    .uses span::before{content:"•";color:var(--earth);font-size:1.1rem;line-height:0}
    .uses span:hover{background:var(--forest);color:#ffffff;border-color:var(--forest);transform:translateY(-2px) scale(1.03);box-shadow:0 6px 16px rgba(51,66,59,.2)}
    .uses span:hover::before{color:#ffffff}

    .oyster-gallery-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;margin-top:4.5rem}
    .oyster-card{background:#ffffff;border:1px solid rgba(51,66,59,.08);border-radius:10px;padding:30px 24px;text-align:center;transition:transform .3s ease,box-shadow .3s ease;box-shadow:0 6px 20px rgba(31,39,35,.04)}
    .oyster-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px rgba(31,39,35,.1)}
    .oyster-card-img{width:135px;height:115px;margin:0 auto 1.2rem;background:transparent;border:none;box-shadow:none;display:flex;align-items:center;justify-content:center}
    .oyster-card-img img{width:100%;height:100%;object-fit:contain;filter:drop-shadow(0 6px 14px rgba(0,0,0,.08));transition:transform .4s ease}
    .oyster-card:hover .oyster-card-img img{transform:scale(1.08)}
    .oyster-card h4{font:600 1.35rem/1.2 var(--serif);margin-bottom:.5rem;color:var(--forest)}
    .oyster-card p{font-size:.92rem;line-height:1.5;color:rgba(31,39,35,.8);margin:0}

    @media(max-width:800px){.oyster-grid{grid-template-columns:1fr}.oyster-art{width:240px;height:210px;margin:0 auto}}

/* ===== process: squeeze carousel (plain HTML/CSS/JS) ===== */
.sq{
  --sq-hero:560px;
  --sq-ease:cubic-bezier(.16,1,.3,1);
  --sq-ms:1000ms;
  position:relative;
  max-width:var(--site-max);
  margin:0 auto;
  padding:0 var(--site-pad);
  box-sizing:border-box;
  font-family:var(--font-sans);
}
.sq-controls{display:flex;justify-content:flex-end;gap:8px;margin-bottom:16px}
.sq-arrow{width:40px;height:40px;border:0;border-radius:8px;background:var(--amber);color:var(--forest);display:grid;place-items:center;cursor:pointer;font-size:1rem;transition:opacity .25s ease,transform .25s ease}
.sq-arrow:hover{opacity:.88;transform:translateY(-1px)}
.sq-arrow:focus-visible{outline:2px solid var(--amber);outline-offset:3px}
.sq-window{position:relative;width:100%;height:340px;overflow:hidden}
.sq-strip{position:absolute;inset:0;display:flex;align-items:stretch;transition:transform var(--sq-ms) var(--sq-ease);will-change:transform}
.sq-tab{position:relative;flex:0 0 auto;height:100%;padding:0;border:0;border-radius:6px;overflow:hidden;background:#3f5049;cursor:pointer;isolation:isolate;transition:width var(--sq-ms) var(--sq-ease),margin var(--sq-ms) var(--sq-ease);-webkit-tap-highlight-color:transparent}
.sq-tab:focus-visible{outline:2px solid var(--amber);outline-offset:2px}
.sq-tab img{position:absolute;top:0;left:50%;transform:translateX(-50%);height:100%;width:var(--sq-hero);min-width:100%;max-width:none;object-fit:cover;pointer-events:none;user-select:none;-webkit-user-drag:none}
.sq-tab::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.55),transparent 60%);pointer-events:none}
.sq-badge{position:absolute;left:14px;bottom:14px;z-index:1;padding:5px 12px;border-radius:99px;background:rgba(0,0,0,.35);color:#fff;font-size:.75rem;font-weight:600;letter-spacing:.04em;white-space:nowrap;opacity:0;transition:opacity var(--sq-ms) var(--sq-ease)}
.sq-tab.is-front .sq-badge{opacity:1}
.sq-panels{display:grid;margin-top:24px}
.sq-copy{grid-area:1/1;display:flex;flex-direction:column;gap:16px;opacity:0;visibility:hidden;transition:opacity var(--sq-ms) var(--sq-ease),visibility var(--sq-ms)}
.sq-copy.is-front{opacity:1;visibility:visible}
.sq-copy p{max-width:46rem;margin:0;font-size:15px;line-height:1.6;color:var(--text-light-muted);text-wrap:balance}
.sq-title{color:var(--white);font-weight:600}
.sq-btn{align-self:flex-start;display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:8px;background:var(--amber);color:var(--forest);font-weight:600;font-size:.95rem;text-decoration:none;transition:opacity .25s ease,transform .25s ease}
.sq-btn:hover{opacity:.9;transform:translateY(-1px)}
@media(min-width:1024px){
  .sq-copy{flex-direction:row;justify-content:space-between;align-items:flex-start;gap:40px}
  .sq-copy p{font-size:17px}
}
/* no animation until the first layout pass, so nothing jumps on load */
.sq:not(.is-ready) .sq-strip,.sq:not(.is-ready) .sq-tab,.sq:not(.is-ready) .sq-copy{transition:none}

/* ===== 3D depth for cards (JS adds a gentle tilt on pointer move) ===== */
.oyster-card{
  transform-style:preserve-3d;
  will-change:transform;
  transition:transform .6s cubic-bezier(.16,1,.3,1),box-shadow .6s ease;
}
.oyster-card .oyster-card-img{
  transform:translateZ(28px);
  transition:transform .6s cubic-bezier(.16,1,.3,1);
}
@media(max-width:640px){
  .story-head .story-sub{font-size:.95rem}
}

/* ===== process carousel (legacy 3D Stage CSS, kept for safety) ===== */
.story{
  position:relative;
  background:var(--bg-process);
  color:var(--white);
  padding:clamp(65px,7vw,105px) 0 clamp(75px,8vw,115px);
  overflow:hidden;
  --pw:clamp(270px,28vw,320px);
}
@media(max-width:768px){
  .story{
    padding:50px 0 70px;
    --pw:clamp(240px,74vw,300px);
  }
}
.story-head{
  text-align:center;
  max-width:var(--site-max);
  margin:0 auto clamp(1.8rem,3.2vw,2.8rem);
  padding:0 var(--site-pad);
  position:relative;
  z-index:2;
}
.story-head .story-tag{
  display:inline-flex;
  align-items:center;
  gap:.5rem;
  font:700 .75rem var(--sans);
  letter-spacing:.16em;
  text-transform:uppercase;
  color:var(--bg-collection-top);
  background:rgba(255,255,255,.08);
  border:1px solid rgba(255,255,255,.18);
  padding:.4rem 1.1rem;
  border-radius:99px;
  margin-bottom:1rem;
  box-shadow:0 4px 14px rgba(0,0,0,.15);
}
.story-head .story-tag i{color:var(--amber);font-size:.85rem}
.story-head .h2{
  font:600 clamp(2.4rem,4.8vw,4rem)/1.15 var(--serif);
  color:var(--white);
  letter-spacing:-.02em;
  margin:0 0 .8rem;
  text-align:center;
}
.story-head .story-sub{
  color:rgba(252,252,252,.82);
  font-size:clamp(1rem,1.8vw,1.2rem);
  line-height:1.6;
  max-width:44rem;
  margin:0 auto;
  text-align:center;
  font-weight:400;
}

/* viewport: overflow visible, taki hover card aur shadow kate nahi */
.pc-viewport{
  overflow:visible;
  padding:60px var(--site-pad) 45px;
  width:70%;
  max-width:var(--site-max);
  margin:0 auto;
  perspective:1200px;
  perspective-origin:50% 45%;
  box-sizing:border-box;
}
.pc-dots{
  display:flex;
  justify-content:center;
  align-items:center;
  gap:10px;
  margin:12px auto 0;
  position:relative;
  z-index:60;
}
.pc-dots button{
  width:36px;
  height:5px;
  border:0;
  border-radius:4px;
  background:rgba(255,255,255,.35);
  cursor:pointer;
  padding:0;
  transition:all .3s ease;
}
.pc-dots button.active{background:#ffffff;width:46px}

/* track */
.pc-track{
  position:relative;
  display:flex;
  align-items:flex-start;
  gap:28px;
  height:calc(var(--pw)*.75 + 180px);
  transition:transform .4s cubic-bezier(.16,1,.3,1);
  will-change:transform;
  transform-style:preserve-3d;
}

/* hidden cards */
.panel{
  flex:0 0 var(--pw);
  position:relative;
  padding-bottom:4px;
  opacity:0;
  visibility:hidden;
  pointer-events:none;
  transform:scale(.8) translateZ(-60px);
  filter:none;
  transition:transform .4s cubic-bezier(.16,1,.3,1),opacity .35s ease,visibility .35s ease,filter .35s ease;
  cursor:pointer;
  z-index:1;
  transform-origin:center 70%;
  will-change:transform,opacity;
}

/* 3 visible cards: opacity 1 (see-through nahi), sirf halka dim */
.panel.is-visible{
  opacity:1;
  visibility:visible;
  pointer-events:auto;
  z-index:15;
  filter:brightness(.93);
  transform:scale(.95) translateZ(15px);
}
.panel.is-visible.is-left{transform:scale(.95) rotateY(-12deg) translateZ(15px)}
.panel.is-visible.is-right{transform:scale(.95) rotateY(12deg) translateZ(15px)}

/* center active card */
.panel.is-active{
  opacity:1;
  visibility:visible;
  pointer-events:auto;
  transform:scale(1.16) translateY(-20px) rotateY(0deg) translateZ(80px);
  filter:none;
  z-index:35;
}

/* hover: jisper hover ho sirf wahi bada ho, baaki sabhi chota ho jaye */
.pc-track:hover .panel.is-visible:not(:hover){
  opacity:.62!important;
  transform:scale(.86) translateY(6px) translateZ(0)!important;
  filter:brightness(.82)!important;
  z-index:10!important;
}
.pc-track:hover .panel.is-visible:not(:hover) .panel-back{
  box-shadow:0 8px 18px rgba(0,0,0,.15)!important;
}
.pc-track:hover .panel.is-visible:not(:hover) .panel-img{
  margin:0!important;
  border-radius:6px!important;
}
.pc-track:hover .panel.is-visible:not(:hover) .panel-more{
  grid-template-rows:0fr!important;
  opacity:0!important;
}

.panel.is-visible:hover{
  opacity:1!important;
  visibility:visible!important;
  transform:scale(1.22) translateY(-26px) rotateY(0deg) translateZ(115px)!important;
  filter:none!important;
  z-index:55!important;
}
.panel.is-visible:hover .panel-back{
  box-shadow:0 32px 64px rgba(0,0,0,.45)!important;
}
.panel.is-visible:hover .panel-img{
  margin:0 -5px!important;
  border-radius:8px 8px 0 0!important;
}
.panel.is-visible:hover .panel-more{
  grid-template-rows:1fr!important;
  opacity:1!important;
}

/* back card: ek hi clean shadow */
.panel-back{
  position:absolute;
  left:-5px;right:-5px;top:40px;bottom:-15px;
  z-index:0;
  background:#ffffff;
  border-radius:8px 8px 18px 18px;
  border-bottom:6px solid var(--earth);
  box-shadow:0 14px 30px rgba(0,0,0,.22);
  transition:box-shadow .38s ease;
}
.panel.is-active .panel-back{
  box-shadow:0 26px 50px rgba(0,0,0,.38);
}

/* image: back ke upar flush, alag shadow nahi */
.panel-img{
  position:relative;
  z-index:2;
  border-radius:6px;
  overflow:hidden;
  box-shadow:none;
  transition:margin .35s ease,border-radius .35s ease;
}
.panel-img img{
  display:block;
  width:100%;
  aspect-ratio:4/3;
  object-fit:cover;
  transition:transform .35s ease;
}
.panel.is-active .panel-img,
.panel:hover .panel-img{
  margin:0 -5px;
  border-radius:8px 8px 0 0;
}
.panel:hover .panel-img img,
.panel.is-active:hover .panel-img img{transform:scale(1.04)}

.panel-badge{
  position:absolute;
  top:12px;left:12px;
  z-index:5;
  background:rgba(255,255,255,.95);
  color:var(--forest);
  font:700 .72rem/1 var(--sans);
  letter-spacing:.08em;
  text-transform:uppercase;
  padding:5px 11px;
  border-radius:99px;
  box-shadow:0 2px 8px rgba(0,0,0,.18);
}

/* text */
.panel-text{position:relative;z-index:2;padding:14px 16px 8px;text-align:center;color:var(--forest)}
.panel h3{font:600 1.05rem/1.3 var(--serif);color:var(--forest);margin:2px 0 0;letter-spacing:-.01em}
.panel-more{display:grid;grid-template-rows:0fr;opacity:0;transition:grid-template-rows .45s ease,opacity .35s ease}
.panel-more-in{overflow:hidden;min-height:0}
.panel.is-active .panel-more,.panel:hover .panel-more{grid-template-rows:1fr;opacity:1}
.step-tag{display:block;margin-top:.7rem;font:700 .68rem var(--sans);letter-spacing:.1em;text-transform:uppercase;color:var(--earth)}
.panel p{font-size:.8rem;line-height:1.5;color:rgba(51,66,59,.75);margin:.35rem 0 .7rem}
.p-info{list-style:none;display:grid;gap:.45rem;text-align:left;margin:0;padding:.8rem .3rem .6rem;border-top:1px dashed rgba(51,66,59,.22)}
.p-info li{display:flex;gap:.5rem;align-items:flex-start;font-size:.8rem;line-height:1.35;color:var(--forest)}
.p-info i{color:var(--earth);flex:none;margin-top:1px;font-size:.82rem}

    /* OYSTER MUSHROOM COLLECTION */
    .collection-hero{
      position:relative;
      background:linear-gradient(180deg, var(--col-bg-top) 0%, var(--col-bg-bot) 88%);
      overflow:hidden;
      color:var(--col-ink);
      padding:40px 0 110px;
    }
    .collection-hero .wrap{
      max-width:var(--site-max);
      margin:0 auto;
      padding:40px var(--site-pad) 120px;
      display:grid;
      grid-template-columns:30% 1fr;
      align-items:center;
      gap:clamp(24px, 3.5vw, 44px);
      position:relative;
      z-index:2;
      box-sizing:border-box;
    }
    .collection-copy{
      padding-top:10px;
    }
    .collection-eyebrow{
      display:inline-block;
      font:600 .75rem var(--font-accent);
      text-transform:uppercase;
      letter-spacing:.14em;
      color:var(--col-eyebrow);
      margin-bottom:12px;
    }
    .collection-copy h2{
      font-family:var(--font-luxury);
      font-weight:600;
      font-size:clamp(30px,3.6vw,46px);
      line-height:1.2;
      margin:0 0 16px;
      letter-spacing:.01em;
      color:var(--col-ink);
    }
    .collection-desc{
      font-family:var(--font-accent);
      font-size:clamp(.88rem,1.1vw,.98rem);
      line-height:1.65;
      color:rgba(58,47,44,.82);
      margin:0 0 26px;
    }
    .collection-btn{
      display:inline-block;
      font-family:var(--font-accent);
      font-weight:600;
      font-size:11px;
      letter-spacing:.14em;
      text-transform:uppercase;
      color:var(--bg-collection-bot);
      text-decoration:none;
      border:1.5px solid var(--col-ink);
      background-color:#3A2F2C ;
      padding:11px 22px;
      border-radius:4px;
      transition:all .25s ease;
    }
    .collection-btn:hover, .collection-btn:focus-visible{
      background:var(--col-ink);
      transform:translateY(-2px);
      box-shadow:0 6px 18px rgba(58,47,44,.18);
    }
    .collection-stage{
      position:relative;
      display:grid;
      grid-template-columns:repeat(3, 1fr);
      gap:20px;
      align-items:end;
      width:100%;
      padding:30px 6px 16px;
    }
    @media(max-width:960px){
      .collection-hero .wrap{grid-template-columns:1fr;gap:36px;padding:36px 20px 110px}
      .collection-copy{text-align:center;max-width:540px;margin:0 auto}
      .collection-stage{gap:16px;max-width:680px;margin:0 auto}
    }
    @media(max-width:640px){
      .collection-stage{grid-template-columns:1fr;max-width:320px;gap:24px}
    }

    .col-card{
      position:relative;
      border-radius:20px;
      padding:24px 18px 20px;
      text-align:center;
      transition:transform .4s cubic-bezier(.16,1,.3,1), box-shadow .4s ease;
      cursor:pointer;
      overflow:visible!important;
    }
    .col-card-bg{
      position:absolute;
      inset:0;
      border-radius:20px;
      z-index:0;
      transition:transform .4s ease, box-shadow .4s ease, border-color .4s ease;
      border:1px solid rgba(58,47,44,.08);
      box-shadow:0 10px 28px rgba(58,47,44,.08);
    }
    .bg-elm{
      background:linear-gradient(175deg, var(--tile-elm-top) 0%, var(--tile-elm-bot) 100%);
    }
    .bg-pearl{
      background:linear-gradient(175deg, var(--tile-pearl-top) 0%, var(--tile-pearl-bot) 100%);
      box-shadow:0 18px 42px rgba(58,47,44,.13);
      border:1.5px solid rgba(226,155,104,.4);
    }
    .bg-king{
      background:linear-gradient(175deg, var(--tile-king-top) 0%, var(--tile-king-bot) 100%);
    }

    /* CENTER FEATURED CARD */
    .col-card.is-featured{
      transform:translateY(-14px);
      z-index:2;
      padding-top:32px;
    }
    .col-card-badge{
      position:absolute;
      top:-12px;
      left:50%;
      transform:translateX(-50%);
      background:var(--forest);
      color:#ffffff;
      font:700 .68rem/1 var(--sans);
      letter-spacing:.08em;
      text-transform:uppercase;
      padding:6px 13px;
      border-radius:99px;
      box-shadow:0 6px 16px rgba(51,66,59,.25);
      white-space:nowrap;
      display:inline-flex;
      align-items:center;
      gap:5px;
      z-index:5;
    }
    .col-card-badge i{
      color:#FCFCFC;
      font-size:.72rem;
    }

    /* IMAGE: NO OVERFLOW CLIPPING, GROWS SMOOTHLY */
    .col-card-img{
      height:160px;
      display:flex;
      align-items:center;
      justify-content:center;
      margin:0 auto 14px;
      position:relative;
      z-index:2;
      overflow:visible!important;
    }
    .col-card.is-featured .col-card-img{
      height:185px;
    }
    .col-card-img img{
      display:block;
      max-width:100%;
      max-height:100%;
      width:auto;
      height:auto;
      object-fit:contain;
      filter:drop-shadow(0 12px 20px rgba(58,47,44,.18));
      transition:transform .45s cubic-bezier(.16,1,.3,1), filter .45s ease;
      transform-origin:center bottom;
    }

    /* HOVER EFFECT: ZERO CLIPPING */
    .col-card:hover{
      transform:translateY(-22px) scale(1.02);
      z-index:10;
    }
    .col-card.is-featured:hover{
      transform:translateY(-26px) scale(1.03);
    }
    .col-card:hover .col-card-bg{
      box-shadow:0 24px 50px rgba(58,47,44,.2);
      border-color:rgba(226,155,104,.55);
    }
    .col-card:hover .col-card-img img{
      transform:scale(1.12) translateY(-6px);
      filter:drop-shadow(0 20px 32px rgba(58,47,44,.28));
    }

    /* TYPOGRAPHY */
    .col-card-body{
      position:relative;
      z-index:2;
    }
    .col-card-tag{
      display:inline-block;
      font:700 .68rem var(--sans);
      letter-spacing:.12em;
      text-transform:uppercase;
      color:var(--col-eyebrow);
      margin-bottom:6px;
    }
    .col-card h4{
      font:600 1.22rem/1.25 var(--font-luxury);
      color:var(--col-ink);
      margin:0 0 5px;
      letter-spacing:-.01em;
    }
    .col-card.is-featured h4{
      font-size:1.35rem;
      color:var(--forest);
    }
    .col-card-sub{
      font-size:.78rem;
      line-height:1.4;
      color:rgba(58,47,44,.75);
      margin:0;
    }
    
     
    @media(max-width:768px){
      .collection-hero .wrap{
        grid-template-columns:1fr;
        padding:40px 20px 90px;
        text-align:center;
        gap:32px;
      }
      .collection-copy{
        padding-top:0;
      }
      .collection-stage{
        max-width:440px;
        margin:0 auto;
      }
    }

    /* reviews */
    .reviews{background:var(--bg-reviews);color:var(--forest);padding:clamp(80px,10vw,130px) 0;overflow:hidden}
    .reviews-top{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1.8rem;margin-bottom:3rem}
    .reviews .eyebrow{color:var(--earth);display:flex;align-items:center;gap:.7rem;margin-bottom:.8rem}
    .reviews .eyebrow::before{content:"";width:32px;height:2px;background:var(--earth);border-radius:2px}
    .reviews-top .h2{margin:0 0 .6rem;color:var(--forest)}
    .reviews-sub{max-width:38rem;font-size:1.05rem;line-height:1.6;color:rgba(51,66,59,.75)}
    .score{display:flex;gap:1rem;align-items:center;padding:14px 22px;background:#fff;border:1px solid rgba(51,66,59,.1);border-radius:16px;box-shadow:0 8px 24px rgba(31,39,35,.06)}
    .score b{font:800 3.2rem/1 var(--serif);color:var(--earth)}
    .stars{color:var(--star-color);display:block;letter-spacing:3px;font-size:.95rem;margin-bottom:2px}
    .score small{font-size:.84rem;font-weight:500;color:rgba(51,66,59,.75)}
    
    .rows{display:flex;flex-direction:column;gap:20px;width:100%;max-width:var(--site-max);margin:0 auto;overflow:hidden;padding:10px var(--site-pad);box-sizing:border-box}
    .row-track{display:flex;gap:20px;padding-right:20px;width:max-content;will-change:transform}
    .row-track[data-dir="-1"]{animation:marquee-left 34s linear infinite}
    .row-track[data-dir="1"]{animation:marquee-right 34s linear infinite}
    .rows:hover .row-track{animation-play-state:paused}

    @keyframes marquee-left{
      0%{transform:translate3d(0,0,0)}
      100%{transform:translate3d(-50%,0,0)}
    }
    @keyframes marquee-right{
      0%{transform:translate3d(-50%,0,0)}
      100%{transform:translate3d(0,0,0)}
    }

    .rcard{position:relative;width:min(86vw,370px);flex:none;background:var(--card-bg);color:var(--forest);border-radius:18px;border:1px solid rgba(51,66,59,.1);border-top:4px solid var(--earth);padding:26px 28px 22px;display:flex;flex-direction:column;gap:1rem;min-height:230px;box-shadow:0 6px 20px rgba(31,39,35,.05);transition:transform .25s ease,box-shadow .25s ease;overflow:hidden}
    .rcard::before{content:"\201C";position:absolute;right:20px;top:-6px;font:800 6rem/1 var(--serif);color:var(--earth);opacity:.1;pointer-events:none}
    .rcard:hover{transform:translateY(-5px);box-shadow:0 16px 34px rgba(31,39,35,.12)}
    .rstars{color:var(--star-color);font-size:.82rem;letter-spacing:3px}
    .rcard blockquote{font:400 1rem/1.7 var(--sans);color:rgba(51,66,59,.9);margin:0}
    .rcard figcaption{display:flex;gap:14px;align-items:center;margin-top:auto;padding-top:1rem;border-top:1px solid rgba(51,66,59,.08)}
    .av{width:46px;height:46px;border-radius:50%;overflow:hidden;background:#e8e4da;flex:none;position:relative;box-shadow:0 0 0 2px #fff,0 0 0 3px rgba(103,56,21,.35)}
    .av img{width:100%;height:100%;object-fit:cover;display:block}
    .av-fallback{display:none;width:100%;height:100%;place-items:center;font:700 1rem var(--serif);color:var(--earth);background:#efe9dc}
    .rcard-info{display:flex;flex-direction:column;gap:2px;min-width:0}
    .rcard-info b{font:700 .96rem/1.3 var(--sans);color:var(--forest)}
    .rcard-org{font-size:.78rem;color:rgba(51,66,59,.55);line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

    /* cta (Clean centered layout: 1 heading + 1 paragraph + 2 buttons) */
    .cta{position:relative;background:var(--bg-cta);color:#ffffff;padding:clamp(80px,9.5vw,125px) 0;overflow:hidden;font-family:var(--sans)}
    .cta::before{content:"";position:absolute;inset:0;background:radial-gradient(ellipse 65% 65% at 50% 35%,rgba(255,255,255,.06),transparent 75%);pointer-events:none}
    .cta-box{position:relative;z-index:2;max-width:48rem;margin:0 auto;text-align:center}
    .cta-box .h2{font:600 clamp(2.3rem,4.6vw,4rem)/1.12 var(--serif);color:#ffffff;margin:0 0 1.15rem;letter-spacing:-.015em}
    .cta-box .h2 em{font-style:italic;font-weight:400;color:var(--amber)}
    .cta-box p{color:var(--text-light-muted);font:400 clamp(1.02rem,1.35vw,1.16rem)/1.7 var(--sans);max-width:39rem;margin:0 auto 2.2rem}
    .cta-actions{display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:16px}
    .cta-actions .btn-solid.big{font-family:var(--sans);font-size:1rem;padding:.95rem 2rem;border-radius:6px}
    .cta-btn-outline{display:inline-flex;gap:.55rem;align-items:center;background:transparent;color:#ffffff;padding:.95rem 2rem;border-radius:6px;font-family:var(--sans);font-weight:600;font-size:1rem;border:1.5px solid rgba(255,255,255,.42);transition:transform .2s ease,background .2s ease,border-color .2s ease}
    .cta-btn-outline:hover{transform:translateY(-2px);background:rgba(255,255,255,.1);border-color:#ffffff}
    @media(max-width:520px){
      .cta-actions .btn-solid.big,.cta-btn-outline{width:100%;justify-content:center;padding:.9rem 1.5rem;font-size:.98rem}
    }
    .foot{background:var(--bg-footer);color:var(--forest);padding:65px 0 26px;border-top:1px solid rgba(51,66,59,.08)}
    .foot-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:2rem}
    .foot h5{font:600 1.3rem var(--serif);margin-bottom:.8rem;color:var(--forest)}
    .foot p,.foot a{display:block;color:rgba(51,66,59,.8);margin-bottom:.4rem;font-size:.95rem;transition:color .2s ease}
    .foot a:hover{color:var(--earth)}
    .copy{text-align:center;margin-top:40px;padding-top:20px;border-top:1px solid rgba(51,66,59,.12);font-size:.85rem;color:rgba(51,66,59,.65)}
    @media(max-width:700px){.foot-grid{grid-template-columns:1fr}}

    /* single reveal: headings only */
    [data-reveal]{opacity:0;transform:translateY(22px);transition:opacity .8s,transform .8s}
    [data-reveal].in{opacity:1;transform:none}
    @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}[data-reveal]{opacity:1;transform:none}html{scroll-behavior:auto}}

    /* plate & story sections (warm organic backgrounds, full original 16:9 stage sticky until last frame) */
    .plate{
      position:relative;
      background:var(--bg-plate);
      color:var(--forest);
      min-height:var(--plate-runway, 270vh);
      padding:clamp(84px, 9vh, 108px) 0 clamp(36px, 5vh, 56px);
      overflow-x:clip;
      box-sizing:border-box;
      display:flex;
      flex-direction:column;
    }
    .plate.farm-story{
      background:var(--bg-story);
      --plate-runway:330vh;
    }
    .plate .wrap{
      flex:1;
      width:100%;
      max-width:var(--site-max);
      margin:0 auto;
      padding:0 var(--site-pad);
      box-sizing:border-box;
    }
    .plate .story-head{
      width:100%;
      margin:0 auto clamp(20px, 3vh, 34px);
      padding:0;
    }
    .plate .story-head .story-tag{
      background:rgba(51,66,59,.08);
      color:var(--forest);
      border:1px solid rgba(51,66,59,.16);
      box-shadow:0 3px 10px rgba(51,66,59,.06);
      margin-bottom:10px;
    }
    .plate .story-head .story-tag i{
      color:var(--earth);
    }
    .plate .story-head .h2{
      color:var(--forest);
      margin:0 0 8px;
    }
    .plate .story-head .story-sub{
      color:rgba(51,66,59,.8);
    }
    .plate-stage{
      position:sticky;
      top:76px;
      width:100%;
      height:auto;
      aspect-ratio:16/9;
      margin:0 auto;
      overflow:hidden;
      background:#000000;
      cursor:default;
    }
    .plate-stage::after{
      content:"";
      position:absolute;
      inset:0;
      background:linear-gradient(to top, rgba(0,0,0,.82) 0%, transparent 42%);
      pointer-events:none;
      z-index:2;
    }
    #plateCanvas,#storyCanvas{
      position:absolute;
      inset:0;
      width:100%;
      height:100%;
      display:block;
      z-index:1;
    }
    .plate .beats{
      position:absolute;
      inset:0;
      z-index:3;
      pointer-events:none;
    }
    .plate .pcap{
      position:absolute;
      left:clamp(20px, 4vw, 40px);
      bottom:clamp(20px, 4vw, 36px);
      opacity:0;
      transform:translateY(16px);
      transition:opacity .45s ease, transform .45s ease;
      pointer-events:none;
    }
    .plate .pcap.active{
      opacity:1;
      transform:none;
    }
    .plate .pcap h2{
      font-family:var(--serif);
      font-weight:700;
      font-size:clamp(1.8rem, 3.5vw, 2.8rem);
      line-height:1.1;
      letter-spacing:-.02em;
      color:var(--white);
      margin:0 0 .3rem;
      text-shadow:0 3px 12px rgba(0,0,0,.6);
    }
    .plate .pcap p{
      font-size:clamp(.88rem, 1.2vw, 1.05rem);
      color:rgba(255,255,255,.85);
      margin:0;
      text-shadow:0 2px 8px rgba(0,0,0,.5);
    }
    @media(max-width:768px){
      .plate{--plate-runway:200vh;padding:74px 0 36px}
      .plate.farm-story{--plate-runway:250vh}
      .plate-stage{border-radius:16px;aspect-ratio:16/9}
    }
    /* ===== RESPONSIVE FIX v2: hamesha 3 cards ===== */
.story{--pw:clamp(250px,24vw,310px)}
.pc-viewport{
  width:calc(var(--pw)*3 + 56px);   /* theek 3 cards ki jagah */
  max-width:100%;
  margin:0 auto;
  padding:110px 0 70px;
  touch-action:pan-y;
}
.pc-track{gap:28px;height:calc(var(--pw)*.75 + 250px)}
.pc-track::before,.pc-track::after{content:none}
.oyster-grid>*{min-width:0}
.plate .pcap{right:20px}

/* tablet */
@media(min-width:769px) and (max-width:1000px){
  .story{--pw:clamp(200px,29vw,270px)}
}

/* mobile: beech me ek card, dono side ke cards ka kinara dikhta hai */
@media(max-width:768px){
  .story{--pw:min(62vw,260px)}
  .pc-viewport{width:calc(100% - 24px);padding:50px 0 60px}
  .pc-track{gap:16px}
  .panel.is-active,.panel.is-active:hover{transform:scale(1.04) translateY(-8px)!important}
}
@media(max-width:420px){
  .h2,.oyster-content .h2,.cta-box .h2{font-size:2.1rem}
}

/* ===== VEDYRA NATURAL SHOWCASE SECTION ===== */
.vedyra{
  position:relative;
  background:linear-gradient(180deg, var(--bg-vedyra-top) 0%, var(--bg-vedyra-top) 48%, var(--bg-vedyra-bot) 48%, var(--bg-vedyra-bot) 100%);
  color:#ffffff;
  padding:clamp(72px, 8vw, 115px) 0;
  overflow:hidden;
  box-sizing:border-box;
}
.vedyra-grid{
  position:relative;
  z-index:2;
  display:grid;
  grid-template-columns:1.08fr .92fr;
  align-items:start;
  gap:clamp(28px, 4.5vw, 68px);
}
.vedyra-copy{
  display:flex;
  flex-direction:column;
  align-items:flex-start;
  justify-content:center;
  padding:clamp(10px, 1.5vw, 24px) 0 clamp(10px, 1.5vw, 24px) clamp(0px, 2vw, 28px);
}
.vedyra-head{
  display:inline-flex;
  flex-direction:column;
  align-items:end;
  text-align:center;
  margin-bottom:clamp(54px, 7vw, 102px);
}
.vedyra-title{
  font:400 clamp(2.1rem, 4.1vw, 4.2rem)/1.08 var(--font-vedyra-title);
  letter-spacing:.015em;
  color:#ffffff;
  margin:0 0 clamp(10px, 1.1vw, 16px);
}
.vedyra-sub{
  font:400 clamp(1.15rem, 1.9vw, 1.75rem)/1.3 var(--font-vedyra-sub);
  color:rgba(255,255,255,.94);
  margin:0;
  letter-spacing:.01em;
}
.vedyra-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  background:var(--vedyra-btn-bg);
  color:#ffffff;
  margin-left:clamp(0px, 1.4vw, 20px);
  padding:15px 40px;
  font:700 1rem/1 var(--sans);
  letter-spacing:.03em;
  box-shadow:0 10px 24px rgba(0,0,0,.22);
  transition:transform .22s ease, filter .22s ease, box-shadow .22s ease;
}
.vedyra-btn:hover{
  transform:translateY(-2px);
  filter:brightness(1.1);
  box-shadow:0 14px 30px rgba(0,0,0,.3);
}
.vedyra-visual{
  position:relative;
  display:flex;
  justify-content:center;
  align-items:center;
}
.vedyra-visual img{
  width:100%;
  max-width:560px;
  height:auto;
  object-fit:contain;
  filter:drop-shadow(0 24px 36px rgba(0,0,0,.38));
  transition:transform .45s cubic-bezier(.16,1,.3,1);
}
.vedyra-visual:hover img{
  transform:scale(1.03) translateY(-4px);
}
@media(max-width:900px){
  .vedyra{
    background:linear-gradient(180deg, var(--bg-vedyra-top) 0%, var(--bg-vedyra-top) 42%, var(--bg-vedyra-bot) 42%, var(--bg-vedyra-bot) 100%);
    padding:60px 0 70px;
  }
  .vedyra-grid{
    grid-template-columns:1fr;
    text-align:start;
    gap:36px;
  }
  .vedyra-copy{
    align-items:center;
    padding:0;
  }
  .vedyra-head{
    margin-bottom:32px;
  }
  .vedyra-btn{
    margin-left:0;
  }
  .vedyra-visual img{
    max-width:420px;
  }
    .vedyra-btn{
    padding:13px 32px;
    font-size:.95rem;
    background-color: var(--bg-collection-bot);
    color: var(--earth);
  }
  .vedyra-head {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
  }
}
@media(max-width:480px){
  .vedyra-btn{
    padding:13px 32px;
    font-size:.95rem;
    background-color: var(--bg-collection-bot);
    color: var(--earth);
  }
  .vedyra-head {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
  }
}
  </style>
</head>
<body>

<nav class="nav" id="nav">
  <div class="nav-inner">
    <a class="nav-brand" href="#experience"><i class="bi bi-flower1"></i> <?php echo $farmName; ?></a>
    <div class="nav-right">
      <a href="#oyster">Oyster</a>
      <a href="#collection">Collection</a>
      <a href="#our-process">Our Process</a>
      <a href="#our-story">Our Story</a>
      <a href="#testimonials">Reviews</a>
      <!-- <a class="btn-solid" href="<?php echo $wa; ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Order</a> -->
      <a class="btn-solid" href="#contact">Contact</a>
    </div>
  </div>
</nav>

<!-- Traveling Mushroom Actor across Hero -> Section 2 Landing -->
<img id="travelMushroom" src="assets/images/oyster-single.png" alt="Traveling Oyster Mushroom" aria-hidden="true">

<!-- HERO: scroll-driven frame sequence -->
<section class="scrolly" id="experience">
  <div class="sticky">
    <canvas id="mushroomCanvas"></canvas>
    <div class="beats">

      <div class="beat center active" id="beat-a">
        <h1 class="mega">Oyster.</h1>
        <p class="lead">Grown clean. Picked this morning.</p>
      </div>

      <div class="beat left" id="beat-b">
        <article class="hcard">
          <!-- <img src="assets/images/oyster-1.webp" alt="Oyster mushroom cluster" width="280" height="280"> -->
          <div>
            <h2> Clean <br> Growth </h2>
            <!-- <h2>Clean Growth</h2> -->
            <!-- <p>Wheat straw, pure water, zero chemicals.</p>
            <ul><li>Wheat straw beds</li><li>No pesticides</li></ul> -->
          </div>
        </article>
      </div>

      <div class="beat right" id="beat-c">
        <article class="hcard">
          <!-- <img src="assets/images/oyster-2.png" alt="Oyster mushroom caps" width="280" height="280"> -->
          <div>
            <h2>Inside <br> Out</h2>
            <!-- <p>Protein, fiber, vitamin D and B-complex.</p> -->
            <!-- <ul><li>3.1g protein</li><li>Vitamin D2</li><li>Antioxidants</li></ul> -->
          </div>
        </article>
      </div>

      <div class="beat left" id="beat-d">
        <article class="hcard">
          <!-- <img src="assets/images/oyster-4.png" alt="Fresh oyster mushrooms" width="280" height="280"> -->
          <div>
            <h2>Farm <br> Fast</h2>
            <!-- <p>At your kitchen within 24 hours.</p> -->
            <!-- <ul><li>Picked at 4 AM</li><li>4°C cold chain</li></ul> -->
          </div>
        </article>
      </div>

      <div class="beat center" id="beat-e">
        <article class="hcard hcard-cta">
          <!-- <img src="assets/images/oyster-3.png" alt="Oyster mushrooms in kitchen bowl" width="280" height="280"> -->
          <div>
            <h2>Taste It</h2>
            <!-- <p>Silky, meaty, full of natural umami.</p> -->
            <!-- <a class="btn-solid" href="<?php echo $wa; ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Order now</a> -->
          </div>
        </article>
      </div>
    </div>
    <div class="hint" id="hint"><i class="bi bi-chevron-double-down"></i> Scroll</div>
    <div class="vbar"><i id="scrollProgressBar"></i></div>
  </div>
</section>

<!-- OYSTER SPOTLIGHT -->
<section class="oyster" id="oyster">
  <div class="wrap oyster-grid">
    <div class="oyster-visual">
      <div class="oyster-art">
        <img id="oysterMainImg" src="assets/images/oyster-single.png" alt="Fresh Oyster Mushroom" loading="eager">
      </div>
      <div class="oyster-thumbs">
        <button type="button" class="thumb-btn active" data-src="assets/images/oyster-single.png" title="Single Oyster Cap" aria-label="Single Oyster Cap">
          <img src="assets/images/oyster-single.png" alt="Single Oyster Cap">
        </button>
        <button type="button" class="thumb-btn" data-src="assets/images/oyster-4.png" title="Layered Fan Gills" aria-label="Layered Fan Gills">
          <img src="assets/images/oyster-4.png" alt="Layered Fan">
        </button>
        <button type="button" class="thumb-btn" data-src="assets/images/oyster-3.png" title="Harvest Kitchen Bowl" aria-label="Harvest Kitchen Bowl">
          <img src="assets/images/oyster-3.png" alt="Harvest Bowl">
        </button>
        <button type="button" class="thumb-btn" data-src="assets/images/oyster-1.webp" title="Pearl Oyster Cluster" aria-label="Pearl Oyster Cluster">
          <img src="assets/images/oyster-1.webp" alt="Pearl Cluster">
        </button>
        <button type="button" class="thumb-btn" data-src="assets/images/oyster-5.png" title="Live Fruiting Substrate" aria-label="Live Fruiting Substrate">
          <img src="assets/images/oyster-5.png" alt="Fruiting Block">
        </button>
      </div>
    </div>
    <div class="oyster-content" data-reveal>
      <div class="oyster-tag"><i class="bi bi-patch-check-fill"></i> Farm-Grown Superfood</div>
      <h2 class="h2">Meet the <br><span class="highlight-earth">Oyster Mushroom</span></h2>
      <p class="body">Freshly harvested at 4 AM, tender, juicy, <br>and full of delicate umami flavour.</p>
<!--       
      <div class="stats-grid">
        <div class="stat-box">
          <div class="stat-num"><b data-count="3.1" data-dec="1">0</b><span class="stat-unit">g</span></div>
          <span class="stat-lbl"><i class="bi bi-lightning-charge-fill"></i> Protein / 100g</span>
        </div>
        <div class="stat-box">
          <div class="stat-num"><b data-count="24" data-dec="0">0</b><span class="stat-unit">hrs</span></div>
          <span class="stat-lbl"><i class="bi bi-clock-history"></i> Farm to Kitchen</span>
        </div>
        <div class="stat-box">
          <div class="stat-num"><b data-count="0" data-dec="0">0</b><span class="stat-unit">%</span></div>
          <span class="stat-lbl"><i class="bi bi-shield-check"></i> Zero Chemicals</span>
        </div>
      </div>

      <div class="oyster-highlights">
        <span class="hl-item"><i class="bi bi-check2-circle"></i> High in Vitamin D2 & B-Complex</span>
        <span class="hl-item"><i class="bi bi-check2-circle"></i> Low Calorie & Keto Friendly</span>
        <span class="hl-item"><i class="bi bi-check2-circle"></i> Searing Time 5 Mins</span>
      </div>

      <div class="uses-card">
        <div class="uses-header">
          <span class="uses-title"><i class="bi bi-fire"></i> Best Cooked In</span>
          <span class="uses-hint">Culinary Pairings</span>
        </div>
        <div class="uses">
          <span>Stir-fry</span>
          <span>Garlic Butter Roast</span>
          <span>Curry</span>
          <span>Biryani</span>
          <span>Creamy Pasta</span>
          <span>Crispy Tempura</span>
        </div>
      </div> -->
    </div>
  </div>

  <div class="wrap oyster-gallery-grid" data-reveal>
    <div class="oyster-card">
      <div class="oyster-card-img">
        <img src="assets/images/oyster-2.png" alt="Dense Meaty Caps" loading="lazy">
      </div>
      <h4>Dense Meaty Caps</h4>
      <p>Firm, silky texture with deep umami that sears beautifully without shrinking or releasing excess water.</p>
    </div>
    <div class="oyster-card">
      <div class="oyster-card-img">
        <img src="assets/images/oyster-1.webp" alt="Deep Feather Gills" loading="lazy">
      </div>
      <h4>Deep Feather Gills</h4>
      <p>Delicate gill folds that drink up herb butter, garlic, olive oil, and regional spices instantly.</p>
    </div>
    <div class="oyster-card">
      <div class="oyster-card-img">
        <img src="assets/images/oyster-3.png" alt="100% Kitchen Ready" loading="lazy">
      </div>
      <h4>100% Kitchen Ready</h4>
      <p>Hand-trimmed and sorted tender stems so every gram is succulent, flavorful and ready to cook.</p>
    </div>
  </div>
</section>

<!-- OYSTER MUSHROOM COLLECTION -->
<section class="collection-hero" id="collection">
  <div class="wrap">
    <div class="collection-copy">
      <span class="collection-eyebrow"><i class="bi bi-patch-check-fill"></i> Fresh Farm Harvest</span>
      <h2>Oyster Mushroom<br>Collection</h2>
      <p class="collection-desc">Fresh pearl, king, and elm oyster mushrooms, hand-picked at 4 AM from our clean, organic Delhi NCR grow-rooms.</p>
      <a class="collection-btn" href="#our-process">View the collection <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="collection-stage">
      <!-- 1: Elm Oyster -->
      <div class="col-card col-card-left" data-reveal>
        <div class="col-card-bg bg-elm"></div>
        <div class="col-card-img">
          <img src="assets/images/oyster-4.png" alt="Fresh Elm Oyster Mushroom" loading="lazy">
        </div>
        <div class="col-card-body">
          <span class="col-card-tag">Elm Oyster</span>
          <h4>Delicate &amp; Crisp</h4>
          <p class="col-card-sub">Silky fan gills, gentle natural aroma</p>
        </div>
      </div>

      <!-- 2: Pearl Oyster (Center Featured) -->
      <div class="col-card col-card-center is-featured" data-reveal>
        <span class="col-card-badge"><i class="bi bi-star-fill"></i> Farm Favorite</span>
        <div class="col-card-bg bg-pearl"></div>
        <div class="col-card-img">
          <img src="assets/images/oyster-1.webp" alt="Fresh Pearl Oyster Mushroom Cluster" loading="lazy">
        </div>
        <div class="col-card-body">
          <span class="col-card-tag">Pearl Oyster</span>
          <h4>Signature Cluster</h4>
          <p class="col-card-sub">Meaty bite, prime morning harvest</p>
        </div>
      </div>

      <!-- 3: King Oyster -->
      <div class="col-card col-card-right" data-reveal>
        <div class="col-card-bg bg-king"></div>
        <div class="col-card-img">
          <img src="assets/images/oyster-5.png" alt="King Oyster Mushroom" loading="lazy">
        </div>
        <div class="col-card-body">
          <span class="col-card-tag">King Oyster</span>
          <h4>Thick &amp; Succulent</h4>
          <p class="col-card-sub">Velvety caps, rich umami flavor</p>
        </div>
      </div>
    </div>
  </div>

  <!-- <svg class="collection-cloud" id="collectionCloud" viewBox="0 0 1200 140" preserveAspectRatio="none" aria-hidden="true"><path id="collectionCloudbase" d=""/></svg> -->
</section>
<section class="story" id="our-process">
  <div class="story-head" data-reveal >
    <span class="story-tag"><i class="bi bi-seedling"></i> How We Grow</span>
    <h2 class="h2">Our Process</h2>
    <p class="story-sub ">From fresh wheat straw to your kitchen plate in 12 carefully controlled steps.</p>
  </div>

  <?php
  // Step data: PHP is the single source of truth. The carousel below is built from it.
  // info = 3 short points shown under each step's description (edit freely).
  $processSteps = [
        ["step"=>1,  "title"=>"Raw Material Preparation", "desc"=>"Preparing clean straw substrate for cultivation.",    "info"=>["Fresh, clean wheat straw","Chopped to uniform size","Checked for mould & damp"], "img"=>"assets/process/process-1.jpg"],
        ["step"=>2,  "title"=>"Straw Soaking",                                    "info"=>["Soaked in clean water","Around 6-8 hours","Extra water drained off"], "img"=>"assets/process/process-2.jpg"],
        ["step"=>3,  "title"=>"Pasteurization",                  "info"=>["Hot water / steam treatment","Around 65°C for 1-2 hours","Cooled before spawning"], "img"=>"assets/process/process-3.jpg"],
        ["step"=>4,  "title"=>"Spawn Mixing",                   "info"=>["Fresh, healthy spawn","Mixed evenly in layers","Done in a clean area"], "img"=>"assets/process/process-4.jpg"],
        ["step"=>5,  "title"=>"Bag Filling",                        "info"=>["Packed in clean bags","Pressed firmly, no air gaps","Tied & marked with date"], "img"=>"assets/process/process-5.jpg"],
        ["step"=>6,  "title"=>"Mycelium Growth",                   "info"=>["Dark, controlled room","Around 2-3 weeks","White growth covers the bag"], "img"=>"assets/process/process-6.jpg"],
        ["step"=>7,  "title"=>"Pinhead Formation",                    "info"=>["Bags opened & misted","Fresh air and humidity","Pins show in 2-3 days"], "img"=>"assets/process/process-7.jpg"],
        ["step"=>8,  "title"=>"Mushroom Growing",                      "info"=>["High-humidity grow room","Ready in a few days","Even, healthy clusters"], "img"=>"assets/process/process-8.jpg"],
        ["step"=>9,  "title"=>"Harvesting",                      "info"=>["Hand-picked at 4 AM","Only mature, firm caps","Gentle twist, no damage"], "img"=>"assets/process/process-9.jpg"],
        ["step"=>10, "title"=>"Cleaning & Sorting",                  "info"=>["Stem base trimmed","Graded by size & quality","Damaged pieces removed"], "img"=>"assets/process/process-10.jpg"],
        ["step"=>11, "title"=>"Packaging",                         "info"=>["Food-grade packing","Kept cool at 4°C","Weighed & sealed"], "img"=>"assets/process/process-11.jpg"],
        ["step"=>12, "title"=>"Market Delivery",          "info"=>["Cold-chain delivery","At your kitchen in 24 hours","Across Delhi NCR"], "img"=>"assets/process/process-12.jpg"],
      ];
  ?>
  <div class="sq" id="sq" role="region" aria-roledescription="carousel" aria-label="Our process, step by step">
    <div class="sq-controls">
      <button type="button" class="sq-arrow" data-dir="-1" aria-label="Previous step"><i class="bi bi-chevron-left"></i></button>
      <button type="button" class="sq-arrow" data-dir="1" aria-label="Next step"><i class="bi bi-chevron-right"></i></button>
    </div>
    <div class="sq-window">
      <div class="sq-strip" role="tablist" aria-label="Process steps">
        <?php foreach ($processSteps as $i => $p): ?>
        <button type="button" class="sq-tab" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-label="Step <?php echo sprintf('%02d', $p['step']); ?>: <?php echo htmlspecialchars($p['title']); ?>">
          <img src="<?php echo htmlspecialchars($p['img']); ?>" alt="" loading="lazy" draggable="false">
          <span class="sq-badge">Step <?php echo sprintf('%02d', $p['step']); ?></span>
        </button>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="sq-panels" aria-live="polite">
      <?php foreach ($processSteps as $i => $p): $isLast = ($i === count($processSteps) - 1); ?>
      <div class="sq-copy<?php echo $i === 0 ? ' is-front' : ''; ?>" <?php echo $i === 0 ? '' : 'aria-hidden="true"'; ?>>
        <p><span class="sq-title"><?php echo htmlspecialchars($p['title']); ?>.</span> <span class="sq-desc"><?php echo htmlspecialchars(trim((!empty($p['desc']) ? $p['desc'] . ' ' : '') . implode(' · ', $p['info']) . '.')); ?></span></p>
        <?php if ($isLast): ?>
        <a class="sq-btn" href="<?php echo htmlspecialchars($wa); ?>" target="_blank" rel="noopener">Order fresh mushrooms <i class="bi bi-arrow-right"></i></a>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PLATE: scroll-driven frames -->
<section class="plate" id="plate">
  <div class="wrap">
    <div class="story-head" data-reveal>
      <span class="story-tag"><i class="bi bi-fire"></i> Fresh To Plate</span>
      <h2 class="h2">From Pan to Plate</h2>
      <p class="story-sub">Watch tender oyster mushrooms sear and glaze to golden, savory perfection.</p>
    </div>

    <div class="plate-stage" id="plateStage" data-reveal>
      <canvas id="plateCanvas"></canvas>
      <div class="beats">
        <div class="pcap active" id="pcap-a">
          <h2>Fresh in</h2>
          <p>Cleaned oyster clusters with fresh herbs and garlic.</p>
        </div>
        <div class="pcap" id="pcap-b">
          <h2>Falling in</h2>
          <p>Every piece sears and browns in hot olive oil.</p>
        </div>
        <div class="pcap" id="pcap-c">
          <h2>On your plate</h2>
          <p>Glazed, aromatic and ready to savor.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VEDYRA NATURAL SHOWCASE -->
<section class="vedyra" id="vedyra-natural">
  <div class="wrap">
    <div class="vedyra-grid">
      <div class="vedyra-copy" data-reveal>
        <div class="vedyra-head">
          <h2 class="vedyra-title">Vedyra Natural</h2>
          <p class="vedyra-sub">Premium Oyster mushroom</p>
        </div>
        <a class="vedyra-btn" href="#collection">Explore More</a>
      </div>

      <div class="vedyra-visual" data-reveal>
        <img src="assets/images/oyster-mushroom.png" alt="Vedyra Natural Premium Oyster Mushroom" loading="lazy">
      </div>
    </div>
  </div>
</section>

<!-- STORY: scroll-driven frames -->
<section class="plate farm-story" id="our-story">
  <div class="wrap">
    <div class="story-head" data-reveal>
      <span class="story-tag"><i class="bi bi-journal-richtext"></i> Farm To Family</span>
      <h2 class="h2">Our Story</h2>
      <p class="story-sub">See how clean wheat straw, honest care, and pure harvesting bring wholesome flavor home.</p>
    </div>

    <div class="plate-stage" id="storyStage" data-reveal>
      <canvas id="storyCanvas"></canvas>
      <div class="beats">
        <div class="pcap active" id="scap-a">
          <h2>Pure Roots</h2>
          <p>Fresh wheat straw soaked and prepared cleanly on our family farm.</p>
        </div>
        <div class="pcap" id="scap-b">
          <h2>Grown With Care</h2>
          <p>Nurtured daily until lush, organic oyster clusters bloom.</p>
        </div>
        <div class="pcap" id="scap-c">
          <h2>Farm to Family</h2>
          <p>Delivered fresh to enrich everyday meals in your kitchen.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="reviews" id="testimonials">
  <div class="wrap reviews-top">
    <div>
      <span class="eyebrow">Customer Reviews</span>
      <h2 class="h2" data-reveal>Loved by Kitchens</h2>
      <p class="reviews-sub">Home cooks, restaurant chefs and cloud kitchens across Delhi NCR trust us for fresh, clean oyster mushrooms every week.</p>
    </div>
    
  </div>

  <div class="rows">
    <div class="row-track" data-dir="-1">
      <?php
      $a = [
        [
          "name"  => "Pooja Batra",
          "org"   => "Greater Kailash, New Delhi",
          "quote" => "The freshest oyster mushrooms in Delhi NCR. Firm texture and great natural aroma that elevates every dish.",
          "img"   => "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Michael Grants",
          "org"   => "Appers to Grapes, Gurugram",
          "quote" => "Pristine quality every single order. Clean stems that sear beautifully in brown butter with zero spoilage.",
          "img"   => "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Arunav Roy",
          "org"   => "Botanica Kitchen, Noida",
          "quote" => "No chemical smell, no excess moisture. Just pure, farm-fresh mushrooms harvested right on schedule.",
          "img"   => "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Devika Sen",
          "org"   => "Olive & Thyme Bistro, South Delhi",
          "quote" => "Zero spoilage and morning delivery directly to our kitchen counter. We source all our oyster mushrooms in bulk.",
          "img"   => "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=120&q=80"
        ],
      ];
      foreach ([0,1] as $_) foreach ($a as $t): ?>
      <figure class="rcard"<?php echo $_ ? ' aria-hidden="true"' : ''; ?>>
        <div class="rstars" aria-label="5 out of 5 stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
        <blockquote>“<?php echo htmlspecialchars($t['quote']); ?>”</blockquote>
        <figcaption>
          <div class="av">
            <img src="<?php echo $t['img']; ?>" alt="<?php echo htmlspecialchars($t['name']); ?>" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
            <span class="av-fallback"><?php echo substr($t['name'],0,1); ?></span>
          </div>
          <div class="rcard-info">
            <b><?php echo htmlspecialchars($t['name']); ?></b>
            <span class="rcard-org"><?php echo htmlspecialchars($t['org']); ?></span>
          </div>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <div class="row-track" data-dir="1">
      <?php
      $b = [
        [
          "name"  => "Rhea Kapoor",
          "org"   => "Taste & Platter, Delhi",
          "quote" => "Cooked them in garlic butter and herbs, and my family finished the entire plate in minutes!",
          "img"   => "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Chef Imran Ali",
          "org"   => "Smoke & Spice Grill, Gurugram",
          "quote" => "Meaty bite with zero sliminess. Perfect texture and consistency for our signature crispy mushroom starters.",
          "img"   => "https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Neha Verma",
          "org"   => "Vasant Kunj, New Delhi",
          "quote" => "Fresh, clean, and packed with care to preserve moisture. Now our weekly household staple order.",
          "img"   => "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Karan Malhotra",
          "org"   => "Wok & Skillet Co., Delhi",
          "quote" => "Super dependable daily supply and top-notch quality at honest farm rates. Never missed a delivery slot.",
          "img"   => "https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=120&q=80"
        ],
      ];
      foreach ([0,1] as $_) foreach ($b as $t): ?>
      <figure class="rcard"<?php echo $_ ? ' aria-hidden="true"' : ''; ?>>
        <div class="rstars" aria-label="5 out of 5 stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
        <blockquote>“<?php echo htmlspecialchars($t['quote']); ?>”</blockquote>
        <figcaption>
          <div class="av">
            <img src="<?php echo $t['img']; ?>" alt="<?php echo htmlspecialchars($t['name']); ?>" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
            <span class="av-fallback"><?php echo substr($t['name'],0,1); ?></span>
          </div>
          <div class="rcard-info">
            <b><?php echo htmlspecialchars($t['name']); ?></b>
            <span class="rcard-org"><?php echo htmlspecialchars($t['org']); ?></span>
          </div>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta" id="order-today">
  <div class="wrap">
    <div class="cta-box" data-reveal>
      <h2 class="h2">Fresh Oyster Mushrooms</h2>
      <p>Harvested fresh at 4 AM from our organic Delhi NCR grow-rooms and cold-delivered to your kitchen or restaurant within 24 hours.</p>
      <div class="cta-actions">
        <a class="btn-solid big" href="<?php echo htmlspecialchars($wa); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Order on WhatsApp</a>
        <a class="cta-btn-outline" href="#collection"><i class="bi bi-grid"></i> Explore Collection</a>
      </div>
    </div>
  </div>
</section>

<footer class="foot" id="contact">
  <div class="wrap foot-grid">
    <div>
      <h5><?php echo $farmName; ?></h5>
      <p><a href="https://maps.app.goo.gl/rurUfDgriS5A2NtWA" target="_blank" rel="noopener"><i class="bi bi-geo-alt-fill"></i> B-10, Sector 2, Noida</a></p>
      <p><a href="tel:+919711941108"><i class="bi bi-telephone-fill"></i> +91 9711 9411 08</a></p>
      <p><a href="https://mail.google.com/mail/?view=cm&fs=1&to=info@motozo.in" target="_blank" rel="noopener"><i class="bi bi-envelope-fill"></i> info@motozo.in</a></p>
    </div>
    <div>
      <h5>Explore</h5>
      <a href="#experience">Home</a><a href="#oyster">Oyster</a><a href="#collection">Collection</a><a href="#our-process">Our Process</a><a href="#our-story">Our Story</a><a href="#testimonials">Reviews</a>
    </div>
    <div>
      <h5>Connect</h5>
      <a href="<?php echo htmlspecialchars($wa); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> WhatsApp Us</a>
      <a href="https://instagram.com" target="_blank" rel="noopener"><i class="bi bi-instagram"></i> Instagram</a>
      <a href="https://facebook.com" target="_blank" rel="noopener"><i class="bi bi-facebook"></i> Facebook</a>
    </div>
  </div>
  <div class="copy">&copy; <?php echo date('Y'); ?> <?php echo $farmName; ?>. All rights reserved.</div>
</footer>

<script src="assets/vendor/lenis.min.js"></script>
<script>
/* Smooth scrolling (Lenis). Skipped for users who prefer reduced motion. */
(function(){
  if(!window.Lenis || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const lenis = new Lenis({
    duration: 1.15,
    easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
    anchors: true
  });
  window.__lenis = lenis;
  document.documentElement.classList.add('lenis');
  const raf = t => { lenis.raf(t); requestAnimationFrame(raf); };
  requestAnimationFrame(raf);
})();
</script>
<script>
(function(){
  'use strict';
  const COUNT=50, imgs=[]; let loaded=0, target=0, cur=0, smoothTravelT=0, thumbSwitching=false, travelManualStop=false, heroLastImg=null;
  const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
  const canvas=$('#mushroomCanvas'), ctx=canvas.getContext('2d');
  const hero=$('.scrolly'), nav=$('#nav'), bar=$('#scrollProgressBar'), hint=$('#hint');
  const beats=[['beat-a',0,.17],['beat-b',.2,.4],['beat-c',.42,.62],['beat-d',.64,.82],['beat-e',.85,1]].map(b=>[document.getElementById(b[0]),b[1],b[2]]);
  
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;

  function size(){
    const d=Math.min(devicePixelRatio||1,2),w=innerWidth,h=innerHeight;
    canvas.width=w*d;canvas.height=h*d;canvas.style.width=w+'px';canvas.style.height=h+'px';
    ctx.setTransform(d,0,0,d,0,0);
    ctx.imageSmoothingEnabled=true;
    ctx.imageSmoothingQuality='high';
    draw(Math.round(cur));
  }
  function draw(i){
    const idx = Math.min(Math.max(i, 0), COUNT - 1), w = innerWidth, h = innerHeight;
    let img = imgs[idx];
    if(!img || !img.complete || !img.naturalWidth){
      let found = null;
      for(let step = 1; step < 30; step++){
        const prevIm = imgs[idx - step], nextIm = imgs[idx + step];
        if(prevIm && prevIm.complete && prevIm.naturalWidth){ found = prevIm; break; }
        if(nextIm && nextIm.complete && nextIm.naturalWidth){ found = nextIm; break; }
      }
      img = found || heroLastImg;
    }
    if(!img || !img.complete || !img.naturalWidth) return;
    heroLastImg = img;
    ctx.clearRect(0,0,w,h);
    const s=Math.max(w/img.naturalWidth,h/img.naturalHeight),dw=img.naturalWidth*s,dh=img.naturalHeight*s;
    ctx.drawImage(img,(w-dw)/2,(h-dh)/2,dw,dh);
  }
  for(let i=0;i<COUNT;i++){
    const im=new Image();im.src='assets/hero/hero-'+(i+1)+'.jpg';
    const tick=()=>{
      loaded++;
      const lb=$('#loaderBar'), lp=$('#loaderPercent');
      if(lb) lb.style.width=Math.floor(loaded/COUNT*100)+'%';
      if(lp) lp.textContent=Math.floor(loaded/COUNT*100)+'%';
      if(i===0)draw(0);
    };
    im.onload=tick;im.onerror=tick;imgs.push(im);
  }

  const prog=(el)=>{
    if(!el) return 0;
    const r=el.getBoundingClientRect(),m=el.offsetHeight-innerHeight;
    return m>0?Math.min(Math.max(-r.top/m,0),1):0;
  };

  // Reusable scroll-driven frame stage controller (Plate & Story sections)
  function createFrameScrollSection(cfg){
    const sec = $(cfg.secSel), cv = $(cfg.canvasSel);
    const stage = cv ? cv.parentElement : null;
    const head = sec ? sec.querySelector('.story-head') : null;
    const ctx2d = cv ? cv.getContext('2d') : null;
    const caps = cfg.caps.map(b => [document.getElementById(b[0]), b[1], b[2]]);
    const total = cfg.count;
    const imgsArr = [];
    let curF = 0, lastValidImg = null, loadedAll = false, stickyTopPx = 76;

    function updateStickyTop(){
      if(!stage) return;
      const vh = window.innerHeight || 800;
      const sh = stage.offsetHeight || 450;
      const navH = (nav && nav.offsetHeight) ? nav.offsetHeight : 68;
      // Keep full-height 16:9 stage centered below navbar; if taller than viewport, pin bottom cleanly inside view so caption stays visible
      stickyTopPx = Math.min(Math.round((vh - sh + navH) / 2), Math.round(vh - sh - 16));
      if(sh <= vh - navH - 24) stickyTopPx = Math.max(navH + 8, stickyTopPx);
      stage.style.top = stickyTopPx + 'px';
    }

    function size(){
      if(!cv || !ctx2d) return;
      const box = cv.parentElement;
      const w = box ? box.clientWidth : (cv.clientWidth || 800);
      const h = box ? box.clientHeight : (cv.clientHeight || 450);
      const d = Math.min(devicePixelRatio || 1, 2);
      cv.width = w * d;
      cv.height = h * d;
      cv.style.width = w + 'px';
      cv.style.height = h + 'px';
      ctx2d.setTransform(d, 0, 0, d, 0, 0);
      ctx2d.imageSmoothingEnabled = true;
      ctx2d.imageSmoothingQuality = 'high';
      updateStickyTop();
      drawFrame(curF);
    }

    function drawFrame(f){
      if(!cv || !ctx2d) return;
      const box = cv.parentElement;
      const w = box ? box.clientWidth : (cv.clientWidth || 800);
      const h = box ? box.clientHeight : (cv.clientHeight || 450);
      const i = Math.min(Math.max(Math.round(f), 0), total - 1);
      let im = imgsArr[i];
      if(!im || !im.complete || !im.naturalWidth){
        // Search nearest loaded frame for smooth zero-flicker scrubbing
        let found = null;
        for(let step = 1; step < 45; step++){
          const prevIm = imgsArr[i - step], nextIm = imgsArr[i + step];
          if(prevIm && prevIm.complete && prevIm.naturalWidth){ found = prevIm; break; }
          if(nextIm && nextIm.complete && nextIm.naturalWidth){ found = nextIm; break; }
        }
        im = found || lastValidImg;
      }
      if(!im || !im.complete || !im.naturalWidth) return;
      lastValidImg = im;
      const d = Math.min(devicePixelRatio || 1, 2);
      const targetW = Math.round(w * d), targetH = Math.round(h * d);
      if(cv.width !== targetW || cv.height !== targetH){
        cv.width = targetW;
        cv.height = targetH;
        ctx2d.setTransform(d, 0, 0, d, 0, 0);
        ctx2d.imageSmoothingEnabled = true;
        ctx2d.imageSmoothingQuality = 'high';
      }
      ctx2d.clearRect(0, 0, w, h);
      const s = Math.max(w / im.naturalWidth, h / im.naturalHeight);
      const dw = im.naturalWidth * s, dh = im.naturalHeight * s;
      ctx2d.drawImage(im, (w - dw) / 2, (h - dh) / 2, dw, dh);
    }

    function loadSingle(i){
      if(imgsArr[i]) return;
      const im = new Image();
      im.src = cfg.srcFor(i);
      im.onload = () => { if(Math.abs(i - Math.round(curF)) <= 2) drawFrame(curF); };
      imgsArr[i] = im;
    }

    function load(){
      if(loadedAll || !cv) return;
      loadedAll = true;
      for(let i = 0; i < total; i++) loadSingle(i);
    }

    // Key frames load turant (first & last), baaki frames section ke paas aate hi ya page load ke baad preload ho jayenge
    if(cv){
      loadSingle(0);
      loadSingle(total - 1);
      if('IntersectionObserver' in window && sec){
        const preObs = new IntersectionObserver((entries) => {
          if(entries.some(en => en.isIntersecting)){
            load();
            preObs.disconnect();
          }
        }, { rootMargin: '2000px 0px' });
        preObs.observe(sec);
      }
      window.addEventListener('load', () => setTimeout(load, 200));
    }

    function getProgress(){
      if(!sec || !stage) return 0;
      const r = sec.getBoundingClientRect();
      const vh = window.innerHeight || 1;
      const cs = getComputedStyle(sec);
      const padTop = parseFloat(cs.paddingTop) || 0;
      const padBot = parseFloat(cs.paddingBottom) || 0;
      const headH = head ? (head.offsetHeight + (parseFloat(getComputedStyle(head).marginBottom) || 0)) : 0;
      const offsetInSec = padTop + headH;
      const sh = stage.offsetHeight || 450;

      const stageNaturalTop = r.top + offsetInSec;
      const entryStart = vh * 0.92;
      const entryFrac = 0.14;

      if(stageNaturalTop >= entryStart) return 0;
      if(r.bottom - padBot <= stickyTopPx + sh) return 1;

      if(stageNaturalTop > stickyTopPx){
        const ep = Math.max(0, Math.min(1, (entryStart - stageNaturalTop) / Math.max(1, entryStart - stickyTopPx)));
        return entryFrac * ep;
      }

      const stickySpan = Math.max(1, sec.offsetHeight - offsetInSec - padBot - sh);
      const sFrac = Math.max(0, Math.min(1, (stickyTopPx - stageNaturalTop) / stickySpan));
      const pinProgress = Math.min(1, sFrac / 0.90);
      return entryFrac + (1 - entryFrac) * pinProgress;
    }

    function tick(){
      if(!sec) return;
      const p = getProgress();
      const tgt = p * (total - 1);

      // Jab edge par ho ya step close ho to smoothly settle karo
      if(Math.abs(tgt - curF) > 0.04){
        curF += (tgt - curF) * 0.30;
        drawFrame(curF);
      } else if(curF !== tgt){
        curF = tgt;
        drawFrame(curF);
      }

      const activeProg = curF / Math.max(1, total - 1);
      caps.forEach(([el, a, b]) => { if(el) el.classList.toggle('active', activeProg >= a && activeProg <= b); });
    }

    size();
    return { size, tick };
  }

  // Plate section (40 frames: plate-1.jpg .. plate-40.jpg) & Story section (288 frames: story-1.png .. story-288.png)
  const plateCtrl = createFrameScrollSection({
    secSel: '#plate',
    canvasSel: '#plateCanvas',
    count: 40,
    srcFor: (i) => 'assets/plate/plate-' + (i + 1) + '.jpg',
    caps: [['pcap-a',0,.33],['pcap-b',.34,.68],['pcap-c',.7,1]]
  });

  const storyCtrl = createFrameScrollSection({
    secSel: '#our-story',
    canvasSel: '#storyCanvas',
    count: 288,
    srcFor: (i) => 'assets/story/story-' + (i + 1) + '.png',
    caps: [['scap-a',0,.34],['scap-b',.35,.69],['scap-c',.7,1]]
  });

  function loop(){
    // hero frame sequence
    const p=prog(hero);target=p*(COUNT-1);
    if(bar) bar.style.height=p*100+'%';
    beats.forEach(([el,a,b])=>{ if(el) el.classList.toggle('active',p>=a&&p<=b); });
    if(hint) hint.classList.toggle('gone',p>.03);
    const d=target-cur;if(Math.abs(d)>.001){cur+=d*.3;draw(Math.round(cur))}
    
    // plate & story ticks
    plateCtrl.tick();
    storyCtrl.tick();

    // Traveling Mushroom across Hero -> Landing smoothly into Section 2 (#oysterMainImg)
    const travelEl = document.getElementById('travelMushroom');
    const oysterSec = document.getElementById('oyster');
    const targetArt = document.getElementById('oysterMainImg');

    if(travelEl && oysterSec && targetArt){
      const winW = window.innerWidth;
      const winH = window.innerHeight;
      const currentScroll = window.scrollY;
      const heroEl = hero;
      const heroRect = heroEl ? heroEl.getBoundingClientRect() : null;
      const artRect = targetArt.getBoundingClientRect();

      // If user scrolled back up into hero, allow travel flight again
      if(p < 0.85 && travelManualStop){
        travelManualStop = false;
      }

      // Target image dimensions matching Section 2 (.oyster-art) exact size
      const hasValidTarget = artRect.width > 20 && artRect.height > 20;
      const targetW = hasValidTarget ? artRect.width : (winW <= 800 ? 240 : Math.min(295, Math.max(240, winW * 0.24)));
      const targetH = hasValidTarget ? artRect.height : (winW <= 800 ? 210 : Math.min(255, Math.max(210, winW * 0.21)));
      const docTargetX = hasValidTarget ? (artRect.left + artRect.width / 2) : (winW <= 800 ? winW * 0.5 : winW * 0.35);
      const docTargetY = (hasValidTarget ? (artRect.top + artRect.height / 2) : (oysterSec.getBoundingClientRect().top + 180)) + currentScroll;

      // Canvas cover math - matches draw(i) cleanly without oversized ballooning
      const s = Math.max(winW / 1280, winH / 720);
      const dw = 1280 * s;
      const dh = 720 * s;
      const ox = (winW - dw) / 2;
      const oy = (winH - dh) / 2;

      const startX = ox + 0.48698 * dw;
      const startY = oy + 0.36366 * dh;
      const startW = 0.16432 * dw;
      const startH = 0.20648 * dh;

      // Hero exit scroll: when sticky canvas finishes and section 2 starts moving into view
      const heroEndScroll = heroRect ? (currentScroll + heroRect.bottom - winH) : (winH * 4);
      const docStartX = startX;
      const docStartY = heroEndScroll + startY;

      // Finish landing early (as soon as Section 2 visual enters upper-middle view so thumbs are ready)
      const landScroll = Math.max(heroEndScroll + 80, docTargetY - (winH * 0.68));
      const travelDist = Math.max(landScroll - heroEndScroll, 80);

      let targetT = 0;
      if(travelManualStop || currentScroll >= landScroll){
        targetT = 1;
      } else if(currentScroll > heroEndScroll){
        targetT = Math.min(Math.max((currentScroll - heroEndScroll) / travelDist, 0), 1);
      } else {
        targetT = 0;
      }

      if(travelManualStop){
        smoothTravelT = 1;
      } else {
        smoothTravelT += (targetT - smoothTravelT) * 0.28;
        if(Math.abs(targetT - smoothTravelT) < 0.002) smoothTravelT = targetT;
      }
      const t = smoothTravelT;

      // Quintic smootherstep easing (zero jolt at departure, zero jolt at landing)
      const ease = t * t * t * (t * (t * 6 - 15) + 10);

      const curDocX = docStartX + (docTargetX - docStartX) * ease;
      const curDocY = docStartY + (docTargetY - docStartY) * ease;

      const curViewX = curDocX;
      const curViewY = curDocY - currentScroll;
      const curW = startW + (targetW - startW) * ease;
      const curH = startH + (targetH - startH) * ease;

      travelEl.style.width = curW.toFixed(1) + 'px';
      travelEl.style.height = curH.toFixed(1) + 'px';
      travelEl.style.transform = `translate3d(${(curViewX - curW / 2).toFixed(1)}px, ${(curViewY - curH / 2).toFixed(1)}px, 0)`;

      const shadowBlur = Math.round(24 * ease);
      const shadowY = Math.round(14 * ease);
      const shadowAlpha = (0.12 * ease).toFixed(3);
      travelEl.style.filter = ease > 0.05 ? `drop-shadow(0 ${shadowY}px ${shadowBlur}px rgba(31,39,35,${shadowAlpha}))` : 'none';

      if(travelManualStop || t >= 0.996){
        // Fully landed or user clicked a thumbnail: hide travel ghost, let #oysterMainImg show freely
        travelEl.style.opacity = '0';
        if(!thumbSwitching && targetArt.style.opacity !== '1') targetArt.style.opacity = '1';
      } else if(t > 0.005){
        const takeoff = Math.min(1, (t - 0.005) / 0.08);
        const handoff = t > 0.90 ? (t - 0.90) / 0.10 : 0;
        travelEl.style.opacity = (takeoff * (1 - handoff)).toFixed(3);
        if(!thumbSwitching) targetArt.style.opacity = handoff.toFixed(3);
      } else {
        // Inside Hero ("Taste It"): show only the real hero-50 mushroom (zero double overlap)
        travelEl.style.opacity = '0';
        if(!thumbSwitching) targetArt.style.opacity = '0';
      }
    }

    if(nav) nav.classList.toggle('scrolled',scrollY>80);
    requestAnimationFrame(loop);
  }

  // reveal observer
  const io=new IntersectionObserver(es=>es.forEach(e=>{
    if(!e.isIntersecting)return;e.target.classList.add('in');io.unobserve(e.target);
  }),{threshold:.25});
  $$('[data-reveal]').forEach(el=>io.observe(el));

  // count-up observer
  const cio=new IntersectionObserver(es=>es.forEach(e=>{
    if(!e.isIntersecting)return;cio.unobserve(e.target);
    const end=parseFloat(e.target.dataset.count),dec=+e.target.dataset.dec||0,t0=performance.now();
    (function step(t){const k=Math.min((t-t0)/1400,1);e.target.textContent=(end*(1-Math.pow(1-k,3))).toFixed(dec);if(k<1)requestAnimationFrame(step)})(t0);
  }),{threshold:.6});
  $$('[data-count]').forEach(el=>cio.observe(el));

  // smooth anchor clicks with header offset
  $$('a[href^="#"]').forEach(a=>a.addEventListener('click',e=>{
    const t=document.querySelector(a.getAttribute('href'));if(!t)return;e.preventDefault();
    const off=t.classList.contains('plate')?0:60;
    scrollTo({top:t.getBoundingClientRect().top+scrollY-off,behavior:'smooth'});
  }));

  // oyster interactive thumbnail switcher (smooth cross-fade & scale)
  const mainOysterImg = $('#oysterMainImg'), thumbBtns = $$('.thumb-btn');

  // Pre-cache all 5 images in memory so clicking is instant with zero network stutter
  thumbBtns.forEach(btn => {
    const s = btn.dataset.src;
    if(s){ const img = new Image(); img.src = s; }
  });

  thumbBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      if(btn.classList.contains('active') || thumbSwitching) return;
      thumbSwitching = true;
      travelManualStop = true;
      smoothTravelT = 1;
      const tEl = document.getElementById('travelMushroom');
      if(tEl) tEl.style.opacity = '0';

      thumbBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const src = btn.dataset.src;
      if(mainOysterImg && src){
        // Silky smooth fade out & micro scale
        mainOysterImg.style.transition = 'opacity .24s cubic-bezier(.2,.8,.25,1), transform .24s cubic-bezier(.2,.8,.25,1)';
        mainOysterImg.style.opacity = '0';
        mainOysterImg.style.transform = 'scale(0.92) translateY(6px)';

        setTimeout(() => {
          mainOysterImg.src = src;
          // Smooth fade in & settle (all 5 images keep uniform size)
          requestAnimationFrame(() => {
            mainOysterImg.style.opacity = '1';
            mainOysterImg.style.transform = 'scale(1) translateY(0)';
            setTimeout(() => {
              mainOysterImg.style.transition = '';
              thumbSwitching = false;
            }, 260);
          });
        }, 220);
      } else {
        thumbSwitching = false;
      }
    });
  });
 // process carousel (Step 1 se 12 tak, 12 complete hone par niche wala section)
(function(){
  const track = document.getElementById('pcTrack'); if(!track) return;
  const panels = [...track.children];
  const dotsWrap = document.getElementById('pcDots');
  const prev = document.getElementById('pcPrev'), next = document.getElementById('pcNext');
  const vp = track.parentElement;
  const storySec = document.getElementById('our-process');
  const nextSec = document.getElementById('plate') || storySec.nextElementSibling;
  const prevSec = document.getElementById('oyster') || storySec.previousElementSibling;
  
  let idx = 0;
  const total = panels.length; // 12
  const maxIdx = total - 1; // 11

  // Position sync: upar se aane par Step 1 (0), niche se aane par Step 12 (maxIdx)
  window.addEventListener('scroll', () => {
    if (!storySec) return;
    const r = storySec.getBoundingClientRect();
    if (r.top > window.innerHeight * 0.85) {
      if (idx !== 0) go(0);
    } else if (r.bottom < 0) {
      if (idx !== maxIdx) go(maxIdx);
    }
  }, { passive: true });

  // 12 steps indicators
  const DOTS = 3;
  dotsWrap.innerHTML = '';
  for(let i = 0; i < DOTS; i++){
    const b = document.createElement('button');
    b.setAttribute('aria-label', 'Group ' + (i+1));
    b.addEventListener('click', () => {
      go(Math.round(i * maxIdx / (DOTS - 1)));
    });
    dotsWrap.appendChild(b);
  }
  const dots = [...dotsWrap.children];

  function getOffset(n){
    const p = panels[n];
    if(!p) return 0;
    const maxScroll = track.scrollWidth - vp.clientWidth;
    if(maxScroll <= 0) return 0;

    // First card aligns neatly near left with natural padding
    if(n === 0) return 0;
    
    // Last card aligns so right side has zero extra empty space
    if(n === maxIdx) return maxScroll;

    // Middle cards center smoothly
    const centerOffset = p.offsetLeft - (vp.clientWidth - p.offsetWidth) / 2;
    return Math.max(0, Math.min(maxScroll, centerOffset));
  }

  function go(n){
    idx = Math.max(0, Math.min(maxIdx, n));
    const offset = getOffset(idx);
    track.style.transform = 'translateX(' + (-offset) + 'px)';

    // The exact 3 visible cards on stage:
    let leftIdx, centerIdx, rightIdx;
    if (idx === 0) {
      leftIdx = 0;
      centerIdx = 1;
      rightIdx = 2;
    } else if (idx === maxIdx) {
      leftIdx = maxIdx - 2;
      centerIdx = maxIdx - 1;
      rightIdx = maxIdx;
    } else {
      leftIdx = idx - 1;
      centerIdx = idx;
      rightIdx = idx + 1;
    }

    panels.forEach((el, i) => {
      const isActive = (i === idx);
      const isVisible = (i === leftIdx || i === centerIdx || i === rightIdx);
      const isLeft = (i === leftIdx && !isActive);
      const isRight = (i === rightIdx && !isActive);

      el.classList.toggle('is-active', isActive);
      el.classList.toggle('is-visible', isVisible);
      el.classList.toggle('is-left', isLeft);
      el.classList.toggle('is-right', isRight);
      el.setAttribute('data-diff', i - idx);
    });
    const group = Math.min(DOTS - 1, Math.floor(idx / (total / DOTS)));
    dots.forEach((d, i) => d.classList.toggle('active', i === group));
  }

  if(prev) {
    prev.addEventListener('click', () => {
      if(idx > 0) go(idx - 1);
    });
  }

  if(next) {
    next.addEventListener('click', () => {
      if(idx < maxIdx) {
        go(idx + 1);
      } else if(nextSec) {
        nextSec.scrollIntoView({ behavior: 'smooth' });
      }
    });
  }

  panels.forEach((el, i) => {
    el.addEventListener('click', () => {
      go(i);
    });
  });

  // Mouse wheel & trackpad scroll: Step 1 se 12 tak slide hoga, dono directions me smooth chalega
  let wheelAcc = 0;
  let lastWheelTime = 0;
  let stepCooldownUntil = 0;

  const handleWheel = (e) => {
    const dy = e.deltaY;
    const dx = e.deltaX;
    const delta = Math.abs(dy) > Math.abs(dx) ? dy : dx;
    if (Math.abs(delta) < 1) return;

    if (storySec) {
      const r = storySec.getBoundingClientRect();
      const vr = vp ? vp.getBoundingClientRect() : r;
      const vh = window.innerHeight;

      // Stage screen se bahar ho to ignore
      if (vr.bottom < 40 || vr.top > vh - 40) return;

      // Aane par check (scroll down): section top <= 95 ya pura stage screen me fit ho
      if (delta > 0 && r.top > 95 && vr.bottom > vh - 10) return;

      // Aane par check (scroll up): section bottom >= vh - 80 ya stage top screen me aaye
      if (delta < 0 && r.bottom < vh - 80 && vr.top < 65) return;
    }

    // Jane par check: Step 12 par niche scroll -> agla section; Step 1 par upar scroll -> pichhla section
    if (delta > 0 && idx >= maxIdx) return;
    if (delta < 0 && idx <= 0) return;

    e.preventDefault();

    const now = Date.now();
    if (now - lastWheelTime > 180 || (wheelAcc !== 0 && (wheelAcc > 0) !== (delta > 0))) {
      wheelAcc = 0;
    }
    lastWheelTime = now;
    wheelAcc += delta;

    if (now < stepCooldownUntil) return;

    if (Math.abs(wheelAcc) >= 36) {
      const dir = wheelAcc > 0 ? 1 : -1;
      go(idx + dir);
      wheelAcc = 0;
      stepCooldownUntil = now + 110;
    }
  };

  if (storySec) storySec.addEventListener('wheel', handleWheel, { passive: false });
  else vp.addEventListener('wheel', handleWheel, { passive: false });

  // Touch swipe support for mobile
  let touchStartX = 0;
  vp.addEventListener('touchstart', (e) => {
    touchStartX = e.touches[0].clientX;
  }, { passive: true });
  vp.addEventListener('touchend', (e) => {
    const diffX = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diffX) > 35) {
      if (diffX > 0 && idx < maxIdx) go(idx + 1);
      else if (diffX < 0 && idx > 0) go(idx - 1);
    }
  }, { passive: true });

  addEventListener('resize', () => go(idx));
  window.addEventListener('load', () => go(0));
  setTimeout(() => go(0), 40);
})();
  addEventListener('resize',()=>{size();plateCtrl.size();storyCtrl.size()});
  size();
  requestAnimationFrame(loop);

  // Dynamic cloud divider for Collection section
  (function(){
    var svg = document.getElementById('collectionCloud');
    if(!svg) return;
    var ns = 'http://www.w3.org/2000/svg';
    var pts = [];
    for(var x = -10; x <= 1210; x += 44){
      var t = (x - 600) / 600;
      var y = 34 + 58 * (1 - t * t);
      pts.push([x, y]);
      var c = document.createElementNS(ns, 'circle');
      c.setAttribute('cx', x);
      c.setAttribute('cy', y + 10);
      c.setAttribute('r', 30);
      svg.appendChild(c);
    }
    var path = 'M0 140L0 ' + (pts[0][1] + 20);
    pts.forEach(function(p){ path += ' L' + p[0] + ' ' + (p[1] + 20); });
    path += ' L1200 140Z';
    var base = document.getElementById('collectionCloudbase');
    if(base) base.setAttribute('d', path);
  })();
})();
</script>
<script>
/* Process squeeze carousel: plain JavaScript, no framework.
   The strip keeps every step in one row. Steps are ordered by distance from the
   open one, so the open step is always first, the next three are columns, the
   rest are slats, and the steps already passed sit as slats just off the left. */
(function(){
  const root = document.getElementById('sq');
  if(!root) return;
  const win = root.querySelector('.sq-window');
  const strip = root.querySelector('.sq-strip');
  const tabs = [...strip.querySelectorAll('.sq-tab')];
  const copies = [...root.querySelectorAll('.sq-copy')];
  const n = tabs.length;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const GAP = 16, SLAT = 8, SLATGAP = 8, INTERVAL = 2000;
  const maxD = Math.ceil(n / 2) - 1;         // furthest step we show to the right
  let active = 0, timer = null, paused = false;
  let hero = 0, cols = 0, colW = [];

  const wrapD = d => { d = ((d % n) + n) % n; return d > maxD ? d - n : d; };

  function layout(){
    const W = win.clientWidth;
    if(!W || n === 0) return;
    if(maxD <= 0){                            // a single step fills the row
      hero = W; cols = 0; colW = [];
    } else if(W < 640){                       // phones: big picture, slats on the right
      cols = 0;
      const tail = Math.min(3, maxD);
      hero = W - tail * (SLAT + SLATGAP);
      colW = [];
    } else {                                  // desktop/tablet: hero + 3 columns + slats
      hero = Math.min(W * 0.6, 604);
      cols = Math.min(3, maxD);
      const tail = Math.min(3, maxD - cols);
      const weights = [[1], [0.6, 0.4], [0.5, 0.3, 0.2]][cols - 1];
      const room = W - hero - cols * GAP - tail * (SLAT + SLATGAP);
      colW = weights.map(w => room * w);
    }
    const H = Math.max(180, hero * 9 / 16);   // the hero keeps a 16:9 picture
    root.style.setProperty('--sq-hero', hero + 'px');
    win.style.height = H + 'px';
  }

  function update(){
    let leftPx = 0;
    tabs.forEach((tab, i) => {
      const d = wrapD(i - active);
      const isCol = d >= 1 && d <= cols;
      const w = d === 0 ? hero : (isCol ? colW[d - 1] : SLAT);
      const m = d === 0 ? 0 : (isCol ? GAP : SLATGAP);
      tab.style.order = d;
      tab.style.width = w + 'px';
      tab.style.marginLeft = m + 'px';
      tab.classList.toggle('is-front', d === 0);
      tab.setAttribute('aria-selected', d === 0 ? 'true' : 'false');
      tab.tabIndex = d === 0 ? 0 : -1;
      if(d < 0) leftPx += SLAT + SLATGAP;
    });
    strip.style.transform = `translateX(${-leftPx}px)`;
    copies.forEach((c, i) => {
      const on = i === active;
      c.classList.toggle('is-front', on);
      c.setAttribute('aria-hidden', on ? 'false' : 'true');
    });
  }

  function schedule(){
    clearTimeout(timer);
    if(reduce || paused || n < 2) return;
    timer = setTimeout(() => goTo(active + 1), INTERVAL);
  }

  function goTo(i){
    active = ((i % n) + n) % n;
    update();
    schedule();
  }

  tabs.forEach((tab, i) => tab.addEventListener('click', () => { if(i !== active) goTo(i); }));
  root.querySelectorAll('.sq-arrow').forEach(b =>
    b.addEventListener('click', () => goTo(active + Number(b.dataset.dir))));

  root.addEventListener('keydown', e => {
    if(e.key === 'ArrowRight'){ e.preventDefault(); goTo(active + 1); }
    if(e.key === 'ArrowLeft'){ e.preventDefault(); goTo(active - 1); }
  });

  // swipe on touch screens
  let sx = null;
  win.addEventListener('pointerdown', e => { sx = e.clientX; });
  win.addEventListener('pointerup', e => {
    if(sx === null) return;
    const dx = e.clientX - sx; sx = null;
    if(Math.abs(dx) > 40) goTo(active + (dx < 0 ? 1 : -1));
  });

  // pause autoplay while the reader is on the carousel
  const pause = () => { paused = true; clearTimeout(timer); };
  const resume = () => { paused = false; schedule(); };
  root.addEventListener('mouseenter', pause);
  root.addEventListener('mouseleave', resume);
  root.addEventListener('focusin', pause);
  root.addEventListener('focusout', resume);

  // relayout on any width change (rotation, window resize)
  new ResizeObserver(() => { layout(); update(); }).observe(win);
  layout(); update(); schedule();
  requestAnimationFrame(() => root.classList.add('is-ready'));
})();
</script>
<script>
/* 3D tilt for cards: only on devices with a precise pointer and no reduced-motion request */
(function(){
  if(matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if(!matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  document.querySelectorAll('.oyster-card').forEach(card => {
    card.addEventListener('pointermove', e => {
      const r = card.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      card.style.transform =
        `perspective(900px) translateY(-6px) rotateX(${(-y * 8).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg)`;
    });
    card.addEventListener('pointerleave', () => { card.style.transform = ''; });
  });
})();
</script>
</body>
</html>