<?php
$farmName = "Mushroom";
$whatsappNumber = "7982440029";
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
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,800;1,9..144,400&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    :root{
      --forest:#33423B; --earth:#673815; --white:#FCFCFC;
      --f-a:rgba(51,66,59,.12); --w-a:rgba(252,252,252,.14); --w-b:rgba(252,252,252,.72);
      --hero-bg:var(--forest);
      --serif:'Fraunces',Georgia,serif; --sans:'DM Sans',system-ui,sans-serif;
    }
    *{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{background:var(--forest);color:var(--white);font:400 1.05rem/1.65 var(--sans);overflow-x:hidden}
    img{max-width:100%;display:block}
    a{color:inherit;text-decoration:none}
    :focus-visible{outline:2px solid var(--white);outline-offset:3px}
    .wrap{max-width:1500px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}
    .h2{font:600 clamp(2.5rem,5vw,4.2rem)/1.15 var(--serif);letter-spacing:-.01em;margin:0 0 1rem}
    .body{font-size:1.1rem;max-width:34rem;color:inherit;opacity:.85}

    .btn-solid{display:inline-flex;gap:.5rem;align-items:center;background:#ffffff;color:var(--forest);padding:.65rem 1.3rem;border-radius:999px;font-weight:700;border:1px solid rgba(255,255,255,.3);box-shadow:0 4px 14px rgba(0,0,0,.12);transition:transform .2s,background .2s,box-shadow .2s,color .2s}
    .btn-solid:hover{transform:translateY(-2px);background:#f6f4ee;color:var(--earth);box-shadow:0 8px 22px rgba(0,0,0,.18)}
    .btn-solid.big{padding:1rem 2rem;font-size:1.15rem}

    /* nav */
    .nav{position:fixed;top:0;left:0;right:0;z-index:50;display:flex;justify-content:space-between;align-items:center;padding:14px clamp(20px,4vw,48px);width:100%;transition:background .3s}
    .nav.scrolled{background:rgba(51,66,59,.92);backdrop-filter:blur(10px);border-bottom:1px solid var(--w-a)}
    .nav-inner{max-width:1500px;margin:0 auto;width:100%;display:flex;justify-content:space-between;align-items:center}
    .nav-brand{font:800 1.4rem var(--serif);display:flex;gap:.5rem;align-items:center}
    .nav-right{display:flex;gap:1.6rem;align-items:center;font-weight:500}
    .nav-right a:not(.btn-solid):hover{opacity:.7}
    @media(max-width:700px){.nav-right a:not(.btn-solid){display:none}}

    /* hero */
    .scrolly{height:500vh;position:relative}
    .sticky{position:sticky;top:0;height:100vh;overflow:hidden;background:var(--hero-bg)}
    #mushroomCanvas{mix-blend-mode:screen;position:absolute;inset:0;width:100%;height:100%}
    .sticky::after{content:"";position:absolute;inset:0;background:radial-gradient(ellipse at center,transparent 40%,rgba(0,0,0,.25));pointer-events:none}
    .beats{position:absolute;inset:0;z-index:5;display:flex;align-items:center;padding:0 clamp(20px,4vw,48px);max-width:1500px;margin:0 auto;pointer-events:none}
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
      width: clamp(140px, 18vw, 240px);
      height: auto;
      object-fit: contain;
      filter: drop-shadow(0 14px 28px rgba(0,0,0,.22));
      will-change: transform, opacity;
      opacity: 0;
      transition: opacity .3s ease;
      left: 0;
      top: 0;
    }
    /* oyster */
    .oyster{background:#ffffff;color:var(--forest);padding:clamp(70px,12vw,140px) 0;box-sizing:border-box}
    .oyster *{box-sizing:border-box}
    .oyster-grid{display:grid;grid-template-columns:1fr 1.15fr;gap:clamp(30px,6vw,80px);align-items:center}
    .oyster-visual{display:flex;flex-direction:column;align-items:center}
    .oyster-art{position:relative;width:100%;max-width:440px;min-height:360px;background:transparent;overflow:visible;box-shadow:none;border:none;display:flex;align-items:center;justify-content:center}
    .oyster-art img{width:auto;height:auto;max-width:100%;max-height:360px;object-fit:contain;filter:drop-shadow(0 16px 28px rgba(31,39,35,.12));transition:opacity .35s ease,transform .35s ease}
    .oyster-art img[src*="oyster-4"]{transform:scale(0.8)!important;max-height:295px!important}
    .ring{display:none}
    .oyster-thumbs{display:flex;gap:12px;margin-top:1.5rem;justify-content:center;flex-wrap:wrap}
    .thumb-btn{width:58px;height:58px;border-radius:50%;border:1px solid rgba(51,66,59,.12);background:#ffffff;padding:4px;cursor:pointer;transition:all .25s ease;overflow:hidden;outline:none;display:grid;place-items:center;box-shadow:0 3px 8px rgba(0,0,0,.06)}
    .thumb-btn img{width:auto;height:auto;max-width:100%;max-height:100%;object-fit:contain}
    .thumb-btn:hover{transform:translateY(-3px);border-color:var(--earth);box-shadow:0 8px 18px rgba(163,92,57,.2)}
    .thumb-btn.active{border-color:var(--earth);box-shadow:0 0 0 3px rgba(163,92,57,.35);transform:scale(1.08)}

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
    .stat-box::before{content:"";position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--earth),#e29b68);opacity:0;transition:opacity .25s ease}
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
    .oyster-card-img{width:auto;height:120px;margin:0 auto 1.2rem;background:transparent;border:none;box-shadow:none;display:flex;align-items:center;justify-content:center}
    .oyster-card-img img{width:auto;height:auto;max-width:100%;max-height:115px;object-fit:contain;filter:drop-shadow(0 6px 14px rgba(0,0,0,.08));transition:transform .4s ease}
    .oyster-card:hover .oyster-card-img img{transform:scale(1.08)}
    .oyster-card h4{font:600 1.35rem/1.2 var(--serif);margin-bottom:.5rem;color:var(--forest)}
    .oyster-card p{font-size:.92rem;line-height:1.5;color:rgba(31,39,35,.8);margin:0}

    @media(max-width:800px){.oyster-grid{grid-template-columns:1fr}.oyster-art{max-width:320px;margin:0 auto}}

/* ===== process carousel (full-width) ===== */
    .story{position:relative;background:var(--forest);color:var(--white);padding:clamp(80px,10vw,130px) 0 clamp(100px,12vw,140px);overflow-x:clip}
    .story-head{text-align:center;padding:0 clamp(20px,4vw,48px);margin:0 auto 2.2rem;max-width:1500px;display:flex;flex-direction:column;align-items:center}
    .story-tag{display:inline-flex;align-items:center;gap:.5rem;font:700 .75rem var(--sans);letter-spacing:.16em;text-transform:uppercase;color:var(--white);background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);padding:.4rem 1.1rem;border-radius:99px;margin-bottom:1.2rem;box-shadow:0 4px 14px rgba(0,0,0,.15)}
    .story-tag i{color:#e29b68;font-size:.85rem}
    .story-head .h2{font:600 clamp(2.8rem,5.5vw,4.5rem)/1.1 var(--serif);color:var(--white);letter-spacing:-.02em;margin:0 0 .9rem;text-align:center}
    .story-head .h2 span{color:#e8cbb6;font-style:italic}
    .story-sub{color:rgba(252,252,252,.78);font-size:clamp(1.05rem,2vw,1.25rem);line-height:1.6;max-width:44rem;margin:0 auto;text-align:center;font-weight:400}

    .pc-viewport{overflow-x:clip;padding:24px 0 0;width:100%;max-width:1500px;margin:0 auto}
    .pc-controls{display:flex;justify-content:center;align-items:center;gap:18px;margin:2rem 0 .4rem}
    .pc-controls button.pc-arrow{width:46px;height:46px;border-radius:50%;border:1px solid rgba(255,255,255,.35);background:#ffffff;color:var(--forest);cursor:pointer;font-size:1.2rem;display:grid;place-items:center;box-shadow:0 4px 16px rgba(0,0,0,.18);transition:all .25s ease}
    .pc-controls button.pc-arrow:hover{background:#ffffff;color:var(--earth);transform:scale(1.1);box-shadow:0 8px 24px rgba(0,0,0,.26)}
    .pc-dots{display:flex;gap:10px}
    .pc-dots button{width:36px;height:4px;border:0;border-radius:4px;background:rgba(255,255,255,.35);cursor:pointer;padding:0;transition:all .3s ease}
    .pc-dots button.active{background:#ffffff;width:44px}
    .pc-dots button.active{background:var(--white)}

    .story{--pw:clamp(240px,26vw,300px)}
    /* track ki height fixed: hover par card neeche badhega, layout nahi hilega */
    .pc-track{position:relative;display:flex;align-items:flex-start;gap:26px;height:calc(var(--pw)*.75 + 74px);transition:transform .55s cubic-bezier(.22,.8,.3,1);will-change:transform}

    /* card = IMAGE div (upar) + BACK div (peeche) */
    .panel{flex:0 0 var(--pw);position:relative;padding-bottom:4px;opacity:.9;transform:scale(.94);transition:transform .5s ease,opacity .5s ease;cursor:pointer;z-index:1}
    .panel.is-active{opacity:1;transform:scale(1);z-index:5}
    .panel:hover{z-index:5}

    /* peeche wala div: image se 5px left-right bada, neeche 15px nikla hua */
    .panel-back{
      position:absolute;left:-5px;right:-5px;top:40px;bottom:-15px;z-index:0;
      background:#fff;
      border-radius:8px 8px 18px 18px;
      border-bottom:5px solid var(--earth);
      box-shadow:0 18px 38px rgba(0,0,0,.28),0 4px 10px rgba(0,0,0,.12),inset 0 -10px 14px -10px rgba(103,56,21,.25);
      transition:box-shadow .4s ease;
    }
    .panel.is-active .panel-back,.panel:hover .panel-back{box-shadow:0 26px 54px rgba(0,0,0,.38),0 6px 14px rgba(0,0,0,.16),inset 0 -10px 14px -10px rgba(103,56,21,.35)}

    /* upar wala div: image */
    .panel-img{position:relative;z-index:2;border-radius:6px;overflow:hidden;box-shadow:0 12px 24px rgba(0,0,0,.28);transition:margin .35s ease,border-radius .35s ease}
    .panel-img img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover}
    .panel.is-active .panel-img,.panel:hover .panel-img{margin:0 -5px;border-radius:8px 8px 0 0}
    .panel-badge{position:absolute;top:12px;left:10px;z-index:3;color:#673815;font:700 .72rem var(--sans);letter-spacing:.05em;padding:3px 9px;border-radius:99px;border:1px solid rgba(255,255,255,.2)}

    /* text: normal me sirf title, active card aur hover par automatic full details */
    .panel-text{position:relative;z-index:2;padding:14px 16px 6px;text-align:center;color:var(--forest)}
    .panel h3{font:700 .98rem/1.3 var(--sans);color:var(--forest);margin:0}
    .panel-more{display:grid;grid-template-rows:0fr;opacity:0;transition:grid-template-rows .45s ease,opacity .35s ease}
    .panel-more-in{overflow:hidden;min-height:0}
    .panel.is-active .panel-more,.panel:hover .panel-more{grid-template-rows:1fr;opacity:1}
    .step-tag{display:block;margin-top:.7rem;font:700 .68rem var(--sans);letter-spacing:.1em;text-transform:uppercase;color:var(--earth)}
    .panel p{font-size:.8rem;line-height:1.5;color:rgba(51,66,59,.75);margin:.35rem 0 .7rem}
    .p-info{list-style:none;display:grid;gap:.4rem;text-align:left;margin:0;padding:.7rem .3rem .6rem;border-top:1px dashed rgba(51,66,59,.22)}
    .p-info li{display:flex;gap:.5rem;align-items:flex-start;font-size:.78rem;line-height:1.35;color:var(--forest)}
    .p-info i{color:var(--earth);flex:none;margin-top:1px}

    /* reviews */
    .reviews{background:#f6f5f1;color:var(--forest);padding:clamp(80px,10vw,130px) 0;overflow:hidden}
    .reviews-top{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1.8rem;margin-bottom:3rem}
    .reviews .eyebrow{color:var(--earth);display:flex;align-items:center;gap:.7rem;margin-bottom:.8rem}
    .reviews .eyebrow::before{content:"";width:32px;height:2px;background:var(--earth);border-radius:2px}
    .reviews-top .h2{margin:0 0 .6rem;color:var(--forest)}
    .reviews-sub{max-width:38rem;font-size:1.05rem;line-height:1.6;color:rgba(51,66,59,.75)}
    .score{display:flex;gap:1rem;align-items:center;padding:14px 22px;background:#fff;border:1px solid rgba(51,66,59,.1);border-radius:16px;box-shadow:0 8px 24px rgba(31,39,35,.06)}
    .score b{font:800 3.2rem/1 var(--serif);color:var(--earth)}
    .stars{color:#f59e0b;display:block;letter-spacing:3px;font-size:.95rem;margin-bottom:2px}
    .score small{font-size:.84rem;font-weight:500;color:rgba(51,66,59,.75)}
    
    .rows{display:flex;flex-direction:column;gap:20px;width:100%;max-width:1500px;margin:0 auto;overflow:hidden;padding:10px clamp(20px,4vw,48px)}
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

    .rcard{position:relative;width:min(86vw,370px);flex:none;background:#fff;color:var(--forest);border-radius:18px;border:1px solid rgba(51,66,59,.1);border-top:4px solid var(--earth);padding:26px 28px 22px;display:flex;flex-direction:column;gap:1rem;min-height:230px;box-shadow:0 6px 20px rgba(31,39,35,.05);transition:transform .25s ease,box-shadow .25s ease;overflow:hidden}
    .rcard::before{content:"\201C";position:absolute;right:20px;top:-6px;font:800 6rem/1 var(--serif);color:var(--earth);opacity:.1;pointer-events:none}
    .rcard:hover{transform:translateY(-5px);box-shadow:0 16px 34px rgba(31,39,35,.12)}
    .rstars{color:#f59e0b;font-size:.82rem;letter-spacing:3px}
    .rcard blockquote{font:400 1rem/1.7 var(--sans);color:rgba(51,66,59,.9);margin:0}
    .rcard figcaption{display:flex;gap:14px;align-items:center;margin-top:auto;padding-top:1rem;border-top:1px solid rgba(51,66,59,.08)}
    .av{width:46px;height:46px;border-radius:50%;overflow:hidden;background:#e8e4da;flex:none;position:relative;box-shadow:0 0 0 2px #fff,0 0 0 3px rgba(103,56,21,.35)}
    .av img{width:100%;height:100%;object-fit:cover;display:block}
    .av-fallback{display:none;width:100%;height:100%;place-items:center;font:700 1rem var(--serif);color:var(--earth);background:#efe9dc}
    .rcard-info{display:flex;flex-direction:column;gap:2px;min-width:0}
    .rcard-info b{font:700 .96rem/1.3 var(--sans);color:var(--forest)}
    .rcard-role{font-size:.82rem;color:var(--earth);font-weight:600;line-height:1.3}
    .rcard-org{font-size:.78rem;color:rgba(51,66,59,.55);line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

    /* cta (3-column layout: left text | center PNG | right action) */
    .cta{position:relative;background:#ede9df;color:var(--forest);padding:clamp(80px,10vw,120px) clamp(20px,4vw,48px);overflow:hidden}
    .cta::before{content:"";position:absolute;inset:0;background:radial-gradient(ellipse 65% 65% at 50% 30%,rgba(255,255,255,.6),transparent 75%);pointer-events:none}
    
    .cta-grid{position:relative;z-index:2;max-width:1400px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr 1fr;gap:clamp(20px,3.5vw,45px);align-items:center}
    @media(max-width:960px){.cta-grid{grid-template-columns:1fr;text-align:center;gap:30px}}
    
    /* Left column */
    .cta-left{display:flex;flex-direction:column;align-items:flex-start;transition:opacity .45s ease,transform .45s ease}
    @media(max-width:960px){.cta-left{align-items:center}}
    .cta-left.fade-out{opacity:0;transform:translateY(8px)}
    .cta-left .h2{font:700 clamp(2.4rem,4.4vw,3.8rem)/1.08 var(--serif);color:var(--forest);margin:0 0 1.2rem;letter-spacing:-.025em}
    .cta-left .h2 em{font-style:italic;font-weight:400;color:var(--earth)}
    .cta-left p{color:rgba(51,66,59,.82);font-size:1.05rem;line-height:1.6;margin:0 0 .75rem}
    .cta-left p:last-child{margin-bottom:0}
    
    /* Center column: floating PNG image */
    .cta-center{display:flex;justify-content:center;align-items:center;position:relative}
    .cta-img-wrap{position:relative;width:100%;max-width:380px;display:flex;justify-content:center;align-items:center}
    .cta-img-wrap::before{content:"";position:absolute;width:260px;height:260px;background:radial-gradient(circle,rgba(255,255,255,.9) 0%,rgba(255,255,255,0) 70%);border-radius:50%;z-index:0;pointer-events:none}
    .cta-center img{position:relative;z-index:1;width:auto;height:auto;max-width:100%;max-height:300px;object-fit:contain;filter:drop-shadow(0 16px 30px rgba(51,66,59,.18));transition:opacity .45s ease,transform .45s ease;animation:floatingMushroom 4s ease-in-out infinite}
    .cta-center img.fade-out{opacity:0;transform:scale(0.92)}
    @keyframes floatingMushroom{0%,100%{transform:translateY(0) rotate(0deg)}50%{transform:translateY(-8px) rotate(1deg)}}

    /* Right column */
    .cta-right{display:flex;flex-direction:column;align-items:flex-start;transition:opacity .45s ease,transform .45s ease}
    @media(max-width:960px){.cta-right{align-items:center}}
    .cta-right.fade-out{opacity:0;transform:translateY(8px)}
    .cta-right .h2{font:700 clamp(2.4rem,4.4vw,3.8rem)/1.08 var(--serif);color:var(--forest);margin:0 0 1.2rem;letter-spacing:-.025em}
    .cta-right .h2 em{font-style:italic;font-weight:400;color:var(--earth)}
    .cta-right p{color:rgba(51,66,59,.82);font-size:1.05rem;line-height:1.6;margin:0 0 .75rem}
    .cta-right p:last-child{margin-bottom:0}
    .foot{background:#f6f4ee;color:var(--forest);padding:65px 0 26px;border-top:1px solid rgba(51,66,59,.08)}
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

    /* plate */
    .plate{height:220vh;position:relative}
    .plate .sticky::after{background:linear-gradient(to top,rgba(51,66,59,.85),transparent 45%)}
    #plateCanvas{position:absolute;inset:0;width:100%;height:100%}
    .pcap{position:absolute;left:clamp(20px,6vw,90px);bottom:12vh;max-width:min(90vw,1200px);opacity:0;transform:translateY(24px);transition:opacity .5s,transform .5s}
    .pcap.active{opacity:1;transform:none;pointer-events:auto}
    .pcap h2{
      font-family:var(--serif);
      font-weight:800;
      font-size:clamp(2.8rem, 8vw, 7.5rem);
      line-height:0.95;
      letter-spacing:-.03em;
      color:var(--white);
      margin-bottom:.4rem;
      word-break:normal;
      overflow-wrap:break-word;
    }
    .pcap p{font-size:clamp(1rem,2vw,1.25rem);margin-bottom:1rem;text-shadow:0 2px 14px rgba(0,0,0,.6);color:var(--w-b)}
    @media(max-width:600px){
      .pcap{bottom:8vh;left:24px;right:24px}
      .pcap h2{font-size:clamp(2.4rem, 10vw, 4rem);line-height:1.05}
    }
  </style>
</head>
<body>

<nav class="nav" id="nav">
  <div class="nav-inner">
    <a class="nav-brand" href="#experience"><i class="bi bi-flower1"></i> <?php echo $farmName; ?></a>
    <div class="nav-right">
      <a href="#oyster">Oyster</a>
      <a href="#our-process">Our Process</a>
      <a href="#testimonials">Reviews</a>
      <!-- <a class="btn-solid" href="<?php echo $wa; ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Order</a> -->
      <a class="btn-solid" href="#contact">Contact</a>
    </div>
  </div>
</nav>

<!-- Traveling Mushroom Actor across Hero -> Section 2 Landing -->
<img id="travelMushroom" src="img/oyster-single.png" alt="Traveling Oyster Mushroom" aria-hidden="true">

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
          <!-- <img src="img/oyster-1.webp" alt="Oyster mushroom cluster" width="280" height="280"> -->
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
          <!-- <img src="img/oyster-2.png" alt="Oyster mushroom caps" width="280" height="280"> -->
          <div>
            <h2>Inside <br> Out</h2>
            <!-- <p>Protein, fiber, vitamin D and B-complex.</p> -->
            <!-- <ul><li>3.1g protein</li><li>Vitamin D2</li><li>Antioxidants</li></ul> -->
          </div>
        </article>
      </div>

      <div class="beat left" id="beat-d">
        <article class="hcard">
          <!-- <img src="img/oyster-4.png" alt="Fresh oyster mushrooms" width="280" height="280"> -->
          <div>
            <h2>Farm <br> Fast</h2>
            <!-- <p>At your kitchen within 24 hours.</p> -->
            <!-- <ul><li>Picked at 4 AM</li><li>4°C cold chain</li></ul> -->
          </div>
        </article>
      </div>

      <div class="beat center" id="beat-e">
        <article class="hcard hcard-cta">
          <!-- <img src="img/oyster-3.png" alt="Oyster mushrooms in kitchen bowl" width="280" height="280"> -->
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
    <div class="oyster-visual" data-reveal>
      <div class="oyster-art">
        <img id="oysterMainImg" src="img/oyster-single.png" alt="Fresh Oyster Mushroom" loading="lazy">
      </div>
      <div class="oyster-thumbs">
        <button type="button" class="thumb-btn active" data-src="img/oyster-single.png" title="Single Oyster Cap" aria-label="Single Oyster Cap">
          <img src="img/oyster-single.png" alt="Single Oyster Cap">
        </button>
        <button type="button" class="thumb-btn" data-src="img/oyster-4.png" title="Layered Fan Gills" aria-label="Layered Fan Gills">
          <img src="img/oyster-4.png" alt="Layered Fan">
        </button>
        <button type="button" class="thumb-btn" data-src="img/oyster-3.png" title="Harvest Kitchen Bowl" aria-label="Harvest Kitchen Bowl">
          <img src="img/oyster-3.png" alt="Harvest Bowl">
        </button>
        <button type="button" class="thumb-btn" data-src="img/oyster-1.webp" title="Pearl Oyster Cluster" aria-label="Pearl Oyster Cluster">
          <img src="img/oyster-1.webp" alt="Pearl Cluster">
        </button>
        <button type="button" class="thumb-btn" data-src="img/oyster-5.png" title="Live Fruiting Substrate" aria-label="Live Fruiting Substrate">
          <img src="img/oyster-5.png" alt="Fruiting Block">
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
        <img src="img/oyster-2.png" alt="Dense Meaty Caps" loading="lazy">
      </div>
      <h4>Dense Meaty Caps</h4>
      <p>Firm, silky texture with deep umami that sears beautifully without shrinking or releasing excess water.</p>
    </div>
    <div class="oyster-card">
      <div class="oyster-card-img">
        <img src="img/oyster-1.webp" alt="Deep Feather Gills" loading="lazy">
      </div>
      <h4>Deep Feather Gills</h4>
      <p>Delicate gill folds that drink up herb butter, garlic, olive oil, and regional spices instantly.</p>
    </div>
    <div class="oyster-card">
      <div class="oyster-card-img">
        <img src="img/oyster-3.png" alt="100% Kitchen Ready" loading="lazy">
      </div>
      <h4>100% Kitchen Ready</h4>
      <p>Hand-trimmed and sorted tender stems so every gram is succulent, flavorful and ready to cook.</p>
    </div>
  </div>
</section>

<!-- OUR PROCESS: carousel card -->
<section class="story" id="our-process">
  <div class="story-head">
    <span class="story-tag"><i class="bi bi-seedling"></i> How We Grow</span>
    <h2 class="h2" data-reveal>Our Process</h2>
    <p class="story-sub">From fresh wheat straw to your kitchen plate in 12 carefully controlled steps.</p>
  </div>

  <div class="pc-viewport">
    <div class="pc-track" id="pcTrack">
      <?php
      // info = hover par dikhne wali 3 points (apne hisaab se badal lena)
      $processSteps = [
        ["step"=>1,  "title"=>"Raw Material Preparation", "desc"=>"Preparing clean straw substrate for cultivation.",    "info"=>["Fresh, clean wheat straw","Chopped to uniform size","Checked for mould & damp"], "img"=>"process/step-1.jpg"],
        ["step"=>2,  "title"=>"Straw Soaking",                                    "info"=>["Soaked in clean water","Around 6-8 hours","Extra water drained off"], "img"=>"process/step-2.jpg"],
        ["step"=>3,  "title"=>"Pasteurization",                  "info"=>["Hot water / steam treatment","Around 65°C for 1-2 hours","Cooled before spawning"], "img"=>"process/step-3.jpg"],
        ["step"=>4,  "title"=>"Spawn Mixing",                   "info"=>["Fresh, healthy spawn","Mixed evenly in layers","Done in a clean area"], "img"=>"process/step-4.jpg"],
        ["step"=>5,  "title"=>"Bag Filling",                        "info"=>["Packed in clean bags","Pressed firmly, no air gaps","Tied & marked with date"], "img"=>"process/step-5.jpg"],
        ["step"=>6,  "title"=>"Mycelium Growth",                   "info"=>["Dark, controlled room","Around 2-3 weeks","White growth covers the bag"], "img"=>"process/step-6.jpg"],
        ["step"=>7,  "title"=>"Pinhead Formation",                    "info"=>["Bags opened & misted","Fresh air and humidity","Pins show in 2-3 days"], "img"=>"process/step-7.jpg"],
        ["step"=>8,  "title"=>"Mushroom Growing",                      "info"=>["High-humidity grow room","Ready in a few days","Even, healthy clusters"], "img"=>"process/step-8.jpg"],
        ["step"=>9,  "title"=>"Harvesting",                      "info"=>["Hand-picked at 4 AM","Only mature, firm caps","Gentle twist, no damage"], "img"=>"process/step-9.jpg"],
        ["step"=>10, "title"=>"Cleaning & Sorting",                  "info"=>["Stem base trimmed","Graded by size & quality","Damaged pieces removed"], "img"=>"process/step-10.jpg"],
        ["step"=>11, "title"=>"Packaging",                         "info"=>["Food-grade packing","Kept cool at 4°C","Weighed & sealed"], "img"=>"process/step-11.jpg"],
        ["step"=>12, "title"=>"Market Delivery",          "info"=>["Cold-chain delivery","At your kitchen in 24 hours","Across Delhi NCR"], "img"=>"process/step-12.jpg"],
      ];
      foreach ($processSteps as $p): ?>
      <article class="panel">
        <div class="panel-back"></div>
        <div class="panel-img">
          <img src="<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" loading="lazy">
        </div>
        <div class="panel-text">
          <span class="panel-badge"> <?php echo sprintf('%02d', $p['step']); ?></span>
          <h3><?php echo htmlspecialchars($p['title']); ?></h3>
          <div class="panel-more"><div class="panel-more-in">
            <ul class="p-info">
              <?php foreach ($p['info'] as $line): ?>
              <li><i class="bi bi-check2-circle"></i><span><?php echo htmlspecialchars($line); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div></div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
  
  <div class="pc-controls">
    <button type="button" class="pc-arrow" id="pcPrev" aria-label="Previous">&#8592;</button>
    <div class="pc-dots" id="pcDots"></div>
    <button type="button" class="pc-arrow" id="pcNext" aria-label="Next">&#8594;</button>
  </div>
</section>

<!-- PLATE: scroll-driven frames -->
<section class="plate" id="plate">
  <div class="sticky">
    <canvas id="plateCanvas"></canvas>
    <div class="beats">
      <div class="pcap active" id="pcap-a">
        <h2>Fresh in</h2>
        <!-- <p>Oyster, garlic, chilli and greens.</p> -->
      </div>
      <div class="pcap" id="pcap-b">
        <h2>Falling in</h2>
        <!-- <p>Every piece lands in its place.</p> -->
      </div>
      <div class="pcap" id="pcap-c">
        <h2>On your plate</h2>
        <!-- <p>Seared, glazed and ready to eat.</p> -->
        <!-- <a class="btn-solid" href="<?php echo $wa; ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Order now</a> -->
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="reviews" id="testimonials">
  <div class="wrap reviews-top">
    <div>
      <span class="eyebrow">Customer Reviews</span>
      <h2 class="h2" data-reveal>Loved by Kitchens &amp; Chefs</h2>
      <p class="reviews-sub">Home cooks, restaurant chefs and cloud kitchens across Delhi NCR trust us for fresh, clean oyster mushrooms every week.</p>
    </div>
    
  </div>

  <div class="rows">
    <div class="row-track" data-dir="-1">
      <?php
      $a = [
        [
          "name"  => "Pooja Batra",
          "role"  => "Home Chef",
          "org"   => "Greater Kailash, New Delhi",
          "quote" => "The freshest oyster mushrooms in Delhi NCR. Firm texture and great natural aroma that elevates every dish.",
          "img"   => "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Michael Grants",
          "role"  => "Head Chef",
          "org"   => "Appers to Grapes, Gurugram",
          "quote" => "Pristine quality every single order. Clean stems that sear beautifully in brown butter with zero spoilage.",
          "img"   => "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Arunav Roy",
          "role"  => "Co-Founder",
          "org"   => "Botanica Kitchen, Noida",
          "quote" => "No chemical smell, no excess moisture. Just pure, farm-fresh mushrooms harvested right on schedule.",
          "img"   => "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Devika Sen",
          "role"  => "Executive Chef",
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
            <span class="rcard-role"><?php echo htmlspecialchars($t['role']); ?></span>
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
          "role"  => "Food Blogger",
          "org"   => "Taste & Platter, Delhi",
          "quote" => "Cooked them in garlic butter and herbs, and my family finished the entire plate in minutes!",
          "img"   => "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Chef Imran Ali",
          "role"  => "Sous Chef",
          "org"   => "Smoke & Spice Grill, Gurugram",
          "quote" => "Meaty bite with zero sliminess. Perfect texture and consistency for our signature crispy mushroom starters.",
          "img"   => "https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Neha Verma",
          "role"  => "Verified Buyer",
          "org"   => "Vasant Kunj, New Delhi",
          "quote" => "Fresh, clean, and packed with care to preserve moisture. Now our weekly household staple order.",
          "img"   => "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=120&q=80"
        ],
        [
          "name"  => "Karan Malhotra",
          "role"  => "Cloud Kitchen Owner",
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
            <span class="rcard-role"><?php echo htmlspecialchars($t['role']); ?></span>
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
  <div class="cta-grid" data-reveal>
    
    <!-- LEFT SIDE -->
    <div class="cta-left" id="ctaLeft">
      <h2 class="h2">Fresh <em>Harvest</em></h2>
      <p>Lush gourmet oyster cluster picked fresh at 4 AM from sterile grow-rooms.</p>
      <p>Delicate layered fan gills with creamy golden-grey velvety caps and droplets.</p>
      <p>Delivered direct to your kitchen door across Delhi NCR within 24 hours.</p>
    </div>

    <!-- CENTER: Floating Transparent PNG Mushroom -->
    <div class="cta-center">
      <div class="cta-img-wrap">
        <img id="ctaCenterImg" src="img/cta-custom-oyster.png" alt="Fresh Organic Oyster Mushroom Cluster" loading="lazy">
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="cta-right" id="ctaRight">
      <h2 class="h2">Pure <em>Organic</em></h2>
      <p>Grown on 100% pasteurized wheat straw beds with zero pesticides or sprays.</p>
      <p>Packed with 3.1g natural plant protein, Vitamin D2, and immunity beta-glucans.</p>
      <p>Restaurant-grade firm texture that sears beautifully with butter, garlic, and herbs.</p>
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
      <a href="#experience">Home</a><a href="#oyster">Oyster</a><a href="#our-process">Our Process</a><a href="#testimonials">Reviews</a>
    </div>
    <div>
      <h5>Connect</h5>
      <a href="https://wa.me/7982440029" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> WhatsApp Us</a>
      <a href="https://instagram.com" target="_blank" rel="noopener"><i class="bi bi-instagram"></i> Instagram</a>
      <a href="https://facebook.com" target="_blank" rel="noopener"><i class="bi bi-facebook"></i> Facebook</a>
    </div>
  </div>
  <div class="copy">&copy; <?php echo date('Y'); ?> <?php echo $farmName; ?>. All rights reserved.</div>
</footer>

<script>
(function(){
  'use strict';
  const COUNT=240, imgs=[]; let loaded=0, target=0, cur=0;
  const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
  const canvas=$('#mushroomCanvas'), ctx=canvas.getContext('2d');
  const hero=$('.scrolly'), nav=$('#nav'), bar=$('#scrollProgressBar'), hint=$('#hint');
  const beats=[['beat-a',0,.17],['beat-b',.2,.4],['beat-c',.42,.62],['beat-d',.64,.82],['beat-e',.85,1]].map(b=>[document.getElementById(b[0]),b[1],b[2]]);
  
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;

  function size(){
    const d=Math.min(devicePixelRatio||1,2),w=innerWidth,h=innerHeight;
    canvas.width=w*d;canvas.height=h*d;canvas.style.width=w+'px';canvas.style.height=h+'px';
    ctx.setTransform(d,0,0,d,0,0);draw(Math.round(cur));
  }
  function draw(i){
    const img=imgs[Math.min(Math.max(i,0),COUNT-1)],w=innerWidth,h=innerHeight;
    ctx.clearRect(0,0,w,h);
    if(!img||!img.complete||!img.naturalWidth)return;
    const s=Math.max(w/img.naturalWidth,h/img.naturalHeight),dw=img.naturalWidth*s,dh=img.naturalHeight*s;
    ctx.drawImage(img,(w-dw)/2,(h-dh)/2,dw,dh);
  }
  for(let i=0;i<COUNT;i++){
    const im=new Image();im.src='frames/frame_'+i+'.jpg';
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

  // Plate section (168 frames)
  const PN=168, pimgs=[]; let pcur=0;
  const pc=$('#plateCanvas'), pctx=pc.getContext('2d'), plate=$('#plate');
  const pcaps=[['pcap-a',0,.33],['pcap-b',.34,.68],['pcap-c',.7,1]].map(b=>[document.getElementById(b[0]),b[1],b[2]]);
  function psize(){
    if(!pc) return;
    const d=Math.min(devicePixelRatio||1,2);
    pc.width=innerWidth*d;pc.height=innerHeight*d;
    pctx.setTransform(d,0,0,d,0,0);
  }
  function pdraw(f){
    if(!pc) return;
    const w=innerWidth,h=innerHeight,i=Math.floor(f),t=f-i;pctx.clearRect(0,0,w,h);
    [[i,1],[Math.min(i+1,PN-1),t]].forEach(([k,a])=>{
      const im=pimgs[k];if(!im||!im.naturalWidth||a<=0)return;
      const s=Math.max(w/im.naturalWidth,h/im.naturalHeight),dw=im.naturalWidth*s,dh=im.naturalHeight*s;
      pctx.globalAlpha=a;pctx.drawImage(im,(w-dw)/2,(h-dh)/2,dw,dh);
    });pctx.globalAlpha=1;
  }
  let plateLoaded=false;
  function loadPlate(){
    if(plateLoaded)return;plateLoaded=true;
    for(let i=0;i<PN;i++){
      const im=new Image();im.src='frames-plate/p_'+i+'.jpg';
      im.onload=()=>{if(i===0)pdraw(0)};pimgs.push(im);
    }
  }
  function plateTick(){
    const p=prog(plate),tgt=p*(PN-1);pcur+=(tgt-pcur)*.25;pdraw(pcur);
    pcaps.forEach(([el,a,b])=>{ if(el) el.classList.toggle('active',p>=a&&p<=b); });
  }
  psize();loadPlate();

  function loop(){
    // hero frame sequence
    const p=prog(hero);target=p*(COUNT-1);
    if(bar) bar.style.height=p*100+'%';
    beats.forEach(([el,a,b])=>{ if(el) el.classList.toggle('active',p>=a&&p<=b); });
    if(hint) hint.classList.toggle('gone',p>.03);
    const d=target-cur;if(Math.abs(d)>.001){cur+=d*.3;draw(Math.round(cur))}
    
    // plate tick
    plateTick();

    // Traveling Mushroom across Hero -> Landing smoothly into Section 2 (#oysterMainImg)
    const travelEl = document.getElementById('travelMushroom');
    const heroSec = document.getElementById('experience');
    const oysterSec = document.getElementById('oyster');
    const targetArt = document.getElementById('oysterMainImg');

    if(travelEl && oysterSec && targetArt){
      const oRect = oysterSec.getBoundingClientRect();
      const artRect = targetArt.getBoundingClientRect();
      const winH = window.innerHeight;
      const winW = window.innerWidth;

      // Start traveling when near bottom of Hero / entering Section 2
      // Ends exactly when landed on Section 2's red circle showcase position
      if(oRect.top <= winH && oRect.bottom >= 0){
        // Calculate progress as user scrolls into Section 2
        // When oysterSec top is around middle of screen, it lands perfectly in the showcase
        const landPoint = winH * 0.25;
        const startPoint = winH;
        const progress = Math.min(Math.max((startPoint - oRect.top) / (startPoint - landPoint), 0), 1);

        // Center start -> smoothly glides and lands directly at artRect coordinates
        const startX = winW * 0.5;
        const startY = -120; // Comes from top center
        
        // Exact center position of the showcase image (red circle area)
        const targetX = artRect.left + artRect.width / 2;
        const targetY = artRect.top + artRect.height / 2;

        const curX = startX + (targetX - startX) * progress;
        const curY = startY + (targetY - startY) * progress;
        const curScale = 1.25 - 0.25 * progress;
        const curRot = (1 - progress) * -8;

        if(progress < 1){
          travelEl.style.opacity = Math.min(progress * 2.5, 1);
          travelEl.style.transform = `translate3d(${curX}px, ${curY}px, 0) translate(-50%, -50%) scale(${curScale.toFixed(3)}) rotate(${curRot.toFixed(2)}deg)`;
          targetArt.style.opacity = (progress * progress).toFixed(2);
        } else {
          // Fully arrived at red circle: hide floating duplicate, keep showcase 100% visible
          travelEl.style.opacity = '0';
          targetArt.style.opacity = '1';
        }
      } else {
        travelEl.style.opacity = '0';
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
    // scrollTo({top:t.getBoundingClientRect().top+scrollY-(t.id==='our-process'||t.id==='our-story'?0:60),behavior:'smooth'});
    scrollTo({top:t.getBoundingClientRect().top+scrollY-60,behavior:'smooth'});
  }));

  // oyster interactive thumbnail switcher
  const mainOysterImg=$('#oysterMainImg'), thumbBtns=$$('.thumb-btn');
  thumbBtns.forEach(btn=>{
    btn.addEventListener('click',()=>{
      if(btn.classList.contains('active'))return;
      thumbBtns.forEach(b=>b.classList.remove('active'));
      btn.classList.add('active');
      const src=btn.dataset.src;
      if(mainOysterImg&&src){
        mainOysterImg.style.opacity='0';
        mainOysterImg.style.transform='scale(0.9)';
        setTimeout(()=>{
          mainOysterImg.src=src;
          mainOysterImg.style.opacity='1';
          if(src.indexOf('oyster-4') !== -1){
            mainOysterImg.style.transform='scale(0.8)';
          } else {
            mainOysterImg.style.transform='scale(1)';
          }
        },160);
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
  let timer = null;
  const total = panels.length; // 12
  const maxIdx = total - 1; // 11

  // 12 steps indicators
  const DOTS = 3;
  dotsWrap.innerHTML = '';
  for(let i = 0; i < DOTS; i++){
    const b = document.createElement('button');
    b.setAttribute('aria-label', 'Group ' + (i+1));
    b.addEventListener('click', () => {
      go(Math.round(i * maxIdx / (DOTS - 1)));
      restart();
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

    panels.forEach((el, i) => el.classList.toggle('is-active', i === idx));
    const group = Math.min(DOTS - 1, Math.floor(idx / (total / DOTS)));
    dots.forEach((d, i) => d.classList.toggle('active', i === group));
  }

  function restart(){
    clearInterval(timer);
    // Optional slow auto advance, stops at last card
    timer = setInterval(() => {
      if(idx < maxIdx){
        go(idx + 1);
      } else {
        clearInterval(timer);
      }
    }, 3800);
  }

  prev.addEventListener('click', () => {
    if(idx > 0) go(idx - 1);
    restart();
  });

  next.addEventListener('click', () => {
    if(idx < maxIdx) {
      go(idx + 1);
    } else if(nextSec) {
      // 12 complete ho gaya -> smoothly scroll to next section
      nextSec.scrollIntoView({ behavior: 'smooth' });
    }
    restart();
  });

  panels.forEach((el, i) => {
    el.addEventListener('click', () => {
      go(i);
      restart();
    });
  });

  vp.addEventListener('mouseenter', () => clearInterval(timer));
  vp.addEventListener('mouseleave', restart);

  // Mouse wheel scroll: Step 1 se 12 tak slide hoga, 12 complete hote hi agla section aayega
  let wheelBusy = false;
  const handleWheel = (e) => {
    const dy = e.deltaY;
    const dx = e.deltaX;
    const delta = Math.abs(dy) > Math.abs(dx) ? dy : dx;
    if (Math.abs(delta) < 8) return;

    // Agar 12 par hai aur niche scroll kiya -> naturally agla section aane do
    if (delta > 0 && idx >= maxIdx) {
      return; 
    }
    // Agar 1 par hai aur upar scroll kiya -> naturally pichhla section aane do
    if (delta < 0 && idx <= 0) {
      return;
    }

    e.preventDefault();
    if (wheelBusy) return;
    wheelBusy = true;

    if (delta > 0) {
      go(idx + 1);
    } else {
      go(idx - 1);
    }
    restart();

    setTimeout(() => { wheelBusy = false; }, 140);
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
      restart();
    }
  }, { passive: true });

  addEventListener('resize', () => go(idx));
  window.addEventListener('load', () => go(0));
  setTimeout(() => go(0), 40);
  restart();
})();
  addEventListener('resize',()=>{size();psize()});
  size();
  requestAnimationFrame(loop);

  // Dynamic rotating CTA showcase (Image + Left & Right content cycle)
  (function(){
    const ctaL = document.getElementById('ctaLeft');
    const ctaImg = document.getElementById('ctaCenterImg');
    const ctaR = document.getElementById('ctaRight');
    if(!ctaL || !ctaImg || !ctaR) return;

    const slides = [
      {
        img: 'img/cta-custom-oyster.png',
        leftH: 'Fresh <em>Harvest</em>',
        leftPs: [
          'Lush gourmet oyster cluster picked fresh at 4 AM from sterile grow-rooms.',
          'Delicate layered fan gills with creamy golden-grey velvety caps and droplets.',
          'Delivered direct to your kitchen door across Delhi NCR within 24 hours.'
        ],
        rightH: 'Pure <em>Organic</em>',
        rightPs: [
          'Grown on 100% pasteurized wheat straw beds with zero pesticides or sprays.',
          'Packed with 3.1g natural plant protein, Vitamin D2, and immunity beta-glucans.',
          'Restaurant-grade firm texture that sears beautifully with butter, garlic, and herbs.'
        ]
      },
      {
        img: 'img/oyster-2.png',
        leftH: 'Grey <em>Oyster</em>',
        leftPs: [
          'Classic plump velvety grey caps with rich natural forest aroma.',
          'Develops a deep savoury umami flavor when pan-roasted.',
          'Hand-sorted and cold-delivered at peak fresh tenderness.'
        ],
        rightH: 'Gourmet <em>Delight</em>',
        rightPs: [
          'High in antioxidants, natural zinc, and essential amino acids.',
          'Crisps beautifully in olive oil, garlic, and fresh herbs.',
          '100% organic substrate grown with zero chemicals or additives.'
        ]
      },
      {
        img: 'img/oyster-4.png',
        leftH: 'Fan <em>Gills</em>',
        leftPs: [
          'Intricate fan-like gills that hold rich sauces and garlic butter.',
          'Dense velvety flesh with gentle natural earthy sweetness.',
          'Firm cap structure that retains texture in curries and pastas.'
        ],
        rightH: 'Health <em>Benefits</em>',
        rightPs: [
          'Rich in plant-based protein, Vitamin D2, and B-Complex vitamins.',
          'Helps support natural heart health and vitality.',
          'Pure, raw superfood perfect for keto, vegan, and clean diets.'
        ]
      },
      {
        img: 'img/oyster-3.png',
        leftH: 'Kitchen <em>Ready</em>',
        leftPs: [
          'Hand-trimmed clean stems with zero muddy roots or waste.',
          'Meaty steak-like texture that browns and sears in 5 minutes.',
          '100% edible yield right out of the breathable eco box.'
        ],
        rightH: 'Chef <em>Choice</em>',
        rightPs: [
          'The preferred choice of boutique kitchens and master chefs.',
          'Excellent holding power for rich gravies, grills, and roasts.',
          'Packed cold in food-grade packaging to seal in moisture.'
        ]
      }
    ];

    let curCta = 0;
    setInterval(() => {
      curCta = (curCta + 1) % slides.length;
      const s = slides[curCta];

      // Fade out
      ctaL.classList.add('fade-out');
      ctaImg.classList.add('fade-out');
      ctaR.classList.add('fade-out');

      setTimeout(() => {
        ctaImg.src = s.img;
        
        let leftHTML = '<h2 class="h2">' + s.leftH + '</h2>';
        s.leftPs.forEach(p => { leftHTML += '<p>' + p + '</p>'; });
        ctaL.innerHTML = leftHTML;

        let rightHTML = '<h2 class="h2">' + s.rightH + '</h2>';
        s.rightPs.forEach(p => { rightHTML += '<p>' + p + '</p>'; });
        ctaR.innerHTML = rightHTML;

        // Fade in
        ctaL.classList.remove('fade-out');
        ctaImg.classList.remove('fade-out');
        ctaR.classList.remove('fade-out');
      }, 450);
    }, 4500);
  })();
})();
</script>
</body>
</html>