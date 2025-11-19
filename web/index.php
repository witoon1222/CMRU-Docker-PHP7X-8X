<?php
// index.php
// ไฟล์นี้เป็น PHP แต่เนื้อหาหลักคือ HTML/CSS
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hello World</title>

  <!-- ใส่ฟอนต์จาก Google Fonts (ถ้าต้องการ) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg1: #0f172a;
      --bg2: #0ea5a4;
      --card: rgba(255,255,255,0.06);
      --accent: #ffd166;
    }

    *{box-sizing:border-box}
    html,body{
      height:100%;
      margin:0;
      font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(14,165,164,0.10), transparent 10%),
                  linear-gradient(135deg, var(--bg1), #071233 60%);
      color: #e6eef8;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    .wrap{
      min-height:100%;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:2rem;
    }

    .card{
      width:min(1000px, 95%);
      padding:3.5rem;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:20px;
      box-shadow: 0 10px 40px rgba(2,6,23,0.6), inset 0 1px 0 rgba(255,255,255,0.02);
      border: 1px solid rgba(255,255,255,0.04);
      text-align:center;
      backdrop-filter: blur(6px) saturate(120%);
    }

    .hello{
      font-size: clamp(3.2rem, 10vw, 7.2rem); /* responsive huge text */
      line-height: 0.95;
      font-weight: 800;
      letter-spacing: -0.03em;
      margin: 0 0 1rem;
      background: linear-gradient(90deg, #fff, var(--accent) 40%, #ffd6a5 70%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      text-shadow: 0 8px 30px rgba(14,20,40,0.6);
      transform: translateY(0);
      animation: float 5s ease-in-out infinite;
    }

    @keyframes float{
      0%{transform: translateY(0)}
      50%{transform: translateY(-8px)}
      100%{transform: translateY(0)}
    }

    .sub{
      font-size:1.1rem;
      color: rgba(230,238,248,0.85);
      margin:0.5rem 0 1.25rem;
      opacity:0.95;
    }

    .info{
      display:flex;
      gap:12px;
      justify-content:center;
      margin-top:1rem;
      flex-wrap:wrap;
    }

    .pill{
      padding:10px 14px;
      border-radius:999px;
      background: var(--card);
      color: #dbeafe;
      font-weight:600;
      font-size:0.95rem;
      border: 1px solid rgba(255,255,255,0.03);
    }

    /* mobile tweaks */
    @media (max-width:420px){
      .card{padding:2rem}
      .sub{font-size:0.98rem}
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card" role="main" aria-label="Hello World card">
      <h1 class="hello">Hello World</h1>
    
      <div class="info" aria-hidden="true">
        <span class="pill">PHP ✅</span>
        <span class="pill">Responsive</span>
        <span class="pill">Accessible</span>
      </div>
    </div>
  </div>
</body>
</html>
