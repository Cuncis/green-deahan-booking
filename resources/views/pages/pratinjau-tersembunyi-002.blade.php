<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
  <title>Arena Merdeka Sport - Booking Lapangan Online</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
@verbatim
/* =========================================================
   Arena Merdeka Sport (data dummy)  |  halaman tenant booking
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
body{background:var(--bg);color:var(--white);font-family:var(--body);font-size:var(--fs-body);line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:clip}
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
.site-header{position:sticky;top:0;z-index:199;background:rgba(18,18,18,.86);backdrop-filter:saturate(160%) blur(14px);-webkit-backdrop-filter:saturate(160%) blur(14px);border-bottom:1px solid transparent;transition:border-color .25s}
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
.mobile-menu{position:fixed;inset:0;background:var(--bg);z-index:199;padding:96px var(--gutter) 32px;display:flex;flex-direction:column;overflow-y:auto;transform:translateX(100%);visibility:hidden;transition:transform .35s cubic-bezier(.2,.8,.2,1),visibility .35s}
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
.hero-inner{display:grid;grid-template-columns:minmax(0,6fr) minmax(0,7fr);align-items:center;gap:clamp(40px,5vw,80px)}
.theme-name{font-size:var(--fs-h1);font-weight:700;margin-bottom:16px}
.theme-price{font-family:var(--head);font-size:clamp(24px,2vw,30px);font-weight:700;margin-bottom:36px}
.presets{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:36px}
.preset{position:relative;flex-shrink:0;display:inline-flex;align-items:center;gap:10px;font-weight:600;font-size:16px;padding:14px 20px;border-radius:12px;border:2px solid var(--line);cursor:pointer}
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
.testimonials{background:#F5F5F5;color:#1c1c1c;padding:var(--section) 0 calc(var(--section) * 1.1);overflow:hidden}
.testi-head{display:flex;align-items:center;justify-content:center;text-align:center;gap:24px}
.testi-head h2{font-size:var(--fs-h2);font-weight:700;max-width:760px;color:#1c1c1c}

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
.fb-inner .copy{font-size:14px;color:var(--text-3);text-align:left;flex:1}
.logo-footer{margin-bottom:16px}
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
  .preset{flex:1 1 auto;justify-content:center;padding:12px 10px;gap:8px;font-size:15px}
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
  .fb-inner{flex-direction:column;align-items:flex-start;text-align:left;gap:14px}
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


/* ---------- Booking tenant (data dummy) ---------- */
.logo-teks{display:inline-flex;align-items:center;gap:10px;font-family:var(--head);font-weight:800;font-size:22px;letter-spacing:-.01em}
.logo-teks i{display:grid;place-items:center;width:40px;height:40px;border-radius:12px;background:var(--green);color:var(--ink);font-style:normal;font-size:18px}
.court{position:absolute;inset:0;opacity:0;transform:scale(1.02);transition:opacity .5s,transform .6s}
.court.active{opacity:1;transform:none}
.court svg{width:100%;height:100%;display:block}
.court-foto{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.court-label{z-index:1;position:absolute;left:20px;bottom:18px;background:rgba(0,0,0,.55);backdrop-filter:blur(8px);padding:10px 16px;border-radius:999px;font-weight:600;font-size:14px}
.slot-grid{position:absolute;left:clamp(28px,3vw,44px);right:clamp(28px,3vw,44px);bottom:clamp(28px,3vw,44px);display:grid;grid-template-columns:repeat(3,1fr);gap:8px;z-index:2}
.slot{padding:12px 6px;border-radius:10px;text-align:center;font-size:14px;font-weight:600;background:var(--green);color:var(--ink)}
.slot.penuh{background:#2a2a2e;color:#7c7c84;text-decoration:line-through}
.card-speed{min-height:520px}
.card-speed .card-teks{margin-bottom:200px}
.invoice{margin:28px clamp(28px,3vw,44px) 0;background:#fff;border-radius:16px;padding:20px;box-shadow:0 16px 32px rgba(0,0,0,.12);font-size:14px;color:#333}
.invoice div{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px dashed #e3e3e3}
.invoice div:last-child{border:0;font-weight:700;color:#111;font-size:16px}
.invoice .lunas{display:inline-block;background:#d9f7c5;color:#2b6a0f;border-radius:999px;padding:3px 12px;font-weight:700;font-size:12px}
.chat{display:flex;flex-direction:column;gap:10px;margin-bottom:8px}
.chat span{max-width:92%;padding:12px 16px;border-radius:16px;background:rgba(255,255,255,.16);font-size:14px;line-height:1.5}
.chat span:nth-child(2){align-self:flex-end;background:#fff;color:var(--ink)}
.daftar{list-style:none;margin:20px 0 0;padding:0;width:100%;max-width:520px;text-align:left}
.daftar li{display:flex;justify-content:space-between;gap:16px;padding:14px 0;border-bottom:1px solid rgba(0,0,0,.1);font-size:16px}
.daftar li b{font-weight:700}
.fasilitas{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;width:100%;max-width:520px;margin-top:24px}
.fasilitas span{background:#fff;border-radius:999px;padding:12px 20px;font-weight:600;font-size:15px;color:var(--ink)}
.tabel-wrap{overflow-x:auto;margin-top:8px;border:1px solid var(--line);border-radius:var(--radius)}
.tabel{width:100%;border-collapse:collapse;min-width:680px}
.tabel th,.tabel td{padding:18px 22px;text-align:left;border-bottom:1px solid var(--line);font-size:16px}
.tabel th{font-size:14px;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;background:var(--surface)}
.tabel tr:last-child td{border-bottom:0}
.tabel td b{font-weight:700}
.tag{display:inline-block;padding:4px 12px;border-radius:999px;background:var(--pill);font-size:13px;font-weight:600;color:var(--text-2)}
@media (max-width:767px){.slot-grid{grid-template-columns:repeat(2,1fr)}.card-speed .card-teks{margin-bottom:260px}}

/* ---------- Popup booking ---------- */
.bk-overlay{position:fixed;inset:0;z-index:200;background:rgba(0,0,0,.72);backdrop-filter:blur(4px);display:flex;align-items:stretch;justify-content:flex-end;padding:0;opacity:0;visibility:hidden;pointer-events:none;transition:opacity .4s ease,visibility 0s linear .45s}
.bk-overlay.open{opacity:1;visibility:visible;pointer-events:auto;transition:opacity .4s ease,visibility 0s}
.bk-modal{display:flex;flex-direction:column;width:100%;max-width:560px;height:100%;max-height:100vh;max-height:100dvh;overflow:hidden;background:var(--surface);border-left:1px solid var(--line);border-radius:24px 0 0 24px;box-shadow:-24px 0 60px rgba(0,0,0,.35);padding:0;position:relative;color:#fff}
.bk-close{position:absolute;top:16px;right:16px;width:44px;height:44px;border-radius:12px;background:var(--pill);font-size:26px;line-height:1;color:#fff}
.bk-close:hover{background:#33333a}
.bk-modal h2{font-size:clamp(24px,2.4vw,30px);font-weight:700;margin:0 56px 6px 0}
.bk-sub{color:var(--text-3);font-size:15px;margin:0}
#bkForm{display:flex;flex-direction:column;flex:1;min-height:0}
#bkForm[hidden]{display:none}
.bk-head{flex:none;padding:clamp(22px,3vw,32px) clamp(20px,3vw,32px) 16px}
.bk-body{flex:1;min-height:0;overflow-y:auto;overscroll-behavior:contain;padding:8px clamp(20px,3vw,32px) 12px;border-top:1px solid var(--line)}
.bk-foot{flex:none;padding:16px clamp(20px,3vw,32px) calc(18px + env(safe-area-inset-bottom));border-top:1px solid var(--line);background:var(--surface)}
.bk-step{margin-bottom:24px}
.bk-step h3{font-size:14px;font-weight:600;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:12px}
.bk-courts{display:flex;flex-wrap:wrap;gap:8px}
.bk-chip{padding:12px 18px;border-radius:12px;background:var(--pill);border:2px solid var(--line);font-weight:600;font-size:15px;color:var(--text-2);cursor:pointer;text-align:center;font-family:inherit}
.bk-chip:hover:not([aria-pressed="true"]){background:#33333a;color:#fff}
.bk-chip[aria-pressed="true"]:hover{background:#2c2c32}
.bk-chip[aria-pressed="true"]{border-color:var(--green);color:#fff;background:#222}
.bk-dates{display:flex;gap:8px;overflow-x:auto;padding-bottom:10px}
.bk-date{flex:none;min-width:64px;padding:10px 8px;line-height:1.3}
.bk-date small{display:block;font-size:12px;font-weight:500;opacity:.7}
.bk-date b{display:block;font-size:20px;font-weight:700}
.bk-slots{display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:8px}
.bk-slot{padding:12px 4px;border-radius:10px;background:var(--pill);border:2px solid transparent;font-weight:600;font-size:15px;color:#fff;cursor:pointer;font-family:inherit}
.bk-slot small{display:block;font-size:11px;font-weight:500;color:var(--text-3);margin-top:2px}
.bk-slot:hover:not(:disabled):not([aria-pressed="true"]){background:#33333a}
.bk-slot[aria-pressed="true"]:hover{background:#a9f57f;border-color:#a9f57f}
.bk-slot:focus-visible,.bk-chip:focus-visible{outline:2px solid var(--green);outline-offset:2px}
.bk-slot[aria-pressed="true"]{background:var(--green);color:var(--ink);border-color:var(--green)}
.bk-slot[aria-pressed="true"] small{color:#2b4a1a}
.bk-slot:disabled{background:#1f1f22;color:#6a6a72;cursor:not-allowed;text-decoration:line-through}
.bk-hint{font-size:13px;color:var(--text-3);margin-top:10px}
.bk-fields{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.bk-fields label{display:block;font-size:14px;font-weight:600;margin-bottom:6px;color:var(--text-2)}
.bk-fields input{width:100%;height:50px;padding:0 16px;border-radius:12px;border:2px solid var(--line);background:#121212;color:#fff;font:inherit;font-size:16px;outline:0}
.bk-fields input:focus{border-color:var(--green)}
.bk-err{color:#ff8a8a;font-size:13px;margin-top:6px;min-height:18px}
.bk-ringkas{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.bk-ringkas p{margin:0;font-size:15px;color:var(--text-2);line-height:1.5}
.bk-ringkas strong{display:block;font-size:24px;color:#fff;font-family:var(--head)}
.bk-sukses{text-align:center;padding:clamp(48px,10vh,96px) clamp(20px,3vw,32px) 32px;overflow-y:auto;flex:1;min-height:0}
.bk-sukses .bk-ok{width:64px;height:64px;margin:0 auto 20px;border-radius:50%;background:var(--green);display:grid;place-items:center}
.bk-kode{display:inline-block;margin:16px 0;padding:12px 22px;border-radius:12px;background:var(--pill);font-family:var(--head);font-size:22px;font-weight:700;letter-spacing:.06em}
.bk-sukses p{color:var(--text-2);max-width:460px;margin:0 auto 8px}

#jadwal,#ulasan,#kontak,#lokasi,#cara-booking{scroll-margin-top:96px}


.fasilitas span.fas{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;aspect-ratio:1/1;text-align:center;background:#fff;border-radius:16px;padding:12px 8px;font-weight:600;font-size:14px;line-height:1.3;color:var(--ink);box-shadow:0 1px 0 rgba(0,0,0,.04);transition:transform .25s cubic-bezier(.2,.8,.2,1),background-color .25s ease,color .25s ease,box-shadow .25s ease}
.fas svg{flex:none;width:26px;height:26px;padding:10px;box-sizing:content-box;border-radius:14px;background:#EFE8DF;color:#3d5a2a;transition:transform .35s cubic-bezier(.34,1.56,.64,1),background-color .25s ease,color .25s ease}
.fasilitas span.fas:hover{transform:translateY(-3px);background:var(--ink);color:#fff;box-shadow:0 10px 20px rgba(0,0,0,.14)}
.fas:hover svg{transform:scale(1.18) rotate(-8deg);background:var(--green);color:var(--ink)}
@media (prefers-reduced-motion:reduce){.fasilitas span.fas,.fas svg{transition:none}.fasilitas span.fas:hover,.fas:hover svg{transform:none}}

.sosmed-row{display:flex;gap:10px;flex-wrap:wrap}
.sosmed{display:grid;place-items:center;width:46px;height:46px;border-radius:14px;background:var(--pill);border:1px solid var(--line);color:var(--text-2);transition:background-color .2s ease,color .2s ease,border-color .2s ease}
.sosmed:hover{background:var(--c);border-color:var(--c);color:#fff}
.sosmed.s-x:hover{color:#111}
.sosmed.s-tiktok:hover{background:#000;border-color:#3a3a40;color:#fff}
.promo{padding:0 0 var(--section)}
.promo-box{display:grid;grid-template-columns:1fr minmax(0,460px);gap:clamp(24px,4vw,64px);align-items:center;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);padding:clamp(28px,4vw,56px)}
.promo-teks h2{font-size:var(--fs-h3);font-weight:700;margin:0 0 10px}
.promo-teks p{margin:0;color:var(--text-2);font-size:clamp(16px,1.2vw,18px);line-height:1.6}
.promo-form .sub-msg{margin-bottom:0}
@media (max-width:860px){.promo-box{grid-template-columns:1fr}}
.lokasi{padding:0 0 var(--section)}
.lokasi .section-head{margin-bottom:36px}
.lokasi-grid{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:24px;align-items:stretch}
.kontak-list{display:grid;gap:14px;align-content:start}
.kontak-kartu{display:flex;align-items:flex-start;gap:16px;background:var(--surface);border:1px solid var(--line);border-radius:16px;padding:18px 20px}
.kontak-ikon{flex:none;display:grid;place-items:center;width:46px;height:46px;border-radius:12px;background:var(--pill);color:var(--green)}
.kontak-kartu h3{font-size:14px;font-weight:600;color:var(--text-3);margin:0 0 4px;text-transform:uppercase;letter-spacing:.04em}
.kontak-kartu p{margin:0;font-size:16px;line-height:1.5;color:#fff}
.kontak-kartu a{color:#fff;transition:color .2s ease}
.kontak-kartu a:hover{color:var(--green)}
.peta{min-height:380px;border-radius:var(--radius);overflow:hidden;border:1px solid var(--line);background:var(--surface)}
.peta iframe{width:100%;height:100%;min-height:380px;border:0;display:block}
.footer-desc{margin:0;max-width:360px;font-size:15px;line-height:1.65;color:var(--text-3)}
@media (max-width:860px){.lokasi-grid{grid-template-columns:1fr}}

.tc{margin-top:clamp(40px,5vw,72px)}
.tc-viewport{overflow:hidden;outline:0;touch-action:pan-y;cursor:grab}
.tc-viewport.drag,.tc-viewport.drag .tc-slide{cursor:grabbing}
.tc-track{display:flex;gap:clamp(24px,5vw,72px);transition:transform .6s cubic-bezier(.22,1,.36,1);will-change:transform}
.tc-slide{flex:0 0 min(62%,760px);margin:0;text-align:center;cursor:pointer;user-select:none}
.tc-slide blockquote{color:#8f8f8f;transition:color .5s ease}
.tc-judul,.tc-bintang,.tc-slide figcaption{opacity:0;transition:opacity .5s ease}
.tc-slide.aktif{cursor:default}
.tc-slide.aktif blockquote{color:#222}
.tc-slide.aktif .tc-judul,.tc-slide.aktif .tc-bintang,.tc-slide.aktif figcaption{opacity:1}
.tc-judul{margin:0 0 10px;font-size:15px;font-weight:600;color:#4a4a4a}
.tc-bintang{color:#C8891A;letter-spacing:3px;font-size:16px;margin-bottom:28px}
.tc-slide blockquote{margin:0 0 32px;font-family:var(--head);font-size:clamp(26px,3.6vw,50px);line-height:1.22;font-weight:500;letter-spacing:-.01em}
.tc-slide figcaption{font-size:15px;font-weight:600;color:#333}
.tc-nav{display:flex;align-items:center;justify-content:center;gap:20px;margin-top:44px}
.tc-btn{display:grid;place-items:center;width:46px;height:46px;border-radius:50%;background:#e4e4e4;color:#222;transition:background-color .2s ease,color .2s ease}
.tc-btn:hover{background:#222;color:#F5F5F5}
.tc-dots{display:flex;gap:10px}
.tc-dot{width:10px;height:10px;padding:0;border-radius:50%;background:#c4c4c4;transition:background-color .25s ease,width .25s ease,border-radius .25s ease}
.tc-dot:hover{background:#888}
.tc-dot[aria-current="true"]{width:26px;border-radius:999px;background:#222}
@media (max-width:767px){.tc-slide{flex-basis:80%}.tc-slide blockquote{font-size:clamp(22px,6vw,30px)}}
@media (prefers-reduced-motion:reduce){.tc-track,.tc-slide,.tc-slide blockquote,.tc-judul,.tc-bintang,.tc-slide figcaption,.tc-dot,.tc-btn{transition:none!important}}

.tabel td:last-child,.tabel th:last-child{white-space:nowrap}
.aksi-link{display:inline-flex;align-items:center;gap:6px;padding:0;background:none;color:var(--green);font:inherit;font-weight:600;font-size:15px;cursor:pointer;border-bottom:1px solid transparent;transition:color .2s ease,border-color .2s ease}
.aksi-link:hover{color:var(--green-hover);border-bottom-color:currentColor}
.aksi-chev{transition:transform .3s cubic-bezier(.2,.8,.2,1)}
.aksi-link[aria-expanded="true"] .aksi-chev{transform:rotate(180deg)}
.tabel .jd-row td{padding:0;border-bottom:0}
.tabel .jd-row.buka td{border-bottom:1px solid var(--line)}
.jd-wrap{display:grid;grid-template-rows:0fr;transition:grid-template-rows .4s cubic-bezier(.2,.8,.2,1)}
.jd-row.buka .jd-wrap{grid-template-rows:1fr}
.jd-inner{overflow:hidden;min-height:0}
.jd-isi{padding:22px 22px 26px;background:var(--surface);opacity:0;transition:opacity .3s ease}
.jd-row.buka .jd-isi{opacity:1;transition-delay:.1s}
.jd-tanggal{display:flex;gap:8px;overflow-x:auto;padding-bottom:10px;margin-bottom:14px}
.jd-tgl{flex:none;min-width:62px;padding:9px 8px;border-radius:12px;background:var(--pill);border:2px solid transparent;color:var(--text-2);font:inherit;font-weight:600;line-height:1.3;cursor:pointer;text-align:center;transition:background-color .2s ease,border-color .2s ease,color .2s ease}
.jd-tgl small{display:block;font-size:11px;font-weight:500;opacity:.7}
.jd-tgl b{display:block;font-size:18px}
.jd-tgl:hover{background:#33333a;color:#fff}
.jd-tgl[aria-pressed="true"]{border-color:var(--green);color:#fff;background:#222}
.jd-slots{display:grid;grid-template-columns:repeat(auto-fill,minmax(104px,1fr));gap:8px}
.jd-slot{padding:10px 6px;border-radius:10px;text-align:center;font-weight:700;font-size:15px;line-height:1.3;border:1px solid transparent}
.jd-slot small{display:block;font-size:11px;font-weight:600;margin-top:2px}
.jd-slot.tersedia{background:rgba(146,235,95,.12);border-color:rgba(146,235,95,.4);color:var(--green)}
.jd-slot.terpesan{background:#1f1f22;color:#76767e}
.jd-slot.terpesan b{text-decoration:line-through}
.jd-slot.lewat{background:transparent;border-color:var(--line);color:#5c5c64}
.jd-legenda{display:flex;gap:18px;flex-wrap:wrap;margin-top:14px;font-size:13px;color:var(--text-3)}
.jd-legenda span::before{content:"";display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:6px;vertical-align:-1px;background:var(--c)}
@media (prefers-reduced-motion:reduce){.jd-wrap,.jd-isi,.aksi-chev,.aksi-link,.jd-tgl{transition:none!important}}
#bkKirim:disabled{opacity:.4;cursor:not-allowed;background:var(--green);color:var(--ink);transform:none}
#bkKirim:disabled:hover{background:var(--green);color:var(--ink)}

/* header saat halaman di-scroll */
.site-header{transition:background-color .3s ease,box-shadow .3s ease,border-color .3s ease}
.site-header::after{content:"";position:absolute;left:0;bottom:-1px;height:2px;width:var(--p,0%);background:var(--green);opacity:0;transition:opacity .3s ease}
.site-header.scrolled::after{opacity:1}
.header-inner{transition:height .3s cubic-bezier(.2,.8,.2,1)}
.logo-teks,.logo-teks i,.nav-pill,.nav-link,.header-cta{transition:all .3s cubic-bezier(.2,.8,.2,1)}
.site-header.scrolled{background:rgba(18,18,18,.94);box-shadow:0 10px 30px -10px rgba(0,0,0,.55)}
.site-header.scrolled .header-inner{height:66px}
.site-header.scrolled .logo-teks{font-size:19px}
.site-header.scrolled .logo-teks i{width:34px;height:34px;font-size:16px;border-radius:10px}
.site-header.scrolled .nav-pill{padding:0;background:transparent;border-radius:0}
.site-header.scrolled .nav-link{padding:8px 16px;font-size:15px}
.site-header.scrolled .header-cta{min-height:42px;padding:0 20px;font-size:14px}
.nav-link.aktif{background:#000;color:#fff}
@media (prefers-reduced-motion:reduce){.site-header,.site-header::after,.header-inner,.logo-teks,.logo-teks i,.nav-pill,.nav-link,.header-cta{transition:none!important}}

/* ---------- Cara booking (journey map) ---------- */
.cara{padding:var(--section) 0 0}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.jr{position:relative;margin:clamp(40px,5vw,64px) auto 0;width:fit-content;max-width:100%;--hexw:170px;--pathw:120px;--textw:480px}
.jr-path{position:absolute;top:0;bottom:0;left:var(--hexw);width:var(--pathw);display:flex;flex-direction:column;align-items:center;color:#cfcfcf}
.jr-line{flex:1;width:100%;margin:6px 0}
.jr-ujung{flex:none;display:grid;place-items:center;width:58px;height:58px;border-radius:50%}
.jr-start{background:transparent;border:2px dashed #55555d}
.jr-end{position:relative;width:88px;height:66px;border-radius:0;color:#e6e6e6;transition:color .4s ease,filter .4s ease}
.jr-end .jaring{transform-box:fill-box;transform-origin:50% 0}
.jr-end.gol{color:var(--green);filter:drop-shadow(0 0 14px rgba(146,235,95,.45))}
.jr-end.gol .jaring{animation:jaring .7s cubic-bezier(.3,1.6,.5,1)}
@keyframes jaring{0%{transform:none}35%{transform:scale(1.06,1.14)}65%{transform:scale(.98,.95)}100%{transform:none}}
.jr-gol{position:absolute;left:50%;top:-74px;z-index:1;display:grid;place-items:center;width:86px;height:86px;transform:translate(-50%,10px) rotate(-14deg) scale(.4);opacity:0;font-family:var(--head);font-weight:800;font-size:19px;letter-spacing:.04em;color:#111;filter:drop-shadow(0 6px 10px rgba(0,0,0,.35));transition:opacity .3s ease,transform .45s cubic-bezier(.34,1.56,.64,1);pointer-events:none}
.jr-gol::before{content:"";position:absolute;inset:0;z-index:-1;background:#fff;clip-path:polygon(50.0% 0.0%,58.5% 13.0%,71.7% 5.0%,73.7% 20.3%,89.1% 18.8%,84.2% 33.5%,98.7% 38.9%,88.0% 50.0%,98.7% 61.1%,84.2% 66.5%,89.1% 81.2%,73.7% 79.7%,71.7% 95.0%,58.5% 87.0%,50.0% 100.0%,41.5% 87.0%,28.3% 95.0%,26.3% 79.7%,10.9% 81.2%,15.8% 66.5%,1.3% 61.1%,12.0% 50.0%,1.3% 38.9%,15.8% 33.5%,10.9% 18.8%,26.3% 20.3%,28.3% 5.0%,41.5% 13.0%)}
.jr-gol::after{content:"";position:absolute;inset:14px;z-index:-1;border-radius:50%;border:2px solid var(--green)}
.jr-end.gol .jr-gol{opacity:1;transform:translate(-50%,0) rotate(-8deg) scale(1)}
.jr-bola{position:absolute;left:0;top:0;width:46px;height:46px;margin:-23px 0 0 -23px;border-radius:50%;background:#fff;color:#111;display:grid;place-items:center;z-index:3;box-shadow:0 8px 18px rgba(0,0,0,.45);will-change:transform}
.jr-row{display:grid;grid-template-columns:var(--hexw) var(--pathw) minmax(0,var(--textw));align-items:center;padding:12px 0}
.jr-path + .jr-row{padding-top:70px}
.jr-row:last-child{padding-bottom:70px}
.jr-hex{width:var(--hexw);aspect-ratio:1.16/1;background:var(--green);color:var(--ink);clip-path:polygon(25% 0,75% 0,100% 50%,75% 100%,25% 100%,0 50%);display:grid;place-items:center;transition:transform .35s cubic-bezier(.34,1.56,.64,1),background-color .3s ease}
.jr-hexnum{font-family:var(--head);font-weight:800;font-size:calc(var(--hexw) * .44);line-height:1}
.jr-row:hover .jr-hex{transform:scale(1.05);background:var(--green-hover)}
.jr-isi{grid-column:3}
.jr-isi h3{font-size:clamp(24px,2.4vw,34px);font-weight:800;margin:0 0 10px;letter-spacing:-.01em}
.jr-isi > p{margin:0;color:var(--text-2);font-size:18px;line-height:1.6}
.jr.siap .jr-row{opacity:0;transform:translateY(24px);transition:opacity .6s cubic-bezier(.2,.8,.2,1),transform .6s cubic-bezier(.2,.8,.2,1)}
.jr.siap .jr-row.muncul{opacity:1;transform:none}
@media (max-width:1100px){.jr{--hexw:150px;--pathw:90px;--textw:420px}}
@media (max-width:860px){
  .jr{--hexw:96px;width:auto;max-width:600px}
  .jr-path{display:none}
  .jr-row{grid-template-columns:var(--hexw) 1fr;column-gap:20px;padding:16px 0}
  .jr-path + .jr-row{padding-top:0}
  .jr-row:last-child{padding-bottom:0}
  .jr-row + .jr-row{border-top:1px dashed #3a3a40}
  .jr-isi{grid-column:2}
  .jr-isi h3{font-size:22px;margin-bottom:6px}
  .jr-isi > p{font-size:16px}
}
@media (max-width:420px){.jr{--hexw:72px}.jr-row{column-gap:14px}}
@media (prefers-reduced-motion:reduce){.jr-end .jaring{animation:none!important}.jr-gol,.jr-end{transition:none!important}.jr-hex,.jr.siap .jr-row{transition:none!important}.jr.siap .jr-row{opacity:1;transform:none}.jr-row:hover .jr-hex{transform:none}}

/* ---------- Popup syarat & pembatalan ---------- */
.info-overlay{z-index:210}
.info-head{flex:none;padding:clamp(22px,3vw,32px) clamp(20px,3vw,32px) 16px}
.info-head h2{margin:0 56px 16px 0}
.info-tabs{display:flex;gap:6px;padding:5px;background:#121212;border:1px solid var(--line);border-radius:14px}
.info-tab{flex:1;padding:11px 10px;border-radius:10px;background:transparent;color:var(--text-2);font:inherit;font-size:14px;font-weight:600;cursor:pointer;transition:background-color .2s ease,color .2s ease}
.info-tab:hover{color:#fff;background:#26262b}
.info-tab[aria-selected="true"]{background:var(--green);color:var(--ink)}
.info-doc section{padding:18px 0;border-bottom:1px solid var(--line)}
.info-doc section:first-child{padding-top:8px}
.info-doc h3{font-size:18px;font-weight:700;margin:0 0 8px}
.info-doc p,.info-doc li{font-size:16px;line-height:1.65;color:var(--text-2);margin:0}
.info-doc ul{margin:0;padding-left:20px;display:grid;gap:6px}
.info-doc a{color:var(--green)}
.info-tgl{padding-top:16px;font-size:13px!important;color:var(--text-3)!important}
.refund{display:grid;gap:10px;margin-top:4px}
.refund-item{display:flex;align-items:center;gap:16px;padding:14px 16px;border-radius:14px;background:#121212;border:1px solid var(--line)}
.refund-item b{flex:none;min-width:64px;font-family:var(--head);font-size:24px;font-weight:800;color:var(--green)}
.refund-item.nol b{color:#ff8a8a}
.refund-item span{font-size:15px;line-height:1.5;color:var(--text-2)}
.info-foot{display:flex;justify-content:flex-end}
.bk-setuju{margin:12px 0 0;font-size:13px;line-height:1.55;color:var(--text-3)}
.bk-setuju a{color:var(--text-2);text-decoration:underline;text-underline-offset:2px}
.bk-setuju a:hover{color:var(--green)}
#docSyarat[hidden],#docPembatalan[hidden]{display:none}
/* animasi halus */
.bk-modal{transform:translateX(100%);transition:transform .45s cubic-bezier(.22,1,.36,1)}
.bk-overlay.open .bk-modal{transform:none}
#bkForm:not([hidden]),.bk-sukses:not([hidden]){animation:bkMasuk .4s cubic-bezier(.2,.8,.2,1)}
@keyframes bkMasuk{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
.btn{transition:background-color .22s ease,color .22s ease,border-color .22s ease,transform .18s ease,box-shadow .22s ease}
.btn:active{transform:scale(.97)}
.bk-chip,.bk-slot,.bk-close{transition:background-color .2s ease,color .2s ease,border-color .2s ease,transform .15s ease}
.bk-chip:active:not(:disabled),.bk-slot:active:not(:disabled){transform:scale(.96)}
.bk-dates{scroll-behavior:smooth}
.preset,.nav-link,.mega-links a{transition:background-color .2s ease,color .2s ease,border-color .2s ease}
@media (max-width:640px){.bk-modal{transform:translateY(100%)}.bk-overlay.open .bk-modal{transform:none}}
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  .bk-overlay,.bk-modal,.btn,.bk-chip,.bk-slot,.bk-close{transition:none!important}
  #bkForm,.bk-sukses{animation:none!important}
}
/* scrollbar popup booking */
.bk-body,.bk-sukses,.bk-dates{scrollbar-width:thin;scrollbar-color:#4a4a52 transparent}
.bk-body::-webkit-scrollbar,.bk-sukses::-webkit-scrollbar,.bk-dates::-webkit-scrollbar{width:8px;height:8px}
.bk-body::-webkit-scrollbar-track,.bk-sukses::-webkit-scrollbar-track,.bk-dates::-webkit-scrollbar-track{background:transparent}
.bk-body::-webkit-scrollbar-thumb,.bk-sukses::-webkit-scrollbar-thumb,.bk-dates::-webkit-scrollbar-thumb{background:#4a4a52;border-radius:999px;border:2px solid transparent;background-clip:content-box}
.bk-body::-webkit-scrollbar-thumb:hover,.bk-sukses::-webkit-scrollbar-thumb:hover,.bk-dates::-webkit-scrollbar-thumb:hover{background:#6a6a74;background-clip:content-box}
.bk-body{scrollbar-gutter:stable}
@media (max-width:480px){.fasilitas{grid-template-columns:repeat(2,1fr)}}
@media (max-width:640px){.bk-fields{grid-template-columns:1fr}.bk-overlay{align-items:flex-end;justify-content:center}.bk-modal{max-width:none;height:auto;max-height:92vh;max-height:92dvh;border-left:0;border-top:1px solid var(--line);border-radius:24px 24px 0 0;box-shadow:0 -24px 60px rgba(0,0,0,.35)}}
@endverbatim
  </style>
</head>
<body id="top">

<!-- ================= HEADER ================= -->
<header class="site-header">
  <div class="container header-inner">
    <a href="#top" class="logo logo-teks"><i>A</i> Arena Merdeka</a>

    <nav class="main-nav" id="mainNav">
      <ul class="nav-pill">
        <li class="nav-item"><a class="nav-link" href="#cara-booking">Cara Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="#jadwal">Jadwal &amp; Harga</a></li>
        <li class="nav-item"><a class="nav-link" href="#ulasan">Ulasan</a></li>
        <li class="nav-item has-drop" data-drop="help">
          <button class="nav-link">Bantuan <svg class="chev" width="10" height="6" viewBox="0 0 13 7"><path d="M1 1l5.5 5L12 1" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </li>
      </ul>
    </nav>

    <a href="#jadwal" class="btn btn-green header-cta" data-booking>Booking Sekarang</a>
    <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
  </div>

  <div class="mega mega-small" data-panel="help">
    <div class="container">
      <ul class="mega-links">
        <li><a href="#" data-info="syarat">Syarat dan Ketentuan</a></li>
        <li><a href="#" data-info="pembatalan">Kebijakan Pembatalan</a></li>
        <li><a href="#lokasi">Hubungi Kami</a></li>
      </ul>
    </div>
  </div>
</header>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-close" id="mobileClose" aria-label="Tutup">&times;</button>
  <a class="mobile-top" href="#cara-booking">Cara Booking</a>
  <a class="mobile-top" href="#jadwal">Jadwal &amp; Harga</a>
  <a class="mobile-top" href="#ulasan">Ulasan</a>
  <a class="mobile-top" href="#kontak">Bantuan</a>
  <a class="btn btn-green" href="#jadwal" data-booking>Booking Sekarang</a>
</div>

<main>
  <!-- ================= HERO ================= -->
  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-left">
        <h1 class="theme-name">Arena Merdeka Sport</h1>
        <p class="theme-price">Mulai Rp 120.000 / jam</p>

        <form class="presets" id="presets">
          <label class="preset active" data-preset="0"><input type="radio" name="preset" value="Futsal A" checked><span class="dot"></span>Futsal A</label>
          <label class="preset" data-preset="1"><input type="radio" name="preset" value="Mini Soccer"><span class="dot"></span>Mini Soccer</label>
          <label class="preset" data-preset="2"><input type="radio" name="preset" value="Badminton"><span class="dot"></span>Badminton</label>
        </form>

        <p class="theme-desc">Sewa lapangan futsal, mini soccer, dan badminton di Bandung. Pilih jam, bayar online, langsung main.</p>

        <div class="hero-buttons">
          <a class="btn btn-green" href="#jadwal" data-booking>Booking Sekarang</a>
          <a class="btn btn-white demo-btn" data-demo="0" href="#jadwal">Lihat Jadwal Futsal A</a>
          <a class="btn btn-white demo-btn hidden" data-demo="1" href="#jadwal">Lihat Jadwal Mini Soccer</a>
          <a class="btn btn-white demo-btn hidden" data-demo="2" href="#jadwal">Lihat Jadwal Badminton</a>
        </div>
      </div>

      <div class="hero-right">
        <div class="preset-images">
          <div class="court active" data-img="0" role="img" aria-label="Lapangan Futsal A"><svg viewBox="0 0 800 550" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="800" height="550" fill="#1f7a3a"/><rect x="40" y="40" width="720" height="470" fill="none" stroke="#e8f5e9" stroke-width="4"/><line x1="400" y1="40" x2="400" y2="510" stroke="#e8f5e9" stroke-width="4"/><circle cx="400" cy="275" r="62" fill="none" stroke="#e8f5e9" stroke-width="4"/><rect x="40" y="170" width="110" height="210" fill="none" stroke="#e8f5e9" stroke-width="4"/><rect x="650" y="170" width="110" height="210" fill="none" stroke="#e8f5e9" stroke-width="4"/></svg><img class="court-foto" src="/sample-assets/002/futsal-a.jpg" alt="Lapangan Futsal A" loading="eager" onerror="this.remove()"><span class="court-label">Futsal indoor, rumput sintetis</span></div>
          <div class="court" data-img="1" role="img" aria-label="Lapangan Mini Soccer"><svg viewBox="0 0 800 550" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="800" height="550" fill="#2d8a4a"/><rect x="30" y="30" width="740" height="490" fill="none" stroke="#eaf7ec" stroke-width="4"/><line x1="400" y1="30" x2="400" y2="520" stroke="#eaf7ec" stroke-width="4"/><circle cx="400" cy="275" r="70" fill="none" stroke="#eaf7ec" stroke-width="4"/><rect x="30" y="150" width="130" height="250" fill="none" stroke="#eaf7ec" stroke-width="4"/><rect x="640" y="150" width="130" height="250" fill="none" stroke="#eaf7ec" stroke-width="4"/><rect x="30" y="215" width="50" height="120" fill="none" stroke="#eaf7ec" stroke-width="4"/><rect x="720" y="215" width="50" height="120" fill="none" stroke="#eaf7ec" stroke-width="4"/></svg><img class="court-foto" src="/sample-assets/002/mini-soccer.jpg" alt="Lapangan Mini Soccer" loading="lazy" onerror="this.remove()"><span class="court-label">Mini soccer outdoor</span></div>
          <div class="court" data-img="2" role="img" aria-label="Lapangan Badminton"><svg viewBox="0 0 800 550" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="800" height="550" fill="#2a5fdb"/><rect x="150" y="30" width="500" height="490" fill="none" stroke="#e7eeff" stroke-width="4"/><line x1="150" y1="275" x2="650" y2="275" stroke="#e7eeff" stroke-width="5"/><line x1="150" y1="150" x2="650" y2="150" stroke="#e7eeff" stroke-width="3"/><line x1="150" y1="400" x2="650" y2="400" stroke="#e7eeff" stroke-width="3"/><line x1="400" y1="30" x2="400" y2="150" stroke="#e7eeff" stroke-width="3"/><line x1="400" y1="400" x2="400" y2="520" stroke="#e7eeff" stroke-width="3"/><line x1="195" y1="30" x2="195" y2="520" stroke="#e7eeff" stroke-width="3"/><line x1="605" y1="30" x2="605" y2="520" stroke="#e7eeff" stroke-width="3"/></svg><img class="court-foto" src="/sample-assets/002/badminton.jpg" alt="Lapangan Badminton" loading="lazy" onerror="this.remove()"><span class="court-label">Badminton indoor, lantai karpet</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= MARQUEE ================= -->
  <section class="marquee">
    <div class="marquee-track" id="marqueeTrack">
      <span>KENAPA BOOKING DI ARENA MERDEKA?</span><span>KENAPA BOOKING DI ARENA MERDEKA?</span><span>KENAPA BOOKING DI ARENA MERDEKA?</span><span>KENAPA BOOKING DI ARENA MERDEKA?</span>
      <span>KENAPA BOOKING DI ARENA MERDEKA?</span><span>KENAPA BOOKING DI ARENA MERDEKA?</span><span>KENAPA BOOKING DI ARENA MERDEKA?</span><span>KENAPA BOOKING DI ARENA MERDEKA?</span>
    </div>
  </section>

  <!-- ================= KEUNGGULAN ================= -->
  <section class="confidence">
    <div class="container">
      <div class="section-head">
        <h2>Booking tanpa ribet</h2>
        <p>Tidak perlu antre chat admin. Pilih lapangan, pilih jam, bayar, selesai.</p>
      </div>

      <div class="features">
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 56 56" fill="none"><rect width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M38.6453 22.0694C38.5404 21.9313 38.405 21.8194 38.2497 21.7423C38.0944 21.6652 37.9234 21.6251 37.75 21.625H21.6466L20.8337 18.6991C20.768 18.4621 20.6264 18.2533 20.4307 18.1045C20.235 17.9557 19.9959 17.8751 19.75 17.875H17.875C17.5766 17.875 17.2905 17.9935 17.0795 18.2045C16.8685 18.4155 16.75 18.7016 16.75 19C16.75 19.2984 16.8685 19.5845 17.0795 19.7955C17.2905 20.0065 17.5766 20.125 17.875 20.125H18.895L22.1106 31.7022C22.2655 32.2547 22.5965 32.7415 23.0534 33.0886C23.5103 33.4357 24.0681 33.624 24.6419 33.625H33.9062C34.48 33.624 35.0378 33.4357 35.4947 33.0886C35.9516 32.7415 36.2827 32.2547 36.4375 31.7022L38.8403 23.0509C38.8858 22.8834 38.8918 22.7076 38.858 22.5373C38.8241 22.367 38.7514 22.2068 38.6453 22.0694ZM34.2625 31.1003C34.2408 31.1785 34.1944 31.2475 34.1301 31.297C34.0659 31.3465 33.9873 31.3739 33.9062 31.375H24.64C24.5581 31.3749 24.4785 31.348 24.4133 31.2984C24.3481 31.2488 24.301 31.1792 24.2791 31.1003L22.2719 23.875H36.2697L34.2625 31.1003ZM26.125 36.625C26.125 36.9958 26.015 37.3584 25.809 37.6667C25.603 37.975 25.3101 38.2154 24.9675 38.3573C24.6249 38.4992 24.2479 38.5363 23.8842 38.464C23.5205 38.3916 23.1864 38.213 22.9242 37.9508C22.662 37.6886 22.4834 37.3545 22.411 36.9908C22.3387 36.6271 22.3758 36.2501 22.5177 35.9075C22.6596 35.5649 22.9 35.272 23.2083 35.066C23.5166 34.86 23.8792 34.75 24.25 34.75C24.7473 34.75 25.2242 34.9475 25.5758 35.2992C25.9275 35.6508 26.125 36.1277 26.125 36.625ZM35.875 36.625C35.875 36.9958 35.765 37.3584 35.559 37.6667C35.353 37.975 35.0601 38.2154 34.7175 38.3573C34.3749 38.4992 33.9979 38.5363 33.6342 38.464C33.2705 38.3916 32.9364 38.213 32.6742 37.9508C32.412 37.6886 32.2334 37.3545 32.161 36.9908C32.0887 36.6271 32.1258 36.2501 32.2677 35.9075C32.4096 35.5649 32.65 35.272 32.9583 35.066C33.2666 34.86 33.6292 34.75 34 34.75C34.4973 34.75 34.9742 34.9475 35.3258 35.2992C35.6775 35.6508 35.875 36.1277 35.875 36.625Z" fill="#92EB5F"/></svg></span>
          <div><h3>Jadwal Real-Time</h3><p>Lihat jam yang masih kosong langsung dari HP, tanpa perlu chat atau telepon dulu.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.33" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M38.3064 35.6874C37.021 33.4315 35.0139 31.6737 32.6082 30.6971C33.8046 29.7998 34.6883 28.5489 35.1341 27.1215C35.58 25.6941 35.5655 24.1626 35.0926 22.7439C34.6197 21.3253 33.7124 20.0914 32.4993 19.217C31.2862 18.3426 29.8286 17.8721 28.3332 17.8721C26.8378 17.8721 25.3803 18.3426 24.1672 19.217C22.954 20.0914 22.0468 21.3253 21.5739 22.7439C21.101 24.1626 21.0864 25.6941 21.5323 27.1215C21.9782 28.5489 22.8619 29.7998 24.0582 30.6971C21.6525 31.6737 19.6455 33.4315 18.3601 35.6874C18.2805 35.8154 18.2274 35.9582 18.204 36.1072C18.1806 36.2562 18.1875 36.4084 18.2241 36.5547C18.2607 36.701 18.3264 36.8384 18.4172 36.9588C18.508 37.0792 18.622 37.1802 18.7526 37.2556C18.8832 37.3311 19.0276 37.3795 19.1773 37.398C19.327 37.4165 19.4788 37.4047 19.6239 37.3634C19.7689 37.322 19.9041 37.252 20.0216 37.1573C20.139 37.0626 20.2361 36.9453 20.3073 36.8124C22.006 33.8761 25.006 32.1249 28.3332 32.1249C31.6604 32.1249 34.6604 33.8771 36.3592 36.8124C36.5134 37.0604 36.758 37.2387 37.0413 37.3096C37.3246 37.3805 37.6244 37.3385 37.8773 37.1924C38.1302 37.0463 38.3163 36.8076 38.3964 36.5267C38.4765 36.2458 38.4442 35.9449 38.3064 35.6874ZM23.4582 24.9999C23.4582 24.0357 23.7441 23.0932 24.2798 22.2915C24.8155 21.4898 25.5769 20.8649 26.4677 20.496C27.3584 20.127 28.3386 20.0305 29.2843 20.2186C30.23 20.4067 31.0986 20.871 31.7804 21.5527C32.4622 22.2345 32.9265 23.1032 33.1146 24.0488C33.3027 24.9945 33.2061 25.9747 32.8371 26.8655C32.4682 27.7563 31.8433 28.5176 31.0416 29.0533C30.2399 29.589 29.2974 29.8749 28.3332 29.8749C27.0408 29.8734 25.8016 29.3593 24.8877 28.4454C23.9738 27.5315 23.4597 26.2924 23.4582 24.9999Z" fill="#92EB5F"/></svg></span>
          <div><h3>Bayar Online</h3><p>Transfer, QRIS, atau e-wallet. Booking otomatis terkonfirmasi begitu pembayaran masuk.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.67" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M20.4165 24.6252H23.2346C23.4673 25.2831 23.8982 25.8528 24.4681 26.2557C25.0379 26.6586 25.7186 26.8749 26.4165 26.8749C27.1144 26.8749 27.7951 26.6586 28.3649 26.2557C28.9348 25.8528 29.3657 25.2831 29.5984 24.6252H36.9165C37.2149 24.6252 37.501 24.5067 37.712 24.2957C37.923 24.0847 38.0415 23.7986 38.0415 23.5002C38.0415 23.2018 37.923 22.9157 37.712 22.7047C37.501 22.4937 37.2149 22.3752 36.9165 22.3752H29.5984C29.3657 21.7172 28.9348 21.1476 28.3649 20.7447C27.7951 20.3418 27.1144 20.1255 26.4165 20.1255C25.7186 20.1255 25.0379 20.3418 24.4681 20.7447C23.8982 21.1476 23.4673 21.7172 23.2346 22.3752H20.4165C20.1181 22.3752 19.832 22.4937 19.621 22.7047C19.41 22.9157 19.2915 23.2018 19.2915 23.5002C19.2915 23.7986 19.41 24.0847 19.621 24.2957C19.832 24.5067 20.1181 24.6252 20.4165 24.6252ZM26.4165 22.3752C26.639 22.3752 26.8565 22.4412 27.0415 22.5648C27.2265 22.6884 27.3707 22.8641 27.4559 23.0697C27.541 23.2752 27.5633 23.5014 27.5199 23.7197C27.4765 23.9379 27.3693 24.1384 27.212 24.2957C27.0547 24.453 26.8542 24.5602 26.636 24.6036C26.4178 24.647 26.1916 24.6247 25.986 24.5396C25.7804 24.4544 25.6047 24.3102 25.4811 24.1252C25.3575 23.9402 25.2915 23.7227 25.2915 23.5002C25.2915 23.2018 25.41 22.9157 25.621 22.7047C25.832 22.4937 26.1181 22.3752 26.4165 22.3752ZM36.9165 31.3752H35.5984C35.3657 30.7172 34.9348 30.1476 34.3649 29.7447C33.7951 29.3418 33.1144 29.1255 32.4165 29.1255C31.7186 29.1255 31.0379 29.3418 30.4681 29.7447C29.8982 30.1476 29.4673 30.7172 29.2346 31.3752H20.4165C20.1181 31.3752 19.832 31.4937 19.621 31.7047C19.41 31.9157 19.2915 32.2018 19.2915 32.5002C19.2915 32.7986 19.41 33.0847 19.621 33.2957C19.832 33.5067 20.1181 33.6252 20.4165 33.6252H29.2346C29.4673 34.2831 29.8982 34.8528 30.4681 35.2557C31.0379 35.6586 31.7186 35.8749 32.4165 35.8749C33.1144 35.8749 33.7951 35.6586 34.3649 35.2557C34.9348 34.8528 35.3657 34.2831 35.5984 33.6252H36.9165C37.2149 33.6252 37.501 33.5067 37.712 33.2957C37.923 33.0847 38.0415 32.7986 38.0415 32.5002C38.0415 32.2018 37.923 31.9157 37.712 31.7047C37.501 31.4937 37.2149 31.3752 36.9165 31.3752ZM32.4165 33.6252C32.194 33.6252 31.9765 33.5592 31.7915 33.4356C31.6065 33.312 31.4623 33.1363 31.3771 32.9307C31.292 32.7251 31.2697 32.4989 31.3131 32.2807C31.3565 32.0625 31.4637 31.862 31.621 31.7047C31.7783 31.5474 31.9788 31.4402 32.197 31.3968C32.4153 31.3534 32.6415 31.3757 32.847 31.4608C33.0526 31.546 33.2283 31.6902 33.3519 31.8752C33.4755 32.0602 33.5415 32.2777 33.5415 32.5002C33.5415 32.7986 33.423 33.0847 33.212 33.2957C33.001 33.5067 32.7149 33.6252 32.4165 33.6252Z" fill="#92EB5F"/></svg></span>
          <div><h3>Tanpa Bentrok</h3><p>Satu jam hanya bisa dipesan satu orang. Tidak ada lagi jadwal ganda di hari yang sama.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 56 56" fill="none"><rect width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M36.5977 27.0046C36.5578 26.8262 36.4751 26.6603 36.3567 26.5211C36.2382 26.382 36.0877 26.2737 35.9181 26.2058L31.1199 24.2868L32.1127 17.6671C32.1492 17.4294 32.1085 17.1862 31.9967 16.9733C31.8848 16.7605 31.7077 16.589 31.4913 16.4842C31.2748 16.3793 31.0305 16.3466 30.7941 16.3907C30.5577 16.4349 30.3417 16.5536 30.1777 16.7296L19.6777 27.9796C19.5529 28.1132 19.4626 28.2753 19.4145 28.4518C19.3665 28.6282 19.3622 28.8137 19.402 28.9922C19.4418 29.1707 19.5245 29.3368 19.6429 29.4761C19.7614 29.6154 19.912 29.7238 20.0818 29.7918L24.8799 31.7108L23.8871 38.3333C23.8507 38.571 23.8914 38.8142 24.0032 39.027C24.1151 39.2399 24.2922 39.4114 24.5086 39.5162C24.725 39.6211 24.9694 39.6538 25.2057 39.6097C25.4421 39.5655 25.6582 39.4467 25.8221 39.2708L36.3221 28.0208C36.4475 27.8868 36.5381 27.7241 36.5862 27.5469C36.6342 27.3698 36.6382 27.1836 36.5977 27.0046ZM26.6499 35.083L27.2377 31.1671C27.2753 30.9164 27.2271 30.6605 27.1011 30.4406C26.975 30.2208 26.7784 30.05 26.5431 29.9558L22.4443 28.3161L29.3499 20.9174L28.7621 24.8333C28.7246 25.084 28.7727 25.3399 28.8988 25.5598C29.0249 25.7796 29.2215 25.9504 29.4568 26.0446L33.5556 27.6843L26.6499 35.083Z" fill="#92EB5F"/></svg></span>
          <div><h3>Pengingat WhatsApp</h3><p>Pesan konfirmasi dan pengingat dikirim otomatis sebelum jam main dimulai.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.33" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M38.1293 36.2039L33.6771 31.7499C35.012 30.0103 35.6353 27.8281 35.4204 25.6459C35.2055 23.4638 34.1687 21.445 32.5201 19.9992C30.8715 18.5534 28.7348 17.7889 26.5432 17.8606C24.3517 17.9323 22.2694 18.835 20.719 20.3855C19.1685 21.936 18.2658 24.0182 18.1941 26.2097C18.1224 28.4013 18.8869 30.538 20.3327 32.1866C21.7785 33.8352 23.7973 34.872 25.9794 35.0869C28.1616 35.3018 30.3438 34.6785 32.0834 33.3436L36.5393 37.8005C36.644 37.9051 36.7682 37.9882 36.9049 38.0448C37.0416 38.1014 37.1882 38.1306 37.3362 38.1306C37.4842 38.1306 37.6307 38.1014 37.7674 38.0448C37.9042 37.9882 38.0284 37.9051 38.1331 37.8005C38.2377 37.6958 38.3207 37.5716 38.3773 37.4349C38.434 37.2982 38.4631 37.1516 38.4631 37.0036C38.4631 36.8556 38.434 36.7091 38.3773 36.5724C38.3207 36.4356 38.2377 36.3114 38.1331 36.2067L38.1293 36.2039ZM20.4584 26.4999C20.4584 25.239 20.8323 24.0065 21.5327 22.9581C22.2332 21.9097 23.2289 21.0926 24.3938 20.6101C25.5586 20.1276 26.8404 20.0014 28.0771 20.2474C29.3137 20.4933 30.4496 21.1005 31.3412 21.9921C32.2327 22.8836 32.8399 24.0195 33.0859 25.2562C33.3319 26.4928 33.2056 27.7746 32.7231 28.9395C32.2406 30.1044 31.4235 31.1 30.3751 31.8005C29.3268 32.501 28.0942 32.8749 26.8334 32.8749C25.1431 32.8731 23.5226 32.2009 22.3275 31.0058C21.1323 29.8106 20.4601 28.1901 20.4584 26.4999Z" fill="#92EB5F"/></svg></span>
          <div><h3>Harga Jelas</h3><p>Tarif pagi, sore, dan malam tertera di depan. Promo dan kode diskon dihitung otomatis.</p></div>
        </div>
        <div class="feature">
          <span class="f-icon"><svg width="56" height="56" viewBox="0 0 57 56" fill="none"><rect x="0.67" width="56" height="56" rx="28" fill="white" fill-opacity="0.08"/><path d="M28.6665 18.25C26.7381 18.25 24.8531 18.8218 23.2497 19.8932C21.6463 20.9645 20.3966 22.4873 19.6587 24.2688C18.9207 26.0504 18.7276 28.0108 19.1039 29.9021C19.4801 31.7934 20.4087 33.5307 21.7722 34.8943C23.1358 36.2579 24.8731 37.1865 26.7644 37.5627C28.6557 37.9389 30.6161 37.7458 32.3977 37.0078C34.1793 36.2699 35.702 35.0202 36.7733 33.4168C37.8447 31.8134 38.4165 29.9284 38.4165 28C38.4138 25.415 37.3857 22.9366 35.5578 21.1087C33.7299 19.2808 31.2515 18.2527 28.6665 18.25ZM32.9471 26.2806L27.6971 31.5306C27.6275 31.6004 27.5448 31.6557 27.4537 31.6934C27.3627 31.7312 27.2651 31.7506 27.1665 31.7506C27.0679 31.7506 26.9704 31.7312 26.8793 31.6934C26.7883 31.6557 26.7055 31.6004 26.6359 31.5306L24.3859 29.2806C24.2452 29.1399 24.1661 28.949 24.1661 28.75C24.1661 28.551 24.2452 28.3601 24.3859 28.2194C24.5266 28.0786 24.7175 27.9996 24.9165 27.9996C25.1155 27.9996 25.3064 28.0786 25.4471 28.2194L27.1665 29.9397L31.8859 25.2194C31.9556 25.1497 32.0383 25.0944 32.1293 25.0567C32.2204 25.019 32.318 24.9996 32.4165 24.9996C32.5151 24.9996 32.6126 25.019 32.7037 25.0567C32.7947 25.0944 32.8775 25.1497 32.9471 25.2194C33.0168 25.2891 33.0721 25.3718 33.1098 25.4628C33.1475 25.5539 33.1669 25.6515 33.1669 25.75C33.1669 25.8485 33.1475 25.9461 33.1098 26.0372C33.0721 26.1282 33.0168 26.2109 32.9471 26.2806Z" fill="#92EB5F"/></svg></span>
          <div><h3>Ubah Jadwal Mudah</h3><p>Perlu geser jam? Ajukan lewat halaman booking tanpa harus menghubungi admin.</p></div>
        </div>
      </div>

      <div class="cta-row">
        <a class="btn btn-green" href="#jadwal" data-booking>Cek Jadwal Kosong</a>
        <p class="cta-note">Buka setiap hari, 07.00 - 23.00.<br>Pembatalan gratis maksimal H-1.</p>
      </div>
    </div>
  </section>

  <!-- ================= BENTO ================= -->
  <section class="bento">
    <div class="container">
      <div class="bento-row three">
        <div class="card card-speed">
          <div class="card-teks">
            <h3>Jadwal selalu terbarui</h3>
            <p>Slot yang sudah dipesan langsung tertutup. Yang tersisa, bisa kamu ambil saat itu juga.</p>
          </div>
          <div class="slot-grid" aria-hidden="true">
            <span class="slot penuh">17.00</span><span class="slot penuh">18.00</span><span class="slot">19.00</span>
            <span class="slot">20.00</span><span class="slot penuh">21.00</span><span class="slot">22.00</span>
          </div>
        </div>

        <div class="card card-retina">
          <div class="invoice" aria-hidden="true">
            <div><span>Futsal A, Sabtu</span><span>19.00 - 21.00</span></div>
            <div><span>Sewa 2 jam</span><span>Rp 360.000</span></div>
            <div><span>Kode promo</span><span>- Rp 30.000</span></div>
            <div><span>Total <span class="lunas">LUNAS</span></span><span>Rp 330.000</span></div>
          </div>
          <div class="card-body">
            <h3>Bayar online, langsung pasti</h3>
            <p>QRIS, transfer bank, dan e-wallet. Bukti booking terbit otomatis setelah pembayaran diterima.</p>
          </div>
        </div>

        <div class="card card-update">
          <div class="chat" aria-hidden="true">
            <span>Halo Budi, booking Futsal A Sabtu 19.00 sudah terkonfirmasi.</span>
            <span>Siap, terima kasih!</span>
            <span>Pengingat: main 2 jam lagi. Sampai jumpa di lapangan.</span>
          </div>
          <div>
            <h3>Pengingat lewat WhatsApp</h3>
            <p>Konfirmasi dan pengingat dikirim otomatis, jadi tidak ada lagi yang lupa jam main.</p>
          </div>
        </div>
      </div>

      <div class="bento-row two">
        <div class="card card-translate">
          <div class="card-body">
            <h3>Harga transparan per jam</h3>
            <p>Tarif mengikuti jam main. Semua harga sudah termasuk sewa lapangan dan rompi.</p>
            <ul class="daftar">
              <li><span>Pagi (07.00 - 15.00)</span><b>Rp 120.000</b></li>
              <li><span>Sore (15.00 - 18.00)</span><b>Rp 150.000</b></li>
              <li><span>Malam (18.00 - 23.00)</span><b>Rp 180.000</b></li>
            </ul>
          </div>
        </div>

        <div class="card card-setup">
          <h3>Fasilitas lengkap</h3>
          <p>Datang, ganti baju, main. Semua kebutuhan dasar sudah kami siapkan.</p>
          <div class="fasilitas" aria-label="Daftar fasilitas">
            <span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>Parkir luas</span><span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>Ruang ganti</span><span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>Kantin</span><span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21v-7a7 7 0 0 1 14 0v7"/><path d="M12 7V3.5"/><path d="M10 21v-3a2 2 0 0 1 4 0v3"/><path d="M2.5 21V9.5L3.75 7 5 9.5"/><path d="M19 9.5 20.25 7l1.25 2.5V21"/></svg>Musala</span><span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><path d="M12 20h.01"/></svg>Wi-Fi</span><span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m12 8 3.5 2.5-1.3 4.1H9.8l-1.3-4.1Z"/><path d="M12 2v6M3 9.5l5.5 1M21 9.5l-5.5 1M6 19l3.8-4.4M18 19l-3.8-4.4"/></svg>Sewa bola</span><span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20h18"/><path d="M3 15h18"/><path d="M3 10h18"/><path d="M6 20v-5M12 15v-5M18 10V5"/></svg>Tribun</span><span class="fas"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.75 12h3.63a1.62 1.62 0 0 1 1.17 2.74l-.56.56"/><path d="M3 4l16.5 6L7 17Z"/><path d="M7 17v4M3 21h8"/></svg>CCTV 24 jam</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ULASAN ================= -->
  <section class="testimonials" id="ulasan">
    <div class="container testi-head">
      <h2>Kata pemain yang sudah booking</h2>
    </div>
    <div class="tc" role="region" aria-roledescription="carousel" aria-label="Ulasan pemain">
      <div class="tc-viewport" id="tcViewport" tabindex="0">
        <div class="tc-track" id="tcTrack">
          <figure class="tc-slide" aria-roledescription="slide" aria-label="1 dari 5">
            <p class="tc-judul">Praktis banget!</p>
            <div class="tc-bintang" role="img" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <blockquote>Dulu tiap minggu harus chat admin dan tunggu balasan. Sekarang booking Sabtu malam cukup 2 menit dari HP.</blockquote>
            <figcaption>&mdash; Budi Santoso, Komunitas Futsal Kamis Malam</figcaption>
          </figure>
          <figure class="tc-slide" aria-roledescription="slide" aria-label="2 dari 5">
            <p class="tc-judul">Sangat direkomendasikan!</p>
            <div class="tc-bintang" role="img" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <blockquote>Lapangan bersih, lampunya terang, dan jadwalnya tidak pernah bentrok. Pengingat WhatsApp-nya sangat membantu.</blockquote>
            <figcaption>&mdash; Rina Anggraini, pemain badminton rutin</figcaption>
          </figure>
          <figure class="tc-slide" aria-roledescription="slide" aria-label="3 dari 5">
            <p class="tc-judul">Rapi dan transparan</p>
            <div class="tc-bintang" role="img" aria-label="4 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9734;</div>
            <blockquote>Cocok untuk turnamen antar kantor. Bayar patungan lewat QRIS jadi lebih rapi dan semua tercatat.</blockquote>
            <figcaption>&mdash; Dimas Pratama, panitia turnamen kantor</figcaption>
          </figure>
          <figure class="tc-slide" aria-roledescription="slide" aria-label="4 dari 5">
            <p class="tc-judul">Lapangan terawat</p>
            <div class="tc-bintang" role="img" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <blockquote>Rumput sintetisnya masih empuk, garisnya jelas, dan ruang gantinya bersih. Anak-anak tim kami betah main di sini.</blockquote>
            <figcaption>&mdash; Andi Wijaya, pelatih SSB Merdeka</figcaption>
          </figure>
          <figure class="tc-slide" aria-roledescription="slide" aria-label="5 dari 5">
            <p class="tc-judul">Tidak ada lagi jadwal ganda</p>
            <div class="tc-bintang" role="img" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <blockquote>Pernah rebutan jam di tempat lain. Di sini slot yang sudah dipesan langsung tertutup, jadi tidak ada drama.</blockquote>
            <figcaption>&mdash; Sari Lestari, ibu-ibu senam dan badminton</figcaption>
          </figure>
        </div>
      </div>
      <div class="tc-nav">
        <button type="button" class="tc-btn" id="tcPrev" aria-label="Ulasan sebelumnya"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg></button>
        <div class="tc-dots" id="tcDots"><button type="button" class="tc-dot" aria-label="Ulasan 1"></button><button type="button" class="tc-dot" aria-label="Ulasan 2"></button><button type="button" class="tc-dot" aria-label="Ulasan 3"></button><button type="button" class="tc-dot" aria-label="Ulasan 4"></button><button type="button" class="tc-dot" aria-label="Ulasan 5"></button></div>
        <button type="button" class="tc-btn" id="tcNext" aria-label="Ulasan berikutnya"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg></button>
      </div>
    </div>
  </section>

  <!-- ================= CARA BOOKING ================= -->
  <section class="cara" id="cara-booking">
    <div class="container">
      <div class="section-head">
        <h2>Cara booking</h2>
        <p>Hanya 5 langkah mudah. Bisa dari HP, kapan saja.</p>
      </div>

      <div class="jr" id="journey">
        <div class="jr-path" aria-hidden="true">
          <span class="jr-ujung jr-start"></span>
          <svg class="jr-line" viewBox="0 0 100 1000" preserveAspectRatio="none"><polyline points="50,0 50,90 36,300 64,500 38,700 60,880 50,1000" fill="none" stroke="currentColor" stroke-width="4" stroke-dasharray="1 10" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg>
          <span class="jr-ujung jr-end" id="jrGawang">
            <svg viewBox="0 0 88 66" width="88" height="66" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
              <g class="jaring" stroke-width="1.4" opacity=".55"><path d="M18 6v56M30 6v56M42 6v56M54 6v56M66 6v56M6 18h76M6 30h76M6 42h76M6 54h76"/></g>
              <path d="M6 62V6h76v56" stroke-width="4"/>
              <path d="M0 62h88" stroke-width="2"/>
            </svg>
            <span class="jr-gol">GOL!</span>
          </span>
          <span class="jr-bola" id="jrBola"><svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m12 8 3.5 2.5-1.3 4.1H9.8l-1.3-4.1Z" fill="currentColor"/><path d="M12 2v6M3 9.5l5.5 1M21 9.5l-5.5 1M6 19l3.8-4.4M18 19l-3.8-4.4"/></svg></span>
        </div>
        <div class="jr-row">
          <div class="jr-hexwrap">
            <div class="jr-hex" aria-hidden="true"><span class="jr-hexnum">1</span></div>
          </div>
          <div class="jr-isi">
            <h3><span class="sr-only">Langkah 1: </span>Pilih lapangan</h3>
            <p>Tekan tombol hijau "Booking Sekarang". Lalu pilih lapangan: futsal, mini soccer, atau badminton.</p>
          </div>
        </div>
        <div class="jr-row">
          <div class="jr-hexwrap">
            <div class="jr-hex" aria-hidden="true"><span class="jr-hexnum">2</span></div>
          </div>
          <div class="jr-isi">
            <h3><span class="sr-only">Langkah 2: </span>Pilih hari dan jam</h3>
            <p>Pilih tanggal main. Lalu pilih jam yang berwarna hijau.</p>
          </div>
        </div>
        <div class="jr-row">
          <div class="jr-hexwrap">
            <div class="jr-hex" aria-hidden="true"><span class="jr-hexnum">3</span></div>
          </div>
          <div class="jr-isi">
            <h3><span class="sr-only">Langkah 3: </span>Tulis nama dan nomor HP</h3>
            <p>Tulis nama dan nomor WhatsApp yang aktif. Lalu tekan "Lanjut Booking".</p>
          </div>
        </div>
        <div class="jr-row">
          <div class="jr-hexwrap">
            <div class="jr-hex" aria-hidden="true"><span class="jr-hexnum">4</span></div>
          </div>
          <div class="jr-isi">
            <h3><span class="sr-only">Langkah 4: </span>Bayar</h3>
            <p>Bayar lewat transfer bank, scan QRIS, atau dompet digital.</p>
          </div>
        </div>
        <div class="jr-row">
          <div class="jr-hexwrap">
            <div class="jr-hex" aria-hidden="true"><span class="jr-hexnum">5</span></div>
          </div>
          <div class="jr-isi">
            <h3><span class="sr-only">Langkah 5: </span>Datang dan main</h3>
            <p>Datang 10 menit sebelum jam main. Sebutkan kode booking di meja depan.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= JADWAL & HARGA ================= -->
  <section class="stores" id="jadwal">
    <div class="container">
      <div class="section-head">
        <h2>Jadwal &amp; harga lapangan</h2>
        <p>Tarif per jam untuk tiap lapangan. Klik "Lihat jadwal" untuk melihat jam yang masih kosong mulai hari ini.</p>
      </div>

      <div class="tabel-wrap">
        <table class="tabel">
          <thead><tr><th>Lapangan</th><th>Jenis</th><th>Pagi</th><th>Sore</th><th>Malam</th><th>Aksi</th></tr></thead>
          <tbody>
            <tr class="jd-utama"><td><b>Futsal A</b></td><td><span class="tag">Indoor</span></td><td>Rp 120.000</td><td>Rp 150.000</td><td>Rp 180.000</td><td><button type="button" class="aksi-link" data-jd="0" aria-expanded="false" aria-controls="jd-0">Lihat jadwal <svg class="aksi-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></td></tr>
            <tr class="jd-row" id="jd-0"><td colspan="6"><div class="jd-wrap"><div class="jd-inner"><div class="jd-isi" data-jd-isi="0"></div></div></div></td></tr>
            <tr class="jd-utama"><td><b>Mini Soccer</b></td><td><span class="tag">Outdoor</span></td><td>Rp 250.000</td><td>Rp 300.000</td><td>Rp 350.000</td><td><button type="button" class="aksi-link" data-jd="1" aria-expanded="false" aria-controls="jd-1">Lihat jadwal <svg class="aksi-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></td></tr>
            <tr class="jd-row" id="jd-1"><td colspan="6"><div class="jd-wrap"><div class="jd-inner"><div class="jd-isi" data-jd-isi="1"></div></div></div></td></tr>
            <tr class="jd-utama"><td><b>Badminton 1</b></td><td><span class="tag">Indoor</span></td><td>Rp 60.000</td><td>Rp 75.000</td><td>Rp 90.000</td><td><button type="button" class="aksi-link" data-jd="2" aria-expanded="false" aria-controls="jd-2">Lihat jadwal <svg class="aksi-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></td></tr>
            <tr class="jd-row" id="jd-2"><td colspan="6"><div class="jd-wrap"><div class="jd-inner"><div class="jd-isi" data-jd-isi="2"></div></div></div></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ================= LOKASI & KONTAK ================= -->
  <section class="lokasi" id="lokasi">
    <div class="container">
      <div class="section-head">
        <h2>Lokasi &amp; kontak</h2>
        <p>Datang langsung, telepon, atau kirim email. Kami siap bantu.</p>
      </div>
      <div class="lokasi-grid">
        <div class="kontak-list">
          <div class="kontak-kartu"><span class="kontak-ikon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span><div><h3>Alamat</h3><p>Jl. Merdeka Raya No. 12, Bandung, Jawa Barat</p></div></div>
          <div class="kontak-kartu"><span class="kontak-ikon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span><div><h3>Telepon / WhatsApp</h3><p><a href="tel:+6281200000000">0812-0000-0000</a></p></div></div>
          <div class="kontak-kartu"><span class="kontak-ikon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></span><div><h3>Email</h3><p><a href="mailto:halo@arenamerdeka.example">halo@arenamerdeka.example</a></p></div></div>
          <div class="kontak-kartu"><span class="kontak-ikon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span><div><h3>Jam buka</h3><p>Setiap hari, 07.00 - 23.00</p></div></div>
        </div>
        <div class="peta">
          <iframe title="Peta lokasi Arena Merdeka Sport" src="https://www.google.com/maps?q=Jl.+Merdeka,+Bandung&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= INFO PROMO ================= -->
  <section class="promo" id="promo">
    <div class="container">
      <div class="promo-box">
        <div class="promo-teks">
          <h2>Info promo</h2>
          <p>Masukkan email untuk dapat kode diskon dan kabar jadwal baru.</p>
        </div>
        <div class="promo-form">
          <form class="subscribe" id="subscribe" novalidate>
        <input type="email" placeholder="Alamat email" aria-label="Email" required>
        <button type="submit" aria-label="Kirim">
          <svg width="12" height="12" viewBox="0 0 24 24"><path d="M4 12h15M13 5l7 7-7 7" stroke="#111" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </form>
          <p class="sub-msg" id="subMsg"></p>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- ================= FOOTER ================= -->
<footer class="site-footer" id="kontak">
  <div class="container footer-cols">
    <div>
      <a href="#top" class="logo logo-teks logo-footer"><i>A</i> Arena Merdeka Sport</a>
      <p class="footer-desc">Penyedia sewa lapangan futsal, mini soccer, dan badminton di Bandung sejak 2018. Booking online, jadwal real-time, dan fasilitas lengkap untuk komunitas maupun pemain harian.</p>
    </div>
    <div>
      <h6>Bantuan</h6>
      <ul>
        <li><a href="#cara-booking">Cara booking</a></li>
        <li><a href="#" data-info="pembatalan">Kebijakan pembatalan</a></li>
        <li><a href="#" data-info="syarat">Syarat dan ketentuan</a></li>
        <li><a href="#lokasi">Hubungi kami</a></li>
      </ul>
    </div>
    <div>
      <h6>Ikuti kami</h6>
      <div class="sosmed-row"><a class="sosmed s-instagram" href="#" onclick="event.preventDefault()" aria-label="Instagram" style="--c:#E4405F"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a><a class="sosmed s-facebook" href="#" onclick="event.preventDefault()" aria-label="Facebook" style="--c:#1877F2"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a><a class="sosmed s-tiktok" href="#" onclick="event.preventDefault()" aria-label="TikTok" style="--c:#000000"><svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg></a><a class="sosmed s-x" href="#" onclick="event.preventDefault()" aria-label="X (Twitter)" style="--c:#FFFFFF"><svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a><a class="sosmed s-youtube" href="#" onclick="event.preventDefault()" aria-label="YouTube" style="--c:#FF0000"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/></svg></a></div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container fb-inner">
      <span class="copy">&copy; 2026 Arena Merdeka Sport. Semua data di halaman ini dummy.</span>
      <a href="#top" class="to-top" id="toTop">Ke atas
        <svg width="11" height="11" viewBox="0 0 24 24"><path d="M12 20V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
    </div>
  </div>
</footer>


<!-- ================= POPUP BOOKING (data dummy) ================= -->
<div class="bk-overlay" id="bkOverlay" aria-hidden="true">
  <div class="bk-modal" role="dialog" aria-modal="true" aria-labelledby="bkJudul">
    <button class="bk-close" id="bkClose" type="button" aria-label="Tutup">&times;</button>

    <div id="bkForm">
      <div class="bk-head">
        <h2 id="bkJudul">Booking lapangan</h2>
        <p class="bk-sub">Pilih lapangan, tanggal, dan jam main.</p>
      </div>

      <div class="bk-body" id="bkBody">
      <div class="bk-step"><h3>1. Lapangan</h3><div class="bk-courts" id="bkCourts"></div></div>
      <div class="bk-step"><h3>2. Tanggal</h3><div class="bk-dates" id="bkDates"></div></div>
      <div class="bk-step">
        <h3>3. Jam main</h3>
        <div class="bk-slots" id="bkSlots"></div>
        <p class="bk-hint">Pilih satu jam, atau beberapa jam berurutan. Jam yang dicoret sudah dipesan.</p>
      </div>
      <div class="bk-step">
        <h3>4. Data pemesan</h3>
        <div class="bk-fields">
          <div><label for="bkNama">Nama</label><input id="bkNama" type="text" autocomplete="name" placeholder="Nama lengkap"></div>
          <div><label for="bkHp">Nomor WhatsApp</label><input id="bkHp" type="tel" autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx"></div>
        </div>
        <p class="bk-err" id="bkErr" role="alert"></p>
      </div>
      </div>

      <div class="bk-foot">
      <div class="bk-ringkas">
        <p id="bkRingkas">Belum ada jam dipilih.<strong id="bkTotal">Rp 0</strong></p>
        <button class="btn btn-green" id="bkKirim" type="button" disabled>Lanjut Booking</button>
      </div>
      <p class="bk-setuju">Dengan menekan Lanjut Booking, berarti setuju dengan <a href="#" data-info="syarat">Syarat dan Ketentuan</a> serta <a href="#" data-info="pembatalan">Kebijakan Pembatalan</a>.</p>
      </div>
    </div>

    <div class="bk-sukses" id="bkSukses" hidden>
      <div class="bk-ok"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
      <h2 style="margin:0 0 8px">Booking dicatat</h2>
      <div class="bk-kode" id="bkKode">BK-0000</div>
      <p id="bkDetail"></p>
      <p style="font-size:13px;color:var(--text-3)">Ini data dummy, belum tersimpan dan belum ada pembayaran.</p>
      <button class="btn btn-white" id="bkTutup" type="button" style="margin-top:20px">Selesai</button>
    </div>
  </div>
</div>


<!-- ================= POPUP SYARAT & PEMBATALAN ================= -->
<div class="bk-overlay info-overlay" id="infoOverlay" aria-hidden="true">
  <div class="bk-modal" role="dialog" aria-modal="true" aria-labelledby="infoJudul">
    <button class="bk-close" id="infoClose" type="button" aria-label="Tutup">&times;</button>
    <div class="info-head">
      <h2 id="infoJudul">Syarat dan Ketentuan</h2>
      <div class="info-tabs" role="tablist" aria-label="Pilih dokumen">
        <button type="button" role="tab" class="info-tab" id="tabSyarat" data-tab="syarat" aria-controls="docSyarat" aria-selected="true">Syarat dan Ketentuan</button>
        <button type="button" role="tab" class="info-tab" id="tabPembatalan" data-tab="pembatalan" aria-controls="docPembatalan" aria-selected="false" tabindex="-1">Kebijakan Pembatalan</button>
      </div>
    </div>
    <div class="bk-body info-body" id="infoBody">
      <article class="info-doc" id="docSyarat" role="tabpanel" aria-labelledby="tabSyarat">
        <section><h3>1. Pemesanan</h3><p>Booking sah setelah pembayaran diterima dan kode booking muncul. Satu kode booking berlaku untuk satu lapangan dan jam yang dipilih.</p></section>
        <section><h3>2. Waktu main</h3>
          <ul>
            <li>Datang 10 menit sebelum jam main.</li>
            <li>Terlambat datang tidak menambah waktu main.</li>
            <li>Waktu main tidak bisa diperpanjang kalau jam berikutnya sudah dipesan orang lain.</li>
          </ul>
        </section>
        <section><h3>3. Pembayaran</h3>
          <ul>
            <li>Harga mengikuti tarif saat memesan.</li>
            <li>Bayar lewat transfer bank, QRIS, atau dompet digital.</li>
            <li>Satu pesanan hanya bisa memakai satu kode promo.</li>
          </ul>
        </section>
        <section><h3>4. Aturan di lapangan</h3>
          <ul>
            <li>Pakai sepatu olahraga yang sesuai dengan lapangan.</li>
            <li>Dilarang merokok di area lapangan.</li>
            <li>Jaga kebersihan dan buang sampah di tempatnya.</li>
          </ul>
        </section>
        <section><h3>5. Kerusakan dan barang pribadi</h3><p>Kerusakan fasilitas karena kelalaian menjadi tanggung jawab pemesan. Kami tidak bertanggung jawab atas barang pribadi yang hilang.</p></section>
        <section><h3>6. Perubahan aturan</h3><p>Aturan ini bisa berubah sewaktu-waktu. Versi terbaru selalu ada di sini.</p></section>
        <p class="info-tgl">Terakhir diperbarui 15 Desember 2026</p>
      </article>

      <article class="info-doc" id="docPembatalan" role="tabpanel" aria-labelledby="tabPembatalan" hidden>
        <section><h3>Uang kembali</h3>
          <div class="refund">
            <div class="refund-item"><b>100%</b><span>Batal lebih dari 24 jam sebelum jam main</span></div>
            <div class="refund-item"><b>50%</b><span>Batal 6 sampai 24 jam sebelum jam main</span></div>
            <div class="refund-item nol"><b>0%</b><span>Batal kurang dari 6 jam, atau tidak datang</span></div>
          </div>
        </section>
        <section><h3>Cara membatalkan</h3><p>Kirim pesan WhatsApp ke <a href="tel:+6281200000000">0812-0000-0000</a> dan sebutkan kode booking. Kami balas di jam buka, 07.00 sampai 23.00.</p></section>
        <section><h3>Ganti jadwal</h3><p>Boleh ganti tanggal atau jam satu kali tanpa biaya, paling lambat 24 jam sebelum jam main, selama jam yang baru masih kosong.</p></section>
        <section><h3>Hujan atau gangguan dari kami</h3><p>Kalau lapangan tidak bisa dipakai karena hujan deras (lapangan outdoor) atau listrik padam dari pihak kami, uang kembali penuh atau jadwal diganti, sesuai pilihan pemesan.</p></section>
        <section><h3>Waktu pengembalian uang</h3><p>Uang dikembalikan paling lama 3 hari kerja ke rekening atau dompet digital yang dipakai saat membayar.</p></section>
        <p class="info-tgl">Terakhir diperbarui 15 Desember 2026</p>
      </article>
    </div>
    <div class="bk-foot info-foot">
      <button type="button" class="btn btn-green" id="infoOk">Saya mengerti</button>
    </div>
  </div>
</div>

<!-- Sticky bottom bar (mobile only) -->
<div class="mobile-cta" id="mobileCta">
  <div class="mc-info"><strong>Arena Merdeka</strong><span>Mulai Rp 120.000 / jam</span></div>
  <a class="btn btn-green" href="#jadwal" data-booking>Booking</a>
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
  const closeMobile = () => { mobile.classList.remove("open"); document.documentElement.style.overflow = ""; };
  document.getElementById("burger").addEventListener("click", () => {
    mobile.classList.add("open");
    document.documentElement.style.overflow = "hidden";
  });
  document.getElementById("mobileClose").addEventListener("click", closeMobile);

  /* ---------- Preset switcher ---------- */
  const presets = document.querySelectorAll(".preset");
  const images = document.querySelectorAll(".court");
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
<script>
@verbatim
(function () {
  var COURTS = [
    { nama: "Futsal A", tarif: { pagi: 120000, sore: 150000, malam: 180000 } },
    { nama: "Mini Soccer", tarif: { pagi: 250000, sore: 300000, malam: 350000 } },
    { nama: "Badminton", tarif: { pagi: 60000, sore: 75000, malam: 90000 } }
  ];
  var HARI = ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"];
  var BULAN = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
  var JAM_BUKA = 7, JAM_TUTUP = 23;

  var overlay = document.getElementById("bkOverlay");
  var elCourts = document.getElementById("bkCourts");
  var elDates = document.getElementById("bkDates");
  var elSlots = document.getElementById("bkSlots");
  var elRingkas = document.getElementById("bkRingkas");
  var elTotal = document.getElementById("bkTotal");
  var elErr = document.getElementById("bkErr");
  var formBox = document.getElementById("bkForm");
  var suksesBox = document.getElementById("bkSukses");
  var lastFocus = null;

  var state = { court: 0, dateIdx: 0, jam: [] };
  var dates = [];

  function rp(n) { return "Rp " + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."); }
  function pad(n) { return (n < 10 ? "0" : "") + n; }
  function tarifJam(court, jam) {
    var t = COURTS[court].tarif;
    return jam < 15 ? t.pagi : jam < 18 ? t.sore : t.malam;
  }
  function terpesan(court, d, jam) {
    var key = court + "|" + d.getFullYear() + "-" + d.getMonth() + "-" + d.getDate() + "|" + jam;
    var h = 0;
    for (var i = 0; i < key.length; i++) { h = (h * 31 + key.charCodeAt(i)) >>> 0; }
    return h % 100 < 38;
  }

  function buildDates() {
    var base = new Date(); base.setHours(0, 0, 0, 0);
    dates = [];
    for (var i = 0; i < 7; i++) { var d = new Date(base); d.setDate(base.getDate() + i); dates.push(d); }
  }

  function renderCourts() {
    elCourts.innerHTML = "";
    COURTS.forEach(function (c, i) {
      var b = document.createElement("button");
      b.type = "button"; b.className = "bk-chip"; b.textContent = c.nama;
      b.setAttribute("aria-pressed", i === state.court ? "true" : "false");
      b.addEventListener("click", function () { state.court = i; state.jam = []; renderAll(); });
      elCourts.appendChild(b);
    });
  }

  function renderDates() {
    elDates.innerHTML = "";
    dates.forEach(function (d, i) {
      var b = document.createElement("button");
      b.type = "button"; b.className = "bk-chip bk-date";
      b.innerHTML = "<small>" + (i === 0 ? "Hari ini" : HARI[d.getDay()]) + "</small><b>" + d.getDate() + "</b><small>" + BULAN[d.getMonth()] + "</small>";
      b.setAttribute("aria-pressed", i === state.dateIdx ? "true" : "false");
      b.addEventListener("click", function () { state.dateIdx = i; state.jam = []; renderAll(); });
      elDates.appendChild(b);
    });
  }

  function renderSlots() {
    elSlots.innerHTML = "";
    var d = dates[state.dateIdx];
    var now = new Date();
    var hariIni = state.dateIdx === 0;
    for (var j = JAM_BUKA; j < JAM_TUTUP; j++) {
      (function (jam) {
        var b = document.createElement("button");
        b.type = "button"; b.className = "bk-slot";
        b.innerHTML = pad(jam) + ".00<small>" + rp(tarifJam(state.court, jam)).replace("Rp ", "") + "</small>";
        var lewat = hariIni && jam <= now.getHours();
        var penuh = terpesan(state.court, d, jam);
        b.disabled = lewat || penuh;
        b.setAttribute("aria-label", pad(jam) + ".00" + (penuh ? ", sudah dipesan" : lewat ? ", sudah lewat" : ""));
        b.setAttribute("aria-pressed", state.jam.indexOf(jam) > -1 ? "true" : "false");
        b.addEventListener("click", function () { toggleJam(jam); });
        elSlots.appendChild(b);
      })(j);
    }
  }

  function toggleJam(jam) {
    var i = state.jam.indexOf(jam);
    if (i > -1) {
      state.jam.splice(i, 1);
      state.jam.sort(function (a, b) { return a - b; });
      // pecah jadi blok berurutan dari awal jika ada celah
      for (var k = 1; k < state.jam.length; k++) {
        if (state.jam[k] !== state.jam[k - 1] + 1) { state.jam = state.jam.slice(0, k); break; }
      }
    } else {
      var s = state.jam.concat(jam).sort(function (a, b) { return a - b; });
      var berurutan = s.every(function (v, k) { return k === 0 || v === s[k - 1] + 1; });
      state.jam = berurutan ? s : [jam];
    }
    renderSlots(); renderRingkas();
  }

  function totalHarga() {
    return state.jam.reduce(function (t, j) { return t + tarifJam(state.court, j); }, 0);
  }

  function labelTanggal() {
    var d = dates[state.dateIdx];
    return HARI[d.getDay()] + ", " + d.getDate() + " " + BULAN[d.getMonth()] + " " + d.getFullYear();
  }

  function labelJam() {
    var a = state.jam[0], z = state.jam[state.jam.length - 1] + 1;
    return pad(a) + ".00 - " + pad(z) + ".00 (" + state.jam.length + " jam)";
  }

  var RE_HP = /^(\+62|62|0)8\d{7,11}$/;
  function kurang() {
    var nama = document.getElementById("bkNama").value.trim();
    var hp = document.getElementById("bkHp").value.replace(/[\s-]/g, "");
    var k = [];
    if (!state.jam.length) { k.push("jam main"); }
    if (nama.length < 3) { k.push("nama"); }
    if (!RE_HP.test(hp)) { k.push("nomor WhatsApp"); }
    return k;
  }
  function perbaruiTombol() {
    var k = kurang();
    var btn = document.getElementById("bkKirim");
    btn.disabled = k.length > 0;
  }

  function renderRingkas() {
    if (!state.jam.length) {
      elRingkas.innerHTML = "Belum ada jam dipilih.<strong id=\"bkTotal\">Rp 0</strong>";
    } else {
      elRingkas.innerHTML = COURTS[state.court].nama + ", " + labelTanggal() + "<br>" + labelJam() + "<strong id=\"bkTotal\">" + rp(totalHarga()) + "</strong>";
    }
    perbaruiTombol();
  }

  function renderAll() { renderCourts(); renderDates(); renderSlots(); renderRingkas(); elErr.textContent = ""; }

  function open(court, pemicu) {
    lastFocus = pemicu || document.activeElement;
    buildDates();
    state = { court: court, dateIdx: 0, jam: [] };
    formBox.hidden = false; suksesBox.hidden = true;
    renderAll();
    overlay.classList.add("open");
    overlay.setAttribute("aria-hidden", "false");
    document.documentElement.style.overflow = "hidden";
    document.getElementById("bkBody").scrollTop = 0;
    document.getElementById("bkClose").focus({ preventScroll: true });
  }

  function close() {
    overlay.classList.remove("open");
    overlay.setAttribute("aria-hidden", "true");
    document.documentElement.style.overflow = "";
    if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
  }

  function kirim() {
    var nama = document.getElementById("bkNama").value.trim();
    var hp = document.getElementById("bkHp").value.replace(/[\s-]/g, "");
    if (!state.jam.length) { elErr.textContent = "Pilih minimal satu jam main."; return; }
    if (nama.length < 3) { elErr.textContent = "Isi nama pemesan."; return; }
    if (!RE_HP.test(hp)) { elErr.textContent = "Nomor WhatsApp tidak valid. Contoh: 081234567890."; return; }
    elErr.textContent = "";
    var kode = "BK" + Math.random().toString(36).slice(2, 8).toUpperCase();
    document.getElementById("bkKode").textContent = kode;
    document.getElementById("bkDetail").textContent =
      nama + ", " + COURTS[state.court].nama + ", " + labelTanggal() + ", " + labelJam() + ". Total " + rp(totalHarga()) + ".";
    formBox.hidden = true; suksesBox.hidden = false;
    document.getElementById("bkTutup").focus();
  }

  document.addEventListener("click", function (e) {
    var t = e.target.closest("[data-booking]");
    if (!t) { return; }
    e.preventDefault();
    var mm = document.getElementById("mobileMenu");
    if (mm) { mm.classList.remove("open"); }
    var idx = t.dataset.demo;
    if (idx === undefined) {
      var aktif = document.querySelector(".preset.active");
      idx = aktif ? aktif.dataset.preset : 0;
    }
    open(parseInt(idx, 10) || 0, t);
  });
  document.getElementById("bkClose").addEventListener("click", close);
  document.getElementById("bkTutup").addEventListener("click", close);
  document.getElementById("bkKirim").addEventListener("click", kirim);
  document.getElementById("bkNama").addEventListener("input", perbaruiTombol);
  document.getElementById("bkHp").addEventListener("input", perbaruiTombol);
  overlay.addEventListener("click", function (e) { if (e.target === overlay) { close(); } });
  window.GDBooking = { COURTS: COURTS, HARI: HARI, BULAN: BULAN, JAM_BUKA: JAM_BUKA, JAM_TUTUP: JAM_TUTUP, terpesan: terpesan, tarifJam: tarifJam, rp: rp, pad: pad };
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && overlay.classList.contains("open")) { close(); }
  });
})();
@endverbatim
</script>
<script>
@verbatim
(function () {
  var vp = document.getElementById("tcViewport");
  var track = document.getElementById("tcTrack");
  if (!vp || !track) { return; }
  var asli = Array.prototype.slice.call(track.children);
  var n = asli.length;
  var K = 2; // jumlah klon di tiap ujung
  var dots = Array.prototype.slice.call(document.querySelectorAll("#tcDots .tc-dot"));
  var timer = null, startX = null;
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function klon(el) {
    var c = el.cloneNode(true);
    c.setAttribute("aria-hidden", "true");
    c.removeAttribute("aria-label");
    return c;
  }
  for (var a = 0; a < K; a++) {
    track.insertBefore(klon(asli[n - 1 - a]), track.firstChild);
    track.appendChild(klon(asli[a]));
  }
  var all = Array.prototype.slice.call(track.children);
  var pos = K; // posisi di daftar yang sudah ditambah klon

  function nyata() { return ((pos - K) % n + n) % n; }

  function offsetFor(i) {
    var el = all[i];
    return vp.clientWidth / 2 - (el.offsetLeft + el.offsetWidth / 2);
  }

  function tandai() {
    all.forEach(function (sl, i) {
      sl.classList.toggle("aktif", i === pos);
      var klonan = i < K || i >= n + K;
      sl.setAttribute("aria-hidden", (i === pos && !klonan) ? "false" : "true");
    });
    var r = nyata();
    dots.forEach(function (d, i) {
      if (i === r) { d.setAttribute("aria-current", "true"); } else { d.removeAttribute("aria-current"); }
    });
  }

  function layout(animate) {
    var offset = offsetFor(pos);
    if (!animate) { track.style.transition = "none"; }
    track.style.transform = "translateX(" + offset + "px)";
    if (!animate) { void track.offsetWidth; track.style.transition = ""; }
    tandai();
  }

  // posisi X track saat ini (termasuk saat animasi sedang berjalan)
  function xSekarang() {
    var t = getComputedStyle(track).transform;
    if (!t || t === "none") { return 0; }
    return new DOMMatrixReadOnly(t).m41;
  }

  // pindah dari klon ke kembarannya di daftar asli tanpa mengubah tampilan:
  // transform digeser sebesar selisih posisi, jadi animasi yang sedang jalan tidak patah
  function rapikan() {
    if (pos >= K && pos < n + K) { return; }
    var dari = offsetFor(pos);
    pos += pos < K ? n : -n;
    var cur = xSekarang();
    track.style.transition = "none";
    track.style.transform = "translateX(" + (cur + offsetFor(pos) - dari) + "px)";
    void track.offsetWidth;
    track.style.transition = "";
    tandai();
  }

  // geser relatif: dihitung SETELAH rapikan() supaya tidak memakai posisi lama
  function geser(delta) { rapikan(); pos += delta; layout(true); }
  function keAsli(i) { rapikan(); pos = i + K; layout(true); }
  function next() { geser(1); }
  function prev() { geser(-1); }
  function play() {
    if (reduce) { return; }
    stop();
    timer = setInterval(next, 7000);
  }
  function stop() { if (timer) { clearInterval(timer); timer = null; } }

  track.addEventListener("transitionend", function (e) { if (e.target === track) { rapikan(); } });

  document.getElementById("tcPrev").addEventListener("click", function () { prev(); play(); });
  document.getElementById("tcNext").addEventListener("click", function () { next(); play(); });
  dots.forEach(function (d, i) { d.addEventListener("click", function () { keAsli(i); play(); }); });
  all.forEach(function (sl, i) { sl.addEventListener("click", function () { if (suppressClick) { return; } if (i !== pos) { geser(i - pos); play(); } }); });

  vp.addEventListener("keydown", function (e) {
    if (e.key === "ArrowLeft") { prev(); play(); }
    if (e.key === "ArrowRight") { next(); play(); }
  });
  // geser mengikuti jari/kursor, lalu snap ke slide terdekat
  var drag = null, suppressClick = false;
  vp.addEventListener("pointerdown", function (e) {
    if (e.pointerType === "mouse" && e.button !== 0) { return; }
    rapikan();
    stop();
    var cx = xSekarang();
    track.style.transition = "none";
    track.style.transform = "translateX(" + cx + "px)";
    drag = { x: e.clientX, t: e.timeStamp, base: cx, dx: 0, v: 0, lastX: e.clientX, lastT: e.timeStamp, aktif: false, id: e.pointerId };
  });
  vp.addEventListener("pointermove", function (e) {
    if (!drag) { return; }
    var dx = e.clientX - drag.x;
    if (!drag.aktif) {
      if (Math.abs(dx) < 6) { return; }
      drag.aktif = true;
      track.style.transition = "none";
      vp.classList.add("drag");
      try { vp.setPointerCapture(drag.id); } catch (err) {}
    }
    var langkah = all[pos + 1].offsetLeft - all[pos].offsetLeft;
    dx = Math.max(-langkah * 1.1, Math.min(langkah * 1.1, dx));
    var dt = e.timeStamp - drag.lastT;
    if (dt > 0) { drag.v = (e.clientX - drag.lastX) / dt; drag.lastX = e.clientX; drag.lastT = e.timeStamp; }
    drag.dx = dx;
    track.style.transform = "translateX(" + (drag.base + dx) + "px)";
  });
  function lepas() {
    if (!drag) { return; }
    var d = drag; drag = null;
    vp.classList.remove("drag");
    if (!d.aktif) { track.style.transition = ""; layout(true); play(); return; }
    suppressClick = true;
    setTimeout(function () { suppressClick = false; }, 0);
    track.style.transition = "";
    var langkah = all[pos + 1].offsetLeft - all[pos].offsetLeft;
    var maju = Math.abs(d.dx) > langkah * 0.18 || Math.abs(d.v) > 0.45;
    if (maju) {
      var arah = (Math.abs(d.v) > 0.45 ? d.v : d.dx) < 0 ? 1 : -1;
      geser(arah);
    } else {
      layout(true);
    }
    play();
  }
  vp.addEventListener("pointerup", lepas);
  vp.addEventListener("pointercancel", lepas);

  vp.addEventListener("mouseenter", stop);
  vp.addEventListener("mouseleave", play);
  vp.addEventListener("focusin", stop);
  vp.addEventListener("focusout", play);
  window.addEventListener("resize", function () { layout(false); });
  window.addEventListener("load", function () { layout(false); });

  layout(false);
  play();
})();
@endverbatim
</script>
<script>
@verbatim
(function () {
  var B = window.GDBooking;
  var tombol = document.querySelectorAll(".aksi-link");
  if (!B || !tombol.length) { return; }

  var hari = [];
  var base = new Date(); base.setHours(0, 0, 0, 0);
  for (var i = 0; i < 7; i++) { var d = new Date(base); d.setDate(base.getDate() + i); hari.push(d); }
  var pilih = {};

  function render(idx) {
    var isi = document.querySelector('[data-jd-isi="' + idx + '"]');
    var dIdx = pilih[idx] || 0;
    var now = new Date();
    var html = '<div class="jd-tanggal" role="group" aria-label="Pilih tanggal">';
    hari.forEach(function (d, k) {
      html += '<button type="button" class="jd-tgl" data-k="' + k + '" aria-pressed="' + (k === dIdx) + '">' +
        '<small>' + (k === 0 ? "Hari ini" : B.HARI[d.getDay()]) + '</small><b>' + d.getDate() + '</b><small>' + B.BULAN[d.getMonth()] + '</small></button>';
    });
    html += '</div><div class="jd-slots">';
    for (var j = B.JAM_BUKA; j < B.JAM_TUTUP; j++) {
      var lewat = dIdx === 0 && j <= now.getHours();
      var penuh = B.terpesan(idx, hari[dIdx], j);
      var kelas = lewat ? "lewat" : penuh ? "terpesan" : "tersedia";
      var label = lewat ? "Lewat" : penuh ? "Terpesan" : "Tersedia";
      html += '<div class="jd-slot ' + kelas + '"><b>' + B.pad(j) + '.00</b><small>' + label + '</small></div>';
    }
    html += '</div><div class="jd-legenda"><span style="--c:rgba(146,235,95,.6)">Tersedia</span><span style="--c:#3a3a40">Terpesan</span></div>';
    isi.innerHTML = html;
    Array.prototype.forEach.call(isi.querySelectorAll(".jd-tgl"), function (b) {
      b.addEventListener("click", function () { pilih[idx] = parseInt(b.dataset.k, 10); render(idx); });
    });
  }

  Array.prototype.forEach.call(tombol, function (t) {
    t.addEventListener("click", function () {
      var idx = parseInt(t.dataset.jd, 10);
      var row = document.getElementById("jd-" + idx);
      var buka = !row.classList.contains("buka");
      if (buka) { render(idx); }
      row.classList.toggle("buka", buka);
      t.setAttribute("aria-expanded", buka ? "true" : "false");
      t.firstChild.nodeValue = buka ? "Tutup jadwal " : "Lihat jadwal ";
    });
  });
})();
@endverbatim
</script>
<script>
@verbatim
(function () {
  var header = document.querySelector(".site-header");
  if (!header) { return; }

  // garis progres scroll di bawah header
  var ticking = false;
  function progres() {
    var doc = document.documentElement;
    var maks = doc.scrollHeight - window.innerHeight;
    var p = maks > 0 ? Math.min(100, Math.max(0, (window.scrollY / maks) * 100)) : 0;
    header.style.setProperty("--p", p + "%");
    ticking = false;
  }
  window.addEventListener("scroll", function () {
    if (!ticking) { ticking = true; requestAnimationFrame(progres); }
  }, { passive: true });
  progres();

  // tandai menu navigasi sesuai bagian yang sedang terlihat
  var tautan = {};
  Array.prototype.forEach.call(document.querySelectorAll(".nav-pill a.nav-link[href^='#']"), function (a) {
    tautan[a.getAttribute("href").slice(1)] = a;
  });
  var ids = Object.keys(tautan);
  if (!ids.length || !("IntersectionObserver" in window)) { return; }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      var a = tautan[en.target.id];
      if (a) { a.classList.toggle("aktif", en.isIntersecting); }
    });
  }, { rootMargin: "-40% 0px -55% 0px" });
  ids.forEach(function (id) { var el = document.getElementById(id); if (el) { io.observe(el); } });
})();
@endverbatim
</script>
<script>
@verbatim
(function () {
  // tautan #bagian: gulir halus tanpa menambah #hash di URL
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  document.addEventListener("click", function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
    var a = e.target.closest('a[href^="#"]');
    if (!a || a.hasAttribute("data-booking")) { return; }
    var id = a.getAttribute("href").slice(1);
    if (!id) { return; }
    var target = id === "top" ? null : document.getElementById(id);
    if (id !== "top" && !target) { return; }
    e.preventDefault();

    var mm = document.getElementById("mobileMenu");
    if (mm && mm.classList.contains("open")) {
      mm.classList.remove("open");
      document.documentElement.style.overflow = "";
    }
    Array.prototype.forEach.call(document.querySelectorAll(".nav-item.open, .mega.open"), function (el) { el.classList.remove("open"); });

    var perilaku = reduce ? "auto" : "smooth";
    if (target) { target.scrollIntoView({ behavior: perilaku, block: "start" }); }
    else { window.scrollTo({ top: 0, behavior: perilaku }); }
  }, true);
})();
@endverbatim
</script>
<script>
@verbatim
(function () {
  var journey = document.getElementById("journey");
  if (!journey) { return; }
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches || !("IntersectionObserver" in window)) { return; }
  var rows = journey.querySelectorAll(".jr-row");
  journey.classList.add("siap");
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      if (en.isIntersecting) { en.target.classList.add("muncul"); io.unobserve(en.target); }
    });
  }, { rootMargin: "0px 0px -10% 0px" });
  Array.prototype.forEach.call(rows, function (r) { io.observe(r); });
})();
@endverbatim
</script>
<script>
@verbatim
(function () {
  // bola bergerak mengikuti jalur saat scroll, lalu masuk gawang
  var wadah = document.querySelector(".jr-path");
  var bola = document.getElementById("jrBola");
  var gawang = document.getElementById("jrGawang");
  if (!wadah || !bola || !gawang) { return; }
  var garis = wadah.querySelector(".jr-line");
  var mulai = wadah.querySelector(".jr-start");
  var poly = garis.querySelector("polyline").getAttribute("points").trim().split(/\s+/).map(function (p) {
    var xy = p.split(","); return [parseFloat(xy[0]), parseFloat(xy[1])];
  });
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var titik = [], panjang = [], total = 0;
  var target = 0, sekarang = 0, jalan = false, sudahGol = false;
  var R_BOLA = 23;

  function hitungJalur() {
    var pr = wadah.getBoundingClientRect();
    if (!pr.width) { return false; }
    var sr = mulai.getBoundingClientRect();
    var lr = garis.getBoundingClientRect();
    var gr = gawang.getBoundingClientRect();
    titik = [[sr.left - pr.left + sr.width / 2, sr.top - pr.top + sr.height / 2]];
    poly.forEach(function (p) {
      titik.push([lr.left - pr.left + (p[0] / 100) * lr.width, lr.top - pr.top + (p[1] / 1000) * lr.height]);
    });
    titik.push([gr.left - pr.left + gr.width / 2, gr.top - pr.top + gr.height * 0.58]);
    panjang = [0]; total = 0;
    for (var i = 1; i < titik.length; i++) {
      total += Math.hypot(titik[i][0] - titik[i - 1][0], titik[i][1] - titik[i - 1][1]);
      panjang.push(total);
    }
    return true;
  }

  function posisiPada(d) {
    for (var i = 1; i < panjang.length; i++) {
      if (d <= panjang[i] || i === panjang.length - 1) {
        var seg = panjang[i] - panjang[i - 1] || 1;
        var t = Math.min(1, Math.max(0, (d - panjang[i - 1]) / seg));
        return [titik[i - 1][0] + (titik[i][0] - titik[i - 1][0]) * t, titik[i - 1][1] + (titik[i][1] - titik[i - 1][1]) * t, i];
      }
    }
    return titik[0].concat([1]);
  }

  function gambar() {
    if (!total) { return; }
    var d = sekarang * total;
    var p = posisiPada(d);
    var putar = (d / (2 * Math.PI * R_BOLA)) * 360;
    // di segmen terakhir (masuk gawang) bola mengecil seolah masuk ke jaring
    var awalAkhir = panjang[panjang.length - 2];
    var k = d > awalAkhir ? (d - awalAkhir) / (total - awalAkhir) : 0;
    var skala = 1 - 0.3 * k;
    bola.style.transform = "translate(" + p[0].toFixed(1) + "px," + p[1].toFixed(1) + "px) rotate(" + putar.toFixed(1) + "deg) scale(" + skala.toFixed(3) + ")";
    var gol = sekarang > 0.985;
    if (gol !== sudahGol) { sudahGol = gol; gawang.classList.toggle("gol", gol); }
  }

  function bacaScroll() {
    var r = wadah.getBoundingClientRect();
    var vh = window.innerHeight;
    // mulai bergerak saat jalur masuk layar, gol saat ujung bawah melewati 70% layar
    var mulaiY = vh * 0.75, akhirY = vh * 0.7;
    target = Math.min(1, Math.max(0, (mulaiY - r.top) / (r.height + mulaiY - akhirY)));
    if (!jalan) { jalan = true; requestAnimationFrame(langkah); }
  }

  function langkah() {
    var selisih = target - sekarang;
    if (reduce || Math.abs(selisih) < 0.0005) { sekarang = target; } else { sekarang += selisih * 0.12; }
    gambar();
    if (sekarang !== target) { requestAnimationFrame(langkah); } else { jalan = false; }
  }

  function siapkan() { if (hitungJalur()) { bacaScroll(); gambar(); } }
  window.addEventListener("scroll", bacaScroll, { passive: true });
  window.addEventListener("resize", siapkan);
  window.addEventListener("load", siapkan);
  siapkan();
})();
@endverbatim
</script>
<script>
@verbatim
(function () {
  var overlay = document.getElementById("infoOverlay");
  if (!overlay) { return; }
  var judul = document.getElementById("infoJudul");
  var body = document.getElementById("infoBody");
  var tabs = Array.prototype.slice.call(overlay.querySelectorAll(".info-tab"));
  var dok = { syarat: document.getElementById("docSyarat"), pembatalan: document.getElementById("docPembatalan") };
  var nama = { syarat: "Syarat dan Ketentuan", pembatalan: "Kebijakan Pembatalan" };
  var pemicu = null;

  function pilih(key) {
    tabs.forEach(function (t) {
      var aktif = t.dataset.tab === key;
      t.setAttribute("aria-selected", aktif ? "true" : "false");
      t.tabIndex = aktif ? 0 : -1;
    });
    Object.keys(dok).forEach(function (k) { dok[k].hidden = k !== key; });
    judul.textContent = nama[key];
    body.scrollTop = 0;
  }

  function buka(key, el) {
    pemicu = el || document.activeElement;
    var mm = document.getElementById("mobileMenu");
    if (mm) { mm.classList.remove("open"); }
    Array.prototype.forEach.call(document.querySelectorAll(".nav-item.open, .mega.open"), function (x) { x.classList.remove("open"); });
    pilih(key);
    overlay.classList.add("open");
    overlay.setAttribute("aria-hidden", "false");
    document.documentElement.style.overflow = "hidden";
    document.getElementById("infoClose").focus({ preventScroll: true });
  }

  function tutup() {
    overlay.classList.remove("open");
    overlay.setAttribute("aria-hidden", "true");
    // popup booking masih terbuka di belakang? scroll halaman tetap dikunci
    var booking = document.getElementById("bkOverlay");
    if (!booking || !booking.classList.contains("open")) { document.documentElement.style.overflow = ""; }
    if (pemicu && pemicu.focus) { pemicu.focus({ preventScroll: true }); }
  }

  // capture: menu dropdown menghentikan bubbling klik
  document.addEventListener("click", function (e) {
    var a = e.target.closest("[data-info]");
    if (!a) { return; }
    e.preventDefault();
    e.stopPropagation();
    buka(a.dataset.info, a);
  }, true);

  tabs.forEach(function (t, i) {
    t.addEventListener("click", function () { pilih(t.dataset.tab); });
    t.addEventListener("keydown", function (e) {
      if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") { return; }
      var n = tabs[(i + (e.key === "ArrowRight" ? 1 : -1) + tabs.length) % tabs.length];
      pilih(n.dataset.tab); n.focus();
    });
  });
  document.getElementById("infoClose").addEventListener("click", tutup);
  document.getElementById("infoOk").addEventListener("click", tutup);
  overlay.addEventListener("click", function (e) { if (e.target === overlay) { tutup(); } });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && overlay.classList.contains("open")) { e.stopImmediatePropagation(); tutup(); }
  }, true);
})();
@endverbatim
</script>
</body>
</html>
