<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
  <title>Beauvoir</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
@verbatim
/* =========================================================
   Beauvoir – BoostifyThemes  |  clean, Shopify-style layout
   ========================================================= */
:root{
  --bg:#121212;
  --surface:#1b1b1b;
  --pill:#242424;
  --line:#2a2a2a;
  --white:#fff;
  --text-2:#cfcfcf;
  --text-3:#9a9a9a;
  --green:#92EB5F;
  --green-hover:#a9f57f;
  --beige:#E6DBCD;
  --navy:#2E2C5E;
  --blue:#2A5FDB;
  --ink:#121212;

  --container:1280px;
  --gutter:clamp(20px,4vw,48px);
  --section:clamp(72px,9vw,128px);
  --radius:20px;
  --btn-radius:10px;

  --head:"Inter Tight","Inter",system-ui,-apple-system,sans-serif;
  --body:"Inter",system-ui,-apple-system,sans-serif;

  /* fluid type scale */
  --fs-body:clamp(16px,1.05vw,17px);
  --fs-small:clamp(14px,.95vw,15px);
  --fs-h1:clamp(44px,6vw,80px);
  --fs-h2:clamp(32px,3.6vw,52px);
  --fs-h3:clamp(24px,2.2vw,32px);
  --fs-h4:clamp(19px,1.5vw,22px);
  --fs-marquee:clamp(40px,6vw,88px);
}

*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;overflow-x:clip;-webkit-text-size-adjust:100%}
body{background:var(--bg);color:var(--white);font-family:var(--body);font-size:var(--fs-body);line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
img{display:block;max-width:100%;height:auto}
a{color:inherit;text-decoration:none}
ul{list-style:none}
button{font:inherit;cursor:pointer;border:0;background:none;color:inherit}
h1,h2,h3,h4,h6{font-family:var(--head);letter-spacing:-.02em;line-height:1.1}
.container{width:100%;max-width:calc(var(--container) + var(--gutter)*2);margin:0 auto;padding:0 var(--gutter)}
.hidden{display:none!important}
:focus-visible{outline:2px solid var(--green);outline-offset:3px}

/* ---------- Buttons ---------- */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:52px;padding:0 28px;border-radius:var(--btn-radius);font-family:var(--body);font-weight:600;font-size:16px;line-height:1;white-space:nowrap;border:2px solid transparent}
.btn:hover{background:#000;color:#fff}
.btn-green{background:var(--green);color:var(--ink);border-color:var(--green)}
.btn-white{background:#fff;color:var(--ink);border-color:#fff}
.btn-dark{background:var(--pill);color:#fff;border-color:var(--pill)}

/* ---------- Header ---------- */
.site-header{position:sticky;top:0;z-index:60;background:rgba(18,18,18,.86);backdrop-filter:saturate(160%) blur(14px);-webkit-backdrop-filter:saturate(160%) blur(14px);border-bottom:1px solid transparent;transition:border-color .25s}
.site-header.scrolled{border-bottom-color:var(--line)}
.header-inner{display:flex;align-items:center;justify-content:space-between;height:88px;gap:24px}
.logo img{width:150px}
.nav-pill{display:flex;align-items:center;gap:4px;background:var(--pill);border-radius:999px;padding:6px}
.nav-link{display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:600;padding:11px 18px;border-radius:999px}
.nav-link:hover,.nav-item.open .nav-link{background:#000;color:#fff}
.chev{width:11px;height:7px;opacity:.7}
.nav-item.open .chev{transform:rotate(180deg)}
.header-cta{min-height:48px;font-size:15px;padding:0 22px}
.burger:hover,.mobile-close:hover{background:#000}
.burger{display:none;width:48px;height:48px;border-radius:12px;background:var(--pill);flex-direction:column;justify-content:center;align-items:center;gap:5px}
.burger span{width:20px;height:2px;background:#fff;border-radius:2px}

/* Mega menu */
.mega{position:absolute;left:0;right:0;top:100%;background:#181818;border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:48px 0 56px;opacity:0;visibility:hidden;transform:translateY(-10px);transition:opacity .25s,transform .25s,visibility .25s;box-shadow:0 30px 60px rgba(0,0,0,.45)}
.mega.open{opacity:1;visibility:visible;transform:none}
.mega-grid.four{display:grid;grid-template-columns:repeat(4,1fr);gap:40px 28px}
.mega-card img{width:100%;aspect-ratio:2000/1438;object-fit:cover;border-radius:18px;margin-bottom:18px;background:#222}
.mega-card span{display:block;text-align:center;font-family:var(--head);font-weight:600;font-size:18px}
.mega-card:hover span{color:#fff}
.mega-card span{color:var(--text-2)}
.mega-links{display:flex;gap:16px;justify-content:center}
.mega-links a{font-weight:600;font-size:17px;padding:14px 26px;border-radius:12px;background:var(--pill)}
.mega-links a:hover{background:#000;color:#fff}

/* Mobile drawer */
.mobile-menu{position:fixed;inset:0;background:var(--bg);z-index:100;padding:96px var(--gutter) 32px;display:flex;flex-direction:column;overflow-y:auto;transform:translateX(100%);visibility:hidden;transition:transform .35s cubic-bezier(.2,.8,.2,1),visibility .35s}
.mobile-menu.open{transform:none;visibility:visible}
.mobile-close{position:absolute;top:20px;right:var(--gutter);width:48px;height:48px;border-radius:12px;background:var(--pill);font-size:30px;line-height:1}
.mobile-menu details{border-bottom:1px solid var(--line)}
.mobile-menu summary,.mobile-top{display:flex;justify-content:space-between;align-items:center;font-family:var(--head);font-size:26px;font-weight:600;padding:20px 0;cursor:pointer;list-style:none}
.mobile-top{border-bottom:1px solid var(--line)}
.mobile-menu summary::-webkit-details-marker{display:none}
.mobile-menu summary::after{content:"+";font-weight:400;font-size:28px;color:var(--text-3);transition:transform .25s}
.mobile-menu details[open] summary::after{transform:rotate(45deg)}
.mobile-menu details a{display:block;padding:10px 0;font-size:18px;color:var(--text-2)}
.mobile-menu details[open]{padding-bottom:16px}
.mobile-menu .btn{margin-top:32px;width:100%}

/* ---------- Hero ---------- */
.hero{padding:clamp(48px,7vw,104px) 0 var(--section)}
.hero-inner{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);align-items:center;gap:clamp(40px,5vw,80px)}
.theme-name{font-size:var(--fs-h1);font-weight:700;margin-bottom:16px}
.theme-price{font-family:var(--head);font-size:clamp(24px,2vw,30px);font-weight:700;margin-bottom:36px}
.presets{display:flex;gap:8px;margin-bottom:36px;overflow-x:auto;scrollbar-width:none}
.presets::-webkit-scrollbar{display:none}
.preset{position:relative;flex-shrink:0;display:inline-flex;align-items:center;gap:12px;font-weight:600;font-size:17px;padding:16px 26px;border-radius:12px;border:2px solid var(--line);cursor:pointer}
.preset input{position:absolute;opacity:0;pointer-events:none}
.preset .dot{width:20px;height:20px;border-radius:50%;border:2px solid #6b6b6b;flex-shrink:0;position:relative;transition:border-color .2s}
.preset .dot::after{content:"";position:absolute;inset:3px;border-radius:50%;background:var(--green);transform:scale(0);transition:transform .2s}
.preset.active{background:var(--pill);border-color:#3a3a3a}
.preset.active .dot{border-color:var(--green)}
.preset.active .dot::after{transform:scale(1)}
.preset:not(.active):hover{background:#000;color:#fff}
.theme-desc{font-size:clamp(17px,1.3vw,19px);color:var(--text-2);margin-bottom:36px;max-width:440px}
.hero-buttons{display:flex;flex-wrap:wrap;gap:14px}
.preset-images{position:relative;aspect-ratio:2000/1438;overflow:hidden;border-radius:var(--radius);background:#1f1f1f;box-shadow:0 40px 80px rgba(0,0,0,.5)}
.preset-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transform:scale(1.02);transition:opacity .5s,transform .6s}
.preset-img.active{opacity:1;transform:none}

/* ---------- Marquee ---------- */
.marquee{background:#fff;color:var(--ink);overflow:hidden;padding:clamp(18px,2vw,28px) 0;white-space:nowrap}
.marquee-track{display:inline-flex;gap:clamp(32px,3vw,56px);animation:marquee 30s linear infinite;will-change:transform}
.marquee-track span{font-family:var(--head);font-weight:800;font-size:var(--fs-marquee);line-height:1;letter-spacing:-.02em}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@media (prefers-reduced-motion:reduce){.marquee-track{animation:none}}

/* ---------- Section heads ---------- */
.section-head{text-align:center;max-width:680px;margin:0 auto clamp(48px,5vw,72px)}
.section-head h2{font-size:var(--fs-h2);font-weight:700;margin-bottom:20px}
.section-head p{font-size:clamp(17px,1.3vw,19px);color:var(--text-2)}

/* ---------- Confidence ---------- */
.confidence{padding:var(--section) 0}
.features{display:grid;grid-template-columns:repeat(3,1fr);gap:40px 48px;margin-bottom:clamp(48px,5vw,64px)}
.feature{display:flex;flex-direction:row;align-items:flex-start;gap:20px}
.f-icon{flex:none}
.f-icon svg{width:56px;height:56px}
.feature h3{font-size:var(--fs-h4);font-weight:700;margin-bottom:10px}
.feature p{font-size:var(--fs-small);color:var(--text-2);line-height:1.65}
.cta-row{display:flex;align-items:center;justify-content:center;gap:20px;flex-wrap:wrap}
.cta-note{font-size:14px;color:var(--text-3);line-height:1.5}

/* ---------- Bento ---------- */
.bento{background:var(--beige);padding:var(--section) 0}
.bento-row{display:grid;gap:24px}
.bento-row.three{grid-template-columns:repeat(3,1fr);margin-bottom:24px}
.bento-row.two{grid-template-columns:1fr 1fr}
.card{position:relative;border-radius:var(--radius);overflow:hidden;padding:clamp(28px,3vw,44px);color:var(--ink)}
.card h3{font-size:var(--fs-h3);font-weight:700;margin-bottom:16px}
.card p{font-size:var(--fs-small);line-height:1.65}
.bento-row.three .card{min-height:520px}

.card-speed{background:#0a0a0c;color:#fff;display:flex;flex-direction:column}
.card-speed h3,.card-speed p{position:relative;z-index:2}
.card-speed p{color:#e6e6e6}
.speedo{position:absolute;left:0;right:0;bottom:0;height:58%}
.speedo svg{width:100%;height:100%}

.card-retina{background:#F4F4F2;padding:0;display:flex;flex-direction:column}
.retina-visual{position:relative;height:240px;background:linear-gradient(180deg,#ececec,#f8f8f8);overflow:hidden}
.retina-visual::after{content:"";position:absolute;left:0;right:0;bottom:0;height:50px;background:linear-gradient(transparent,#F4F4F2)}
.mock{position:absolute;background:#111;border-radius:12px;box-shadow:0 12px 24px rgba(0,0,0,.25)}
.mock::before{content:"";position:absolute;inset:4px;border-radius:9px;background:linear-gradient(160deg,#5a4b40,#c9b8a6 45%,#2b2b2b)}
.phone{width:84px;height:180px;transform:rotate(-10deg)}
.phone.p1{left:-6px;top:24px}
.phone.p2{left:66px;top:-10px}
.phone.p2::before{background:linear-gradient(160deg,#151515,#c27d4a 55%,#f5e3cf)}
.phone.p3{left:138px;top:-34px}
.phone.p3::before{background:linear-gradient(160deg,#e9e9e9,#6c6c6c 60%,#222)}
.laptop{width:230px;height:180px;right:-24px;top:-24px;transform:rotate(-10deg);border-radius:14px}
.laptop::before{background:linear-gradient(140deg,#f2f2f2 30%,#8b8b8b 60%,#3a3a3a)}
.card-retina .card-body{padding:clamp(28px,3vw,44px);margin-top:auto}
.card-retina p{color:#555}

.card-update{background:var(--blue);color:#fff;display:flex;flex-direction:column;justify-content:space-between;gap:24px}
.update-badge{width:140px;transform:rotate(-4deg)}
.card-update p{color:#eef2ff;margin-bottom:28px}

.card-translate{background:#F4F4F2;min-height:600px;display:flex;flex-direction:column;justify-content:space-between}
.contours{position:absolute;right:-40px;top:40px;width:72%;opacity:.9}
.translate-icon{position:relative;width:140px;z-index:1}
.card-translate .card-body{position:relative;z-index:1}
.card-translate p{color:#555;max-width:520px}

.card-setup{background:#EFE8DF;display:flex;flex-direction:column;align-items:center;text-align:center}
.card-setup p{color:#555;max-width:520px;margin-bottom:16px}
.card-setup img{width:min(400px,100%);margin-top:auto}

/* ---------- Testimonials ---------- */
.testimonials{background:var(--navy);padding:var(--section) 0 calc(var(--section) * 1.4)}
.testi-head{display:flex;align-items:center;justify-content:space-between;gap:24px}
.testi-head h2{font-size:var(--fs-h2);font-weight:700;max-width:760px}

/* ---------- Stores ---------- */
.stores{padding:var(--section) 0}
.stores .section-head{margin-bottom:40px}

/* ---------- Footer ---------- */
.site-footer{border-top:1px solid var(--line)}
.footer-cols{display:grid;grid-template-columns:1fr 1fr 1.3fr;gap:48px;padding-top:80px;padding-bottom:80px}
.footer-cols h6{font-size:18px;font-weight:700;margin-bottom:24px}
.footer-cols li{margin-bottom:14px}
.footer-cols a{font-size:16px;color:var(--text-2)}
.footer-cols a:hover{color:#fff}
.sub-text{font-size:16px;color:var(--text-2);margin-bottom:20px}
.subscribe{display:flex;align-items:center;background:#fff;border-radius:var(--btn-radius);height:58px;padding:0 6px 0 20px}
.subscribe input{flex:1;min-width:0;border:0;outline:0;font:inherit;font-size:16px;color:#111;background:transparent}
.subscribe input::placeholder{color:#8a8a8a}
.subscribe button{width:46px;height:46px;display:grid;place-items:center;border-radius:8px;background:var(--green)}
.subscribe button svg{width:16px;height:16px}
.subscribe button:hover{background:#000}
.subscribe button:hover path{stroke:#fff}
.sub-msg{font-size:14px;margin-top:10px;min-height:20px}
.sub-msg.ok{color:var(--green)}
.sub-msg.err{color:#ff8a8a}
.footer-bottom{border-top:1px solid var(--line);padding:28px 0}
.fb-inner{display:flex;align-items:center;justify-content:space-between;gap:20px}
.fb-inner .logo img{width:140px}
.fb-inner .copy{font-size:15px;color:var(--text-3)}
.to-top{display:inline-flex;align-items:center;gap:8px;font-size:15px;font-weight:600;color:var(--text-2)}
.to-top:hover{color:#fff}

/* ---------- Sticky mobile CTA ---------- */
.mobile-cta{display:none}

/* =========================================================
   Responsive
   ========================================================= */
@media (max-width:1100px){
  .bento-row.three{grid-template-columns:1fr 1fr}
  .card-update{grid-column:span 2;min-height:auto!important}
  .features{grid-template-columns:repeat(2,1fr)}
}

@media (max-width:1024px){
  .main-nav,.header-cta{display:none}
  .burger{display:flex}
  .mega{display:none}
  .header-inner{height:76px}
  .logo img{width:132px}
  .hero-inner{grid-template-columns:minmax(0,1fr)}
  .hero-right{order:-1}
  .hero-left{text-align:left}
  .bento-row.two{grid-template-columns:1fr}
  .card-translate{min-height:520px}
}

@media (max-width:767px){
  .btn{width:100%;min-height:54px}
  .hero-buttons{flex-direction:column}
  .preset{flex:1 1 0;justify-content:center;padding:14px 8px;gap:8px;font-size:15px}
  .preset .dot{width:18px;height:18px}
  .preset-images{border-radius:16px}
  .features{grid-template-columns:1fr;gap:28px}
  .f-icon svg{width:48px;height:48px}
  .cta-row{flex-direction:column;text-align:center;gap:14px}
  .bento-row.three{grid-template-columns:1fr;gap:16px;margin-bottom:16px}
  .bento-row.two{gap:16px}
  .card-update{grid-column:auto}
  .bento-row.three .card{min-height:440px}
  .card-update{min-height:auto!important}
  .card-translate{min-height:460px}
  .translate-icon{width:110px}
  .testi-head{flex-direction:column;align-items:flex-start;gap:28px}
  .footer-cols{grid-template-columns:1fr 1fr;gap:40px 24px;padding-top:56px;padding-bottom:56px}
  .footer-cols > div:last-child{grid-column:1 / -1}
  .fb-inner{flex-direction:column;text-align:center;gap:14px}
  .to-top{width:auto}

  /* sticky bottom bar like Shopify theme store on mobile */
  .mobile-cta{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:55;gap:10px;align-items:center;padding:12px var(--gutter) calc(12px + env(safe-area-inset-bottom));background:rgba(18,18,18,.94);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-top:1px solid var(--line);transform:translateY(110%);transition:transform .3s}
  .mobile-cta.show{transform:none}
  .mobile-cta .mc-info{flex:1;min-width:0}
  .mobile-cta strong{display:block;font-family:var(--head);font-size:18px;line-height:1.2}
  .mobile-cta span{font-size:14px;color:var(--text-2)}
  .mobile-cta .btn{width:auto;min-height:48px;padding:0 20px;font-size:15px}
  body{padding-bottom:0}
  body.has-cta .site-footer{padding-bottom:84px}
}

@endverbatim
  </style>
</head>
<body id="top">

<!-- ================= HEADER ================= -->
<header class="site-header">
  <div class="container header-inner">
    <a href="https://boostifythemes.com" class="logo">
      <img src="https://boostifythemes.com/wp-content/uploads/2022/10/Logo-white.png.webp" width="160" height="50" alt="Boostifythemes logo">
    </a>

    <nav class="main-nav" id="mainNav">
      <ul class="nav-pill">
        <li class="nav-item has-drop" data-drop="themes">
          <button class="nav-link">Themes <svg class="chev" width="10" height="6" viewBox="0 0 13 7"><path d="M1 1l5.5 5L12 1" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </li>
        <li class="nav-item has-drop" data-drop="apps">
          <button class="nav-link">Free Apps <svg class="chev" width="10" height="6" viewBox="0 0 13 7"><path d="M1 1l5.5 5L12 1" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </li>
        <li class="nav-item has-drop" data-drop="help">
          <button class="nav-link">Help Center <svg class="chev" width="10" height="6" viewBox="0 0 13 7"><path d="M1 1l5.5 5L12 1" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </li>
        <li class="nav-item"><a class="nav-link" href="https://boostifythemes.com/journal/">Blog</a></li>
      </ul>
    </nav>

    <a href="https://boostifythemes.com/contact/" class="btn btn-dark header-cta">Get in touch</a>
    <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
  </div>

  <!-- Mega dropdowns -->
  <div class="mega" data-panel="themes">
    <div class="container mega-grid four">
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/gumdrop/"><img src="https://boostifythemes.com/wp-content/uploads/2026/10/preset-gumdrop-768x552.jpg" alt=""><span>Gumdrop</span></a>
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/beauvoir/"><img src="https://boostifythemes.com/wp-content/uploads/2026/10/preset-beauvoir-768x552.jpg" alt=""><span>Beauvoir</span></a>
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/mivo/"><img src="https://boostifythemes.com/wp-content/uploads/2026/05/preset-mivo-2-768x552.jpg" alt=""><span>Mivo</span></a>
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/unity/"><img src="https://boostifythemes.com/wp-content/uploads/2025/03/unity-768x551.png" alt=""><span>Unity</span></a>
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/strong/"><img src="https://boostifythemes.com/wp-content/uploads/2025/03/CleanShot-2025-03-05-at-01.18.20.jpg" alt=""><span>Strong</span></a>
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/purely/"><img src="https://boostifythemes.com/wp-content/uploads/2025/03/purely-banner-768x551.png" alt=""><span>Purely</span></a>
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/noire/"><img src="https://boostifythemes.com/wp-content/uploads/2025/03/noire-768x551.png" alt=""><span>Noire</span></a>
      <a class="mega-card" href="https://boostifythemes.com/shopify-themes/neat/"><img src="https://boostifythemes.com/wp-content/uploads/2025/03/neat-768x551.png" alt=""><span>Neat</span></a>
    </div>
  </div>
  <div class="mega" data-panel="apps">
    <div class="container mega-grid four">
      <a class="mega-card" href="https://apps.shopify.com/boostify-size-charts" target="_blank"><img src="https://boostifythemes.com/wp-content/uploads/2025/09/app-size-charts-768x432.jpg" alt=""><span>Boostify Size Charts</span></a>
      <a class="mega-card" href="https://apps.shopify.com/boostify-section" target="_blank"><img src="https://boostifythemes.com/wp-content/uploads/2025/03/Screenshot_1-768x432.jpg" alt=""><span>Boostify Sections</span></a>
    </div>
  </div>
  <div class="mega mega-small" data-panel="help">
    <div class="container">
      <ul class="mega-links">
        <li><a href="https://boostifythemes.com/documentation/">Documentation</a></li>
        <li><a href="https://boostifythemes.com/contact/">Contact</a></li>
      </ul>
    </div>
  </div>
</header>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-close" id="mobileClose" aria-label="Close">&times;</button>
  <details><summary>Themes</summary>
    <a href="https://boostifythemes.com/shopify-themes/gumdrop/">Gumdrop</a>
    <a href="https://boostifythemes.com/shopify-themes/beauvoir/">Beauvoir</a>
    <a href="https://boostifythemes.com/shopify-themes/mivo/">Mivo</a>
    <a href="https://boostifythemes.com/shopify-themes/unity/">Unity</a>
    <a href="https://boostifythemes.com/shopify-themes/strong/">Strong</a>
    <a href="https://boostifythemes.com/shopify-themes/purely/">Purely</a>
    <a href="https://boostifythemes.com/shopify-themes/noire/">Noire</a>
    <a href="https://boostifythemes.com/shopify-themes/neat/">Neat</a>
  </details>
  <details><summary>Free Apps</summary>
    <a href="https://apps.shopify.com/boostify-size-charts">Boostify Size Charts</a>
    <a href="https://apps.shopify.com/boostify-section">Boostify Sections</a>
  </details>
  <details><summary>Help Center</summary>
    <a href="https://boostifythemes.com/documentation/">Documentation</a>
    <a href="https://boostifythemes.com/contact/">Contact</a>
  </details>
  <a class="mobile-top" href="https://boostifythemes.com/journal/">Blog</a>
  <a class="btn btn-green" href="https://boostifythemes.com/contact/">Get in touch</a>
</div>

<main>
  <!-- ================= HERO ================= -->
  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-left">
        <h1 class="theme-name">Beauvoir</h1>
        <p class="theme-price">$150.00</p>

        <form class="presets" id="presets">
          <label class="preset active" data-preset="0"><input type="radio" name="preset" value="Beauvoir" checked><span class="dot"></span>Beauvoir</label>
          <label class="preset" data-preset="1"><input type="radio" name="preset" value="Raeya"><span class="dot"></span>Raeya</label>
          <label class="preset" data-preset="2"><input type="radio" name="preset" value="Alina"><span class="dot"></span>Alina</label>
        </form>

        <p class="theme-desc">The stage-ready theme for artists, bands and entertainers</p>

        <div class="hero-buttons">
          <a class="btn btn-green" href="https://themes.shopify.com/themes/beauvoir/presets/beauvoir" target="_blank">Try Beauvoir Free</a>
          <a class="btn btn-white demo-btn" data-demo="0" href="https://themes.shopify.com/themes/beauvoir/presets/beauvoir" target="_blank">View Demo — Beauvoir</a>
          <a class="btn btn-white demo-btn hidden" data-demo="1" href="https://themes.shopify.com/themes/beauvoir/presets/raeya" target="_blank">View Demo — Raeya</a>
          <a class="btn btn-white demo-btn hidden" data-demo="2" href="https://themes.shopify.com/themes/beauvoir/presets/alina" target="_blank">View Demo — Alina</a>
        </div>
      </div>

      <div class="hero-right">
        <div class="preset-images">
          <img class="preset-img active" data-img="0" src="https://boostifythemes.com/wp-content/uploads/2026/10/preset-beauvoir.jpg" alt="Beauvoir preset">
          <img class="preset-img" data-img="1" src="https://boostifythemes.com/wp-content/uploads/2026/10/preset-raeya.jpg" alt="Raeya preset">
          <img class="preset-img" data-img="2" src="https://boostifythemes.com/wp-content/uploads/2026/10/preset-alina.jpg" alt="Alina preset">
        </div>
      </div>
    </div>
  </section>

  <!-- ================= MARQUEE ================= -->
  <section class="marquee">
    <div class="marquee-track" id="marqueeTrack">
      <span>WHY CHOOSE BEAUVOIR?</span><span>WHY CHOOSE BEAUVOIR?</span><span>WHY CHOOSE BEAUVOIR?</span><span>WHY CHOOSE BEAUVOIR?</span>
      <span>WHY CHOOSE BEAUVOIR?</span><span>WHY CHOOSE BEAUVOIR?</span><span>WHY CHOOSE BEAUVOIR?</span><span>WHY CHOOSE BEAUVOIR?</span>
    </div>
  </section>

  <!-- ================= BUILT WITH CONFIDENCE ================= -->
  <section class="confidence">
    <div class="container">
      <div class="section-head">
        <h2>Built with confidence</h2>
        <p>Enjoy a free 3-day Shopify trial. Then start selling for $1/month for your first 3 months.</p>
      </div>

      <div class="features">
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 56 56" fill="none"><rect width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M38.6453 22.0694C38.5404 21.9313 38.405 21.8194 38.2497 21.7423C38.0944 21.6652 37.9234 21.6251 37.75 21.625H21.6466L20.8337 18.6991C20.768 18.4621 20.6264 18.2533 20.4307 18.1045C20.235 17.9557 19.9959 17.8751 19.75 17.875H17.875C17.5766 17.875 17.2905 17.9935 17.0795 18.2045C16.8685 18.4155 16.75 18.7016 16.75 19C16.75 19.2984 16.8685 19.5845 17.0795 19.7955C17.2905 20.0065 17.5766 20.125 17.875 20.125H18.895L22.1106 31.7022C22.2655 32.2547 22.5965 32.7415 23.0534 33.0886C23.5103 33.4357 24.0681 33.624 24.6419 33.625H33.9062C34.48 33.624 35.0378 33.4357 35.4947 33.0886C35.9516 32.7415 36.2827 32.2547 36.4375 31.7022L38.8403 23.0509C38.8858 22.8834 38.8918 22.7076 38.858 22.5373C38.8241 22.367 38.7514 22.2068 38.6453 22.0694ZM34.2625 31.1003C34.2408 31.1785 34.1944 31.2475 34.1301 31.297C34.0659 31.3465 33.9873 31.3739 33.9062 31.375H24.64C24.5581 31.3749 24.4785 31.348 24.4133 31.2984C24.3481 31.2488 24.301 31.1792 24.2791 31.1003L22.2719 23.875H36.2697L34.2625 31.1003ZM26.125 36.625C26.125 36.9958 26.015 37.3584 25.809 37.6667C25.603 37.975 25.3101 38.2154 24.9675 38.3573C24.6249 38.4992 24.2479 38.5363 23.8842 38.464C23.5205 38.3916 23.1864 38.213 22.9242 37.9508C22.662 37.6886 22.4834 37.3545 22.411 36.9908C22.3387 36.6271 22.3758 36.2501 22.5177 35.9075C22.6596 35.5649 22.9 35.272 23.2083 35.066C23.5166 34.86 23.8792 34.75 24.25 34.75C24.7473 34.75 25.2242 34.9475 25.5758 35.2992C25.9275 35.6508 26.125 36.1277 26.125 36.625ZM35.875 36.625C35.875 36.9958 35.765 37.3584 35.559 37.6667C35.353 37.975 35.0601 38.2154 34.7175 38.3573C34.3749 38.4992 33.9979 38.5363 33.6342 38.464C33.2705 38.3916 32.9364 38.213 32.6742 37.9508C32.412 37.6886 32.2334 37.3545 32.161 36.9908C32.0887 36.6271 32.1258 36.2501 32.2677 35.9075C32.4096 35.5649 32.65 35.272 32.9583 35.066C33.2666 34.86 33.6292 34.75 34 34.75C34.4973 34.75 34.9742 34.9475 35.3258 35.2992C35.6775 35.6508 35.875 36.1277 35.875 36.625Z" fill="#92EB5F"/></svg></span>
          <div><h3>Built For Sale</h3><p>Designed with eCommerce best practices to increase conversions.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.33" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M38.3064 35.6874C37.021 33.4315 35.0139 31.6737 32.6082 30.6971C33.8046 29.7998 34.6883 28.5489 35.1341 27.1215C35.58 25.6941 35.5655 24.1626 35.0926 22.7439C34.6197 21.3253 33.7124 20.0914 32.4993 19.217C31.2862 18.3426 29.8286 17.8721 28.3332 17.8721C26.8378 17.8721 25.3803 18.3426 24.1672 19.217C22.954 20.0914 22.0468 21.3253 21.5739 22.7439C21.101 24.1626 21.0864 25.6941 21.5323 27.1215C21.9782 28.5489 22.8619 29.7998 24.0582 30.6971C21.6525 31.6737 19.6455 33.4315 18.3601 35.6874C18.2805 35.8154 18.2274 35.9582 18.204 36.1072C18.1806 36.2562 18.1875 36.4084 18.2241 36.5547C18.2607 36.701 18.3264 36.8384 18.4172 36.9588C18.508 37.0792 18.622 37.1802 18.7526 37.2556C18.8832 37.3311 19.0276 37.3795 19.1773 37.398C19.327 37.4165 19.4788 37.4047 19.6239 37.3634C19.7689 37.322 19.9041 37.252 20.0216 37.1573C20.139 37.0626 20.2361 36.9453 20.3073 36.8124C22.006 33.8761 25.006 32.1249 28.3332 32.1249C31.6604 32.1249 34.6604 33.8771 36.3592 36.8124C36.5134 37.0604 36.758 37.2387 37.0413 37.3096C37.3246 37.3805 37.6244 37.3385 37.8773 37.1924C38.1302 37.0463 38.3163 36.8076 38.3964 36.5267C38.4765 36.2458 38.4442 35.9449 38.3064 35.6874ZM23.4582 24.9999C23.4582 24.0357 23.7441 23.0932 24.2798 22.2915C24.8155 21.4898 25.5769 20.8649 26.4677 20.496C27.3584 20.127 28.3386 20.0305 29.2843 20.2186C30.23 20.4067 31.0986 20.871 31.7804 21.5527C32.4622 22.2345 32.9265 23.1032 33.1146 24.0488C33.3027 24.9945 33.2061 25.9747 32.8371 26.8655C32.4682 27.7563 31.8433 28.5176 31.0416 29.0533C30.2399 29.589 29.2974 29.8749 28.3332 29.8749C27.0408 29.8734 25.8016 29.3593 24.8877 28.4454C23.9738 27.5315 23.4597 26.2924 23.4582 24.9999Z" fill="#92EB5F"/></svg></span>
          <div><h3>Non-expiring License for One Store</h3><p>Theme setup steps are minimal to allow for quick launch.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.67" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M20.4165 24.6252H23.2346C23.4673 25.2831 23.8982 25.8528 24.4681 26.2557C25.0379 26.6586 25.7186 26.8749 26.4165 26.8749C27.1144 26.8749 27.7951 26.6586 28.3649 26.2557C28.9348 25.8528 29.3657 25.2831 29.5984 24.6252H36.9165C37.2149 24.6252 37.501 24.5067 37.712 24.2957C37.923 24.0847 38.0415 23.7986 38.0415 23.5002C38.0415 23.2018 37.923 22.9157 37.712 22.7047C37.501 22.4937 37.2149 22.3752 36.9165 22.3752H29.5984C29.3657 21.7172 28.9348 21.1476 28.3649 20.7447C27.7951 20.3418 27.1144 20.1255 26.4165 20.1255C25.7186 20.1255 25.0379 20.3418 24.4681 20.7447C23.8982 21.1476 23.4673 21.7172 23.2346 22.3752H20.4165C20.1181 22.3752 19.832 22.4937 19.621 22.7047C19.41 22.9157 19.2915 23.2018 19.2915 23.5002C19.2915 23.7986 19.41 24.0847 19.621 24.2957C19.832 24.5067 20.1181 24.6252 20.4165 24.6252ZM26.4165 22.3752C26.639 22.3752 26.8565 22.4412 27.0415 22.5648C27.2265 22.6884 27.3707 22.8641 27.4559 23.0697C27.541 23.2752 27.5633 23.5014 27.5199 23.7197C27.4765 23.9379 27.3693 24.1384 27.212 24.2957C27.0547 24.453 26.8542 24.5602 26.636 24.6036C26.4178 24.647 26.1916 24.6247 25.986 24.5396C25.7804 24.4544 25.6047 24.3102 25.4811 24.1252C25.3575 23.9402 25.2915 23.7227 25.2915 23.5002C25.2915 23.2018 25.41 22.9157 25.621 22.7047C25.832 22.4937 26.1181 22.3752 26.4165 22.3752ZM36.9165 31.3752H35.5984C35.3657 30.7172 34.9348 30.1476 34.3649 29.7447C33.7951 29.3418 33.1144 29.1255 32.4165 29.1255C31.7186 29.1255 31.0379 29.3418 30.4681 29.7447C29.8982 30.1476 29.4673 30.7172 29.2346 31.3752H20.4165C20.1181 31.3752 19.832 31.4937 19.621 31.7047C19.41 31.9157 19.2915 32.2018 19.2915 32.5002C19.2915 32.7986 19.41 33.0847 19.621 33.2957C19.832 33.5067 20.1181 33.6252 20.4165 33.6252H29.2346C29.4673 34.2831 29.8982 34.8528 30.4681 35.2557C31.0379 35.6586 31.7186 35.8749 32.4165 35.8749C33.1144 35.8749 33.7951 35.6586 34.3649 35.2557C34.9348 34.8528 35.3657 34.2831 35.5984 33.6252H36.9165C37.2149 33.6252 37.501 33.5067 37.712 33.2957C37.923 33.0847 38.0415 32.7986 38.0415 32.5002C38.0415 32.2018 37.923 31.9157 37.712 31.7047C37.501 31.4937 37.2149 31.3752 36.9165 31.3752ZM32.4165 33.6252C32.194 33.6252 31.9765 33.5592 31.7915 33.4356C31.6065 33.312 31.4623 33.1363 31.3771 32.9307C31.292 32.7251 31.2697 32.4989 31.3131 32.2807C31.3565 32.0625 31.4637 31.862 31.621 31.7047C31.7783 31.5474 31.9788 31.4402 32.197 31.3968C32.4153 31.3534 32.6415 31.3757 32.847 31.4608C33.0526 31.546 33.2283 31.6902 33.3519 31.8752C33.4755 32.0602 33.5415 32.2777 33.5415 32.5002C33.5415 32.7986 33.423 33.0847 33.212 33.2957C33.001 33.5067 32.7149 33.6252 32.4165 33.6252Z" fill="#92EB5F"/></svg></span>
          <div><h3>Fully Customizable</h3><p>Easily tweak layouts, colors, and fonts — no coding required.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 56 56" fill="none"><rect width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M36.5977 27.0046C36.5578 26.8262 36.4751 26.6603 36.3567 26.5211C36.2382 26.382 36.0877 26.2737 35.9181 26.2058L31.1199 24.2868L32.1127 17.6671C32.1492 17.4294 32.1085 17.1862 31.9967 16.9733C31.8848 16.7605 31.7077 16.589 31.4913 16.4842C31.2748 16.3793 31.0305 16.3466 30.7941 16.3907C30.5577 16.4349 30.3417 16.5536 30.1777 16.7296L19.6777 27.9796C19.5529 28.1132 19.4626 28.2753 19.4145 28.4518C19.3665 28.6282 19.3622 28.8137 19.402 28.9922C19.4418 29.1707 19.5245 29.3368 19.6429 29.4761C19.7614 29.6154 19.912 29.7238 20.0818 29.7918L24.8799 31.7108L23.8871 38.3333C23.8507 38.571 23.8914 38.8142 24.0032 39.027C24.1151 39.2399 24.2922 39.4114 24.5086 39.5162C24.725 39.6211 24.9694 39.6538 25.2057 39.6097C25.4421 39.5655 25.6582 39.4467 25.8221 39.2708L36.3221 28.0208C36.4475 27.8868 36.5381 27.7241 36.5862 27.5469C36.6342 27.3698 36.6382 27.1836 36.5977 27.0046ZM26.6499 35.083L27.2377 31.1671C27.2753 30.9164 27.2271 30.6605 27.1011 30.4406C26.975 30.2208 26.7784 30.05 26.5431 29.9558L22.4443 28.3161L29.3499 20.9174L28.7621 24.8333C28.7246 25.084 28.7727 25.3399 28.8988 25.5598C29.0249 25.7796 29.2215 25.9504 29.4568 26.0446L33.5556 27.6843L26.6499 35.083Z" fill="#92EB5F"/></svg></span>
          <div><h3>Fast &amp; Performance-Optimized</h3><p>Speed-optimized for seamless shopping experiences.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.33" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M38.1293 36.2039L33.6771 31.7499C35.012 30.0103 35.6353 27.8281 35.4204 25.6459C35.2055 23.4638 34.1687 21.445 32.5201 19.9992C30.8715 18.5534 28.7348 17.7889 26.5432 17.8606C24.3517 17.9323 22.2694 18.835 20.719 20.3855C19.1685 21.936 18.2658 24.0182 18.1941 26.2097C18.1224 28.4013 18.8869 30.538 20.3327 32.1866C21.7785 33.8352 23.7973 34.872 25.9794 35.0869C28.1616 35.3018 30.3438 34.6785 32.0834 33.3436L36.5393 37.8005C36.644 37.9051 36.7682 37.9882 36.9049 38.0448C37.0416 38.1014 37.1882 38.1306 37.3362 38.1306C37.4842 38.1306 37.6307 38.1014 37.7674 38.0448C37.9042 37.9882 38.0284 37.9051 38.1331 37.8005C38.2377 37.6958 38.3207 37.5716 38.3773 37.4349C38.434 37.2982 38.4631 37.1516 38.4631 37.0036C38.4631 36.8556 38.434 36.7091 38.3773 36.5724C38.3207 36.4356 38.2377 36.3114 38.1331 36.2067L38.1293 36.2039ZM20.4584 26.4999C20.4584 25.239 20.8323 24.0065 21.5327 22.9581C22.2332 21.9097 23.2289 21.0926 24.3938 20.6101C25.5586 20.1276 26.8404 20.0014 28.0771 20.2474C29.3137 20.4933 30.4496 21.1005 31.3412 21.9921C32.2327 22.8836 32.8399 24.0195 33.0859 25.2562C33.3319 26.4928 33.2056 27.7746 32.7231 28.9395C32.2406 30.1044 31.4235 31.1 30.3751 31.8005C29.3268 32.501 28.0942 32.8749 26.8334 32.8749C25.1431 32.8731 23.5226 32.2009 22.3275 31.0058C21.1323 29.8106 20.4601 28.1901 20.4584 26.4999Z" fill="#92EB5F"/></svg></span>
          <div><h3>SEO &amp; Mobile Friendly</h3><p>Get discovered on Google and look great on all screen sizes</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.67" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M28.6665 18.25C26.7381 18.25 24.8531 18.8218 23.2497 19.8932C21.6463 20.9645 20.3966 22.4873 19.6587 24.2688C18.9207 26.0504 18.7276 28.0108 19.1039 29.9021C19.4801 31.7934 20.4087 33.5307 21.7722 34.8943C23.1358 36.2579 24.8731 37.1865 26.7644 37.5627C28.6557 37.9389 30.6161 37.7458 32.3977 37.0078C34.1793 36.2699 35.702 35.0202 36.7733 33.4168C37.8447 31.8134 38.4165 29.9284 38.4165 28C38.4138 25.415 37.3857 22.9366 35.5578 21.1087C33.7299 19.2808 31.2515 18.2527 28.6665 18.25ZM32.9471 26.2806L27.6971 31.5306C27.6275 31.6004 27.5448 31.6557 27.4537 31.6934C27.3627 31.7312 27.2651 31.7506 27.1665 31.7506C27.0679 31.7506 26.9704 31.7312 26.8793 31.6934C26.7883 31.6557 26.7055 31.6004 26.6359 31.5306L24.3859 29.2806C24.2452 29.1399 24.1661 28.949 24.1661 28.75C24.1661 28.551 24.2452 28.3601 24.3859 28.2194C24.5266 28.0786 24.7175 27.9996 24.9165 27.9996C25.1155 27.9996 25.3064 28.0786 25.4471 28.2194L27.1665 29.9397L31.8859 25.2194C31.9556 25.1497 32.0383 25.0944 32.1293 25.0567C32.2204 25.019 32.318 24.9996 32.4165 24.9996C32.5151 24.9996 32.6126 25.019 32.7037 25.0567C32.7947 25.0944 32.8775 25.1497 32.9471 25.2194C33.0168 25.2891 33.0721 25.3718 33.1098 25.4628C33.1475 25.5539 33.1669 25.6515 33.1669 25.75C33.1669 25.8485 33.1475 25.9461 33.1098 26.0372C33.0721 26.1282 33.0168 26.2109 32.9471 26.2806Z" fill="#92EB5F"/></svg></span>
          <div><h3>Dedicated Support</h3><p>Get reliable support from our expert team whenever you need help.</p></div>
        </div>
      </div>

      <div class="cta-row">
        <a class="btn btn-green" href="https://themes.shopify.com/themes/beauvoir/presets/beauvoir" target="_blank">Try Beauvoir Free</a>
        <p class="cta-note">Unlimited free trial.<br>Pay if you publish.</p>
      </div>
    </div>
  </section>

  <!-- ================= BENTO ================= -->
  <section class="bento">
    <div class="container">
      <div class="bento-row three">
        <div class="card card-speed">
          <h3>Optimized for fast loading</h3>
          <p>Highly-performance Shopify theme with a good structure and well-written source code to make your site fast and SEO optimized.</p>
          <div class="speedo" aria-hidden="true">
            <svg viewBox="0 0 400 230" preserveAspectRatio="xMidYMax slice">
              <defs>
                <radialGradient id="glow" cx="50%" cy="95%" r="70%">
                  <stop offset="0" stop-color="#1f5bd6" stop-opacity=".9"/>
                  <stop offset=".45" stop-color="#0d2a7a" stop-opacity=".7"/>
                  <stop offset="1" stop-color="#000" stop-opacity="0"/>
                </radialGradient>
              </defs>
              <ellipse cx="190" cy="240" rx="260" ry="200" fill="url(#glow)"/>
              <g fill="none" stroke="#9db8ff" stroke-opacity=".55">
                <ellipse cx="190" cy="250" rx="240" ry="170" stroke-width="2"/>
                <ellipse cx="190" cy="250" rx="200" ry="135" stroke-width="1"/>
                <ellipse cx="190" cy="250" rx="120" ry="70" stroke-width="1" stroke-opacity=".3"/>
              </g>
              <g id="ticks" stroke="#cfe0ff" stroke-width="2" stroke-opacity=".8"></g>
              <g fill="#e7eeff" font-family="Inter Tight, sans-serif" font-style="italic" font-size="20" font-weight="600">
                <text x="20" y="108" font-size="14">30</text>
                <text x="90" y="72" font-size="14">50</text>
                <text x="150" y="66">100</text>
                <text x="222" y="76">150</text>
                <text x="290" y="108" font-size="22">200</text>
                <text x="340" y="160" font-size="24">300</text>
                <text x="105" y="100" font-size="18" font-weight="700">Mbps</text>
              </g>
              <ellipse cx="115" cy="150" rx="22" ry="12" fill="#d8202b"/>
              <ellipse cx="115" cy="146" rx="20" ry="9" fill="#ff4b55"/>
              <path d="M115 150 L340 250" stroke="#ff2d3a" stroke-width="7" stroke-linecap="round"/>
              <path d="M300 230 L360 240 L380 230 L380 260 L290 260 Z" fill="#c4161f" opacity=".85"/>
            </svg>
          </div>
        </div>

        <div class="card card-retina">
          <div class="retina-visual" aria-hidden="true">
            <div class="mock phone p1"></div>
            <div class="mock phone p2"></div>
            <div class="mock phone p3"></div>
            <div class="mock laptop"></div>
          </div>
          <div class="card-body">
            <h3>Responsive, retina-ready images</h3>
            <p>Deliver a perfect website experience with high-resolution images and graphics.</p>
          </div>
        </div>

        <div class="card card-update">
          <img class="update-badge" src="https://boostifythemes.com/wp-content/uploads/2025/03/360_F_280543035_FUispdDPk40BhyrJMJbdFUkQPEPa8ttE-1.png" width="149" height="83" alt="">
          <div>
            <h3>Reliable, ongoing updates</h3>
            <p>Get consistent improvements with performance enhancements, new features, and long-term compatibility you can trust.</p>
            <a class="btn btn-white" href="#">See Changelog</a>
          </div>
        </div>
      </div>

      <div class="bento-row two">
        <div class="card card-translate">
          <svg class="contours" viewBox="0 0 400 300" aria-hidden="true">
            <g fill="none" stroke="#d9dcd7" stroke-width="1.2">
              <path d="M120 150c0-80 60-130 140-120s140 70 120 150-100 120-170 100S120 230 120 150z"/>
              <path d="M140 150c0-65 50-110 118-100s118 60 100 128-85 100-145 85S140 215 140 150z"/>
              <path d="M160 150c0-52 40-90 96-82s96 48 82 104-70 82-118 70S160 202 160 150z"/>
              <path d="M180 150c0-40 30-70 74-64s74 38 64 82-54 64-92 54S180 190 180 150z"/>
              <path d="M200 150c0-28 22-50 52-46s52 26 46 58-38 46-64 38S200 178 200 150z"/>
              <path d="M220 150c0-16 12-28 30-26s30 16 26 34-22 26-36 22S220 166 220 150z"/>
              <path d="M100 150c0-95 72-150 162-138s162 82 140 175-118 140-196 118S100 245 100 150z"/>
              <path d="M80 150c0-110 84-170 184-156s184 95 160 200-136 160-222 136S80 260 80 150z"/>
            </g>
          </svg>
          <img class="translate-icon" src="https://boostifythemes.com/wp-content/uploads/2025/03/image-1.png" width="161" height="169" alt="">
          <div class="card-body">
            <h3>Translation-Ready</h3>
            <p>Launch your store in multiple languages with built-in localization support, using pre-built translations or customizing language settings to reach global customers.</p>
          </div>
        </div>

        <div class="card card-setup">
          <h3>Simple Setup</h3>
          <p>Easily customize your demo setup and use only the sections you need, allowing you to build and adjust your storefront quickly without unnecessary complexity or coding.</p>
          <img src="https://boostifythemes.com/wp-content/uploads/2025/03/image-2.png" width="468" height="421" alt="">
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TESTIMONIALS ================= -->
  <section class="testimonials">
    <div class="container testi-head">
      <h2>What customers say about Beauvoir</h2>
      <a class="btn btn-white" href="https://themes.shopify.com/themes/beauvoir/presets/beauvoir" target="_blank">Read more reviews</a>
    </div>
    <div class="container"><div class="testimonial-slider"></div></div>
  </section>

  <!-- ================= REAL STORES ================= -->
  <section class="stores">
    <div class="container">
      <div class="section-head">
        <h2>Get inspired with real<br>stores</h2>
        <p>See Beauvoir in action from our beloved customers’ stores.</p>
      </div>
      <div class="cta-row">
        <a class="btn btn-green" href="https://themes.shopify.com/themes/beauvoir/presets/beauvoir" target="_blank">Try Beauvoir Free</a>
        <p class="cta-note">Unlimited free trial.<br>Pay if you publish.</p>
      </div>
      <div class="stores-slider"></div>
    </div>
  </section>
</main>

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
  <div class="container footer-cols">
    <div>
      <h6>Company</h6>
      <ul>
        <li><a href="https://boostifythemes.com/documentation/">Documentation</a></li>
        <li><a href="https://boostifythemes.com/partners/">Our Partners</a></li>
        <li><a href="https://boostifythemes.com/journal/">Blog</a></li>
        <li><a href="https://boostifythemes.com/contact/">Contact</a></li>
      </ul>
    </div>
    <div>
      <h6>Get in Touch</h6>
      <ul>
        <li><a href="https://www.facebook.com/boostifyvn" target="_blank">Facebook</a></li>
        <li><a href="https://www.youtube.com/@@BoostifyThemes-iq6fj" target="_blank">Youtube</a></li>
        <li><a href="https://themeforest.net/user/boostifythemes" target="_blank">Envato</a></li>
      </ul>
    </div>
    <div>
      <h6>Subscribe</h6>
      <p class="sub-text">Subscribe and get fresh news. Join the community.</p>
      <form class="subscribe" id="subscribe" novalidate>
        <input type="email" placeholder="Email Address" aria-label="Email" required>
        <button type="submit" aria-label="Subscribe">
          <svg width="12" height="12" viewBox="0 0 24 24"><path d="M4 12h15M13 5l7 7-7 7" stroke="#111" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </form>
      <p class="sub-msg" id="subMsg"></p>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container fb-inner">
      <a href="https://boostifythemes.com" class="logo"><img src="https://boostifythemes.com/wp-content/uploads/2022/10/Logo-white.png.webp" width="160" height="50" alt="Boostifythemes logo"></a>
      <span class="copy">©2025 BoostifyThemes. All Rights Reserved.</span>
      <a href="#top" class="to-top" id="toTop">Scroll to top
        <svg width="11" height="11" viewBox="0 0 24 24"><path d="M12 20V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
    </div>
  </div>
</footer>

<!-- Sticky bottom bar (mobile only) -->
<div class="mobile-cta" id="mobileCta">
  <div class="mc-info"><strong>Beauvoir</strong><span>$150.00</span></div>
  <a class="btn btn-green" href="https://themes.shopify.com/themes/beauvoir/presets/beauvoir" target="_blank">Try Free</a>
</div>

<script>
@verbatim
document.addEventListener("DOMContentLoaded", () => {
  /* ---------- Mega menu (open on click, like the original) ---------- */
  const items = document.querySelectorAll(".nav-item.has-drop");
  const panels = document.querySelectorAll(".mega");

  const closeAll = () => {
    items.forEach(i => i.classList.remove("open"));
    panels.forEach(p => p.classList.remove("open"));
  };

  items.forEach(item => {
    item.querySelector(".nav-link").addEventListener("click", e => {
      e.stopPropagation();
      const key = item.dataset.drop;
      const wasOpen = item.classList.contains("open");
      closeAll();
      if (!wasOpen) {
        item.classList.add("open");
        document.querySelector(`.mega[data-panel="${key}"]`).classList.add("open");
      }
    });
  });
  panels.forEach(p => p.addEventListener("click", e => e.stopPropagation()));
  document.addEventListener("click", closeAll);
  document.addEventListener("keydown", e => { if (e.key === "Escape") { closeAll(); closeMobile(); } });

  /* ---------- Mobile menu ---------- */
  const mobile = document.getElementById("mobileMenu");
  const closeMobile = () => { mobile.classList.remove("open"); document.body.style.overflow = ""; };
  document.getElementById("burger").addEventListener("click", () => {
    mobile.classList.add("open");
    document.body.style.overflow = "hidden";
  });
  document.getElementById("mobileClose").addEventListener("click", closeMobile);

  /* ---------- Preset switcher ---------- */
  const presets = document.querySelectorAll(".preset");
  const images = document.querySelectorAll(".preset-img");
  const demos = document.querySelectorAll(".demo-btn");

  presets.forEach(label => {
    label.addEventListener("click", () => {
      const idx = label.dataset.preset;
      presets.forEach(p => p.classList.toggle("active", p === label));
      label.querySelector("input").checked = true;
      images.forEach(img => img.classList.toggle("active", img.dataset.img === idx));
      demos.forEach(btn => btn.classList.toggle("hidden", btn.dataset.demo !== idx));
    });
  });

  /* ---------- Speedometer ticks ---------- */
  const ticks = document.getElementById("ticks");
  if (ticks) {
    const cx = 190, cy = 250, rx = 240, ry = 170;
    for (let a = 200; a <= 340; a += 4) {
      const r = a * Math.PI / 180;
      const long = a % 20 === 0;
      const k = long ? 0.9 : 0.95;
      const line = document.createElementNS("http://www.w3.org/2000/svg", "line");
      line.setAttribute("x1", cx + rx * Math.cos(r));
      line.setAttribute("y1", cy + ry * Math.sin(r));
      line.setAttribute("x2", cx + rx * k * Math.cos(r));
      line.setAttribute("y2", cy + ry * k * Math.sin(r));
      if (!long) line.setAttribute("stroke-opacity", ".45");
      ticks.appendChild(line);
    }
  }

  /* ---------- Subscribe form (front-end only) ---------- */
  const form = document.getElementById("subscribe");
  const msg = document.getElementById("subMsg");
  form.addEventListener("submit", e => {
    e.preventDefault();
    const input = form.querySelector("input");
    const val = input.value.trim();
    if (!val) { msg.textContent = "This field is required"; msg.className = "sub-msg err"; return; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) { msg.textContent = "This field must contain a valid email"; msg.className = "sub-msg err"; return; }
    msg.textContent = "Thanks for subscribing!";
    msg.className = "sub-msg ok";
    input.value = "";
  });

  /* ---------- Header border + sticky mobile CTA ---------- */
  const header = document.querySelector(".site-header");
  const hero = document.querySelector(".hero");
  const cta = document.getElementById("mobileCta");
  const onScroll = () => {
    header.classList.toggle("scrolled", window.scrollY > 10);
    const past = hero.getBoundingClientRect().bottom < 0;
    cta.classList.toggle("show", past);
    document.body.classList.toggle("has-cta", past);
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---------- Scroll to top ---------- */
  document.getElementById("toTop").addEventListener("click", e => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
});

@endverbatim
</script>
</body>
</html>
