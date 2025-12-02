<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
auth_require();
$user = auth_user();
$role = strtolower((string)($user['role'] ?? ''));
if (!$user || ($role !== 'admin' && $role !== 'window')){
    header('Location: landing.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>iQueue DLSP - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
      :root{ --green:#0A3C2E; --paper:#EEE7CA; --panel:#80928B; }
      body.admin{
        background: url('assets/images/university-entrance.png');
        background-size: cover; background-position:center center; background-attachment:fixed; background-repeat:no-repeat; min-height:100vh; margin:0;
        font-family: "Crimson Text", serif; color: var(--green);
      }
      .hero-grad{ position:fixed; inset:0; pointer-events:none; background:linear-gradient(180deg, rgba(5,31,24,0.90) 0%, rgba(5,31,24,0.70) 32%, rgba(5,31,24,0.10) 70%); }
      .container{ max-width:1150px; margin:0 auto; padding:18px 24px 28px; position:relative; }
      /* Header */
      .top{ display:grid; grid-template-columns:auto 1fr auto; align-items:center; column-gap:16px; }
      .brand{ display:flex; align-items:center; gap:12px; color:#e9f3f0; }
      .brand .logo{ width:54px; height:54px; border-radius:50%; object-fit:cover; background:transparent; clip-path:circle(50%);
        box-shadow: 0 0 0 3px #ffffff, 0 0 0 5px var(--green), 0 2px 6px rgba(0,0,0,.28);
      }
      .brand h1{ margin:0; font-family:"Playfair Display","Times New Roman",serif; font-size:30px; font-weight:800; color:#e9f3f0; text-shadow:0 2px 6px rgba(0,0,0,.35); }
      .brand .muted{ margin-top:4px; color:#b9c7cf; text-shadow:0 1px 3px rgba(0,0,0,.28); }
      .avatar{ width:64px; height:64px; border-radius:50%; background:#e0f0e4; border:2px solid #111827; box-shadow:0 10px 22px rgba(0,0,0,.45); display:flex; align-items:center; justify-content:center; color:#0A3C2E; }
      .avatar::before{ content:""; width:32px; height:32px; border-radius:50%; border:3px solid #0A3C2E; box-shadow:0 3px 8px rgba(0,0,0,.35); }

      /* Main layout */
      .grid{ display:grid; grid-template-columns:1.05fr 1fr; gap:28px; margin-top:22px; }
      .card{ background:var(--paper); border:2px solid var(--green); border-radius:32px; box-shadow:0 24px 46px rgba(0,0,0,.45); padding:16px 18px 18px; }
      .card h3{ margin:0 0 10px 0; font-family:"Playfair Display","Times New Roman",serif; font-size:20px; color:#0A3C2E; }

      /* Controls card */
      .controls-card{ padding:18px 22px 20px; }
      .controls-body{ display:grid; grid-template-columns:1.1fr 0.9fr; gap:18px; align-items:stretch; }
      .now-panel{ background:#e1e9e3; border-radius:24px; border:1px solid #cddbd4; padding:12px 10px 18px; box-shadow: inset 0 1px 0 rgba(255,255,255,0.85), 0 14px 26px rgba(0,0,0,0.25); display:flex; flex-direction:column; align-items:center; justify-content:center; }
      .now-label{ font-size:13px; color:#374151; margin-bottom:6px; }
      .now-code{ font-family:system-ui,-apple-system, Segoe UI, Roboto, Arial, sans-serif; font-size:46px; font-weight:900; letter-spacing:3px; color:#0b3b2d; text-align:center; }

      .controls-buttons{ display:flex; flex-direction:column; gap:8px; align-self:stretch; }
      .ctrl-btn{ border:none; border-radius:999px; padding:8px 16px; background:#E0F0E4; color:#0A3C2E; font-weight:700; cursor:pointer; box-shadow:0 6px 14px rgba(0,0,0,0.28); text-align:left; display:flex; align-items:center; justify-content:center; }
      .ctrl-btn.primary{ background:#0A3C2E; color:#F9FAFB; }
      .ctrl-btn span{ flex:1; text-align:center; }

      .serving-footer{ margin-top:14px; display:flex; align-items:center; justify-content:space-between; padding:6px 12px 0; font-size:14px; color:#111827; }
      .serving-label{ font-weight:600; }
      .serving-timer{ font-family:system-ui,-apple-system, Segoe UI, Roboto, Arial, sans-serif; padding:6px 18px; border-radius:999px; background:#d8e4d6; border:1px solid #0A3C2E; box-shadow:inset 0 1px 0 rgba(255,255,255,0.9), 0 4px 10px rgba(0,0,0,0.25); }

      /* Queue list */
      .queue-item{ display:flex; align-items:center; justify-content:space-between; padding:10px 10px; border-radius:16px; background:#f5eed6; border:1px solid #e6dcc1; box-shadow: inset 0 1px 0 rgba(255,255,255,.85), 0 6px 14px rgba(0,0,0,.08); margin-bottom:8px; }
      .meta{ font-size:12px; color:#64748b }
      .badge{ display:inline-block; border-radius:999px; padding:4px 8px; font-weight:700; }
      .badge.waiting{ background:#e7f3ef; color:#0b3b2d; border:1px solid #cddbd4; }
      .badge.hold{ background:#fff6d6; color:#6b4e16; border:1px solid #eadfb0; }
      .actions{ display:flex; gap:6px; align-items:center; }
      .hold-btn,.complete-btn{ background:#0A3C2E; color:#fff; border:none; border-radius:999px; padding:6px 14px; font-weight:700; box-shadow:0 6px 14px rgba(0,0,0,.2); font-size:13px; }

      @media (max-width: 900px){ .grid{ grid-template-columns:1fr; } }
    </style>
</head>
<body class="admin">
    <div class="hero-grad"></div>
    <div class="container">
      <header class="top">
        <div class="brand">
          <img class="logo" src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo" />
          <div>
            <h1>iQueue DLSP - Dashboard</h1>
            <div id="stats" class="muted">Served today: — • Avg time: — min</div>
          </div>
        </div>
        <div></div>
        <div class="avatar" id="profileBtn" title="Window Admin" tabindex="0" role="button" aria-label="Open Profile"></div>
      </header>

      <div class="grid">
        <section class="card controls-card">
          <h3>Controls</h3>
          <div class="controls-body">
            <div class="now-panel">
              <div class="now-label">Now Serving</div>
              <div id="nowServing" class="now-code">—</div>
            </div>
            <div class="controls-buttons">
              <button id="nextBtn" class="ctrl-btn primary"><span>Next</span></button>
              <button type="button" class="ctrl-btn"><span>Call</span></button>
              <button type="button" class="ctrl-btn"><span>Remove</span></button>
              <button type="button" class="ctrl-btn"><span>Start Timer</span></button>
              <button type="button" class="ctrl-btn"><span>Finish Transaction</span></button>
              <button type="button" class="ctrl-btn"><span>Cancel Transaction</span></button>
            </div>
          </div>
          <div class="serving-footer">
            <div class="serving-label">Serving Time:</div>
            <div class="serving-timer" id="servingTimer">00:00:00</div>
          </div>
        </section>

        <section class="card">
          <h3>In Line:</h3>
          <div id="queueList"></div>
        </section>
      </div>
    </div>

    <audio id="adminNotification" src="assets/sounds/new-notification-022-370046.mp3" preload="auto"></audio>
    <script src="assets/js/app.js"></script>
    <script>
    const listEl = document.getElementById('queueList');
    const nowEl = document.getElementById('nowServing');
    const statsEl = document.getElementById('stats');
    const adminAudio = document.getElementById('adminNotification');
    let adminSoundUnlocked = false;

    function playAdminNotification(){
      if (!adminAudio) return;
      try{
        adminAudio.currentTime = 0;
        adminAudio.play().catch(()=>{});
      }catch(e){}
    }

    function unlockAdminSoundOnce(){
      if (adminSoundUnlocked || !adminAudio) return;
      adminAudio.play().then(()=>{
        adminAudio.pause();
        adminAudio.currentTime = 0;
        adminSoundUnlocked = true;
        document.removeEventListener('click', unlockAdminSoundOnce);
      }).catch(()=>{});
    }
    document.addEventListener('click', unlockAdminSoundOnce);

    // Extract window number from window label (e.g., "Window 3")
    const windowLabel = '<?php echo addslashes($user['window_label'] ?? ''); ?>';
    const windowMatch = windowLabel.match(/(\d+)/);
    const windowNumber = windowMatch ? parseInt(windowMatch[1]) : 1;

    async function refresh(){
        const [list, display, stats] = await Promise.all([
            KioskApp.getJSON(`includes/queue.php?action=list&window=${windowNumber}`),
            KioskApp.getJSON(`includes/queue.php?action=display&window=${windowNumber}`),
            KioskApp.getJSON('includes/queue.php?action=stats'),
        ]);
        if (display.ok){ nowEl.textContent = display.serving ? display.serving.queue_number : '—'; }
        if (list.ok){
          listEl.innerHTML = list.items.map(item => `
            <div class="queue-item">
              <div>
                <div style="font-weight:800">${item.queue_number}</div>
                <div class="meta">${item.name} — ${item.department || ''} — ${item.purpose}</div>
              </div>
              <div class="actions">
                ${KioskApp.formatBadge(item.status)}
                <button class="hold-btn" onclick="hold(${item.id})">Hold</button>
                <button class="complete-btn" onclick="complete(${item.id})">Complete</button>
              </div>
            </div>
          `).join('');
        }
        if (stats.ok){ statsEl.textContent = `Served today: ${stats.servedToday} • Avg time: ${stats.avgWaitMinutes} min`; }
    }

    async function post(action, body){
        body.window = windowNumber;
        const res = await fetch(`includes/queue.php?action=${action}`, { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams(body) });
        return await res.json();
    }

    async function hold(id){ await post('hold', { id }); refresh(); }
    async function complete(id){ await post('complete', { id }); refresh(); }

    // Wire Next button
    document.getElementById('nextBtn').addEventListener('click', async (e)=>{
      const btn = e.currentTarget; btn.disabled = true;
      try{
        const resp = await post('next', {});
        if (!resp.ok){
          alert(resp.error || 'Failed to pick next');
        } else if (!resp.message){
          playAdminNotification();
        }
        await refresh();
      } catch(err){ alert('Request failed'); }
      finally{ btn.disabled = false; }
    });

    // Initial load
    refresh();
    setInterval(refresh, 5000);
    // Profile navigation
    const profileBtn = document.getElementById('profileBtn');
    if (profileBtn){
      profileBtn.addEventListener('click', ()=>{ window.location.href = 'window_profile.php'; });
      profileBtn.addEventListener('keydown', (e)=>{ if (e.key === 'Enter'){ window.location.href = 'window_profile.php'; } });
    }
    </script>
</body>
</html>
