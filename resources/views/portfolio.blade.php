<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $name }} — {{ $title }}. {{ $tagline }}">
    <title>{{ $name }} | {{ $title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0a0f;
            --bg2: #111118;
            --bg3: #16161f;
            --border: rgba(255,255,255,0.07);
            --text: #e8e8f0;
            --muted: #888899;
            --accent: #7c3aed;
            --accent2: #a855f7;
            --accent-glow: rgba(124, 58, 237, 0.35);
            --green: #10b981;
            --white: #ffffff;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ── NAV ── */
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            padding: 1.1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            backdrop-filter: blur(18px);
            background: rgba(10,10,15,0.82);
            border-bottom: 1px solid var(--border);
            transition: background 0.3s;
        }

        .nav-logo {
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--white);
            text-decoration: none;
            letter-spacing: -0.03em;
        }

        .nav-logo span { color: var(--accent2); }

        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--white); }

        .nav-cta {
            background: var(--accent);
            color: var(--white) !important;
            padding: 0.45rem 1.1rem;
            border-radius: 6px;
            font-size: 0.85rem !important;
            transition: background 0.2s, transform 0.2s !important;
        }
        .nav-cta:hover { background: var(--accent2) !important; transform: translateY(-1px); }

        /* ── HERO ── */
        #hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 7rem 2rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 50% 0%, rgba(124,58,237,0.18) 0%, transparent 70%),
                radial-gradient(ellipse 40% 40% at 80% 50%, rgba(168,85,247,0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 0%, transparent 100%);
        }

        .hero-inner {
            max-width: 820px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(124,58,237,0.15);
            border: 1px solid rgba(124,58,237,0.4);
            border-radius: 100px;
            padding: 0.35rem 1rem;
            font-size: 0.82rem;
            color: var(--accent2);
            font-weight: 600;
            margin-bottom: 1.8rem;
            letter-spacing: 0.02em;
        }

        .hero-badge .dot {
            width: 7px; height: 7px;
            background: var(--green);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.6rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.1;
            color: var(--white);
            margin-bottom: 1.4rem;
            letter-spacing: -0.03em;
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, var(--accent2), #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-sub {
            font-size: clamp(1rem, 2vw, 1.18rem);
            color: var(--muted);
            max-width: 600px;
            margin: 0 auto 2.5rem;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--accent);
            color: var(--white);
            padding: 0.85rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 30px var(--accent-glow);
        }
        .btn-primary:hover {
            background: var(--accent2);
            transform: translateY(-2px);
            box-shadow: 0 0 45px rgba(168,85,247,0.4);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: var(--text);
            padding: 0.85rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            border: 1px solid var(--border);
            transition: border-color 0.2s, color 0.2s, transform 0.2s;
        }
        .btn-secondary:hover {
            border-color: rgba(255,255,255,0.2);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* ── STATS ── */
        #stats {
            padding: 3rem 2rem;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            background: var(--bg2);
        }

        .stats-grid {
            max-width: 900px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--white);
            letter-spacing: -0.04em;
            background: linear-gradient(135deg, var(--white), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--muted);
            font-weight: 500;
            margin-top: 0.25rem;
        }

        /* ── SECTIONS ── */
        section { padding: 5.5rem 2rem; }

        .container { max-width: 1100px; margin: 0 auto; }

        .section-tag {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--accent2);
            margin-bottom: 0.75rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800;
            color: var(--white);
            line-height: 1.2;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
        }

        .section-sub {
            color: var(--muted);
            font-size: 1.05rem;
            max-width: 560px;
            line-height: 1.7;
        }

        /* ── SERVICES ── */
        #services { background: var(--bg2); }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.25rem;
            margin-top: 3rem;
        }

        .service-card {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.75rem;
            transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            opacity: 0;
            transition: opacity 0.25s;
        }

        .service-card:hover {
            border-color: rgba(124,58,237,0.35);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        .service-card:hover::before { opacity: 1; }

        .service-icon {
            width: 44px; height: 44px;
            background: rgba(124,58,237,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            color: var(--accent2);
            font-size: 1.1rem;
        }

        .service-card h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.5rem;
        }

        .service-card p { font-size: 0.9rem; color: var(--muted); line-height: 1.65; }

        /* ── PROCESS ── */
        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
            position: relative;
        }

        .process-step {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            transition: border-color 0.25s, transform 0.25s;
        }
        .process-step:hover {
            border-color: rgba(124,58,237,0.4);
            transform: translateY(-3px);
        }

        .step-number {
            font-size: 3rem;
            font-weight: 900;
            color: rgba(124,58,237,0.2);
            line-height: 1;
            margin-bottom: 1rem;
            letter-spacing: -0.05em;
        }

        .process-step h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.6rem;
        }

        .process-step p { font-size: 0.9rem; color: var(--muted); line-height: 1.65; }

        /* ── SKILLS ── */
        #skills { background: var(--bg2); }

        .skills-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            margin-top: 2.5rem;
        }

        .skill-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--bg3);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.45rem 0.95rem;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: border-color 0.2s, color 0.2s, transform 0.2s;
            cursor: default;
        }
        .skill-tag:hover {
            border-color: var(--accent2);
            color: var(--accent2);
            transform: translateY(-2px);
        }
        .skill-tag::before {
            content: '';
            width: 6px; height: 6px;
            background: var(--accent);
            border-radius: 50%;
        }

        /* ── PROJECTS ── */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 1.25rem;
            margin-top: 3rem;
        }

        .project-card {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.75rem;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
        }
        .project-card:hover {
            border-color: rgba(124,58,237,0.4);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }

        .project-card h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .project-card h3 i { font-size: 0.85rem; color: var(--muted); }
        .project-card:hover h3 i { color: var(--accent2); }

        .project-card p { font-size: 0.88rem; color: var(--muted); line-height: 1.65; flex: 1; }

        .project-tags {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .project-tag {
            background: rgba(124,58,237,0.12);
            color: var(--accent2);
            border: 1px solid rgba(124,58,237,0.25);
            padding: 0.2rem 0.65rem;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* ── ABOUT ── */
        #about { background: var(--bg2); }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: center;
        }

        @media (max-width: 768px) {
            .about-grid { grid-template-columns: 1fr; gap: 2.5rem; }
        }

        .about-avatar {
            position: relative;
        }

        .avatar-box {
            width: 100%;
            max-width: 340px;
            aspect-ratio: 1;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(124,58,237,0.25), rgba(168,85,247,0.1));
            border: 1px solid rgba(124,58,237,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6rem;
            color: rgba(124,58,237,0.4);
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .avatar-box::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 30% 30%, rgba(168,85,247,0.15), transparent 60%);
        }

        .about-text .section-title { margin-bottom: 1.2rem; }

        .about-text p {
            color: var(--muted);
            font-size: 0.97rem;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .about-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.8rem;
            flex-wrap: wrap;
        }

        .about-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: var(--accent2);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            border: 1px solid rgba(124,58,237,0.3);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: background 0.2s, border-color 0.2s;
        }
        .about-link:hover {
            background: rgba(124,58,237,0.12);
            border-color: var(--accent2);
        }

        /* ── CONTACT ── */
        .contact-wrap {
            max-width: 640px;
            margin: 0 auto;
        }

        .contact-header { text-align: center; margin-bottom: 3rem; }

        .contact-form {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem;
        }

        .form-group { margin-bottom: 1.25rem; }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.45rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: var(--text);
            font-family: inherit;
            font-size: 0.9rem;
            transition: border-color 0.2s;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--accent);
        }

        .form-group textarea { resize: vertical; min-height: 120px; }

        .form-submit {
            width: 100%;
            background: var(--accent);
            color: var(--white);
            border: none;
            padding: 0.9rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .form-submit:hover {
            background: var(--accent2);
            transform: translateY(-2px);
        }

        .alert-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.3);
            color: var(--green);
            border-radius: 8px;
            padding: 0.85rem 1.2rem;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .field-error {
            color: #f87171;
            font-size: 0.8rem;
            margin-top: 0.3rem;
        }

        /* ── FOOTER ── */
        footer {
            padding: 2.5rem 2rem;
            border-top: 1px solid var(--border);
            text-align: center;
        }

        .footer-inner {
            max-width: 600px;
            margin: 0 auto;
        }

        footer p {
            color: var(--muted);
            font-size: 0.85rem;
        }

        footer a { color: var(--accent2); text-decoration: none; }
        footer a:hover { text-decoration: underline; }

        /* ── FIT SECTION ── */
        .fit-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 3rem;
        }

        @media (max-width: 600px) {
            .fit-grid { grid-template-columns: 1fr; }
        }

        .fit-box {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.75rem;
        }

        .fit-box.good { border-top: 2px solid var(--green); }
        .fit-box.bad  { border-top: 2px solid #f87171; }

        .fit-box h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .fit-box.good h3 { color: var(--green); }
        .fit-box.bad  h3 { color: #f87171; }

        .fit-list { list-style: none; }
        .fit-list li {
            font-size: 0.88rem;
            color: var(--muted);
            padding: 0.4rem 0;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }
        .fit-list li:last-child { border-bottom: none; }
        .fit-list li i { margin-top: 3px; }
        .fit-box.good .fit-list li i { color: var(--green); }
        .fit-box.bad  .fit-list li i { color: #f87171; }

        /* ── RESPONSIVE NAV ── */
        @media (max-width: 720px) {
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav>
    <a class="nav-logo" href="#hero">{{ explode(' ', $name)[0] }}<span>.</span></a>
    <ul class="nav-links">
        <li><a href="#services">Services</a></li>
        <li><a href="#process">Process</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact" class="nav-cta">Work With Me</a></li>
    </ul>
</nav>

<!-- HERO -->
<section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="hero-inner">
        <div class="hero-badge">
            <span class="dot"></span>
            Available for new projects
        </div>
        <h1 class="hero-title">
            I Build <span class="highlight">AI Automation</span><br>
            Systems That Actually Work
        </h1>
        <p class="hero-sub">{{ $tagline }}</p>
        <div class="hero-actions">
            <a href="#contact" class="btn-primary">
                <i class="fa-solid fa-rocket"></i> Start a Project
            </a>
            <a href="{{ $github }}" target="_blank" rel="noopener" class="btn-secondary">
                <i class="fa-brands fa-github"></i> View GitHub
            </a>
        </div>
    </div>
</section>

<!-- STATS -->
<div id="stats">
    <div class="stats-grid">
        @foreach($stats as $stat)
        <div>
            <div class="stat-value">{{ $stat['value'] }}</div>
            <div class="stat-label">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>
</div>

<!-- SERVICES -->
<section id="services">
    <div class="container">
        <span class="section-tag">What I Do</span>
        <h2 class="section-title">AI Automation Services</h2>
        <p class="section-sub">From intelligent data pipelines to LLM-powered workflows — I build automation that delivers real, measurable results.</p>

        <div class="services-grid">
            @foreach($services as $service)
            <div class="service-card">
                <div class="service-icon">
                    <i class="fa-solid fa-{{ $service->icon }}"></i>
                </div>
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->description }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- PROCESS -->
<section id="process">
    <div class="container">
        <span class="section-tag">How It Works</span>
        <h2 class="section-title">Simple 3-Step Process</h2>
        <p class="section-sub">No long discovery phases. No bloated proposals. We move fast and ship automation that works.</p>

        <div class="process-steps">
            @foreach($process as $step)
            <div class="process-step">
                <div class="step-number">{{ $step['step'] }}</div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FIT SECTION -->
<section id="fit" style="background: var(--bg2);">
    <div class="container">
        <span class="section-tag">Right Fit?</span>
        <h2 class="section-title">We'll Work Great Together If...</h2>
        <p class="section-sub">I work with a small number of clients at a time to keep quality high. Here's who I work best with.</p>

        <div class="fit-grid">
            <div class="fit-box good">
                <h3><i class="fa-solid fa-circle-check"></i> Great Fit</h3>
                <ul class="fit-list">
                    <li><i class="fa-solid fa-check fa-xs"></i> You have repetitive manual processes eating your team's time</li>
                    <li><i class="fa-solid fa-check fa-xs"></i> You want to integrate AI into real business workflows</li>
                    <li><i class="fa-solid fa-check fa-xs"></i> You value speed, quality, and clear communication</li>
                    <li><i class="fa-solid fa-check fa-xs"></i> You're open to data-driven decisions and iteration</li>
                    <li><i class="fa-solid fa-check fa-xs"></i> You want measurable ROI, not AI experiments</li>
                </ul>
            </div>
            <div class="fit-box bad">
                <h3><i class="fa-solid fa-circle-xmark"></i> Not a Fit</h3>
                <ul class="fit-list">
                    <li><i class="fa-solid fa-xmark fa-xs"></i> You want automation built overnight with no planning</li>
                    <li><i class="fa-solid fa-xmark fa-xs"></i> You're looking for the cheapest possible option</li>
                    <li><i class="fa-solid fa-xmark fa-xs"></i> You have no clear process or goal in mind</li>
                    <li><i class="fa-solid fa-xmark fa-xs"></i> You expect AI to replace all strategic decision-making</li>
                    <li><i class="fa-solid fa-xmark fa-xs"></i> You're not open to sharing data or workflow details</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS -->
<section id="skills">
    <div class="container">
        <span class="section-tag">Tech Stack</span>
        <h2 class="section-title">Tools & Technologies</h2>
        <p class="section-sub">The tools I use to build fast, reliable, and scalable automation systems.</p>

        <div class="skills-wrap">
            @foreach($skills as $skill)
            <span class="skill-tag">{{ $skill }}</span>
            @endforeach
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section id="projects" style="background: var(--bg2);">
    <div class="container">
        <span class="section-tag">Work</span>
        <h2 class="section-title">Recent Projects</h2>
        <p class="section-sub">A sample of automation and AI systems I've built. See more on GitHub.</p>

        <div class="projects-grid">
            @foreach($projects as $project)
            <a href="{{ $project->link ?? '#' }}" target="_blank" rel="noopener" class="project-card">
                <h3>
                    {{ $project->title }}
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </h3>
                <p>{{ $project->description }}</p>
                <div class="project-tags">
                    @foreach($project->tags_array as $tag)
                    <span class="project-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            </a>
            @endforeach
        </div>

        <div style="text-align:center; margin-top:2.5rem;">
            <a href="{{ $github }}" target="_blank" rel="noopener" class="btn-secondary">
                <i class="fa-brands fa-github"></i> View All on GitHub
            </a>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-avatar">
                <div class="avatar-box">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
            <div class="about-text">
                <span class="section-tag">About</span>
                <h2 class="section-title">Hi, I'm {{ $name }}</h2>
                <p>
                    I'm an AI Automation Specialist focused on building intelligent systems that remove the manual work from your business and let your team focus on what matters.
                </p>
                <p>
                    With hands-on experience in Python automation, LLM integration, web scraping, and no-code/low-code platforms like n8n and Make, I turn complex automation challenges into clean, reliable solutions.
                </p>
                <p>
                    I believe AI should deliver real ROI — not hype. Every project I take on starts with understanding your actual workflow and ends with a system that saves time and money from day one.
                </p>
                <div class="about-links">
                    <a href="{{ $github }}" target="_blank" rel="noopener" class="about-link">
                        <i class="fa-brands fa-github"></i> GitHub
                    </a>
                    <a href="mailto:{{ $email }}" class="about-link">
                        <i class="fa-solid fa-envelope"></i> Email Me
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" style="background: var(--bg2);">
    <div class="container">
        <div class="contact-wrap">
            <div class="contact-header">
                <span class="section-tag">Contact</span>
                <h2 class="section-title">Let's Build Something</h2>
                <p class="section-sub" style="margin: 0 auto;">Ready to automate your workflows? Tell me about your project and I'll get back to you within 24 hours.</p>
            </div>

            <div class="contact-form">
                @if(session('success'))
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="Shorifa Akter" value="{{ old('name') }}" required>
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required>
                        @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label for="message">Tell Me About Your Project</label>
                        <textarea id="message" name="message" placeholder="What process do you want to automate? What's the current bottleneck?..." required>{{ old('message') }}</textarea>
                        @error('message')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="form-submit">
                        <i class="fa-solid fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-inner">
        <p style="margin-bottom:0.5rem;">
            <a href="{{ $github }}" target="_blank" rel="noopener">
                <i class="fa-brands fa-github"></i> github.com/shorifa1234
            </a>
            &nbsp;&nbsp;·&nbsp;&nbsp;
            <a href="mailto:{{ $email }}">{{ $email }}</a>
        </p>
        <p>&copy; {{ date('Y') }} {{ $name }}. Built with Laravel.</p>
    </div>
</footer>

</body>
</html>
