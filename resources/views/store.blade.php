<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $name }} — {{ $tagline }}</title>
  <meta name="description" content="{{ $name }} in {{ $address }}. View our drug licence, registered pharmacist, weekly medicine stock and MRP prices.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-canvas: #F7F9F8;
      --bg-surface: #FFFFFF;
      --brand-deep: #0B4F3E;
      --brand-mid: #146B55;
      --brand-soft: #E6F1ED;
      --accent-amber: #B4691E;
      --ink-primary: #13201C;
      --ink-muted: #4E625B;
      --line-hair: #D2DDD8;
      --status-out: #A62C1E;
      --status-out-bg: #FBEEEC;
      --font-serif: "Newsreader", Georgia, "Times New Roman", serif;
      --font-sans: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
      --radius-sm: 6px;
      --radius-md: 12px;
      --radius-lg: 18px;
      --max-w: 1160px;
    }

    *, *::before, *::after { box-sizing: border-box; }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 84px;
    }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
      }
    }

    body {
      margin: 0;
      font-family: var(--font-sans);
      background: var(--bg-canvas);
      color: var(--ink-primary);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    img {
      display: block;
      max-width: 100%;
    }

    a {
      color: var(--brand-deep);
      text-underline-offset: 3px;
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible {
      outline: 3px solid rgba(11, 79, 62, 0.35);
      outline-offset: 2px;
    }

    .wrap {
      max-width: var(--max-w);
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Utility strip */
    .utility-bar {
      background: var(--brand-deep);
      color: #ECF5F1;
      font-size: 0.84rem;
    }

    .utility-bar .wrap {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      min-height: 38px;
      padding-top: 6px;
      padding-bottom: 6px;
      flex-wrap: wrap;
    }

    .utility-bar a {
      color: #FFFFFF;
      text-decoration: none;
      font-weight: 500;
    }

    .utility-bar a:hover {
      text-decoration: underline;
    }

    .utility-group {
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .utility-item {
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }

    /* Header */
    .site-header {
      position: sticky;
      top: 0;
      z-index: 40;
      background: rgba(247, 249, 248, 0.94);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--line-hair);
    }

    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      min-height: 70px;
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: var(--ink-primary);
    }

    .brand-mark {
      width: 36px;
      height: 36px;
      border-radius: 9px;
      background: var(--brand-deep);
      color: #FFFFFF;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .brand-text strong {
      display: block;
      font-family: var(--font-serif);
      font-size: 1.22rem;
      line-height: 1.1;
      font-weight: 700;
      color: var(--ink-primary);
    }

    .brand-text span {
      display: block;
      font-size: 0.78rem;
      color: var(--ink-muted);
    }

    .main-nav {
      display: flex;
      align-items: center;
      gap: 26px;
    }

    .main-nav a {
      text-decoration: none;
      color: var(--ink-primary);
      font-size: 0.93rem;
      font-weight: 500;
    }

    .main-nav a:hover {
      color: var(--brand-deep);
    }

    .header-actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border-radius: var(--radius-sm);
      padding: 11px 20px;
      font: inherit;
      font-size: 0.93rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid transparent;
      transition: background-color 140ms ease, border-color 140ms ease, color 140ms ease;
    }

    .btn-primary {
      background: var(--brand-deep);
      color: #FFFFFF;
    }

    .btn-primary:hover {
      background: var(--brand-mid);
    }

    .btn-secondary {
      background: var(--bg-surface);
      color: var(--brand-deep);
      border-color: var(--line-hair);
    }

    .btn-secondary:hover {
      border-color: var(--brand-deep);
      background: var(--brand-soft);
    }

    .btn-sm {
      padding: 8px 14px;
      font-size: 0.85rem;
    }

    .menu-toggle {
      display: none;
      background: transparent;
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-sm);
      width: 42px;
      height: 42px;
      align-items: center;
      justify-content: center;
      color: var(--ink-primary);
      cursor: pointer;
    }

    /* Hero */
    .hero {
      padding: 48px 0 64px;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
      gap: 48px;
      align-items: center;
    }

    .hero-copy h1 {
      font-family: var(--font-serif);
      font-size: clamp(2.2rem, 4.4vw, 3.35rem);
      line-height: 1.12;
      font-weight: 600;
      letter-spacing: -0.015em;
      margin: 0 0 20px;
      color: var(--ink-primary);
      text-wrap: balance;
    }

    .hero-lead {
      font-size: 1.05rem;
      color: var(--ink-muted);
      max-width: 56ch;
      margin: 0 0 28px;
    }

    .hero-cta-row {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 34px;
    }

    .hero-facts {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      padding-top: 24px;
      border-top: 1px solid var(--line-hair);
    }

    .hero-fact strong {
      display: block;
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--ink-primary);
      font-variant-numeric: tabular-nums;
    }

    .hero-fact span {
      display: block;
      font-size: 0.85rem;
      color: var(--ink-muted);
      margin-top: 2px;
    }

    .hero-media {
      position: relative;
      border-radius: var(--radius-lg);
      overflow: hidden;
      background: var(--brand-soft);
      border: 1px solid var(--line-hair);
    }

    .hero-media img {
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
    }

    .hero-caption {
      position: absolute;
      left: 16px;
      right: 16px;
      bottom: 16px;
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(210, 221, 216, 0.9);
      border-radius: var(--radius-md);
      padding: 12px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      font-size: 0.86rem;
    }

    .hero-caption strong {
      color: var(--brand-deep);
      display: block;
      font-size: 0.88rem;
    }

    .hero-caption span {
      color: var(--ink-muted);
    }

    /* Section scaffold */
    .section {
      padding: 68px 0;
    }

    .section-surface {
      background: var(--bg-surface);
      border-top: 1px solid var(--line-hair);
      border-bottom: 1px solid var(--line-hair);
    }

    .section-soft {
      background: var(--brand-soft);
      border-top: 1px solid var(--line-hair);
      border-bottom: 1px solid var(--line-hair);
    }

    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 24px;
      margin-bottom: 32px;
      flex-wrap: wrap;
    }

    .section-head h2 {
      font-family: var(--font-serif);
      font-size: clamp(1.75rem, 3vw, 2.35rem);
      line-height: 1.18;
      margin: 0 0 8px;
      font-weight: 600;
      letter-spacing: -0.01em;
    }

    .section-head p {
      margin: 0;
      color: var(--ink-muted);
      max-width: 60ch;
      font-size: 0.97rem;
    }

    /* Services editorial band */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 28px;
      align-items: stretch;
    }

    .service-item {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .service-photo {
      border-radius: var(--radius-md);
      overflow: hidden;
      border: 1px solid var(--line-hair);
      background: var(--brand-soft);
    }

    .service-photo img {
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
    }

    .service-item h3 {
      font-family: var(--font-serif);
      font-size: 1.32rem;
      margin: 0 0 6px;
      font-weight: 600;
    }

    .service-item p {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.94rem;
    }

    .service-callout {
      background: var(--brand-deep);
      color: #FFFFFF;
      border-radius: var(--radius-md);
      padding: 28px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 24px;
    }

    .service-callout h3 {
      font-family: var(--font-serif);
      font-size: 1.48rem;
      line-height: 1.24;
      margin: 0 0 10px;
      color: #FFFFFF;
    }

    .service-callout p {
      color: #D6EAE2;
      margin: 0;
      font-size: 0.94rem;
    }

    .callout-list {
      list-style: none;
      padding: 0;
      margin: 18px 0 0;
      display: grid;
      gap: 10px;
      font-size: 0.9rem;
      color: #ECF5F1;
    }

    .callout-list li {
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .service-callout .btn-secondary {
      background: #FFFFFF;
      color: var(--brand-deep);
      border-color: #FFFFFF;
      align-self: flex-start;
    }

    .service-callout .btn-secondary:hover {
      background: var(--brand-soft);
    }

    /* Medicine catalog */
    .catalog-controls {
      display: grid;
      gap: 14px;
      margin-bottom: 22px;
    }

    .search-row {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      align-items: center;
    }

    .search-field {
      position: relative;
      flex: 1 1 300px;
    }

    .search-field svg {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--ink-muted);
      pointer-events: none;
    }

    .search-field input {
      width: 100%;
      padding: 12px 14px 12px 42px;
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-sm);
      background: var(--bg-surface);
      font: inherit;
      font-size: 0.95rem;
      color: var(--ink-primary);
    }

    .stock-toggle {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.9rem;
      color: var(--ink-primary);
      cursor: pointer;
      user-select: none;
      padding: 10px 14px;
      background: var(--bg-surface);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-sm);
    }

    .stock-toggle input {
      accent-color: var(--brand-deep);
      width: 16px;
      height: 16px;
      margin: 0;
    }

    .chip-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center;
    }

    .chip {
      border: 1px solid var(--line-hair);
      background: var(--bg-surface);
      color: var(--ink-primary);
      padding: 7px 14px;
      border-radius: 999px;
      font: inherit;
      font-size: 0.85rem;
      font-weight: 500;
      cursor: pointer;
      white-space: nowrap;
      transition: background-color 120ms ease, border-color 120ms ease, color 120ms ease;
    }

    .chip:hover {
      border-color: var(--brand-deep);
    }

    .chip[aria-pressed="true"] {
      background: var(--brand-deep);
      border-color: var(--brand-deep);
      color: #FFFFFF;
    }

    .table-card {
      background: var(--bg-surface);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-md);
      overflow: hidden;
    }

    .table-scroll {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.93rem;
      text-align: left;
    }

    thead th {
      background: var(--brand-soft);
      color: var(--ink-primary);
      font-weight: 600;
      padding: 13px 16px;
      border-bottom: 1px solid var(--line-hair);
      white-space: nowrap;
    }

    tbody td {
      padding: 14px 16px;
      border-bottom: 1px solid #E5ECE9;
      vertical-align: middle;
    }

    tbody tr:last-child td {
      border-bottom: 0;
    }

    tbody tr:hover {
      background: #FAFCFB;
    }

    .med-brand {
      font-weight: 600;
      color: var(--ink-primary);
    }

    .med-generic {
      color: var(--ink-muted);
      font-size: 0.89rem;
    }

    .price-cell {
      font-variant-numeric: tabular-nums;
      font-weight: 600;
      white-space: nowrap;
    }

    .status-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      white-space: nowrap;
    }

    .status-in {
      background: var(--brand-soft);
      color: var(--brand-deep);
    }

    .status-out {
      background: var(--status-out-bg);
      color: var(--status-out);
    }

    .status-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: currentColor;
    }

    .table-empty {
      padding: 36px 20px;
      text-align: center;
      color: var(--ink-muted);
    }

    .catalog-foot {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
      margin-top: 14px;
      font-size: 0.87rem;
      color: var(--ink-muted);
    }

    /* Credentials band */
    .credentials-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
      gap: 32px;
      align-items: stretch;
    }

    .certificate-frame {
      background: var(--bg-surface);
      border: 1px solid var(--brand-deep);
      box-shadow: inset 0 0 0 6px var(--bg-surface), inset 0 0 0 7px var(--line-hair);
      border-radius: var(--radius-md);
      padding: 34px 30px;
    }

    .certificate-frame h2 {
      font-family: var(--font-serif);
      font-size: 1.7rem;
      margin: 0 0 6px;
      color: var(--brand-deep);
    }

    .certificate-frame .sub {
      margin: 0 0 22px;
      color: var(--ink-muted);
      font-size: 0.92rem;
    }

    .dl-grid {
      display: grid;
      grid-template-columns: minmax(150px, 190px) minmax(0, 1fr);
      gap: 12px 18px;
      margin: 0;
    }

    .dl-grid dt {
      font-weight: 600;
      color: var(--ink-primary);
      font-size: 0.9rem;
    }

    .dl-grid dd {
      margin: 0;
      color: var(--ink-muted);
      overflow-wrap: anywhere;
      font-variant-numeric: tabular-nums;
      font-size: 0.93rem;
    }

    .pharmacist-card {
      background: var(--bg-surface);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-md);
      padding: 28px;
      display: grid;
      grid-template-columns: 160px minmax(0, 1fr);
      gap: 24px;
      align-items: center;
    }

    .pharmacist-photo {
      width: 160px;
      aspect-ratio: 4 / 5;
      object-fit: cover;
      border-radius: var(--radius-sm);
      border: 1px solid var(--line-hair);
    }

    .pharmacist-info h2 {
      font-family: var(--font-serif);
      font-size: 1.55rem;
      margin: 0 0 4px;
      color: var(--ink-primary);
    }

    .pharmacist-role {
      margin: 0 0 14px;
      font-size: 0.92rem;
      font-weight: 600;
      color: var(--brand-deep);
    }

    .pharmacist-reg {
      display: inline-block;
      background: var(--brand-soft);
      color: var(--brand-deep);
      padding: 6px 12px;
      border-radius: var(--radius-sm);
      font-size: 0.86rem;
      font-weight: 600;
      font-variant-numeric: tabular-nums;
      margin-bottom: 14px;
    }

    .pharmacist-info p {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.92rem;
    }

    /* Prescription enquiry */
    .rx-grid {
      display: grid;
      grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
      gap: 44px;
      align-items: start;
    }

    .rx-steps {
      list-style: none;
      padding: 0;
      margin: 24px 0 0;
      display: grid;
      gap: 20px;
    }

    .rx-steps li {
      display: grid;
      grid-template-columns: 34px minmax(0, 1fr);
      gap: 14px;
      align-items: start;
    }

    .step-num {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: var(--brand-soft);
      color: var(--brand-deep);
      display: grid;
      place-items: center;
      font-weight: 700;
      font-size: 0.9rem;
    }

    .rx-steps strong {
      display: block;
      margin-bottom: 3px;
      font-size: 0.98rem;
    }

    .rx-steps span {
      display: block;
      color: var(--ink-muted);
      font-size: 0.9rem;
    }

    .rx-form-card {
      background: var(--bg-surface);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-md);
      padding: 28px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .field-full {
      grid-column: 1 / -1;
    }

    .field label {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--ink-primary);
    }

    .field input,
    .field textarea {
      width: 100%;
      padding: 11px 13px;
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-sm);
      font: inherit;
      font-size: 0.94rem;
      color: var(--ink-primary);
      background: var(--bg-canvas);
    }

    .field textarea {
      min-height: 92px;
      resize: vertical;
    }

    .form-note {
      margin: 12px 0 0;
      font-size: 0.83rem;
      color: var(--ink-muted);
    }

    .form-feedback {
      margin-top: 16px;
      padding: 14px 16px;
      border-radius: var(--radius-sm);
      background: var(--brand-soft);
      border: 1px solid #B7D4C8;
      color: var(--ink-primary);
      font-size: 0.91rem;
    }

    .form-feedback[hidden] {
      display: none;
    }

    /* Visit & Counter QR */
    .visit-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
      gap: 32px;
      align-items: start;
    }

    .visit-panel {
      background: var(--bg-canvas);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-md);
      padding: 30px;
    }

    .visit-panel h2 {
      font-family: var(--font-serif);
      font-size: 1.75rem;
      margin: 0 0 18px;
    }

    .visit-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 24px;
    }

    .qr-panel {
      background: var(--bg-surface);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-md);
      padding: 28px;
      text-align: center;
    }

    .qr-panel h2 {
      font-family: var(--font-serif);
      font-size: 1.45rem;
      margin: 0 0 6px;
    }

    .qr-panel p {
      margin: 0 0 16px;
      color: var(--ink-muted);
      font-size: 0.91rem;
    }

    #qr {
      display: inline-grid;
      place-items: center;
      padding: 14px;
      background: #FFFFFF;
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-sm);
      margin-bottom: 14px;
      min-width: 210px;
      min-height: 210px;
    }

    .qr-url {
      font-size: 0.85rem;
      color: var(--ink-muted);
      word-break: break-all;
      margin-bottom: 16px !important;
    }

    /* Footer */
    .site-footer {
      background: var(--brand-deep);
      color: #DCECE5;
      padding: 44px 0 28px;
      font-size: 0.9rem;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.3fr) repeat(2, minmax(0, 0.85fr));
      gap: 32px;
      padding-bottom: 28px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.16);
    }

    .site-footer h3 {
      font-family: var(--font-serif);
      color: #FFFFFF;
      font-size: 1.25rem;
      margin: 0 0 10px;
    }

    .site-footer ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      gap: 8px;
    }

    .site-footer a {
      color: #DCECE5;
      text-decoration: none;
    }

    .site-footer a:hover {
      color: #FFFFFF;
      text-decoration: underline;
    }

    .footer-bottom {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      padding-top: 20px;
      font-size: 0.84rem;
      color: #B7D3C7;
    }

    /* Responsive */
    @media (max-width: 960px) {
      .hero-grid,
      .credentials-grid,
      .rx-grid,
      .visit-grid {
        grid-template-columns: 1fr;
      }

      .services-grid {
        grid-template-columns: 1fr 1fr;
      }

      .service-callout {
        grid-column: 1 / -1;
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 760px) {
      .main-nav {
        display: none;
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        background: var(--bg-surface);
        border-bottom: 1px solid var(--line-hair);
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        padding: 8px 24px 16px;
      }

      .main-nav.is-open {
        display: flex;
      }

      .main-nav a {
        padding: 12px 0;
        border-bottom: 1px solid #EEF3F0;
      }

      .header-actions .btn-primary {
        display: none;
      }

      .menu-toggle {
        display: inline-flex;
      }

      .hero {
        padding: 32px 0 48px;
      }

      .section {
        padding: 52px 0;
      }

      .services-grid,
      .form-grid,
      .footer-grid {
        grid-template-columns: 1fr;
      }

      .pharmacist-card {
        grid-template-columns: 1fr;
        justify-items: start;
      }

      .pharmacist-photo {
        width: 140px;
      }

      .dl-grid {
        grid-template-columns: 1fr;
        gap: 4px;
      }

      .dl-grid dd {
        margin-bottom: 12px;
      }

      .hero-facts {
        grid-template-columns: 1fr 1fr;
      }

      .hero-caption {
        position: static;
        border: 0;
        border-top: 1px solid var(--line-hair);
        border-radius: 0;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
      }
    }

    /* Proposal watermark (only rendered when $proposal_watermark is true) */
    .proposal-watermark {
      position: fixed;
      inset: 0;
      z-index: 90;
      pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='420' height='260' viewBox='0 0 420 260'%3E%3Cg transform='translate(210 130) rotate(-26)'%3E%3Ctext x='0' y='-6' text-anchor='middle' font-family='system-ui, -apple-system, sans-serif' font-size='20' font-weight='700' fill='%230B4F3E' fill-opacity='0.11' letter-spacing='2'%3EDUMMY WEBSITE%3C/text%3E%3Ctext x='0' y='18' text-anchor='middle' font-family='system-ui, -apple-system, sans-serif' font-size='14' font-weight='600' fill='%230B4F3E' fill-opacity='0.10' letter-spacing='1.5'%3EFOR PROPOSAL ONLY%3C/text%3E%3C/g%3E%3C/svg%3E");
      background-repeat: repeat;
    }

    .proposal-badge {
      position: fixed;
      left: 50%;
      bottom: 14px;
      transform: translateX(-50%);
      z-index: 95;
      background: rgba(19, 32, 28, 0.92);
      color: #FFFFFF;
      font-size: 0.79rem;
      font-weight: 600;
      padding: 7px 16px;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, 0.16);
      white-space: nowrap;
      pointer-events: none;
      letter-spacing: 0.01em;
    }

    @media (max-width: 520px) {
      .proposal-badge {
        font-size: 0.72rem;
        padding: 6px 12px;
        max-width: calc(100vw - 24px);
        white-space: normal;
        text-align: center;
      }
    }

    @media print {
      body * { visibility: hidden; }
      #counter, #counter * { visibility: visible; }
      #counter {
        position: fixed;
        inset: 0;
        border: 0;
        padding: 48px 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
      }
      #counter button { display: none; }
    }
  </style>
</head>
<body>
  @if(!empty($proposal_watermark))
    <div class="proposal-watermark" aria-hidden="true"></div>
    <div class="proposal-badge" role="note">Dummy website for proposal only — sample data shown</div>
  @endif
  <div class="utility-bar">
    <div class="wrap">
      <div class="utility-group">
        <span class="utility-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          Open {{ $hours }}
        </span>
        <span class="utility-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
          Licensed pharmacy ({{ $licences[0]['type'] ?? 'Retail' }})
        </span>
      </div>
      <div class="utility-group">
        <a class="utility-item" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.63 2.63a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.45-1.2a2 2 0 0 1 2.11-.45c.85.3 1.73.51 2.63.63A2 2 0 0 1 22 16.92z"/></svg>
          {{ $phone }}
        </a>
      </div>
    </div>
  </div>

  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="#top">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        </span>
        <span class="brand-text">
          <strong>{{ $name }}</strong>
          <span>{{ $tagline }}</span>
        </span>
      </a>

      <nav class="main-nav" id="mainNav" aria-label="Primary navigation">
        <a href="#services">Services</a>
        <a href="#stock">Medicine prices</a>
        <a href="#licence">Drug licence</a>
        <a href="#pharmacist">Pharmacist</a>
        <a href="#contact">Visit us</a>
      </nav>

      <div class="header-actions">
        <a class="btn btn-primary btn-sm" href="#prescription">Request medicines</a>
        <button class="menu-toggle" id="menuToggle" type="button" aria-expanded="false" aria-controls="mainNav" aria-label="Toggle navigation menu">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main id="top">
    <!-- Hero -->
    <section class="hero">
      <div class="wrap hero-grid">
        <div class="hero-copy">
          <h1>{{ $hero_title }}</h1>
          <p class="hero-lead">{{ $hero_lead }}</p>
          <div class="hero-cta-row">
            <a class="btn btn-primary" href="#stock">Search stock and MRP</a>
            <a class="btn btn-secondary" href="#licence">Verify drug licence</a>
          </div>
          <div class="hero-facts">
            <div class="hero-fact">
              <strong>{{ $inStockCount }} / {{ $totalCount }}</strong>
              <span>Listed items in stock</span>
            </div>
            <div class="hero-fact">
              <strong>{{ $updated_on }}</strong>
              <span>Price list updated</span>
            </div>
            <div class="hero-fact">
              <strong>{{ $registration }}</strong>
              <span>Pharmacist reg. no.</span>
            </div>
          </div>
        </div>

        <figure class="hero-media" style="margin:0;">
          <img src="{{ asset($hero_image) }}" alt="Bright interior of {{ $name }} with neatly organized pharmacy shelves and dispensing counter">
          <figcaption class="hero-caption">
            <div>
              <strong>{{ $licences[0]['number'] ?? '' }}</strong>
              <span>Valid through {{ $licences[0]['valid_till'] ?? '' }}</span>
            </div>
            <span>{{ $delivery_note }}</span>
          </figcaption>
        </figure>
      </div>
    </section>

    <!-- Services -->
    <section class="section section-surface" id="services">
      <div class="wrap">
        <div class="section-head">
          <div>
            <h2>Care and services at the counter</h2>
            <p>Every order is handled in person by a registered pharmacist with clear billing and temperature-controlled storage.</p>
          </div>
        </div>

        <div class="services-grid">
          @foreach($services as $service)
            <article class="service-item">
              <div class="service-photo">
                <img src="{{ asset($service['image']) }}" alt="{{ $service['alt'] }}" loading="lazy">
              </div>
              <div>
                <h3>{{ $service['title'] }}</h3>
                <p>{{ $service['text'] }}</p>
              </div>
            </article>
          @endforeach

          <aside class="service-callout">
            <div>
              <h3>Need a refill or a quick stock check?</h3>
              <p>Send your medicine list before visiting so we can pack your order and confirm availability right away.</p>
              <ul class="callout-list">
                <li>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                  Original sealed packs and printed GST bill
                </li>
                <li>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                  Prescription checked before dispensing
                </li>
                <li>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                  Generic substitutes explained on request
                </li>
              </ul>
            </div>
            <a class="btn btn-secondary" href="#prescription">Send medicine enquiry</a>
          </aside>
        </div>
      </div>
    </section>

    <!-- Medicine catalog -->
    <section class="section" id="stock">
      <div class="wrap">
        <div class="section-head">
          <div>
            <h2>Available medicine stock list</h2>
            <p>Last updated on <strong>{{ $updated_on }}</strong> ({{ $update_schedule }}). Prices are in Indian rupees (₹) per pack inclusive of applicable taxes.</p>
          </div>
          @if(!empty($stock_report_url))
            <a class="btn btn-secondary btn-sm" href="{{ $stock_report_url }}" target="_blank" rel="noopener">Download stock report (PDF / Excel)</a>
          @endif
        </div>

        <div class="catalog-controls">
          <div class="search-row">
            <div class="search-field">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
              <input id="search" type="search" placeholder="Search by brand name, generic salt, or category" aria-label="Search medicines">
            </div>
            <label class="stock-toggle">
              <input id="onlyInStock" type="checkbox">
              In stock only
            </label>
          </div>

          <div class="chip-row" role="group" aria-label="Filter medicines by category">
            <button type="button" class="chip" data-category="all" aria-pressed="true">All categories</button>
            @foreach($categories as $category)
              <button type="button" class="chip" data-category="{{ $category }}" aria-pressed="false">{{ $category }}</button>
            @endforeach
          </div>
        </div>

        <div class="table-card">
          <div class="table-scroll">
            <table id="stockTable">
              <thead>
                <tr>
                  <th>S. No.</th>
                  <th>Brand name</th>
                  <th>Generic / salt name</th>
                  <th>Manufacturer</th>
                  <th>Dosage form / pack size</th>
                  <th>MRP (₹)</th>
                  @if($hospital)<th>PTR (₹)</th><th>PTC (₹)</th>@endif
                  <th>Availability status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($medicines as $idx => $med)
                  @php
                    [$brand, $generic, $maker, $pack, $mrp, $ptr, $ptc, $available] = $med;
                    $category = $med[8] ?? 'General';
                  @endphp
                  <tr data-category="{{ $category }}" data-stock="{{ $available ? 'in' : 'out' }}">
                    <td class="price-cell">{{ $idx + 1 }}</td>
                    <td class="med-brand">{{ $brand }}</td>
                    <td class="med-generic">{{ $generic }}</td>
                    <td>{{ $maker }}</td>
                    <td>{{ $pack }}</td>
                    <td class="price-cell">{{ number_format($mrp, 2) }}</td>
                    @if($hospital)
                      <td class="price-cell">{{ number_format($ptr, 2) }}</td>
                      <td class="price-cell">{{ number_format($ptc, 2) }}</td>
                    @endif
                    <td>
                      <span class="status-pill {{ $available ? 'status-in' : 'status-out' }}">
                        <span class="status-dot" aria-hidden="true"></span>
                        {{ $available ? 'In Stock' : 'Out of Stock' }}
                      </span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="table-empty" id="emptyState" hidden>
            No medicines match that filter. Clear the search box or switch back to all categories.
          </div>
        </div>

        <div class="catalog-foot">
          <span id="resultCount">Showing {{ $totalCount }} of {{ $totalCount }} medicines.</span>
          <span>Prescription medicines are dispensed only against a valid doctor prescription.</span>
        </div>
      </div>
    </section>

    <!-- Drug licence & pharmacist -->
    <section class="section section-soft" id="licence">
      <div class="wrap credentials-grid">
        <div class="certificate-frame">
          <h2>Store &amp; license information</h2>
          <p class="sub">Publicly viewable with no login required, matching our Form 20 &amp; Form 21 licenses.</p>
          <dl class="dl-grid">
            <dt>Store / firm name</dt>
            <dd>{{ $name }}</dd>
            <dt>Proprietor / partner name(s)</dt>
            <dd>{{ $holder }}</dd>
            <dt>Licensed premises address</dt>
            <dd>{{ $address }}</dd>
            <dt>Contact number</dt>
            <dd>{{ $phone }}</dd>
            @foreach($licences as $l)
              @if(!empty($l['number']))
                <dt>{{ $l['type'] }}</dt>
                <dd>{{ $l['number'] }}@if(!empty($l['valid_till'])) | Valid up to: {{ $l['valid_till'] }}@endif</dd>
              @endif
            @endforeach
            @if($gstin)
              <dt>GSTIN</dt>
              <dd>{{ $gstin }}</dd>
            @endif
          </dl>
        </div>

        <article class="pharmacist-card" id="pharmacist">
          <img class="pharmacist-photo" src="{{ asset($photo) }}" alt="Photograph of registered pharmacist {{ $pharmacist }}" loading="lazy">
          <div class="pharmacist-info">
            <h2>{{ $pharmacist }}</h2>
            <p class="pharmacist-role">{{ $qualification }}</p>
            <div class="pharmacist-reg">UPSPC Reg. No.: {{ $registration }}</div>
            @if(!empty($registration_valid_till))
              <p style="margin:0 0 12px;font-size:0.88rem;color:var(--ink-primary);font-weight:600;font-variant-numeric:tabular-nums;">Registration valid up to: {{ $registration_valid_till }}</p>
            @endif
            <p>{{ $pharmacist_note }}</p>
          </div>
        </article>
      </div>
    </section>

    <!-- Prescription enquiry -->
    <section class="section" id="prescription">
      <div class="wrap rx-grid">
        <div>
          <h2 style="font-family:var(--font-serif);font-size:clamp(1.75rem,3vw,2.35rem);margin:0 0 10px;line-height:1.18;">Request a prescription refill</h2>
          <p style="margin:0;color:var(--ink-muted);max-width:46ch;">Reserve your medicines ahead of time. Carry the original prescription when collecting scheduled medicines from the counter.</p>
          <ol class="rx-steps">
            <li>
              <span class="step-num">1</span>
              <div>
                <strong>Share your medicine list</strong>
                <span>Enter the names from your prescription or attach a clear photo reference.</span>
              </div>
            </li>
            <li>
              <span class="step-num">2</span>
              <div>
                <strong>Pharmacist verifies stock and bill</strong>
                <span>We confirm availability, exact MRP total, and ready time by phone.</span>
              </div>
            </li>
            <li>
              <span class="step-num">3</span>
              <div>
                <strong>Pick up at the counter</strong>
                <span>Collect your packed order with a printed bill in minutes.</span>
              </div>
            </li>
          </ol>
        </div>

        <div class="rx-form-card">
          <form id="rxForm" novalidate>
            <div class="form-grid">
              <div class="field">
                <label for="rxName">Your name</label>
                <input id="rxName" name="name" type="text" autocomplete="name" placeholder="Full name" required>
              </div>
              <div class="field">
                <label for="rxPhone">Mobile number</label>
                <input id="rxPhone" name="phone" type="tel" autocomplete="tel" placeholder="+91 98765 43210" required>
              </div>
              <div class="field field-full">
                <label for="rxNotes">Medicines needed</label>
                <textarea id="rxNotes" name="notes" placeholder="Example: Demo-Para 500 (2 strips), Demo-ORS (4 sachets)" required></textarea>
              </div>
              <div class="field field-full">
                <label for="rxFile">Prescription photo (optional)</label>
                <input id="rxFile" name="prescription" type="file" accept="image/*,.pdf">
              </div>
            </div>
            <div style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap;">
              <button type="submit" class="btn btn-primary">Prepare enquiry</button>
              @if($whatsapp)
                <a class="btn btn-secondary" href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hello '.$name.', I would like to check medicine availability.') }}" target="_blank" rel="noopener">Message on WhatsApp</a>
              @endif
            </div>
            <p class="form-note">For demonstration, this form summarizes your enquiry on screen. Bring your original prescription to the store for scheduled medicines.</p>
            <div class="form-feedback" id="rxFeedback" role="status" aria-live="polite" hidden></div>
          </form>
        </div>
      </div>
    </section>

    <!-- Visit & Counter QR -->
    <section class="section section-surface" id="contact">
      <div class="wrap visit-grid">
        <div class="visit-panel">
          <h2>Visit our licensed premises</h2>
          <dl class="dl-grid">
            <dt>Address</dt>
            <dd>{{ $address }}</dd>
            <dt>Phone</dt>
            <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></dd>
            <dt>Email</dt>
            <dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd>
            <dt>Opening hours</dt>
            <dd>{{ $hours }}</dd>
          </dl>
          <div class="visit-actions">
            <a class="btn btn-primary" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($name.', '.$address) }}" target="_blank" rel="noopener">Open in Google Maps</a>
            <a class="btn btn-secondary" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">Call the counter</a>
          </div>
        </div>

        <aside class="qr-panel" id="counter">
          <h2>{{ $name }}</h2>
          <p>{{ $counter_qr_notice }}</p>
          <div id="qr" aria-label="QR code linking to {{ $website }}"></div>
          <p class="qr-url">{{ $website }}</p>
          <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">Print A4 counter notice</button>
        </aside>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-grid">
        <div>
          <h3>{{ $name }}</h3>
          <p style="margin:0 0 10px;max-width:44ch;">{{ $address }}</p>
          <p style="margin:0;">{{ $hours }}</p>
        </div>
        <div>
          <h3>Quick links</h3>
          <ul>
            <li><a href="#services">Services</a></li>
            <li><a href="#stock">Medicine stock and prices</a></li>
            <li><a href="#licence">Drug licence</a></li>
            <li><a href="#pharmacist">Appointed pharmacist</a></li>
          </ul>
        </div>
        <div>
          <h3>Contact</h3>
          <ul>
            <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>
            <li><a href="mailto:{{ $email }}">{{ $email }}</a></li>
            <li><a href="#prescription">Request medicines</a></li>
            <li><a href="#counter">Counter QR code</a></li>
            <li><a href="{{ route('admin.login') }}">Owner login</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} {{ $name }}. All rights reserved.</span>
        <span>Licence holder: {{ $holder }}</span>
      </div>
    </div>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script>
    (function () {
      // Mobile nav toggle
      var menuToggle = document.getElementById('menuToggle');
      var mainNav = document.getElementById('mainNav');
      if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function () {
          var open = mainNav.classList.toggle('is-open');
          menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        mainNav.querySelectorAll('a').forEach(function (link) {
          link.addEventListener('click', function () {
            mainNav.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
          });
        });
      }

      // Medicine search, category filter & stock filter
      var searchInput = document.getElementById('search');
      var onlyInStock = document.getElementById('onlyInStock');
      var chips = Array.prototype.slice.call(document.querySelectorAll('.chip[data-category]'));
      var rows = Array.prototype.slice.call(document.querySelectorAll('#stockTable tbody tr'));
      var emptyState = document.getElementById('emptyState');
      var resultCount = document.getElementById('resultCount');
      var activeCategory = 'all';

      function applyFilters() {
        var q = (searchInput.value || '').trim().toLowerCase();
        var stockOnly = onlyInStock.checked;
        var visible = 0;

        rows.forEach(function (row) {
          var matchesText = !q || row.textContent.toLowerCase().includes(q);
          var matchesCat = activeCategory === 'all' || row.getAttribute('data-category') === activeCategory;
          var matchesStock = !stockOnly || row.getAttribute('data-stock') === 'in';
          var show = matchesText && matchesCat && matchesStock;
          row.hidden = !show;
          if (show) visible += 1;
        });

        emptyState.hidden = visible !== 0;
        resultCount.textContent = 'Showing ' + visible + ' of ' + rows.length + ' medicines.';
      }

      if (searchInput && onlyInStock) {
        searchInput.addEventListener('input', applyFilters);
        onlyInStock.addEventListener('change', applyFilters);
        chips.forEach(function (chip) {
          chip.addEventListener('click', function () {
            activeCategory = chip.getAttribute('data-category');
            chips.forEach(function (c) {
              c.setAttribute('aria-pressed', c === chip ? 'true' : 'false');
            });
            applyFilters();
          });
        });
      }

      // Prescription enquiry form
      var rxForm = document.getElementById('rxForm');
      var rxFeedback = document.getElementById('rxFeedback');
      if (rxForm && rxFeedback) {
        rxForm.addEventListener('submit', function (e) {
          e.preventDefault();
          var name = document.getElementById('rxName').value.trim();
          var phone = document.getElementById('rxPhone').value.trim();
          var notes = document.getElementById('rxNotes').value.trim();

          if (!name || !phone || !notes) {
            rxFeedback.hidden = false;
            rxFeedback.textContent = 'Please enter your name, mobile number, and the medicines you need before preparing the enquiry.';
            return;
          }

          rxFeedback.hidden = false;
          rxFeedback.textContent = 'Enquiry prepared for ' + name + ' (' + phone + '). Please call {{ $phone }} or show this list at the counter along with your prescription: ' + notes;
        });
      }

      // Counter QR code
      if (window.QRCode) {
        new QRCode(document.getElementById('qr'), {
          text: @json($website),
          width: 180,
          height: 180,
          colorDark: '#0B4F3E',
          colorLight: '#FFFFFF'
        });
      }
    })();
  </script>
</body>
</html>
