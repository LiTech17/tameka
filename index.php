<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Deltacomm AI Audit and Strategy: Secure your AI investment with proven ROI. Stop Guessing. Start Scaling.">
  <title>Deltacomm - AI Audit & Strategy</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <style>
    /* === MOBILE-FIRST CSS VARIABLES === */
    :root {
      --brand-green: #00ff00;
      --brand-green-dark: #00cc00;
      --brand-green-darker: #009900;
      --brand-green-light: rgba(0, 255, 0, 0.1);
      --text-primary: #0a0a0a;
      --text-secondary: #525252;
      --surface: #ffffff;
      --surface-elevated: #fafafa;
      --border-color: #e5e5e5;
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
      --shadow-xl: 0 16px 48px rgba(0, 0, 0, 0.15);
      --radius-sm: 8px;
      --radius-md: 12px;
      --radius-lg: 16px;
      --radius-xl: 24px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --transition-slow: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      
      /* Spacing */
      --space-xs: 0.25rem;
      --space-sm: 0.5rem;
      --space-md: 1rem;
      --space-lg: 1.5rem;
      --space-xl: 2rem;
      --space-2xl: 3rem;
    }

    /* === DARK THEME VARIABLES === */
    html.dark {
      --brand-green: #00ff00;
      --brand-green-dark: #00dd00;
      --brand-green-light: rgba(0, 255, 0, 0.15);
      --text-primary: #f5f5f5;
      --text-secondary: #a3a3a3;
      --surface: #0a0a0a;
      --surface-elevated: #141414;
      --border-color: #262626;
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.5);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.6);
      --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.7);
      --shadow-xl: 0 16px 48px rgba(0, 0, 0, 0.8);
    }

    /* === BASE STYLES === */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 80px;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: var(--surface);
      color: var(--text-primary);
      line-height: 1.6;
      transition: background-color var(--transition), color var(--transition);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      overflow-x: hidden;
    }

    /* === TYPOGRAPHY === */
    h1, h2, h3, h4, h5, h6 { 
      font-weight: 800; 
      line-height: 1.2; 
      color: var(--text-primary); 
      margin-bottom: var(--space-md);
    }

    p { 
      color: var(--text-secondary); 
      margin-bottom: var(--space-md);
    }

    /* === HEADER & NAVIGATION === */
    .site-header { 
      position: sticky; 
      top: 0; 
      z-index: 1000; 
      background: rgba(255, 255, 255, 0.85); 
      backdrop-filter: blur(12px); 
      -webkit-backdrop-filter: blur(12px); 
      border-bottom: 1px solid var(--border-color); 
      transition: var(--transition); 
    }

    html.dark .site-header { 
      background: rgba(10, 10, 10, 0.85); 
    }

    .logo-container { 
      display: flex; 
      align-items: center; 
      gap: var(--space-sm); 
      text-decoration: none; 
      transition: var(--transition); 
    }

    .logo-wrap { 
      background: var(--brand-green); 
      padding: 8px 12px; 
      border-radius: var(--radius-md); 
      box-shadow: 0 0 20px rgba(0, 255, 0, 0.3); 
      transition: var(--transition); 
    }

    .logo { 
      height: 32px; 
      width: auto; 
      display: block; 
    }

    .company-name { 
      font-size: 1.5rem; 
      font-weight: 900; 
      color: var(--text-primary); 
      letter-spacing: -0.02em; 
    }

    .company-tagline { 
      font-size: 0.75rem; 
      font-weight: 600; 
      color: var(--brand-green-dark); 
      text-transform: uppercase; 
      letter-spacing: 0.05em; 
    }

    .nav-link-custom { 
      color: var(--text-secondary); 
      text-decoration: none; 
      font-weight: 600; 
      font-size: 0.95rem; 
      padding: var(--space-sm) var(--space-md); 
      border-radius: var(--radius-sm); 
      transition: var(--transition); 
      position: relative; 
    }

    .nav-link-custom:hover { 
      color: var(--text-primary); 
      background: var(--surface-elevated); 
    }

    /* === BUTTONS === */
    .btn-primary-custom { 
      background: var(--brand-green); 
      color: #000; 
      border: none; 
      padding: var(--space-md) var(--space-lg); 
      font-weight: 700; 
      font-size: 0.95rem; 
      border-radius: var(--radius-md); 
      transition: var(--transition); 
      box-shadow: 0 0 20px rgba(0, 255, 0, 0.3); 
      text-decoration: none; 
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: var(--space-sm);
    }

    .btn-primary-custom:hover { 
      background: var(--brand-green-dark); 
      transform: translateY(-2px); 
      box-shadow: 0 0 30px rgba(0, 255, 0, 0.5); 
      color: #000; 
    }

    .btn-large { 
      padding: var(--space-md) var(--space-xl); 
      font-size: 1.1rem; 
    }

    /* === THEME TOGGLE === */
    .theme-toggle { 
      background: var(--surface-elevated); 
      border: 2px solid var(--border-color); 
      color: var(--text-primary); 
      width: 44px; 
      height: 44px; 
      border-radius: 50%; 
      display: flex; 
      align-items: center; 
      justify-content: center; 
      transition: var(--transition); 
      cursor: pointer; 
      flex-shrink: 0;
    }

    .theme-toggle:hover {
      border-color: var(--brand-green);
      transform: scale(1.05);
    }

    /* === HERO SECTION === */
    .hero-section { 
      padding: var(--space-2xl) 0; 
      background: linear-gradient(135deg, var(--surface) 0%, var(--surface-elevated) 100%); 
      position: relative; 
      overflow: hidden; 
      min-height: 80vh;
      display: flex;
      align-items: center;
    }

    .eyebrow { 
      display: inline-flex; 
      align-items: center; 
      gap: var(--space-sm); 
      font-size: 0.875rem; 
      font-weight: 700; 
      text-transform: uppercase; 
      letter-spacing: 0.1em; 
      color: var(--brand-green-dark); 
      background: var(--brand-green-light);
      padding: var(--space-sm) var(--space-md); 
      border-radius: var(--radius-xl); 
      margin-bottom: var(--space-lg); 
      border: 1px solid rgba(0, 255, 0, 0.2); 
    }

    .hero-title { 
      font-size: clamp(2.5rem, 5vw, 4rem); 
      font-weight: 900; 
      line-height: 1.1; 
      margin-bottom: var(--space-lg); 
      background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%); 
      -webkit-background-clip: text; 
      -webkit-text-fill-color: transparent; 
      background-clip: text; 
    }

    /* === SECTIONS === */
    .section { 
      padding: var(--space-2xl) 0; 
      position: relative; 
    }

    .section-header { 
      text-align: center; 
      margin-bottom: var(--space-2xl); 
      max-width: 800px; 
      margin-left: auto; 
      margin-right: auto; 
    }

    .section-title { 
      font-size: clamp(2rem, 4vw, 3rem); 
      font-weight: 900; 
      margin-bottom: var(--space-md); 
      color: var(--text-primary); 
    }

    /* === ENHANCED AGENT SECTION === */
    .agent-section-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: var(--space-xl);
      padding: var(--space-2xl) 0;
      background: linear-gradient(180deg, var(--surface-elevated) 0%, var(--surface) 100%);
      position: relative;
    }

    .agent-header {
      text-align: center;
      max-width: 600px;
    }

    .agent-subtitle {
      font-size: 1.1rem;
      color: var(--text-secondary);
      margin-bottom: var(--space-lg);
    }

    .agent-features {
      display: flex;
      flex-wrap: wrap;
      gap: var(--space-md);
      justify-content: center;
      margin-bottom: var(--space-xl);
    }

    .agent-feature {
      display: flex;
      align-items: center;
      gap: var(--space-sm);
      padding: var(--space-sm) var(--space-md);
      background: var(--brand-green-light);
      border: 1px solid rgba(0, 255, 0, 0.2);
      border-radius: var(--radius-lg);
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--brand-green-dark);
    }

    .agent-feature i {
      font-size: 1.1rem;
    }

    .agent-iframe-container {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto;
      position: relative;
    }

    .agent-iframe-wrap {
      width: 100%;
      height: 600px;
      border: 3px solid var(--brand-green);
      border-radius: var(--radius-xl);
      overflow: hidden;
      box-shadow: var(--shadow-xl);
      background: var(--surface);
      position: relative;
      transition: var(--transition);
    }

    .agent-iframe-wrap:hover {
      box-shadow: var(--shadow-xl), 0 0 40px rgba(0, 255, 0, 0.2);
      transform: translateY(-2px);
    }

    .agent-iframe {
      width: 100%;
      height: 100%;
      border: none;
      display: block;
    }

    .agent-loading {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--surface);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: var(--space-md);
      z-index: 10;
      transition: opacity var(--transition);
    }

    .loading-spinner {
      width: 40px;
      height: 40px;
      border: 3px solid var(--border-color);
      border-top: 3px solid var(--brand-green);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .agent-controls {
      display: flex;
      gap: var(--space-md);
      margin-top: var(--space-lg);
      flex-wrap: wrap;
      justify-content: center;
    }

    .agent-cta {
      text-align: center;
      margin-top: var(--space-xl);
      padding: var(--space-lg);
      background: var(--brand-green-light);
      border-radius: var(--radius-lg);
      border: 1px solid rgba(0, 255, 0, 0.2);
    }

    /* === FLOATING AGENT BUTTON === */
    .floating-agent-btn {
      position: fixed;
      bottom: var(--space-xl);
      right: var(--space-xl);
      z-index: 10000;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: var(--brand-green);
      color: #000;
      font-size: 1.5rem;
      font-weight: 700;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: var(--shadow-lg);
      transition: var(--transition);
      border: none;
      cursor: pointer;
    }

    .floating-agent-btn:hover {
      transform: scale(1.1) rotate(5deg);
      background: var(--brand-green-dark);
      box-shadow: var(--shadow-xl);
    }

    .floating-agent-btn .pulse {
      position: absolute;
      top: -4px;
      left: -4px;
      right: -4px;
      bottom: -4px;
      border: 2px solid var(--brand-green);
      border-radius: 50%;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% {
        transform: scale(1);
        opacity: 1;
      }
      100% {
        transform: scale(1.3);
        opacity: 0;
      }
    }

    /* === ACCESSIBILITY === */
    .skip-link { 
      position: absolute; 
      top: -40px; 
      left: 0; 
      background: var(--brand-green); 
      color: #000; 
      padding: var(--space-sm) var(--space-md); 
      text-decoration: none; 
      font-weight: 700; 
      z-index: 100; 
    }

    .skip-link:focus { 
      top: 0; 
    }

    *:focus-visible { 
      outline: 3px solid var(--brand-green); 
      outline-offset: 2px; 
    }

    /* === RESPONSIVE DESIGN === */
    @media (max-width: 768px) {
      .hero-section { 
        padding: var(--space-xl) 0; 
        min-height: 70vh;
      }

      .section { 
        padding: var(--space-xl) 0; 
      }

      .agent-iframe-wrap {
        height: 500px;
        border-width: 2px;
      }

      .agent-features {
        flex-direction: column;
        align-items: center;
      }

      .agent-feature {
        width: 100%;
        max-width: 300px;
        justify-content: center;
      }

      .floating-agent-btn {
        bottom: var(--space-lg);
        right: var(--space-lg);
        width: 50px;
        height: 50px;
        font-size: 1.25rem;
      }

      .agent-controls {
        flex-direction: column;
        align-items: center;
      }

      .btn-primary-custom {
        width: 100%;
        max-width: 300px;
      }
    }

    @media (max-width: 480px) {
      .hero-title {
        font-size: 2rem;
      }

      .section-title {
        font-size: 1.75rem;
      }

      .agent-iframe-wrap {
        height: 400px;
      }

      .container {
        padding-left: var(--space-md);
        padding-right: var(--space-md);
      }
    }

    /* === REDUCED MOTION SUPPORT === */
    @media (prefers-reduced-motion: reduce) { 
      *, *::before, *::after { 
        animation-duration: 0.01ms !important; 
        animation-iteration-count: 1 !important; 
        transition-duration: 0.01ms !important; 
        scroll-behavior: auto !important; 
      } 
    }

    /* === CUSTOM UTILITIES === */
    .text-gradient {
      background: linear-gradient(135deg, var(--brand-green), var(--brand-green-dark));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .badge-custom {
      display: inline-flex;
      align-items: center;
      gap: var(--space-xs);
      padding: var(--space-xs) var(--space-sm);
      background: var(--surface-elevated);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-lg);
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--text-secondary);
    }

    .btn-secondary-custom {
      background: transparent;
      color: var(--text-primary);
      border: 2px solid var(--border-color);
      padding: var(--space-md) var(--space-lg);
      font-weight: 600;
      border-radius: var(--radius-md);
      transition: var(--transition);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: var(--space-sm);
    }

    .btn-secondary-custom:hover {
      border-color: var(--brand-green);
      color: var(--brand-green);
      transform: translateY(-1px);
    }
  </style>

  <script>
    const JOTFORM_AGENT_URL = "https://agent.jotform.com/019a728cff217f129c509ff68e8d48a701ce";
    const AI_AGENT_NAME = "Tameka";
  </script>
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <header class="site-header" id="header">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between py-3">
        <a href="#hero" class="logo-container" aria-label="Deltacomm home">
          <div class="logo-wrap">
            <img src="logo.png" alt="Deltacomm logo" class="logo" onerror="this.onerror=null;this.src='https://placehold.co/80x32/00ff00/000?text=DC'">
          </div>
          <div>
            <div class="company-name">Deltacomm</div>
            <div class="company-tagline">AI Audit & Strategy</div>
          </div>
        </a>

        <div class="d-flex align-items-center gap-3">
          <nav class="d-none d-lg-flex align-items-center gap-2" aria-label="Primary navigation">
            <a href="#problem" class="nav-link-custom">Pain Points</a>
            <a href="#solution" class="nav-link-custom">Process</a>
            <a href="#deliverables" class="nav-link-custom">Deliverables</a>
            <a href="#agent-section" class="nav-link-custom">Meet Tameka</a>
            <a href="#contact" class="btn-primary-custom">Get Started</a>
          </nav>

          <button id="theme-toggle" class="theme-toggle" aria-label="Toggle dark mode" aria-pressed="false">
            <span id="theme-icon" aria-hidden="true">🌙</span>
          </button>

          <button class="theme-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-label="Open navigation menu">
            <span aria-hidden="true">☰</span>
          </button>
        </div>
      </div>
    </div>
  </header>

  <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="mobileNavLabel">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <nav class="d-flex flex-column gap-3">
        <a href="#hero" class="nav-link-custom" data-bs-dismiss="offcanvas">Home</a>
        <a href="#problem" class="nav-link-custom" data-bs-dismiss="offcanvas">Pain Points</a>
        <a href="#solution" class="nav-link-custom" data-bs-dismiss="offcanvas">Process</a>
        <a href="#deliverables" class="nav-link-custom" data-bs-dismiss="offcanvas">Deliverables</a>
        <a href="#technical" class="nav-link-custom" data-bs-dismiss="offcanvas">Technical</a>
        <a href="#agent-section" class="nav-link-custom" data-bs-dismiss="offcanvas">Meet Tameka</a>
        <a href="#contact" class="btn-primary-custom w-100 text-center" data-bs-dismiss="offcanvas">Get Started</a>
      </nav>
    </div>
  </div>

  <main id="main-content">
    
    <section id="hero" class="hero-section">
      <div class="container text-center">
          <div class="eyebrow">AI Readiness & ROI Assurance</div>
          <h1 class="hero-title">Stop Guessing. Start Scaling. Secure Your AI Investment.</h1>
          <p class="hero-subtitle">The Deltacomm AI Audit: A comprehensive, evidence-based evaluation to guarantee your AI integration is secure, scalable, manageable, and profitable.</p>
          <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center align-items-center my-4">
            <a href="#contact" class="btn-primary-custom btn-large">Request Your 30-Min Discovery Session</a>
            <a href="#deliverables" class="btn-secondary-custom">See Sample Report</a>
          </div>
          <div class="badge-group d-flex gap-2 justify-content-center flex-wrap">
            <span class="badge-custom">Secure</span>
            <span class="badge-custom">Scalable</span>
            <span class="badge-custom">Compliant</span>
          </div>
      </div>
    </section>

    <section id="problem" class="section"></section>
    <section id="solution" class="section" style="background: var(--surface-elevated);"></section>
    <section id="deliverables" class="section"></section>
    <section id="technical" class="section" style="background: var(--surface-elevated);"></section>

    <!-- Enhanced Agent Section -->
    <section id="agent-section" class="agent-section-container">
        <div class="container">
            <div class="agent-header">
                <h2 class="section-title mb-3">Meet <span class="text-gradient">Tameka</span>: Your AI Audit Assistant</h2>
                <p class="agent-subtitle">
                    Interact directly with Tameka for an instant presentation pitch and preliminary answers about our AI Audit process.
                </p>
            </div>

            <div class="agent-features">
                <div class="agent-feature">
                    <i class="fas fa-bolt"></i>
                    <span>Instant Responses</span>
                </div>
                <div class="agent-feature">
                    <i class="fas fa-chart-line"></i>
                    <span>ROI Analysis</span>
                </div>
                <div class="agent-feature">
                    <i class="fas fa-shield-alt"></i>
                    <span>Security Assessment</span>
                </div>
                <div class="agent-feature">
                    <i class="fas fa-rocket"></i>
                    <span>Scalability Check</span>
                </div>
            </div>

            <div class="agent-iframe-container">
                <div class="agent-iframe-wrap">
                    <div class="agent-loading" id="agentLoading">
                        <div class="loading-spinner"></div>
                        <p>Loading Tameka AI Assistant...</p>
                    </div>
                    <iframe 
                        id="Tameka-iframe" 
                        class="agent-iframe" 
                        title="Tameka - Deltacomm AI Audit Assistant" 
                        src="https://agent.jotform.com/019a728cff217f129c509ff68e8d48a701ce"
                        loading="lazy"
                        allow="microphone"
                        sandbox="allow-scripts allow-same-origin allow-popups allow-forms"
                        onload="document.getElementById('agentLoading').style.opacity = '0'; setTimeout(() => { document.getElementById('agentLoading').style.display = 'none'; }, 300);"
                    ></iframe>
                </div>
            </div>

            <div class="agent-controls">
                <button class="btn-primary-custom" onclick="document.getElementById('Tameka-iframe').src = document.getElementById('Tameka-iframe').src">
                    <i class="fas fa-sync-alt"></i> Restart Conversation
                </button>
                <a href="#contact" class="btn-secondary-custom">
                    <i class="fas fa-calendar"></i> Schedule Live Demo
                </a>
            </div>

            <div class="agent-cta">
                <h4 class="mb-2">Ready for a Human Touch?</h4>
                <p class="mb-3">While Tameka can handle initial questions, our AI experts are ready to provide personalized consultation.</p>
                <a href="#contact" class="btn-primary-custom">
                    <i class="fas fa-handshake"></i> Connect with Our Team
                </a>
            </div>
        </div>
    </section>

    <section id="contact" class="section" style="background: linear-gradient(135deg, rgba(0, 255, 0, 0.05) 0%, rgba(0, 255, 0, 0.02) 100%);"></section>
  </main>

  <!-- Floating Agent Button -->
  <button class="floating-agent-btn" onclick="scrollToAgent()" aria-label="Chat with Tameka AI Assistant">
    <div class="pulse"></div>
    <span>AI</span>
  </button>

  <footer class="site-footer">
    <div class="container">
      <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">
        &copy; 2025 Deltacomm AI Audit & Strategy. All rights reserved.
      </p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://kit.fontawesome.com/a2d1234567.js" crossorigin="anonymous"></script>

  <script>
    (function() {
      'use strict';
      
      // Theme Management
      const htmlEl = document.documentElement;
      const toggleBtn = document.getElementById('theme-toggle');
      const iconEl = document.getElementById('theme-icon');
      const STORAGE_KEY = 'deltacomm-theme';

      function setTheme(isDark) {
        if (isDark) {
          htmlEl.classList.add('dark');
          iconEl.textContent = '☀️';
          toggleBtn.setAttribute('aria-pressed', 'true');
          localStorage.setItem(STORAGE_KEY, 'dark');
        } else {
          htmlEl.classList.remove('dark');
          iconEl.textContent = '🌙';
          toggleBtn.setAttribute('aria-pressed', 'false');
          localStorage.setItem(STORAGE_KEY, 'light');
        }
      }

      const savedTheme = localStorage.getItem(STORAGE_KEY);
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      setTheme(savedTheme === 'dark' || (!savedTheme && prefersDark));
      
      toggleBtn.addEventListener('click', () => {
        setTheme(!htmlEl.classList.contains('dark'));
      });

      // Header Scroll Effect
      const header = document.getElementById('header');
      window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
          header.classList.add('scrolled');
        } else {
          header.classList.remove('scrolled');
        }
      });

      // Agent Section Functionality
      function scrollToAgent() {
        document.getElementById('agent-section').scrollIntoView({ 
          behavior: 'smooth',
          block: 'start'
        });
      }

      // Enhanced iframe loading
      const agentIframe = document.getElementById('Tameka-iframe');
      const agentLoading = document.getElementById('agentLoading');

      agentIframe.addEventListener('load', function() {
        agentLoading.style.opacity = '0';
        setTimeout(() => {
          agentLoading.style.display = 'none';
        }, 300);
      });

      // Error handling for iframe
      agentIframe.addEventListener('error', function() {
        agentLoading.innerHTML = `
          <i class="fas fa-exclamation-triangle" style="font-size: 2rem; color: var(--brand-green); margin-bottom: 1rem;"></i>
          <p>Unable to load Tameka. Please try again later.</p>
          <button class="btn-primary-custom" onclick="location.reload()">
            <i class="fas fa-redo"></i> Retry
          </button>
        `;
      });

      // Mobile navigation enhancement
      const mobileNavLinks = document.querySelectorAll('#mobileNav .nav-link-custom');
      mobileNavLinks.forEach(link => {
        link.addEventListener('click', function() {
          const offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('mobileNav'));
          offcanvas.hide();
        });
      });

      // Performance optimization
      if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              const iframe = entry.target.querySelector('iframe');
              if (iframe && !iframe.src) {
                iframe.src = iframe.getAttribute('data-src');
                iframe.removeAttribute('data-src');
              }
            }
          });
        });

        observer.observe(document.getElementById('agent-section'));
      }

      // Reduced motion support
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.style.setProperty('--transition', 'none');
        document.documentElement.style.setProperty('--transition-slow', 'none');
      }

    })();
  </script>
</body>
</html>