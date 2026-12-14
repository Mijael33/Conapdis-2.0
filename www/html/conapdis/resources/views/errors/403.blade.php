<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>403 • Acceso denegado</title>
    <link rel="icon" href="/favicon.ico">
    <style>
        :root{
            --bg:#0f172a; /* slate-900 */
            --card:#0b1224; /* darker card */
            --text:#e2e8f0; /* slate-200 */
            --muted:#94a3b8; /* slate-400 */
            --primary:#22d3ee; /* cyan-400 */
            --primary-2:#3b82f6; /* blue-500 */
            --danger:#f43f5e; /* rose-500 */
        }
        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji","Segoe UI Emoji";
            color:var(--text);
            background: radial-gradient(1200px 600px at 10% 10%, #0b1636 0%, var(--bg) 50%),
                        radial-gradient(1000px 500px at 90% 90%, #0a1a3a 0%, var(--bg) 50%),
                        linear-gradient(180deg, #0b132b 0%, var(--bg) 100%);
        }
        .wrap{min-height:100%;display:flex;align-items:center;justify-content:center;padding:24px}
        .card{
            width:100%;max-width:720px;
            background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
            border:1px solid rgba(148,163,184,.15);
            border-radius:16px;
            box-shadow: 0 10px 30px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.04);
            overflow:hidden;
        }
        .card__header{padding:28px 28px 0; display:flex; gap:16px; align-items:center}
    /* Logo sin fondo ni bordes, visible completo */
    .brand{ width:88px;height:88px;flex:0 0 88px; border:none; background:transparent; border-radius:0; overflow:visible; }
    .brand img{width:100%;height:100%;object-fit:contain; display:block; background:transparent}
        .title{margin:0; font-size:22px; letter-spacing:.2px}
        .subtitle{margin:4px 0 0; color:var(--muted); font-size:14px}
        .card__body{padding:24px 28px 8px}
        .code{font-size:72px; line-height:1; font-weight:800; background: linear-gradient(90deg, var(--primary), var(--primary-2));
              -webkit-background-clip:text; background-clip:text; color:transparent;}
        .message{margin-top:8px; font-size:16px; color:var(--muted)}
        .hint{margin-top:16px; font-size:13px; color:var(--muted)}
        .actions{padding:0 28px 28px; display:flex; gap:12px; flex-wrap:wrap}
        .btn{appearance:none; border:none; cursor:pointer; border-radius:10px; padding:12px 16px; font-weight:600; letter-spacing:.2px}
        .btn-primary{background:linear-gradient(90deg, var(--primary), var(--primary-2)); color:#0b1224}
        .btn-outline{background:transparent; color:var(--text); border:1px solid rgba(148,163,184,.35)}
        .btn:focus{outline:2px solid var(--primary); outline-offset:2px}
        .footer{padding:12px 20px; text-align:right; font-size:12px; color:var(--muted); border-top:1px solid rgba(148,163,184,.12)}
        @media (max-width:520px){ .code{font-size:56px} .card__header{padding:20px 20px 0} .card__body{padding:20px 20px 8px} .actions{padding:0 20px 20px} }
    </style>
    <script>
        function goHome(){ window.location.href = '{{ url('/') }}'; }
        function goBack(){ if (history.length > 1) history.back(); else goHome(); }
    </script>
    <meta name="robots" content="noindex">
</head>
<body>
<div class="wrap">
    <div class="card" role="alert" aria-live="assertive">
        <div class="card__header">
            <div class="brand">
                <img alt="Logo" src="/images/logo_cuadrado.png">
            </div>
            <div>
                <h1 class="title">Acceso denegado</h1>
                <p class="subtitle">No tienes permisos para acceder a este recurso.</p>
            </div>
        </div>
        <div class="card__body">
            <div class="code">403</div>
            <p class="message">Si crees que esto es un error, contacta al administrador del sistema o intenta con otra cuenta.</p>
            <p class="hint">
                @if(config('app.debug') && isset($exception))
                    {{ $exception->getMessage() }}
                @endif
            </p>
        </div>
        <div class="actions">
            <button class="btn btn-primary" onclick="goHome()">Ir al inicio</button>
            <button class="btn btn-outline" onclick="goBack()">Volver</button>
        </div>
        <div class="footer">Código de error: 403</div>
    </div>
 </div>
</body>
</html>
