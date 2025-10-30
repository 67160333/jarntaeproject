<?php require __DIR__ . '/config_mysqli.php'; require __DIR__ . '/csrf.php'; ?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in - Retail Analytics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');
    :root{
      --brand-1:#667eea; --brand-2:#764ba2;
      --bg:#0b1020; --card:#ffffff; --text:#0f172a; --muted:#64748b;
      --ring:rgba(102,126,234,.15);
    }
    *{font-family:'Poppins',sans-serif}
    body{
      min-height:100vh; display:flex; align-items:center; justify-content:center;
      background: radial-gradient(1000px 600px at -10% -10%, rgba(102,126,234,.25), transparent 60%),
                  radial-gradient(900px 500px at 110% 110%, rgba(118,75,162,.25), transparent 60%),
                  linear-gradient(135deg, #0f1831, #1a1030 60%, #0b1020);
      padding: clamp(12px, 3vw, 24px);
    }
    @media (prefers-reduced-motion:no-preference){
      body{ background-size: 100% 100%; animation:bgShift 18s ease-in-out infinite alternate }
      @keyframes bgShift{from{filter:saturate(.95)} to{filter:saturate(1.1)}}
    }

    .login-wrap{ width:min(460px,100%);}
    .login-card{
      background:var(--card); border:none; border-radius:22px; overflow:hidden;
      box-shadow: 0 30px 80px rgba(0,0,0,.35);
    }
    .hdr{
      background: linear-gradient(135deg,var(--brand-1),var(--brand-2));
      color:#fff; text-align:center; padding:32px 20px 22px;
    }
    .brand{
      width:72px;height:72px; margin:0 auto 12px; border-radius:20px;
      display:flex;align-items:center;justify-content:center;
      backdrop-filter:blur(8px); border:3px solid rgba(255,255,255,.35);
      background:rgba(255,255,255,.15); font-size:30px;
    }
    .hdr h1{font-size:clamp(20px,2.8vw,28px); font-weight:800; margin:0}
    .hdr p{opacity:.95; margin:.25rem 0 0; font-weight:500}

    .card-body{ padding:26px }

    .form-label{font-weight:600; color:#334155; font-size:.9rem}
    .field{
      position:relative;
    }
    .field .icon{
      position:absolute; left:12px; top:50%; transform:translateY(-50%);
      opacity:.55; pointer-events:none
    }
    .form-control{
      border:2px solid #e2e8f0; border-radius:12px; padding:.78rem 1rem .78rem 40px;
      transition:border-color .2s, box-shadow .2s;
    }
    .form-control:focus{
      border-color:var(--brand-1);
      box-shadow:0 0 0 6px var(--ring);
    }
    .toggle-pass{
      position:absolute; right:10px; top:50%; transform:translateY(-50%);
      border:none; background:transparent; padding:6px 8px; border-radius:8px;
    }
    .toggle-pass:focus{ outline:2px solid var(--brand-1); outline-offset:2px }

    .btn-primary{
      background: linear-gradient(135deg,var(--brand-1),var(--brand-2));
      border:none; border-radius:12px; padding:.9rem; font-weight:700;
      box-shadow:0 10px 22px rgba(102,126,234,.45); transition: transform .08s ease;
    }
    .btn-primary:active{ transform:translateY(1px) }

    .btn-ghost{
      border:2px solid #e2e8f0; color:#475569; border-radius:12px; padding:.9rem; font-weight:700;
    }
    .btn-ghost:hover{ background:#f8fafc }

    .divider{display:flex; align-items:center; gap:12px; color:#64748b; margin:16px 0}
    .divider::before,.divider::after{content:""; height:1px; flex:1; background:#e2e8f0}

    .alert{border-radius:12px; border:none; padding:14px; font-size:.92rem}
    .alert-danger{background:#fef2f2; color:#7f1d1d; border-left:4px solid #ef4444}
    .foot{color:#94a3b8; font-size:.82rem; text-align:center; margin:8px 0 0}
  </style>
</head>
<body>
  <main class="login-wrap">
    <div class="card login-card">
      <div class="hdr">
        <div class="brand" aria-hidden="true">📊</div>
        <h1>Welcome Back</h1>
        <p>เข้าสู่ระบบเพื่อใช้งาน Retail Analytics</p>
      </div>

      <div class="card-body">
        <?php if (!empty($_SESSION['flash'])): ?>
          <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
          </div>
        <?php endif; ?>

        <form method="post" action="login_process.php" novalidate>
          <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

          <div class="mb-3">
            <label class="form-label" for="email">อีเมล</label>
            <div class="field">
              <svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="1.6" />
                <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6" fill="none"/>
              </svg>
              <input class="form-control" type="email" id="email" name="email" placeholder="you@example.com" autocomplete="username" required>
            </div>
          </div>

          <div class="mb-2">
            <label class="form-label d-flex justify-content-between align-items-center" for="password">
              <span>รหัสผ่าน</span>
              <a href="#" class="link-underline-opacity-0" onclick="alert('โปรดติดต่อผู้ดูแลเพื่อรีเซ็ตรหัสผ่าน');return false;">ลืมรหัสผ่าน?</a>
            </label>
            <div class="field">
              <svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M6 10h12v8H6z" stroke="currentColor" stroke-width="1.6"/>
                <path d="M9 10V7a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.6"/>
              </svg>
              <input class="form-control" type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
              <button type="button" class="toggle-pass" aria-label="Show password" id="togglePass">👁️</button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="1" id="remember" />
              <label class="form-check-label" for="remember">จดจำฉันไว้</label>
            </div>
          </div>

          <div class="d-grid">
            <button class="btn btn-primary" type="submit">Sign In</button>
          </div>
        </form>

        <div class="divider my-3"><span>หรือ</span></div>

        <a class="btn btn-ghost w-100" href="register.php">สร้างบัญชีใหม่</a>
        <p class="foot">🔒 Demo only — do not use weak passwords.</p>
      </div>
    </div>
  </main>

  <script>
    // โชว์/ซ่อนรหัสผ่าน
    (function(){
      const btn = document.getElementById('togglePass');
      const input = document.getElementById('password');
      btn.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.textContent = show ? '🙈' : '👁️';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      });
    })();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
