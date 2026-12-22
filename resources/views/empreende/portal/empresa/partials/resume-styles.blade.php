{{-- CSS do currículo (partials/resume). Incluir dentro do <style> da página. --}}
  /* Hero do candidato */
  .profile-hero{background:var(--paper);border:1px solid var(--line);border-radius:20px;padding:32px;margin-bottom:24px;display:flex;align-items:center;gap:24px;box-shadow:var(--shadow-sm)}
  .profile-avatar{width:72px;height:72px;border-radius:20px;background:linear-gradient(135deg,var(--brand),var(--brand-deep));color:#fff;display:grid;place-items:center;font-size:28px;flex-shrink:0}
  .profile-info{flex:1;min-width:0}
  .profile-name{font-family:'Plus Jakarta Sans',sans-serif;font-size:22px;font-weight:800;color:var(--ink);margin-bottom:4px}
  .profile-role{font-size:15px;color:var(--ink-soft);margin-bottom:10px}
  .profile-meta{display:flex;flex-wrap:wrap;gap:10px}
  .profile-meta-item{display:inline-flex;align-items:center;gap:5px;font-size:13px;color:var(--muted)}
  .profile-meta-item i{color:var(--brand);width:14px}
  .status-pill{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;padding:4px 10px;border-radius:999px}
  .status-active{background:#dcfce7;color:#166534}
  .status-inactive{background:var(--cream);color:var(--muted)}

  /* Seções */
  .section-card{background:var(--paper);border:1px solid var(--line);border-radius:16px;padding:24px;margin-bottom:16px}
  .section-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:14px;display:flex;align-items:center;gap:8px}
  .section-label i{color:var(--brand)}

  /* Tags */
  .tags{display:flex;flex-wrap:wrap;gap:8px}
  .tag{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;padding:5px 12px;border-radius:999px;background:var(--brand-soft);color:var(--brand)}
  .tag i{font-size:10px}

  /* Contato */
  .contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  .contact-item{display:flex;align-items:center;gap:10px;font-size:14px;color:var(--ink)}
  .contact-icon{width:34px;height:34px;border-radius:10px;background:var(--brand-soft);color:var(--brand);display:grid;place-items:center;flex-shrink:0;font-size:13px}
  .contact-text{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .contact-link{color:var(--brand);text-decoration:underline;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

  /* Resumo */
  .summary-text{font-size:14px;color:var(--ink-soft);line-height:1.75;white-space:pre-wrap}

  /* Timeline (experiências, formação) */
  .timeline{display:flex;flex-direction:column;gap:14px}
  .timeline-item{background:var(--cream);border-radius:12px;padding:14px 16px;border-left:3px solid var(--brand)}
  .timeline-title{font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:14px;color:var(--ink);margin-bottom:2px}
  .timeline-sub{font-size:13px;color:var(--muted)}

  /* Lista simples (idiomas, certificações) */
  .simple-list{display:flex;flex-direction:column;gap:8px}
  .simple-item{display:flex;align-items:center;gap:10px;font-size:14px;color:var(--ink)}
  .simple-item::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--brand);flex-shrink:0}
  @media(max-width:600px){
    .profile-hero{flex-direction:column;text-align:center}
    .profile-meta{justify-content:center}
    .contact-grid{grid-template-columns:1fr}
  }
