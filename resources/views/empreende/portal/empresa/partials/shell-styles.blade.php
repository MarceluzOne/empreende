{{-- CSS da barra de topo, menu da conta e banner do Portal da Empresa (partials/topbar e partials/hero). Incluir dentro do <style>. --}}
  .topbar{display:flex;align-items:center;justify-content:space-between;padding:0 32px;height:65px;background:var(--paper);box-shadow:var(--shadow-sm);position:sticky;top:0;z-index:40}
  .brand{display:flex;align-items:center;gap:10px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:17px;color:var(--ink)}
  .brand-mark{width:34px;height:34px;border-radius:9px;background:var(--brand);color:#fff;display:grid;place-items:center;font-weight:900;font-size:13px}
  .topbar-right{display:flex;align-items:center;gap:8px}
  .user-chip{display:flex;align-items:center;gap:8px;padding:6px 14px 6px 8px;border-radius:999px;background:var(--cream);font-size:14px;font-weight:700}
  .user-avatar{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#0f2942,var(--brand-deep));color:#fff;display:grid;place-items:center;font-size:11px;font-weight:900}
  .btn-logout{padding:8px 16px;border-radius:999px;font-size:13px;font-weight:700;color:var(--muted);border:none;background:none;cursor:pointer;transition:background .15s,color .15s}
  .btn-logout:hover{background:var(--brand-soft);color:var(--brand)}

  /* ── Menu da conta ── */
  .user-menu{position:relative}
  .user-chip-btn{border:none;cursor:pointer;font-family:'Lato',sans-serif;color:var(--ink);transition:background .15s}
  .user-chip-btn:hover{background:var(--brand-soft)}
  .user-chip-name{max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .user-chip-caret{font-size:11px;color:var(--muted);transition:transform .15s}
  .user-menu.open .user-chip-caret{transform:rotate(180deg)}
  .dropdown{
    display:none;position:absolute;top:calc(100% + 8px);right:0;min-width:230px;z-index:120;
    background:var(--paper);border:1px solid var(--line);border-radius:14px;padding:6px;
    box-shadow:0 12px 32px rgba(12,24,34,.16);animation:dropIn .15s ease;
  }
  .user-menu.open .dropdown{display:block}
  @keyframes dropIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
  .dropdown-head{padding:10px 12px 8px;border-bottom:1px solid var(--line);margin-bottom:6px}
  .dropdown-head strong{display:block;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .dropdown-head span{display:block;font-size:11px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .dropdown-item{
    display:flex;align-items:center;gap:10px;width:100%;padding:10px 12px;border:none;background:none;
    border-radius:10px;font-family:'Lato',sans-serif;font-size:14px;font-weight:700;color:var(--ink);
    cursor:pointer;text-align:left;transition:background .15s,color .15s;
  }
  .dropdown-item:hover{background:var(--brand-soft);color:var(--brand)}
  .dropdown-item i{width:16px;text-align:center;color:var(--muted);flex-shrink:0}
  .dropdown-item:hover i{color:var(--brand)}
  .dropdown-item.danger{color:#991b1b}
  .dropdown-item.danger:hover{background:#fee2e2;color:#991b1b}
  .dropdown-item.danger i{color:#991b1b}
  .dropdown-sep{height:1px;background:var(--line);margin:6px 4px}

  .hero-banner{background:linear-gradient(135deg,#0f2942 0%,var(--brand-deep) 60%,var(--brand) 100%);color:#fff;padding:48px 40px;display:flex;align-items:center;justify-content:space-between;gap:24px}
  .hero-banner h1{font-family:'Plus Jakarta Sans',sans-serif;font-size:28px;font-weight:800;margin-bottom:6px}
  .hero-banner h1 span{color:var(--yellow)}
  .hero-banner p{font-size:15px;opacity:.85}
  .hero-actions{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap}
  .btn-hero{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:999px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:14px;border:none;cursor:pointer;transition:background .2s,transform .15s}
  .btn-hero:hover{transform:translateY(-1px)}
  .btn-hero-yellow{background:var(--yellow);color:var(--ink)}
  .btn-hero-ghost{background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.3)}
  .hero-stats{display:flex;gap:32px;flex-shrink:0}
  .hero-stat{text-align:center}
  .hero-stat-num{font-family:'Plus Jakarta Sans',sans-serif;font-size:28px;font-weight:800;color:var(--yellow)}
  .hero-stat-label{font-size:12px;opacity:.8;margin-top:2px}

  @media(max-width:768px){
    .user-chip-name{max-width:120px}
    .hero-banner{flex-direction:column;padding:32px 24px}
    .hero-stats{gap:20px}
  }
