<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Terjadi Kendala') | SSO UIN SAIZU</title>
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <style>
        :root {
            --bg-canvas: #f4f8f5;
            --surface: #ffffff;
            --border-subtle: #d5e3da;
            --ink-navy: #1e3a5f;
            --ink-body: #2b486b;
            --ink-muted: #4a6482;
            --brand-green: #136f3a;
            --brand-green-hover: #0e5a2e;
            --brand-teal: #0f766e;
            --brand-gold: #d99b1e;
            --accent-bg: #e8f5ee;
            --accent-border: #a9d9be;
            --accent-ink: #0f5930;
            --scene-bg: #edf6f1;
        }

        [data-tone="warn"] {
            --accent-bg: #fef6e4;
            --accent-border: #f3d082;
            --accent-ink: #854d0e;
            --scene-bg: #fefaf0;
        }

        [data-tone="danger"] {
            --accent-bg: #fdecec;
            --accent-border: #f5c2c2;
            --accent-ink: #991b1b;
            --scene-bg: #fdf2f2;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100dvh;
            background-color: var(--bg-canvas);
            color: var(--ink-navy);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: clamp(16px, 4vw, 32px);
        }

        .error-shell {
            width: 100%;
            max-width: 780px;
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            box-shadow: 0 14px 36px rgba(30, 58, 95, 0.08);
            overflow: hidden;
        }

        .error-ribbon {
            height: 4px;
            width: 100%;
            background: linear-gradient(90deg, var(--brand-green) 0%, var(--brand-teal) 78%, var(--brand-gold) 100%);
        }

        .error-grid {
            display: grid;
            grid-template-columns: minmax(0, 260px) minmax(0, 1fr);
            align-items: stretch;
        }

        .visual-pane {
            background: var(--scene-bg);
            border-right: 1px solid var(--border-subtle);
            padding: 32px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
        }

        .code-stamp {
            font-size: clamp(2.1rem, 3.6vw, 2.75rem);
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: 1;
            color: var(--ink-navy);
            font-variant-numeric: tabular-nums;
        }

        .illustration {
            width: 172px;
            height: 152px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .illustration svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .content-pane {
            padding: 34px 34px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--accent-ink);
            background: var(--accent-bg);
            border: 1px solid var(--accent-border);
            padding: 5px 11px;
            border-radius: 6px;
            margin-bottom: 14px;
        }

        h1 {
            margin: 0 0 10px;
            font-size: clamp(1.32rem, 2.5vw, 1.62rem);
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ink-navy);
        }

        .lead {
            margin: 0 0 18px;
            font-size: clamp(0.92rem, 1.5vw, 0.96rem);
            line-height: 1.6;
            color: var(--ink-body);
        }

        .detail-note {
            margin: 0 0 18px;
            padding: 11px 14px;
            border-radius: 10px;
            background: var(--accent-bg);
            border: 1px solid var(--accent-border);
            color: var(--accent-ink);
            font-size: 0.86rem;
            line-height: 1.5;
            font-weight: 600;
            word-break: break-word;
        }

        .meta-hint {
            margin: 14px 0 0;
            font-size: 0.84rem;
            color: var(--ink-muted);
            line-height: 1.5;
        }

        .meta-hint strong {
            color: var(--ink-navy);
            font-variant-numeric: tabular-nums;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 4px;
        }

        .btn-primary,
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 10px 18px;
            font-size: 0.92rem;
            font-weight: 700;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-primary {
            color: #ffffff;
            background-color: var(--brand-green);
            border: 1px solid var(--brand-green);
        }

        .btn-primary:hover,
        .btn-primary:focus-visible {
            background-color: var(--brand-green-hover);
            border-color: var(--brand-green-hover);
            outline: 2px solid var(--brand-teal);
            outline-offset: 2px;
        }

        .btn-secondary {
            color: var(--ink-navy);
            background-color: #ffffff;
            border: 1px solid #b8cfc1;
            font-weight: 600;
        }

        .btn-secondary:hover,
        .btn-secondary:focus-visible {
            background-color: #f4f8f5;
            border-color: var(--brand-teal);
            outline: 2px solid var(--ink-navy);
            outline-offset: 2px;
        }

        .brand-foot {
            margin-top: 22px;
            padding-top: 14px;
            border-top: 1px solid #e7f0ea;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--ink-muted);
        }

        @keyframes gentleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        @keyframes steamRise {
            0% { transform: translateY(3px); opacity: 0.35; }
            50% { transform: translateY(-4px); opacity: 0.9; }
            100% { transform: translateY(-8px); opacity: 0.2; }
        }

        @keyframes fanSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes searchSwing {
            0%, 100% { transform: rotate(-6deg); }
            50% { transform: rotate(6deg); }
        }

        .anim-float { animation: gentleFloat 3.4s ease-in-out infinite; }
        .anim-steam { animation: steamRise 2.4s ease-in-out infinite; }
        .anim-spin { transform-box: fill-box; transform-origin: center; animation: fanSpin 1.8s linear infinite; }
        .anim-swing { transform-box: fill-box; transform-origin: 70% 70%; animation: searchSwing 3.2s ease-in-out infinite; }

        @media (prefers-reduced-motion: reduce) {
            .anim-float, .anim-steam, .anim-spin, .anim-swing { animation: none; }
        }

        @media (max-width: 719px) {
            .error-shell { max-width: 460px; }
            .error-grid { grid-template-columns: 1fr; }
            .visual-pane {
                border-right: 0;
                border-bottom: 1px solid var(--border-subtle);
                padding: 22px 20px 18px;
                flex-direction: row;
                justify-content: center;
                gap: 18px;
            }
            .illustration { width: 112px; height: 100px; }
            .content-pane { padding: 24px 20px 22px; }
            .actions { flex-direction: column; }
            .btn-primary, .btn-secondary { width: 100%; min-height: 48px; }
            .brand-foot { justify-content: center; text-align: center; }
        }
    </style>
</head>

<body data-tone="@yield('tone', 'brand')">
    <main class="error-shell" role="main">
        <div class="error-ribbon" aria-hidden="true"></div>
        <div class="error-grid">
            <aside class="visual-pane" aria-hidden="true">
                <div class="illustration">
                    @yield('illustration')
                </div>
                <div class="code-stamp">@yield('code')</div>
            </aside>

            <section class="content-pane">
                <div class="status-chip">@yield('badge')</div>
                <h1>@yield('heading')</h1>
                <p class="lead">@yield('message')</p>

                @yield('extra')

                <div class="actions">
                    @yield('actions')
                </div>

                @yield('hint')

                <footer class="brand-foot">
                    <span>&copy; {{ date('Y') }} Single Sign-On UIN SAIZU</span>
                    <span>Kode HTTP @yield('code')</span>
                </footer>
            </section>
        </div>
    </main>

    @yield('scripts')
</body>

</html>
