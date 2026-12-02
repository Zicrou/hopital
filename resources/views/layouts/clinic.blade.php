<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Clinique — Dossiers patients')</title>
    <style>
        :root{
            --ink:#18303a;
            --muted:#70818a;
            --line:#e2e9e9;
            --teal:#087f78;
            --soft:#f3f7f6;
            --paper:#fff;
            --warn:#fff6e8}*{box-sizing:border-box}body{margin:0;
            background:#f5f8f7;
            color:var(--ink);
            font:15px/1.55 Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}a{color:inherit;
            text-decoration:none}.shell{min-height:100vh;
            display:grid;
            grid-template-columns:245px 1fr}.side{background:#13343a;
            color:#eaf4f3;
            padding:28px 18px}.brand{font-size:18px;
            font-weight:750;
            letter-spacing:.01em;
            padding:4px 12px 34px}.brand span{display:block;
            color:#9ab8b6;
            font-weight:450;
            font-size:12px;
            margin-top:3px}.nav-label{color:#8faeac;
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.12em;
            padding:0 12px;
            margin:14px 0 8px}
            .nav a{
                display:block;
                padding:10px 12px;
                border-radius:9px;
                color:#d3e2e0;
                margin:3px 0
            }
            .nav a.active,.nav a:hover{background:#235159;
            color:white}.side-bottom{position:sticky;
            top:calc(100vh - 115px);
            margin-top:45px;
            padding:14px 12px;
            border-top:1px solid #31545a;
            color:#a6bfbd;
            font-size:12px}.main{min-width:0}.topbar{height:74px;
            border-bottom:1px solid var(--line);
            background:#fff;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 38px}.crumb{font-size:13px;
            color:var(--muted)}.user{display:flex;
            align-items:center;
            gap:10px;
            font-size:13px}.avatar{height:36px;
            width:36px;
            border-radius:50%;
            background:#d9eeeb;
            color:#176e69;
            display:grid;
            place-items:center;
            font-weight:700}.content{max-width:1180px;
            margin:0 auto;
            padding:34px 38px 60px}.eyebrow{color:var(--teal);
            font-size:12px;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.1em}.heading{display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:20px;
            margin:0 0 25px}.heading h1{font-size:28px;
            line-height:1.2;
            margin:5px 0 6px;
            letter-spacing:-.03em}.sub{color:var(--muted);
            margin:0}.btn{border:0;
            border-radius:9px;
            padding:11px 16px;
            background:var(--teal);
            color:white;
            font-weight:650;
            display:inline-flex;
            align-items:center;
            gap:8px;
            cursor:pointer;
            font:inherit;
            font-size:14px}.btn:hover{background:#066c66}.btn.secondary{background:white;
            border:1px solid var(--line);
            color:var(--ink)}.btn.small{padding:7px 11px;
            font-size:12px}.card{background:var(--paper);
            border:1px solid var(--line);
            border-radius:13px;
            padding:22px;
            margin-bottom:18px}.card-title{font-size:15px;
            font-weight:700;
            margin:0 0 18px}.patient-head{display:flex;
            align-items:center;
            gap:18px}.patient-avatar{height:58px;
            width:58px;
            border-radius:17px;
            display:grid;
            place-items:center;
            background:#e1f0ee;
            color:#18746f;
            font-size:20px;
            font-weight:750}.patient-name{font-size:21px;
            font-weight:750;
            margin:0 0 3px}.meta{color:var(--muted);
            font-size:13px}.tag{display:inline-block;
            border-radius:30px;
            background:#eaf5f3;
            color:#23736e;
            padding:4px 9px;
            font-size:11px;
            font-weight:700}
            .status{display:inline-block;
            border-radius:30px;
            background:#eaf5f3;
            color:#23736e;
            padding:4px 9px;
            font-size:11px;
            font-weight:700}
            .status.cancelled,.status.failed{background:#fff0ef;
            color:#9c312c}
            .status.completed,.status.sent{background:#e9f6ef;
            color:#226344}
            .status.queued,.status.pending{background:#fff6e8;
            color:#8c5a11}
            .grid{display:grid;
            gap:14px}
            .grid.three{grid-template-columns:repeat(3,1fr)}.grid.two{grid-template-columns:repeat(2,1fr)}
            .field-label{font-size:11px;
            color:var(--muted);
            text-transform:uppercase;
            letter-spacing:.08em;
            margin-bottom:4px}.field-value{font-weight:600}.form-row{margin:0 0 18px}.form-row label{display:block;
            font-size:13px;
            font-weight:650;
            margin-bottom:6px}.input,textarea{width:100%;
            border:1px solid #d5dfdf;
            border-radius:9px;
            background:white;
            padding:11px 12px;
            font:inherit;
            color:var(--ink)}.input:focus,textarea:focus{outline:2px solid #a5d7d2;
            border-color:var(--teal)}textarea{min-height:130px;
            resize:vertical}.help{font-size:12px;
            color:var(--muted);
            margin-top:5px}.error{font-size:12px;
            color:#a62b2b;
            margin-top:4px}.alert{border-radius:10px;
            padding:12px 15px;
            margin-bottom:17px;
            background:#e9f6ef;
            color:#226344}.alert.error-box{background:#fff0ef;
            color:#9c312c}.toolbar{display:flex;
            gap:10px;
            margin-bottom:18px}.toolbar .input{max-width:420px}
            .table{width:100%;
            border-collapse:collapse}
            .table th{text-align:left;
            color:var(--muted);
            font-size:11px;
            font-weight:650;
            text-transform:uppercase;
            letter-spacing:.07em;
            padding:11px 10px;
            border-bottom:1px solid var(--line)}.table td{padding:14px 10px;
            border-bottom:1px solid #edf1f0}.table tr:last-child td{border-bottom:0}.patient-link{font-weight:700}.timeline{position:relative;
            padding-left:25px}.timeline:before{content:"";
            position:absolute;
            top:9px;
            bottom:10px;
            left:7px;
            width:2px;
            background:#dce8e6}.visit{position:relative;
            margin:0 0 18px}.visit:before{content:"";
            position:absolute;
            left:-23px;
            top:8px;
            width:12px;
            height:12px;
            border-radius:50%;
            background:var(--teal);
            border:3px solid #e0f0ee}.visit-card{background:white;
            border:1px solid var(--line);
            border-radius:12px;
            padding:19px 21px}.visit-top{display:flex;
            justify-content:space-between;
            gap:12px;
            align-items:flex-start;
            border-bottom:1px solid #edf1f0;
            padding-bottom:13px;
            margin-bottom:13px}.doctor{font-weight:700}.section-label{font-size:11px;
            color:var(--muted);
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.07em;
            margin:13px 0 4px}.bodycopy{white-space:pre-line;
            margin:0;
            color:#334b53}.correction{background:var(--warn);
            border:1px solid #f2dfbe;
            padding:12px 14px;
            border-radius:9px;
            margin-top:12px}.correction strong{font-size:12px;
            color:#8c5a11}.correction p{margin:4px 0 0;
            font-size:13px}.actions{display:flex;
            gap:9px;
            flex-wrap:wrap}.right{margin-left:auto}.pagination{margin-top:16px}.pagination nav{display:flex;
            gap:6px}.pagination a,.pagination span{padding:7px 10px;
            background:white;
            border:1px solid var(--line);
            border-radius:7px;
            font-size:13px}.muted{color:var(--muted)}
            .table-wrap{overflow-x:auto}
            .check-row{display:flex;
            align-items:flex-start;
            gap:9px;
            font-size:13px;
            font-weight:600}
            .check-row input{margin-top:5px}
            .inline-form{display:inline}
            .logout{display:inline;
            border:0;
            background:none;
            color:black;
            padding:0;
            font:inherit;
            cursor:pointer}.footer-note{font-size:12px;
            color:var(--muted);
            margin-top:24px}@media(max-width:850px){.shell{grid-template-columns:1fr}.side{display:none}.topbar{padding:0 18px}.content{padding:25px 18px}.grid.three{grid-template-columns:1fr}.grid.two{grid-template-columns:1fr}.heading{align-items:flex-start;
            flex-direction:column}.table{font-size:13px}.table th:nth-child(3),.table td:nth-child(3){display:none}}
    </style>
</head>
<body>
<div class="shell">
    <aside class="side">
        <div class="brand">Clinique<span>Dossier patient partagé</span></div>
        <div class="nav-label">Espace de soins</div>
        <nav class="nav">
            <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">◫ &nbsp; Patients</a>
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">◷ &nbsp; Rendez-vous</a>
        </nav>
        <div class="side-bottom">Accès réservé au personnel autorisé.<br>Les actions sont associées au compte connecté.</div>
    </aside>
    <main class="main">
        <header class="topbar"><div class="crumb">Dossiers médicaux &nbsp;
             / &nbsp;
             @yield('crumb', 'Patients')</div>
             <div class="user"><div class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
             <div>
                <strong>{{ auth()->user()->name }}</strong>
                <div class="muted">{{ ucfirst(auth()->user()->role ?? 'personnel') }}
                
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:10px">
                @csrf
                <button class=
                "logout" title="Se déconnecter">
                    ↪Se deconnecter
                </button>
            </form>
        </div>
    </header>
        <section class="content">
            @if (session('success'))
                <div class="alert">{{ session('success') }}

                </div>
            @endif
            @if ($errors->any())
                <div class="alert error-box">Certains champs doivent être vérifiés. Les détails apparaissent sous chaque champ.</div>
            @endif
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
