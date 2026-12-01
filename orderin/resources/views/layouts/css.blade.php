<style>
:root{--ink:#1d2320;--muted:#5d6762;--line:#d8dedb;--green:#1f7a3d;--green-d:#175c2e;--soft:#e9f3ec;--red:#b3261e;--paper:#fff;--bg:#f6f8f7}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-size:16px;line-height:1.5;color:var(--ink);background:var(--bg)}
a{color:var(--green-d)}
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
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 18px;border:2px solid var(--green);border-radius:8px;background:var(--green);color:#fff;font:inherit;font-weight:700;cursor:pointer;text-decoration:none}
.btn:hover{background:var(--green-d)}
.btn.ghost{background:var(--paper);color:var(--green-d)}
.btn.bahaya{background:var(--paper);border-color:var(--red);color:var(--red)}
.btn.kecil{min-height:38px;padding:0 12px;font-size:14px}
.btn[disabled]{opacity:.5;cursor:not-allowed}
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
form.inline{display:inline}
.aksi{display:flex;gap:8px;flex-wrap:wrap;margin-top:6px}
@media (prefers-reduced-motion:reduce){*{scroll-behavior:auto!important}}
</style>
