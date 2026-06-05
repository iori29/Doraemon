<link href="https://fonts.googleapis.com/css2?family=Chewy&family=Roboto:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    :root {
        --dora-blue:    #007dc4;
        --dora-lblue:   #1ca9e6;
        --dora-yellow:  #ffde00;
        --dora-red:     #e8192c;
        --dora-white:   #ffffff;
        --dora-bg:      #e8f4fb;
        --dora-card:    #ffffff;
        --dora-dark:    #1a3a52;
        --dora-text:    #454545;
        --dora-muted:   #7a9ab5;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Nunito', sans-serif;
        background: radial-gradient(circle at top left, rgba(255,222,0,0.20), transparent 32%), radial-gradient(circle at bottom right, rgba(28,169,230,0.25), transparent 35%), var(--dora-bg);
        min-height: 100vh;
    }

    /* ── NAV ── */
    nav {
        background: var(--dora-blue);
        padding: 0.8rem 2rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.2);
        position: sticky; top: 0; z-index: 1000;
        border-bottom: 4px solid var(--dora-yellow);
    }
    .nav-inner {
        max-width: 1200px; margin: 0 auto;
        display: flex; align-items: center; justify-content: space-between;
    }
    .nav-brand { display: flex; align-items: center; gap: 1rem; }
    .nav-brand img { height: 48px; filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3)); }
    .nav-title {
        font-family: 'Chewy', cursive; font-size: 1.5rem;
        color: var(--dora-white); letter-spacing: 1px; line-height: 1.1;
    }
    .nav-title span { display: block; font-size: 0.7rem; letter-spacing: 3px; color: var(--dora-yellow); font-family: 'Nunito', sans-serif; font-weight: 700; }
    .nav-user { display: flex; align-items: center; gap: 0.8rem; }
    .username-badge {
        background: rgba(255,222,0,0.2); border: 1.5px solid var(--dora-yellow);
        padding: 0.3rem 0.8rem; border-radius: 20px;
        font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.85rem;
        color: var(--dora-yellow);
    }

    /* ── BUTTONS ── */
    .btn-dora {
        font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.88rem;
        padding: 0.5rem 1.2rem; border: 2px solid var(--dora-blue);
        background: var(--dora-blue); color: white; border-radius: 20px;
        cursor: pointer; transition: all 0.2s;
        display: inline-flex; align-items: center; gap: 0.4rem;
        text-decoration: none;
    }
    .btn-dora:hover { background: var(--dora-dark); border-color: var(--dora-dark); color: white; transform: translateY(-1px); }
    .btn-dora.outline { background: transparent; color: var(--dora-blue); }
    .btn-dora.outline:hover { background: var(--dora-blue); color: white; }
    .btn-dora.danger { border-color: var(--dora-red); background: var(--dora-red); color: white; }
    .btn-dora.danger:hover { background: #b5111f; border-color: #b5111f; color: white; }
    .btn-dora.success { border-color: #22bb66; background: #22bb66; color: white; }
    .btn-dora.success:hover { background: #179950; border-color: #179950; color: white; }
    .btn-dora.yellow { border-color: var(--dora-yellow); background: var(--dora-yellow); color: var(--dora-dark); }
    .btn-dora.yellow:hover { background: #e6c800; border-color: #e6c800; color: var(--dora-dark); }

    /* ── LAYOUT ── */
    .main-wrap { max-width: 1200px; margin: 0 auto; padding: 2rem; }
    .dashboard-wrap { display: flex; min-height: calc(100vh - 80px); max-width: 1200px; margin: 2rem auto; gap: 1.5rem; padding: 0 2rem; }

    /* ── SIDEBAR ── */
    .sidebar {
        width: 210px; flex-shrink: 0;
        background: var(--dora-card);
        border: 2px solid rgba(0,125,196,0.15);
        border-radius: 16px; padding: 1.5rem 0;
        display: flex; flex-direction: column; gap: 0.2rem;
        height: fit-content;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    .sidebar-label {
        font-family: 'Nunito', sans-serif; font-weight: 800;
        font-size: 0.65rem; letter-spacing: 2px; color: var(--dora-muted);
        padding: 0 1.2rem; margin: 0.5rem 0 0.3rem;
        text-transform: uppercase;
    }
    .sidebar-link {
        display: flex; align-items: center; gap: 0.6rem;
        padding: 0.65rem 1.2rem;
        font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 0.88rem;
        color: var(--dora-text); text-decoration: none;
        border-left: 3px solid transparent; transition: all 0.15s;
    }
    .sidebar-link:hover { color: var(--dora-blue); background: rgba(0,125,196,0.07); border-left-color: var(--dora-blue); }
    .sidebar-link.active { color: var(--dora-blue); background: rgba(0,125,196,0.1); border-left-color: var(--dora-blue); font-weight: 800; }
    .sidebar-link.logout { color: var(--dora-red); }
    .sidebar-link.logout:hover { background: rgba(232,25,44,0.07); border-left-color: var(--dora-red); color: var(--dora-red); }
    .sidebar-divider { border: none; border-top: 1.5px solid rgba(0,125,196,0.1); margin: 0.3rem 1rem; }

    /* ── DASH MAIN ── */
    .dash-main { flex: 1; display: flex; flex-direction: column; gap: 1.2rem; }

    /* ── PAGE HEADER ── */
    .page-header { margin-bottom: 1.5rem; }
    .page-header h1 {
        font-family: 'Chewy', cursive; font-size: 2.5rem;
        color: var(--dora-blue); letter-spacing: 1px;
    }
    .page-header .sub {
        font-weight: 700; color: var(--dora-muted);
        font-size: 0.88rem; margin-top: 0.2rem;
    }
    .divider {
        height: 3px; border-radius: 2px;
        background: linear-gradient(90deg, var(--dora-blue), var(--dora-yellow), transparent);
        margin-top: 0.8rem;
    }

    /* ── TOP TABS (stat cards) ── */
    .top-tabs { display: flex; gap: 1rem; }
    .top-tab {
        flex: 1; background: var(--dora-card);
        border: 2px solid rgba(0,125,196,0.15); border-radius: 16px;
        padding: 1.2rem; text-align: center; text-decoration: none;
        transition: all 0.2s; cursor: pointer;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    .top-tab:hover { border-color: var(--dora-blue); transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,125,196,0.2); }
    .top-tab .tab-icon { font-size: 1.8rem; }
    .top-tab .tab-name { font-weight: 800; font-size: 0.7rem; letter-spacing: 1px; color: var(--dora-muted); margin-top: 0.3rem; text-transform: uppercase; }
    .top-tab .tab-count { font-family: 'Chewy', cursive; font-size: 2rem; color: var(--dora-blue); }

    /* ── DASH PANEL ── */
    .dash-panel {
        background: var(--dora-card); border: 2px solid rgba(0,125,196,0.12);
        border-radius: 16px; padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    .dash-panel h2 {
        font-family: 'Chewy', cursive; font-size: 1.4rem;
        color: var(--dora-blue); letter-spacing: 1px;
        margin-bottom: 1rem; border-bottom: 2px solid rgba(0,125,196,0.1);
        padding-bottom: 0.6rem;
    }

    /* ── QUICK ACTIONS ── */
    .quick-actions { display: flex; flex-direction: column; gap: 0.6rem; }
    .qa-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 0.7rem 1rem;
        background: rgba(0,125,196,0.04); border: 1.5px solid rgba(0,125,196,0.1);
        border-radius: 10px; transition: background 0.15s;
    }
    .qa-row:hover { background: rgba(0,125,196,0.08); }
    .qa-label { display: flex; align-items: center; gap: 0.6rem; font-weight: 700; color: var(--dora-text); font-size: 0.9rem; }
    .qa-btns { display: flex; gap: 0.5rem; }
    .qa-btn {
        font-weight: 800; font-size: 0.75rem; padding: 0.3rem 0.8rem;
        border: 1.5px solid; border-radius: 20px; text-decoration: none; transition: all 0.15s;
        display: inline-flex; align-items: center; gap: 0.3rem;
    }
    .qa-btn.view { border-color: var(--dora-blue); color: var(--dora-blue); }
    .qa-btn.view:hover { background: var(--dora-blue); color: white; }
    .qa-btn.add { border-color: #22bb66; color: #22bb66; }
    .qa-btn.add:hover { background: #22bb66; color: white; }

    /* ── ACTION BAR ── */
    .action-bar { display: flex; gap: 0.75rem; margin-bottom: 1.2rem; flex-wrap: wrap; align-items: center; }

    /* ── TABLE ── */
    .table-wrapper {
        background: var(--dora-card); border: 2px solid rgba(0,125,196,0.1);
        border-radius: 16px; overflow-x: auto; overflow-y: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: linear-gradient(90deg, var(--dora-blue), var(--dora-lblue)); }
    thead th {
        font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 0.82rem;
        letter-spacing: 1px; color: white;
        padding: 1rem 1.2rem; text-align: left; white-space: nowrap; text-transform: uppercase;
    }
    tbody tr { border-bottom: 1.5px solid rgba(0,125,196,0.07); transition: background 0.1s; }
    tbody tr:hover { background: rgba(0,125,196,0.04); }
    tbody tr:last-child { border-bottom: none; }
    tbody td { padding: 0.85rem 1.2rem; font-size: 0.9rem; color: var(--dora-text); }
    .id-col { color: var(--dora-blue); font-weight: 800; }
    .badge-year {
        background: rgba(0,125,196,0.1); border: 1.5px solid rgba(0,125,196,0.25);
        color: var(--dora-blue); padding: 0.15rem 0.6rem; border-radius: 20px;
        font-weight: 800; font-size: 0.78rem;
    }
    .actions-cell { display: flex; gap: 0.4rem; }
    .action-btn {
        font-weight: 800; font-size: 0.75rem; padding: 0.3rem 0.7rem;
        border: 1.5px solid; border-radius: 20px; cursor: pointer;
        background: transparent; transition: all 0.15s; text-decoration: none;
        display: inline-block;
    }
    .action-btn.edit { border-color: var(--dora-blue); color: var(--dora-blue); }
    .action-btn.edit:hover { background: var(--dora-blue); color: white; }
    .action-btn.del  { border-color: var(--dora-red); color: var(--dora-red); }
    .action-btn.del:hover  { background: var(--dora-red); color: white; }
    .empty-state { text-align: center; padding: 3rem; color: var(--dora-muted); font-weight: 700; letter-spacing: 1px; }

    /* ── FORMS ── */
    .form-card {
        background: var(--dora-card); border: 2px solid rgba(0,125,196,0.15);
        border-top: 4px solid var(--dora-blue); border-radius: 0 0 16px 16px;
        padding: 2rem; box-shadow: 0 8px 32px rgba(0,0,0,0.08);
    }
    .form-group { margin-bottom: 1.2rem; }
    .form-group label {
        display: block; font-weight: 800; color: var(--dora-dark);
        font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 0.4rem; text-transform: uppercase;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%; background: #f4f8fb;
        border: 2px solid rgba(0,125,196,0.2); color: var(--dora-text);
        padding: 0.7rem 1rem; font-family: 'Nunito', sans-serif; font-weight: 600;
        font-size: 0.95rem; border-radius: 10px; outline: none; transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus { border-color: var(--dora-blue); box-shadow: 0 0 0 3px rgba(0,125,196,0.12); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-actions { display: flex; gap: 1rem; margin-top: 1.5rem; }
    .form-actions .btn-dora { flex: 1; justify-content: center; padding: 0.8rem; font-size: 1rem; }

    /* ── IMAGE PICKER ── */
    .img-picker-box {
        display: flex; gap: 1.2rem; align-items: flex-start;
        background: #f4f8fb; border: 2px solid rgba(0,125,196,0.15);
        border-radius: 12px; padding: 1rem; margin-top: 0.4rem;
    }
    .img-preview-wrap {
        width: 130px; height: 130px; flex-shrink: 0;
        border: 2px dashed rgba(0,125,196,0.3); border-radius: 10px;
        overflow: hidden; display: flex; align-items: center;
        justify-content: center; background: white;
    }
    .img-preview { width: 100%; height: 100%; object-fit: cover; display: block; }
    .img-preview-placeholder { text-align: center; color: var(--dora-muted); font-size: 0.72rem; letter-spacing: 1px; padding: 0.5rem; }
    .img-preview-placeholder span { font-size: 2rem; display: block; margin-bottom: 0.3rem; }
    .img-picker-controls { flex: 1; display: flex; flex-direction: column; gap: 0.5rem; justify-content: center; }
    .img-current-name { font-size: 0.78rem; color: var(--dora-muted); word-break: break-all; }
    .img-upload-btn { font-size: 0.82rem !important; align-self: flex-start; }

    /* ── AUTH ── */
    .auth-wrap {
        min-height: 100vh; display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #1ca9e6 0%, #007dc4 100%);
        padding: 2rem;
    }
    .auth-card {
        width: 440px; background: white;
        border-radius: 20px; padding: 2.5rem;
        box-shadow: 0 24px 64px rgba(0,0,0,0.2);
    }
    .auth-logo { text-align: center; margin-bottom: 1.8rem; }
    .auth-logo img { height: 64px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2)); }
    .auth-logo h2 { font-family: 'Chewy', cursive; font-size: 1.8rem; color: var(--dora-blue); margin-top: 0.5rem; letter-spacing: 1px; }
    .auth-logo p { color: var(--dora-muted); font-size: 0.85rem; font-weight: 600; }

    /* ── ALERTS ── */
    .alert { padding: 0.8rem 1.2rem; border-radius: 10px; margin-bottom: 1.2rem; font-weight: 700; font-size: 0.88rem; }
    .alert-success { background: #eafaf1; border: 1.5px solid #22bb66; color: #179950; }
    .alert-danger  { background: #fff0f2; border: 1.5px solid var(--dora-red); color: #b5111f; }
    .alert-info    { background: #e8f4fb; border: 1.5px solid var(--dora-blue); color: var(--dora-blue); }

    /* ── WELCOME ── */
    .welcome-text { color: var(--dora-text); line-height: 1.8; font-size: 0.95rem; }
    .welcome-text strong { color: var(--dora-blue); font-weight: 800; }



    /* ── EXTRA DORAEMON POLISH ── */
    .dash-panel, .form-card, .sidebar, .top-tab, .table-wrapper {
        backdrop-filter: blur(4px);
    }
    .dash-panel, .form-card {
        position: relative;
        overflow: hidden;
    }
    .dash-panel::before, .form-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--dora-blue), var(--dora-yellow), var(--dora-red));
    }
    .table-wrapper table { min-width: 760px; }
    .img-picker-box:hover {
        border-color: rgba(0,125,196,0.35);
        box-shadow: 0 8px 22px rgba(0,125,196,0.08);
    }

    /* ── RESPONSIVE ── */
    @media(max-width:768px){
        .dashboard-wrap { flex-direction: column; padding: 0 1rem; }
        .sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; padding: 1rem; }
        .top-tabs { flex-wrap: wrap; }
        .top-tab { min-width: 120px; }
        .form-row { grid-template-columns: 1fr; }
        .page-header h1 { font-size: 1.8rem; }
    }
</style>