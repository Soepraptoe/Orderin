<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
:root{--ink:#2e2d2d;--muted:#71717a;--line:#e4e4e7;--lime:#b3ff51;--green:#16a34a;--green-d:#15803d;--paper:#fafafa;--bg:#fff;--dark:#121212;--soft:#f0fdf4;--red:#dc2626}
*{box-sizing:border-box}
body{margin:0;font-family:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",sans-serif;font-size:16px;line-height:1.5;color:var(--ink);background:var(--bg)}
a{color:inherit}
.top{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 16px;background:var(--paper);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
.logo{font-weight:800;font-size:20px;color:var(--green-d);text-decoration:none;letter-spacing:.2px}
.chip{display:inline-block;border:2px solid var(--green);color:var(--green-d);border-radius:999px;padding:2px 12px;font-size:14px;font-weight:600;background:var(--paper)}
.chip.mute{border-color:var(--line);color:var(--muted)}
.wrap{max-width:480px;margin:0 auto;padding:16px 16px 96px}
.wrap.lebar{max-width:1100px}
h1{font-size:24px;line-height:1.2;margin:8px 0 6px}
h2{font-size:18px;margin:20px 0 8px}
.muted{color:var(--muted);font-size:14px;margin:0 0 12px}
.stack{display:flex;flex-direction:column;gap:12px}
label{display:flex;flex-direction:column;gap:4px;font-size:14px;font-weight:600}
input,select{font:inherit;min-height:44px;padding:0 12px;border:2px solid var(--line);border-radius:8px;background:var(--paper);color:var(--ink);width:100%}
input:focus,button:focus-visible,a:focus-visible{outline:3px solid #8fd1a4;outline-offset:1px}
.auth-login{min-height:100vh;background:#f4f4f5}
.auth-login .top{display:none}
.auth-login .wrap{max-width:none;min-height:100vh;padding:0;display:flex;flex-direction:column}
.auth-login-header{width:min(100%,480px);margin:0 auto;padding:16px;display:flex;align-items:center;justify-content:flex-start}
.auth-login-brand{display:flex;align-items:center;gap:8px;text-decoration:none;font-size:15px;font-weight:800}
.auth-login-brand-mark{width:28px;height:28px;border-radius:8px;background:var(--lime);display:grid;place-items:center}
.auth-login-brand-mark svg{width:15px;height:15px}
.auth-login-brand-dot{color:var(--lime)}
.auth-login-main{width:100%;flex:1;display:grid;place-items:center;padding:24px 16px}
.auth-login-card{width:min(100%,440px);padding:24px;border:1px solid var(--line);border-radius:20px;background:var(--paper);box-shadow:0 2px 8px rgba(0,0,0,.06)}
.auth-login-icon{width:44px;height:44px;border-radius:16px;background:var(--lime);display:grid;place-items:center}
.auth-login-icon svg{width:22px;height:22px}
.auth-login-title{margin:16px 0 4px;font-size:20px;line-height:28px}
.auth-login-description{margin:0;color:var(--muted);font-size:13px;line-height:18px}
.auth-login-form{display:flex;flex-direction:column;gap:16px;margin-top:24px}
.auth-login-form label{gap:6px;font-size:12px}
.auth-login-input{position:relative}
.auth-login-input svg{position:absolute;left:14px;top:14px;width:16px;height:16px;color:var(--muted);pointer-events:none}
.auth-login-input input{height:44px;min-height:44px;padding:0 14px 0 40px;border:1px solid var(--line);border-radius:12px;background:#fff;font-size:13px}
.auth-login-button{width:100%;height:48px;min-height:48px;border:0;border-radius:12px;background:var(--lime);color:var(--ink);font:700 14px "Plus Jakarta Sans",sans-serif;cursor:pointer}
.auth-login-button:hover{background:#a4f23d}
.auth-login .err{margin:0 0 16px}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 18px;border:2px solid var(--green);border-radius:8px;background:var(--green);color:#fff;font:inherit;font-weight:700;cursor:pointer;text-decoration:none}
.btn:not(.ghost):not(:disabled):hover{background:var(--green-d);border-color:var(--green-d);color:#fff}
.btn.ghost{background:var(--paper);color:var(--green-d)}
.btn.bahaya{background:var(--paper);border-color:var(--red);color:var(--red)}
.btn.kecil{min-height:38px;padding:0 12px;font-size:14px}
.btn[disabled]{background:#e4e4e7;border-color:#a1a1aa;color:#52525b;opacity:1;cursor:not-allowed}
.btn.penuh{width:100%}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.card{background:var(--paper);border:1px solid var(--line);border-radius:10px;padding:12px;display:flex;flex-direction:column;gap:6px}
.foto{height:84px;border-radius:6px;background:var(--soft);display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:13px;overflow:hidden}
.foto img{width:100%;height:100%;object-fit:cover}
.nama{font-weight:700}
.harga{color:var(--muted);font-size:14px}
.tabs{display:flex;gap:8px;overflow-x:auto;padding-bottom:6px;margin:8px 0}
.bar{position:fixed;left:0;right:0;bottom:0;padding:12px 16px;background:var(--paper);border-top:1px solid var(--line)}
.bar .btn{max-width:448px;margin:0 auto;display:flex}
.err{background:#fdecea;border:1px solid #f2b8b5;color:#7a1712;border-radius:8px;padding:10px 12px;margin:8px 0;font-size:14px}
.ok{background:var(--soft);border:1px solid #b9dcc4;color:var(--green-d);border-radius:8px;padding:10px 12px;margin:8px 0;font-size:14px}
.baris{display:flex;justify-content:space-between;gap:12px}
.qr{width:220px;height:220px;margin:12px auto;border:2px dashed var(--line);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--muted);text-align:center;padding:12px;background:var(--paper)}
.nominal{font-size:30px;font-weight:800;text-align:center}
.langkah{display:flex;align-items:center;gap:10px;margin:6px 0}
.bulat{width:22px;height:22px;border-radius:50%;border:2px solid var(--line);background:var(--paper);flex:none}
.langkah.ya .bulat{background:var(--green);border-color:var(--green)}
.langkah.ya{font-weight:700}
.siap{border:3px solid var(--green);background:var(--soft);border-radius:12px;padding:20px;text-align:center;margin:12px 0}
.siap .besar{font-size:30px;font-weight:800;line-height:1.2;word-break:break-word}
table{border-collapse:collapse;width:100%;font-size:14px;background:var(--paper)}
th,td{text-align:left;padding:10px;border-bottom:1px solid var(--line);vertical-align:top}
th{border-bottom:2px solid var(--ink)}
.grid3{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px}
.angka{font-size:26px;font-weight:800}
.nav{display:flex;gap:6px;flex-wrap:wrap}
.nav a{padding:8px 12px;border-radius:8px;text-decoration:none;color:var(--ink);font-weight:600}
.nav a.aktif{background:var(--green);color:#fff}
.admin-account{display:flex;align-items:center;gap:8px;padding-left:8px}
.admin-account-name{font-size:14px;font-weight:700}
form.inline{display:inline}
.aksi{display:flex;gap:8px;flex-wrap:wrap;margin-top:6px}
@media (prefers-reduced-motion:reduce){*{scroll-behavior:auto!important}}

.menu-page .top{display:none}
.menu-page .wrap{max-width:none;padding:0}
.menu-hero{height:268px;background:linear-gradient(180deg,rgba(18,18,18,.68) 0%,rgba(18,18,18,.34) 45%,rgba(18,18,18,.86) 100%),linear-gradient(135deg,#6c7468,#252c27);position:relative;color:#fff}
.menu-hero.has-promos{overflow:hidden;background:#252c27}
.menu-hero.has-promos:after{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(180deg,rgba(18,18,18,.68) 0%,rgba(18,18,18,.34) 45%,rgba(18,18,18,.86) 100%);pointer-events:none}
.promo-track{position:absolute;inset:0;z-index:0;display:flex;transition:transform .65s ease}
.promo-slide{flex:0 0 100%;width:100%;height:100%}
.promo-slide picture,.promo-slide img{display:block;width:100%;height:100%}
.promo-slide img{object-fit:cover;object-position:center}
.menu-nav,.hero-copy{position:relative;z-index:2}
.menu-nav{max-width:1200px;height:64px;margin:auto;padding:0 32px;display:flex;align-items:center;justify-content:space-between}
.brand{display:flex;align-items:center;gap:8px;text-decoration:none;font-size:15px;font-weight:800}
.brand-mark{width:28px;height:28px;border-radius:8px;background:var(--lime);display:grid;place-items:center}
.brand-mark svg{width:15px;height:15px;fill:var(--ink)}
.brand-dot{color:var(--lime)}
.nav-actions{display:flex;align-items:center;gap:8px}
.round-action{width:40px;height:40px;border-radius:50%;border:1px solid rgba(255,255,255,.16);background:rgba(18,18,18,.56);display:grid;place-items:center;backdrop-filter:blur(10px);cursor:pointer}
.round-action svg{width:18px;height:18px;fill:none;stroke:#fff;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.logout-menu{height:40px;padding:0 12px;border:1px solid rgba(255,255,255,.16);border-radius:999px;background:rgba(18,18,18,.56);color:#fff;display:inline-flex;align-items:center;justify-content:center;gap:6px;font:700 12px "Plus Jakarta Sans",sans-serif;cursor:pointer}
.logout-menu svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.hero-copy{max-width:1200px;height:204px;margin:auto;padding:0 32px 20px;display:flex;flex-direction:column;justify-content:flex-end}
.hero-tags{display:flex;gap:8px;margin-bottom:4px}
.tag{padding:4px 10px;border-radius:999px;font-size:11px;line-height:16.5px;text-transform:uppercase}
.tag-green{background:var(--lime);color:var(--ink);font-weight:800}
.tag-glass{background:rgba(255,255,255,.15);text-transform:none}
.hero-copy h1{font-size:28px;line-height:36px;margin:0;padding-top:8px;color:#fff}
.hero-copy p{margin:2px 0 0;color:rgba(255,255,255,.8);font-size:13px}
.tenant-bar{height:49px;background:#fafafa;border-bottom:1px solid var(--line)}
.tenant-list{max-width:1200px;height:49px;margin:auto;padding:0 32px;display:flex;align-items:center;gap:4px;overflow-x:auto}
.tenant-tab{height:49px;padding:0 14px;display:flex;align-items:center;gap:8px;text-decoration:none;position:relative;color:var(--muted);white-space:nowrap;font-size:14px;font-weight:500}
.tenant-tab.active{color:var(--ink);font-weight:700}
.tenant-tab.active:after{content:"";position:absolute;left:8px;right:8px;bottom:0;height:3px;border-radius:3px 3px 0 0;background:var(--lime)}
.online-dot{width:8px;height:8px;border-radius:50%;background:var(--green)}
.menu-main{max-width:1200px;margin:auto;padding:20px 32px 110px}
.menu-alert{max-width:none;margin:0 0 12px}
.menu-heading{height:41px;padding-top:20px}
.menu-heading h2{margin:0;color:var(--ink);font-size:14px;line-height:21px;text-transform:uppercase;letter-spacing:.35px}
.menu-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;padding-top:14px}
.menu-card{min-width:0;border:1px solid var(--line);border-radius:16px;background:#fafafa;box-shadow:0 2px 8px rgba(0,0,0,.06);overflow:hidden}
.menu-photo{height:247px;margin:10px 10px 0;border-radius:12px;background:#f4f4f5;display:grid;place-items:center;overflow:hidden;color:#a1a1aa}
.menu-photo img{width:100%;height:100%;object-fit:cover}
.menu-photo svg{width:56px;height:56px;fill:none;stroke:currentColor;stroke-width:1.2}
.menu-card-body{padding:10px 12px 8px}
.menu-card-body h3{height:20px;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:14px;text-transform:uppercase}
.menu-card-meta{height:26px;padding-top:6px;display:flex;justify-content:space-between;align-items:center}
.menu-card-meta strong{font-size:14px}
.menu-card-meta span{padding:2px 8px;border-radius:999px;background:#f4f4f5;color:var(--muted);font-size:11px;font-weight:600}
.add-form{padding:4px 12px 12px}
.add-button{width:100%;height:36px;border:1px solid var(--line);border-radius:12px;background:#fafafa;color:var(--ink);font:700 13px "Plus Jakarta Sans",sans-serif;cursor:pointer}
.add-button:hover{background:var(--lime)}
.add-button:disabled{opacity:.45;cursor:not-allowed}
.cart-bar{position:fixed;z-index:10;left:0;right:0;bottom:0;padding:12px 32px;background:rgba(250,250,250,.96);border-top:1px solid var(--line);backdrop-filter:blur(12px)}
.cart-bar a{max-width:1136px;height:44px;margin:auto;padding:0 18px;border-radius:12px;background:var(--lime);color:var(--ink);text-decoration:none;display:flex;align-items:center;justify-content:space-between;font-weight:700}
.menu-empty{padding:20px 0}
.promo-admin-card{gap:12px}
.promo-admin-card h2{margin:0}
.promo-admin-previews{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.promo-admin-previews figure{min-width:0;margin:0}
.promo-admin-preview{height:112px;border-radius:8px;background:#f4f4f5;display:grid;place-items:center;overflow:hidden;color:var(--muted);font-size:12px;text-align:center;padding:8px}
.promo-admin-preview img{width:100%;height:100%;object-fit:cover}
.promo-admin-previews figcaption{padding-top:4px;color:var(--muted);font-size:12px}

.dash-head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.dash-head h1{margin:0}
.dash-head .muted{margin:2px 0 0}
.dash-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:16px}
.dash-stat{background:var(--paper);border:1px solid var(--line);border-radius:12px;padding:14px;display:flex;flex-direction:column;gap:4px}
.dash-stat.highlight{background:var(--soft);border-color:#bbf7d0}
.dash-stat-label{font-size:13px;font-weight:600;color:var(--muted)}
.dash-stat-value{font-size:24px;font-weight:800;line-height:1.2;color:var(--ink)}
.dash-stat-sub{font-size:12px;color:var(--muted)}
.dash-panels{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:20px}
.dash-panel{background:var(--paper);border:1px solid var(--line);border-radius:12px;padding:14px;display:flex;flex-direction:column;gap:10px}
.dash-panel-head{display:flex;justify-content:space-between;align-items:center;gap:8px}
.dash-panel-head h2{margin:0;font-size:16px}
.dash-panel-link{font-size:13px;font-weight:700;color:var(--green-d);text-decoration:none}
.dash-panel-link:hover{text-decoration:underline}
.dash-list{display:flex;flex-direction:column;gap:8px}
.dash-row{display:flex;justify-content:space-between;align-items:center;gap:8px;padding-bottom:8px;border-bottom:1px solid var(--line);font-size:14px}
.dash-row:last-child{padding-bottom:0;border-bottom:0}
.dash-badge{display:inline-flex;align-items:center;padding:2px 8px;border-radius:999px;font-size:12px;font-weight:700;background:#f4f4f5;color:var(--ink)}
.dash-badge.warn{background:#fef3c7;color:#92400e}
.dash-badge.danger{background:#fee2e2;color:#991b1b}
.dash-badge.ok{background:var(--soft);color:var(--green-d)}
.dash-empty{padding:14px;border:1px dashed var(--line);border-radius:10px;background:var(--paper);color:var(--muted);font-size:14px}
@media (max-width:900px){
    .dash-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
    .dash-panels{grid-template-columns:1fr}
    .menu-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
    .menu-photo{height:220px}
}
@media (max-width:640px){
    .menu-hero{height:220px}
    .menu-nav{height:58px;padding:0 16px}
    .round-action:first-child{display:none}
    .logout-menu{width:40px;padding:0}
    .logout-menu span{display:none}
    .hero-copy{height:162px;padding:0 16px 16px}
    .hero-copy h1{font-size:22px;line-height:28px}
    .tenant-list{padding:0 16px}
    .menu-main{padding:16px 16px 100px}
    .menu-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
    .menu-photo{height:150px;margin:8px 8px 0}
    .menu-card-body{padding:8px}
    .menu-card-meta strong{font-size:12px}
    .menu-card-meta span{font-size:10px}
    .add-form{padding:4px 8px 10px}
    .cart-bar{padding:10px 16px}
}
</style>
