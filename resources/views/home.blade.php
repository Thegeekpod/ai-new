<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AI Consultant | AI Consulting Services &amp; Custom AI Solutions</title>
  <meta name="description" content="AI Consultant is a full-service AI consulting agency helping startups and growing enterprises build AI automation, custom AI agents, chatbots, voice AI, and RAG systems." />
  <meta name="keywords" content="AI Consulting Services, AI Automation Agency, AI Consulting Company, AI Agents Development, Custom AI Development, AI Business Automation, AI Solutions for Businesses" />
  <link rel="canonical" href="https://ai-consultant.agency/" />

  <!-- Open Graph -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://ai-consultant.agency/" />
  <meta property="og:title" content="AI Consultant — We Make AI Work for Your Business" />
  <meta property="og:description" content="Transform your business with intelligent AI solutions, workflow automation, custom AI agents, and production AI software." />
  <meta property="og:site_name" content="AI Consultant" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="AI Consultant — We Make AI Work for Your Business" />
  <meta name="twitter:description" content="Full-service AI consulting, automation, and custom AI development for ambitious businesses." />

  <!-- Fonts: Space Grotesk + Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />

  <!-- Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/variables.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/animations.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/main.css') }}" />

  <!-- Structured Data -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "ProfessionalService",
    "name": "AI Consultant",
    "url": "https://ai-consultant.agency",
    "description": "Full-service AI consulting and development agency specializing in AI consulting services, AI business automation, AI agents, voice AI, and custom AI software.",
    "areaServed": ["IN", "US", "GB", "AE", "Worldwide"],
    "serviceType": [
      "AI Consulting & Strategy",
      "AI Business Automation",
      "AI Agents Development",
      "AI Chatbots & WhatsApp Automation",
      "AI Voice Agents",
      "Custom AI Software Development"
    ]
  }
  </script>

  <!-- ES Module Import Map for Three.js -->
  <script type="importmap">
  {
    "imports": {
      "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.min.js"
    }
  }
  </script>
</head>
<body>
  <a href="#main-content" class="sr-only">Skip to main content</a>

  <!-- =======================================================================
       GLOBAL HEADER & NAVIGATION
       ======================================================================= -->
  <header class="site-header" id="site-header">
    <div class="container header-inner">
      <a href="#hero" class="brand-logo" aria-label="AI Consultant Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z" />
          </svg>
        </span>
        <span>AI Consultant</span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item">
          <a href="#hero" class="nav-link is-active" data-nav="hero">Home</a>
        </div>

        <div class="nav-item" data-dropdown>
          <a href="#services" class="nav-link" data-nav="services" aria-expanded="false" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </a>
          <div class="nav-dropdown nav-mega" role="menu">
            <div class="mega-grid">
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon"><i data-lucide="compass"></i></span>
                <span><strong>AI Consulting</strong><small>Strategy &amp; ROI roadmap</small></span>
              </a>
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon mega-icon--cyan"><i data-lucide="workflow"></i></span>
                <span><strong>AI Automation</strong><small>CRM, ops &amp; workflows</small></span>
              </a>
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon"><i data-lucide="bot"></i></span>
                <span><strong>AI Agents</strong><small>Autonomous task agents</small></span>
              </a>
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon mega-icon--cyan"><i data-lucide="message-square"></i></span>
                <span><strong>AI Chatbots</strong><small>Web &amp; WhatsApp support</small></span>
              </a>
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon"><i data-lucide="phone-call"></i></span>
                <span><strong>Voice AI</strong><small>Inbound call receptionists</small></span>
              </a>
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon mega-icon--cyan"><i data-lucide="code-2"></i></span>
                <span><strong>Custom AI Dev</strong><small>RAG &amp; tailored software</small></span>
              </a>
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon"><i data-lucide="globe"></i></span>
                <span><strong>Web Development</strong><small>Fast, scalable web apps</small></span>
              </a>
              <a href="#services" class="mega-item" role="menuitem">
                <span class="mega-icon mega-icon--cyan"><i data-lucide="trending-up"></i></span>
                <span><strong>SEO</strong><small>Technical &amp; AI search growth</small></span>
              </a>
            </div>
            <div class="mega-footer">
              <span>Not sure where to start?</span>
              <a href="#cta" data-open-modal="consultation">Book a Free Audit →</a>
            </div>
          </div>
        </div>

        <div class="nav-item">
          <a href="#solutions" class="nav-link" data-nav="solutions">Solutions</a>
        </div>

        <div class="nav-item" data-dropdown>
          <a href="#industries" class="nav-link" data-nav="industries" aria-expanded="false" aria-haspopup="true">
            Industries
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </a>
          <div class="nav-dropdown nav-mega" role="menu">
            <div class="mega-grid">
              <a href="#industries" class="mega-item" role="menuitem" data-industry-jump="healthcare">
                <span class="mega-icon"><i data-lucide="heart-pulse"></i></span>
                <span><strong>Healthcare</strong><small>Patient triage &amp; booking</small></span>
              </a>
              <a href="#industries" class="mega-item" role="menuitem" data-industry-jump="real-estate">
                <span class="mega-icon mega-icon--cyan"><i data-lucide="building-2"></i></span>
                <span><strong>Real Estate</strong><small>Lead qualification &amp; CRM</small></span>
              </a>
              <a href="#industries" class="mega-item" role="menuitem" data-industry-jump="ecommerce">
                <span class="mega-icon"><i data-lucide="shopping-bag"></i></span>
                <span><strong>E-commerce</strong><small>Order tracking &amp; support</small></span>
              </a>
              <a href="#industries" class="mega-item" role="menuitem" data-industry-jump="education">
                <span class="mega-icon mega-icon--cyan"><i data-lucide="graduation-cap"></i></span>
                <span><strong>Education</strong><small>Admissions &amp; study AI</small></span>
              </a>
              <a href="#industries" class="mega-item" role="menuitem" data-industry-jump="manufacturing">
                <span class="mega-icon"><i data-lucide="factory"></i></span>
                <span><strong>Manufacturing</strong><small>Ops reporting &amp; ERP AI</small></span>
              </a>
              <a href="#industries" class="mega-item" role="menuitem" data-industry-jump="professional-services">
                <span class="mega-icon mega-icon--cyan"><i data-lucide="briefcase"></i></span>
                <span><strong>Professional Services</strong><small>Docs &amp; client onboarding</small></span>
              </a>
            </div>
            <div class="mega-footer">
              <span>Tailored AI for every sector</span>
              <a href="#industries">View All Industries →</a>
            </div>
          </div>
        </div>

        <div class="nav-item">
          <a href="#case-studies" class="nav-link" data-nav="case-studies">Case Studies</a>
        </div>

        <div class="nav-item">
          <a href="#process" class="nav-link" data-nav="process">About</a>
        </div>
      </nav>

      <div class="header-actions">
        <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation">
          Let's Talk
        </button>
        <button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-menu" id="mobile-menu" data-lenis-prevent aria-hidden="true">
    <nav aria-label="Mobile Navigation">
      <ul class="mobile-nav-list">
        <li><a href="#hero" class="mobile-nav-link">Home</a></li>
        <li class="mobile-acc-item">
          <button type="button" class="mobile-nav-link mobile-acc-btn" aria-expanded="false">
            <span>Services</span>
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="mobile-sublinks" hidden>
            <a href="#services">AI Consulting</a>
            <a href="#services">AI Automation</a>
            <a href="#services">AI Agents</a>
            <a href="#services">AI Chatbots</a>
            <a href="#services">Voice AI</a>
            <a href="#services">Custom AI Dev</a>
            <a href="#services">Web Development</a>
            <a href="#services">SEO</a>
          </div>
        </li>
        <li><a href="#solutions" class="mobile-nav-link">Solutions</a></li>
        <li class="mobile-acc-item">
          <button type="button" class="mobile-nav-link mobile-acc-btn" aria-expanded="false">
            <span>Industries</span>
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="mobile-sublinks" hidden>
            <a href="#industries" data-industry-jump="healthcare">Healthcare</a>
            <a href="#industries" data-industry-jump="real-estate">Real Estate</a>
            <a href="#industries" data-industry-jump="ecommerce">E-commerce</a>
            <a href="#industries" data-industry-jump="education">Education</a>
            <a href="#industries" data-industry-jump="manufacturing">Manufacturing</a>
            <a href="#industries" data-industry-jump="professional-services">Professional Services</a>
          </div>
        </li>
        <li><a href="#case-studies" class="mobile-nav-link">Case Studies</a></li>
        <li><a href="#process" class="mobile-nav-link">About</a></li>
      </ul>
    </nav>
    <div class="mobile-menu-footer">
      <button type="button" class="btn btn--primary btn--full" data-open-modal="consultation">
        Let's Talk — Book Consultation
      </button>
    </div>
  </div>

  <main id="main-content">
    <!-- =====================================================================
         SECTION 01: HERO — AI NEURAL UNIVERSE
         ===================================================================== -->
    <section class="hero" id="hero">
      <div class="container hero-grid">
        <div class="hero-content">
          <div class="hero-eyebrow" data-hero-eyebrow>
            <span class="eyebrow-dot"></span>
            AI CONSULTING · AUTOMATION · DEVELOPMENT
          </div>
          <h1 class="hero-title" data-hero-title>
            <span class="hero-title-line">We Make <span class="text-gradient">AI</span> Work</span>
            <span class="hero-title-line">for <span class="text-gradient text-nowrap">Your Business.</span></span>
          </h1>
          <p class="hero-description" data-hero-desc>
            Turn complex business challenges into intelligent opportunities. We design, build and implement AI solutions that help your business work smarter, move faster and grow further.
          </p>
          <div class="hero-ctas" data-hero-ctas>
            <a href="#solutions" class="btn btn--primary">
              Explore Our Solutions
              <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
            <button type="button" class="btn btn--secondary" data-open-modal="consultation">
              Book a Free Consultation
            </button>
          </div>
          <div class="hero-trust" data-hero-trust>
            <span class="hero-trust-dot"></span>
            <span>Your Partner in Practical AI Transformation.</span>
          </div>
        </div>

        <div class="hero-visual" data-hero-visual>
          <div class="hero-visual-glow" aria-hidden="true"></div>
          <div class="hero-auto-board" id="hero-auto-board" aria-label="Interactive AI Automation Workflow Visualization">
            <!-- Top Bar -->
            <div class="auto-board-topbar">
              <div class="auto-board-dots" aria-hidden="true">
                <span></span><span></span><span></span>
              </div>
              <div class="auto-board-status">
                <span class="auto-status-dot"></span>
                <span>Autonomous Workflow · Active</span>
              </div>
            </div>

            <div class="auto-canvas-area">
              <svg class="hero-auto-svg" viewBox="0 0 520 340" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                  <linearGradient id="autoLineGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#6558E8" />
                    <stop offset="50%" stop-color="#8B5CF6" />
                    <stop offset="100%" stop-color="#06B6D4" />
                  </linearGradient>
                </defs>
                <!-- Input Triggers (x=130, x=390, y=68) -> Core (x=260, y=140) -->
                <path class="auto-svg-path" data-flow="in-1" d="M 130 68 C 130 112, 240 102, 260 140" stroke="url(#autoLineGrad)" stroke-width="2.2" stroke-dasharray="5 5" opacity="0.7" />
                <path class="auto-svg-path" data-flow="in-2" d="M 390 68 C 390 112, 280 102, 260 140" stroke="url(#autoLineGrad)" stroke-width="2.2" stroke-dasharray="5 5" opacity="0.7" />
                <!-- Core (x=260, y=206) -> Output Actions (x=84, x=260, x=436, y=268) -->
                <path class="auto-svg-path" data-flow="out-1" d="M 260 206 C 210 242, 95 232, 84 268" stroke="url(#autoLineGrad)" stroke-width="2.4" opacity="0.75" />
                <path class="auto-svg-path" data-flow="out-2" d="M 260 206 L 260 268" stroke="url(#autoLineGrad)" stroke-width="2.4" opacity="0.75" />
                <path class="auto-svg-path" data-flow="out-3" d="M 260 206 C 310 242, 425 232, 436 268" stroke="url(#autoLineGrad)" stroke-width="2.4" opacity="0.75" />

                <!-- Animated Data Pulses -->
                <circle r="4.5" fill="#6558E8">
                  <animateMotion dur="2.3s" repeatCount="indefinite" path="M 130 68 C 130 112, 240 102, 260 140" />
                </circle>
                <circle r="4.5" fill="#06B6D4">
                  <animateMotion dur="2.7s" repeatCount="indefinite" path="M 390 68 C 390 112, 280 102, 260 140" />
                </circle>
                <circle r="4.5" fill="#8B5CF6">
                  <animateMotion dur="2.1s" begin="0.35s" repeatCount="indefinite" path="M 260 206 C 210 242, 95 232, 84 268" />
                </circle>
                <circle r="4.5" fill="#06B6D4">
                  <animateMotion dur="1.8s" begin="0.7s" repeatCount="indefinite" path="M 260 206 L 260 268" />
                </circle>
                <circle r="4.5" fill="#6558E8">
                  <animateMotion dur="2.2s" begin="1.0s" repeatCount="indefinite" path="M 260 206 C 310 242, 425 232, 436 268" />
                </circle>
              </svg>

              <!-- Top Row: Triggers -->
              <div class="auto-row auto-row--top">
                <div class="auto-node" data-auto-info="Enquiry captured from Web, WhatsApp, or Voice.">
                  <div class="auto-node-icon"><i data-lucide="message-square"></i></div>
                  <div>
                    <div class="auto-node-tag">Trigger 01</div>
                    <div class="auto-node-title">Customer Enquiry</div>
                  </div>
                </div>
                <div class="auto-node" data-auto-info="Docs &amp; CRM webhooks trigger instant AI parsing.">
                  <div class="auto-node-icon auto-node-icon--cyan"><i data-lucide="file-text"></i></div>
                  <div>
                    <div class="auto-node-tag">Trigger 02</div>
                    <div class="auto-node-title">Docs &amp; CRM Event</div>
                  </div>
                </div>
              </div>

              <!-- Center: AI Orchestrator Core -->
              <div class="auto-core-wrap">
                <div class="auto-core-card" data-auto-info="AI Core checks intent, RAG data &amp; routes actions.">
                  <div class="auto-core-badge">
                    <span class="pulse-dot auto-core-pulse"></span>
                    <span>AI Automation Engine</span>
                  </div>
                  <div class="auto-core-title">Intelligent Agent Orchestrator</div>
                  <div class="auto-core-pills">
                    <span>Reasoning</span>
                    <span>RAG Memory</span>
                    <span>API Routing</span>
                  </div>
                </div>
              </div>

              <!-- Bottom Row: Automated Actions -->
              <div class="auto-row auto-row--bottom">
                <div class="auto-node auto-node--compact" data-auto-info="Leads qualified &amp; synced into your CRM.">
                  <div class="auto-node-icon"><i data-lucide="database"></i></div>
                  <div class="auto-node-title">CRM Synced</div>
                  <div class="auto-node-sub">Lead qualified</div>
                </div>
                <div class="auto-node auto-node--compact" data-auto-info="Verified reply sent on Web &amp; WhatsApp.">
                  <div class="auto-node-icon auto-node-icon--cyan"><i data-lucide="bot"></i></div>
                  <div class="auto-node-title">Instant Reply</div>
                  <div class="auto-node-sub">Web &amp; WhatsApp</div>
                </div>
                <div class="auto-node auto-node--compact" data-auto-info="Calendar slot &amp; Voice follow-up booked.">
                  <div class="auto-node-icon"><i data-lucide="calendar-check"></i></div>
                  <div class="auto-node-title">Auto Booked</div>
                  <div class="auto-node-sub">Calendar &amp; Voice</div>
                </div>
              </div>
            </div>

            <!-- Live Execution Ticker -->
            <div class="auto-board-footer" id="auto-board-ticker">
              <span class="auto-ticker-pill">LIVE</span>
              <span class="auto-ticker-text" id="auto-ticker-text">Hover any node to inspect the AI workflow.</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 02: TECHNOLOGY ECOSYSTEM
         ===================================================================== -->
    <section class="section section--secondary" id="ecosystem">
      <div class="container">
        <div class="tech-eco-header">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Technology Ecosystem</span>
          <h2 class="section-heading section-heading--wide section-heading--center">
            Powered by the Technologies Shaping Tomorrow.
          </h2>
          <p class="section-lead section-lead--center">
            We combine the world's leading AI models, automation platforms and modern technologies to build intelligent business systems.
          </p>
        </div>

        <div class="tech-orbit-stage" data-ecosystem-grid>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">OA</div>
            <div><div class="tech-badge-name">OpenAI</div><div class="tech-badge-role">Reasoning &amp; Vision</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">AN</div>
            <div><div class="tech-badge-name">Anthropic</div><div class="tech-badge-role">Enterprise Agents</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">GG</div>
            <div><div class="tech-badge-name">Google Gemini</div><div class="tech-badge-role">Multimodal AI</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">n8n</div>
            <div><div class="tech-badge-name">n8n</div><div class="tech-badge-role">Workflow Engine</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">LC</div>
            <div><div class="tech-badge-name">LangChain</div><div class="tech-badge-role">Agent Orchestration</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">PY</div>
            <div><div class="tech-badge-name">Python</div><div class="tech-badge-role">AI &amp; Data Pipelines</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">NX</div>
            <div><div class="tech-badge-name">Next.js</div><div class="tech-badge-role">Modern Interfaces</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">PG</div>
            <div><div class="tech-badge-name">PostgreSQL</div><div class="tech-badge-role">Relational &amp; Vector</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">SB</div>
            <div><div class="tech-badge-name">Supabase</div><div class="tech-badge-role">Realtime Backend</div></div>
          </div>
          <div class="tech-badge-3d" data-eco-badge>
            <div class="tech-badge-icon">AWS</div>
            <div><div class="tech-badge-name">AWS</div><div class="tech-badge-role">Cloud Infrastructure</div></div>
          </div>
        </div>

        <div class="tech-more-wrap">
          <button type="button" class="btn btn--secondary btn--sm" id="tech-more-btn" aria-expanded="false">
            View More Technologies (7)
          </button>
        </div>
      </div>

      <div class="marquee-wrapper" aria-label="Supported AI technologies">
        <div class="marquee-track">
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>OpenAI</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>Anthropic</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>Google Gemini</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>n8n</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>LangChain</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>Python</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>Next.js</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>PostgreSQL</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>Supabase</span>
          <span class="marquee-pill"><span class="marquee-pill-dot"></span>AWS</span>
          <!-- Duplicate for seamless loop -->
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>OpenAI</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>Anthropic</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>Google Gemini</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>n8n</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>LangChain</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>Python</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>Next.js</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>PostgreSQL</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>Supabase</span>
          <span class="marquee-pill" aria-hidden="true"><span class="marquee-pill-dot"></span>AWS</span>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 03: BUSINESS CHALLENGES (CHAOS TO CLARITY)
         ===================================================================== -->
    <section class="section section--white" id="challenges">
      <div class="container challenges-layout">
        <div>
          <span class="eyebrow"><span class="eyebrow-dot"></span>From Chaos to Clarity</span>
          <h2 class="section-heading">Your Business Has Potential. AI Helps Unlock It.</h2>
          <p class="section-lead">
            Manual processes, disconnected tools and repetitive tasks prevent businesses from reaching their full potential.
          </p>

          <div class="challenges-list">
            <article class="challenge-row" data-challenge-item>
              <div class="challenge-row-head">
                <h3 class="challenge-problem">1. Repetitive Manual Work</h3>
                <span class="challenge-tag">AI Workflow Automation</span>
              </div>
              <p class="challenge-solution">Replace manual data entry, document sorting, and follow-ups with reliable, event-driven AI workflows.</p>
            </article>

            <article class="challenge-row" data-challenge-item>
              <div class="challenge-row-head">
                <h3 class="challenge-problem">2. Slow Customer Response</h3>
                <span class="challenge-tag">24/7 AI Agents &amp; Voice</span>
              </div>
              <p class="challenge-solution">Respond to enquiries in seconds across web chat, WhatsApp, and phone with context-aware AI assistants.</p>
            </article>

            <article class="challenge-row" data-challenge-item>
              <div class="challenge-row-head">
                <h3 class="challenge-problem">3. Disconnected Business Systems</h3>
                <span class="challenge-tag">Unified API &amp; CRM Sync</span>
              </div>
              <p class="challenge-solution">Bridge CRMs, ERPs, spreadsheets, and support desks into one synchronized operational pipeline.</p>
            </article>

            <article class="challenge-row" data-challenge-item>
              <div class="challenge-row-head">
                <h3 class="challenge-problem">4. Limited Operational Visibility</h3>
                <span class="challenge-tag">AI Data Intelligence</span>
              </div>
              <p class="challenge-solution">Turn scattered business records into searchable knowledge bases and real-time decision dashboards.</p>
            </article>
          </div>
        </div>

        <div class="challenges-right">
          <div class="clarity-stage" id="clarity-stage">
            <div class="clarity-topbar">
              <span class="clarity-topbar-title">System Transformation · Chaos → Clarity</span>
              <span class="clarity-topbar-badge">4 / 4 Systems Unified</span>
            </div>

            <div class="clarity-canvas-wrap">
              <svg class="clarity-svg" viewBox="0 0 500 380" fill="none" aria-hidden="true">
                <path class="clarity-line" d="M125 95 L250 190" stroke="#6558E8" stroke-width="2" stroke-dasharray="6 6" />
                <path class="clarity-line" d="M375 95 L250 190" stroke="#06B6D4" stroke-width="2" stroke-dasharray="6 6" />
                <path class="clarity-line" d="M125 285 L250 190" stroke="#8B5CF6" stroke-width="2" stroke-dasharray="6 6" />
                <path class="clarity-line" d="M375 285 L250 190" stroke="#6558E8" stroke-width="2" stroke-dasharray="6 6" />
                <circle r="4" fill="#6558E8"><animateMotion dur="2.2s" repeatCount="indefinite" path="M125 95 L250 190" /></circle>
                <circle r="4" fill="#06B6D4"><animateMotion dur="2.4s" repeatCount="indefinite" path="M375 95 L250 190" /></circle>
                <circle r="4" fill="#8B5CF6"><animateMotion dur="2.1s" repeatCount="indefinite" path="M125 285 L250 190" /></circle>
                <circle r="4" fill="#6558E8"><animateMotion dur="2.5s" repeatCount="indefinite" path="M375 285 L250 190" /></circle>
              </svg>
              <div class="clarity-core" data-clarity-core>AI Core</div>
              <div class="clarity-nodes">
                <div class="clarity-node" data-clarity-node="1">
                  <div class="clarity-node-label">Node 01 · Synced</div>
                  <div class="clarity-node-title">Automated Workflows</div>
                  <div class="clarity-node-sub">Event-driven triggers &amp; tasks</div>
                </div>
                <div class="clarity-node" data-clarity-node="2">
                  <div class="clarity-node-label">Node 02 · Instant</div>
                  <div class="clarity-node-title">Customer Assistants</div>
                  <div class="clarity-node-sub">Web, WhatsApp &amp; Voice AI</div>
                </div>
                <div class="clarity-node" data-clarity-node="3">
                  <div class="clarity-node-label">Node 03 · Unified</div>
                  <div class="clarity-node-title">Connected CRM &amp; ERP</div>
                  <div class="clarity-node-sub">Bidirectional API data sync</div>
                </div>
                <div class="clarity-node" data-clarity-node="4">
                  <div class="clarity-node-label">Node 04 · Clear</div>
                  <div class="clarity-node-title">Live Intelligence</div>
                  <div class="clarity-node-sub">Searchable RAG &amp; dashboards</div>
                </div>
              </div>
            </div>

            <div class="clarity-footer">
              <div class="clarity-stat">
                <strong>Unified</strong>
                <span>Tools &amp; Data</span>
              </div>
              <div class="clarity-stat">
                <strong>24/7</strong>
                <span>AI Execution</span>
              </div>
              <div class="clarity-stat">
                <strong>Real-Time</strong>
                <span>Visibility</span>
              </div>
            </div>
          </div>

          <div class="clarity-compare-card">
            <div class="clarity-compare-col">
              <div class="clarity-compare-tag clarity-compare-tag--before">Before AI</div>
              <ul>
                <li>Manual data entry &amp; follow-ups</li>
                <li>Delayed enquiry responses</li>
                <li>Siloed spreadsheets &amp; tools</li>
              </ul>
            </div>
            <div class="clarity-compare-col">
              <div class="clarity-compare-tag clarity-compare-tag--after">With AI Consultant</div>
              <ul>
                <li>Automated end-to-end workflows</li>
                <li>Instant 24/7 AI &amp; Voice replies</li>
                <li>Connected CRM, ERP &amp; insights</li>
              </ul>
            </div>
          </div>

          <div class="clarity-cta-card">
            <div>
              <div class="clarity-cta-title">Ready to Replace Manual Friction?</div>
              <p class="clarity-cta-sub">Map your highest-impact AI automation opportunities in a quick strategy call.</p>
            </div>
            <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-plan="AI Consulting & Strategy">
              Audit My Workflow
              <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 04: AI SOLUTIONS
         ===================================================================== -->
    <section class="section section--alternate" id="solutions">
      <div class="container">
        <div class="solutions-header">
          <span class="eyebrow"><span class="eyebrow-dot"></span>AI Solutions</span>
          <h2 class="section-heading section-heading--wide section-heading--center">Intelligence Built Around Your Business.</h2>
          <p class="section-lead section-lead--center">
            From everyday automation to advanced intelligent systems, we build practical AI solutions around your goals.
          </p>
        </div>

        <div class="solutions-bento">
          <article class="solution-panel solution-panel--1" data-solution-card>
            <div>
              <div class="solution-icon-wrap" aria-hidden="true">
                <i data-lucide="workflow"></i>
              </div>
            </div>
            <div>
              <h3 class="solution-title">1. AI Business Automation</h3>
              <p class="solution-desc">Eliminate repetitive operational bottlenecks by connecting your CRM, email, billing, and internal tools with intelligent decision-making workflows.</p>
              <div class="solution-benefit">Benefit: Reclaim hours of manual team effort weekly</div>
              <div><a href="#services" class="solution-link">Learn More <span>→</span></a></div>
            </div>
          </article>

          <article class="solution-panel solution-panel--2" data-solution-card>
            <div class="solution-icon-wrap" aria-hidden="true">
              <i data-lucide="bot"></i>
            </div>
            <div>
              <h3 class="solution-title">2. Intelligent AI Agents</h3>
              <p class="solution-desc">Goal-driven autonomous agents that research, qualify leads, update records, and execute multi-step business tasks safely.</p>
              <div class="solution-benefit">Benefit: Reliable execution across complex tasks</div>
              <div><a href="#services" class="solution-link">Learn More <span>→</span></a></div>
            </div>
          </article>

          <article class="solution-panel solution-panel--3" data-solution-card>
            <div class="solution-icon-wrap" aria-hidden="true">
              <i data-lucide="message-square"></i>
            </div>
            <div>
              <h3 class="solution-title">3. AI Customer Support</h3>
              <p class="solution-desc">Context-aware web and WhatsApp assistants trained on your verified knowledge base to resolve enquiries accurately.</p>
              <div class="solution-benefit">Benefit: Instant, consistent customer answers</div>
              <div><a href="#services" class="solution-link">Learn More <span>→</span></a></div>
            </div>
          </article>

          <article class="solution-panel solution-panel--4" data-solution-card>
            <div class="solution-icon-wrap" aria-hidden="true">
              <i data-lucide="phone-call"></i>
            </div>
            <div>
              <h3 class="solution-title">4. AI Voice Solutions</h3>
              <p class="solution-desc">Natural-sounding AI voice receptionists for incoming calls, appointment booking, and automated call routing.</p>
              <div class="solution-benefit">Benefit: Never miss an inbound customer call</div>
              <div><a href="#services" class="solution-link">Learn More <span>→</span></a></div>
            </div>
          </article>

          <article class="solution-panel solution-panel--5" data-solution-card>
            <div class="solution-icon-wrap" aria-hidden="true">
              <i data-lucide="code-2"></i>
            </div>
            <div>
              <h3 class="solution-title">5. Custom AI Applications</h3>
              <p class="solution-desc">Full-stack AI software, internal portals, and generative AI products engineered specifically for your business model.</p>
              <div class="solution-benefit">Benefit: Own tailored AI IP built for scale</div>
              <div><a href="#services" class="solution-link">Learn More <span>→</span></a></div>
            </div>
          </article>

          <article class="solution-panel solution-panel--6" data-solution-card>
            <div class="solution-6-main">
              <div class="solution-icon-wrap" aria-hidden="true">
                <i data-lucide="database"></i>
              </div>
              <div>
                <h3 class="solution-title">6. AI Data Intelligence</h3>
                <p class="solution-desc">RAG knowledge systems, document extraction, and executive AI dashboards that turn company data into actionable clarity.</p>
              </div>
            </div>
            <div class="solution-6-actions">
              <span class="solution-benefit">Benefit: Accurate answers grounded in your data</span>
              <a href="#services" class="solution-link">Learn More <span>→</span></a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 05: OUR CORE SERVICES
         ===================================================================== -->
    <section class="section section--white" id="services">
      <div class="container">
        <div class="section-header-center">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Our Core Services</span>
          <h2 class="section-heading section-heading--wide">Everything You Need to Put AI to Work.</h2>
        </div>

        <div class="services-grid">
          <aside class="services-sticky">
            <span class="eyebrow">Integrated Delivery</span>
            <h3 class="services-sticky-title">From Strategy to Production AI</h3>
            <p class="services-sticky-desc">
              Every engagement combines clear business strategy, reliable engineering, and practical integration with the tools your team already uses.
            </p>
            <div class="services-svg-wrap">
              <svg viewBox="0 0 360 180" fill="none" aria-hidden="true">
                <path id="services-flow-path" d="M24 140 C 90 140, 100 40, 180 40 C 260 40, 270 140, 336 45" stroke="url(#srvGrad)" stroke-width="3.5" stroke-linecap="round" />
                <circle cx="24" cy="140" r="7" fill="#6558E8" />
                <circle cx="180" cy="40" r="7" fill="#8B5CF6" />
                <circle cx="336" cy="45" r="7" fill="#06B6D4" />
                <defs>
                  <linearGradient id="srvGrad" x1="0" y1="0" x2="360" y2="0" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#6558E8" />
                    <stop offset="50%" stop-color="#8B5CF6" />
                    <stop offset="100%" stop-color="#06B6D4" />
                  </linearGradient>
                </defs>
              </svg>
              <div class="services-svg-labels">
                <span>Strategy</span>
                <span>Automation &amp; Agents</span>
                <span>Custom Software</span>
              </div>
            </div>
            <div class="services-sticky-cta">
              <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation">
                Discuss Your Requirements
              </button>
            </div>
          </aside>

          <div class="services-list">
            <article class="service-block" data-service-card>
              <div class="service-num">SERVICE 01</div>
              <h3 class="service-title">AI Consulting &amp; Strategy</h3>
              <p class="service-desc">Identify opportunities, evaluate business processes and develop an actionable AI implementation roadmap.</p>
              <ul class="service-features">
                <li><i data-lucide="check-circle-2"></i>AI readiness assessment.</li>
                <li><i data-lucide="check-circle-2"></i>Business process analysis.</li>
                <li><i data-lucide="check-circle-2"></i>AI strategy.</li>
                <li><i data-lucide="check-circle-2"></i>ROI evaluation.</li>
              </ul>
            </article>

            <article class="service-block" data-service-card>
              <div class="service-num">SERVICE 02</div>
              <h3 class="service-title">AI Automation</h3>
              <p class="service-desc">Connect your business systems and automate repetitive processes using intelligent workflows.</p>
              <ul class="service-features">
                <li><i data-lucide="check-circle-2"></i>Workflow automation.</li>
                <li><i data-lucide="check-circle-2"></i>CRM integration.</li>
                <li><i data-lucide="check-circle-2"></i>Lead automation.</li>
                <li><i data-lucide="check-circle-2"></i>Document processing.</li>
                <li><i data-lucide="check-circle-2"></i>Reporting automation.</li>
              </ul>
            </article>

            <article class="service-block" data-service-card>
              <div class="service-num">SERVICE 03</div>
              <h3 class="service-title">AI Agents &amp; Chatbots</h3>
              <p class="service-desc">Build intelligent assistants that understand customer needs, access business information and automate conversations.</p>
              <ul class="service-features">
                <li><i data-lucide="check-circle-2"></i>AI customer assistants.</li>
                <li><i data-lucide="check-circle-2"></i>WhatsApp automation.</li>
                <li><i data-lucide="check-circle-2"></i>RAG knowledge systems.</li>
                <li><i data-lucide="check-circle-2"></i>Lead qualification.</li>
                <li><i data-lucide="check-circle-2"></i>Business integrations.</li>
              </ul>
            </article>

            <article class="service-block" data-service-card>
              <div class="service-num">SERVICE 04</div>
              <h3 class="service-title">Voice AI</h3>
              <p class="service-desc">Create intelligent voice experiences for customer support, enquiries and appointment management.</p>
              <ul class="service-features">
                <li><i data-lucide="check-circle-2"></i>AI voice receptionist.</li>
                <li><i data-lucide="check-circle-2"></i>Incoming call automation.</li>
                <li><i data-lucide="check-circle-2"></i>Appointment scheduling.</li>
                <li><i data-lucide="check-circle-2"></i>Voice integrations.</li>
              </ul>
            </article>

            <article class="service-block" data-service-card>
              <div class="service-num">SERVICE 05</div>
              <h3 class="service-title">Custom AI Development</h3>
              <p class="service-desc">Build intelligent applications and custom AI-powered software tailored to your business requirements.</p>
              <ul class="service-features">
                <li><i data-lucide="check-circle-2"></i>Custom AI applications.</li>
                <li><i data-lucide="check-circle-2"></i>Generative AI integration.</li>
                <li><i data-lucide="check-circle-2"></i>RAG applications.</li>
                <li><i data-lucide="check-circle-2"></i>AI-powered dashboards.</li>
                <li><i data-lucide="check-circle-2"></i>Enterprise integrations.</li>
              </ul>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 06: INTERACTIVE AI WORKFLOW
         ===================================================================== -->
    <section class="section section--violet" id="workflow">
      <div class="container">
        <div class="section-header-center">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Interactive AI Workflow</span>
          <h2 class="section-heading section-heading--wide">From Business Challenge to Intelligent Solution.</h2>
          <p class="section-lead">Our structured implementation process transforms your ideas into working AI systems.</p>
        </div>

        <div class="workflow-container">
          <div class="workflow-stages-nav" role="tablist" aria-label="AI Workflow Stages">
            <button type="button" class="workflow-stage-btn is-active" role="tab" aria-selected="true" data-workflow-stage="0">
              <span class="workflow-stage-num">01</span>
              <span>
                <span class="workflow-stage-title">DISCOVER</span>
                <span class="workflow-stage-sub">Understand business requirements, goals and existing workflows.</span>
              </span>
            </button>
            <button type="button" class="workflow-stage-btn" role="tab" aria-selected="false" data-workflow-stage="1">
              <span class="workflow-stage-num">02</span>
              <span>
                <span class="workflow-stage-title">STRATEGIZE</span>
                <span class="workflow-stage-sub">Identify AI opportunities and define the implementation roadmap.</span>
              </span>
            </button>
            <button type="button" class="workflow-stage-btn" role="tab" aria-selected="false" data-workflow-stage="2">
              <span class="workflow-stage-num">03</span>
              <span>
                <span class="workflow-stage-title">BUILD</span>
                <span class="workflow-stage-sub">Develop custom AI systems, integrations and automation workflows.</span>
              </span>
            </button>
            <button type="button" class="workflow-stage-btn" role="tab" aria-selected="false" data-workflow-stage="3">
              <span class="workflow-stage-num">04</span>
              <span>
                <span class="workflow-stage-title">DEPLOY</span>
                <span class="workflow-stage-sub">Launch, test and integrate the solution into business operations.</span>
              </span>
            </button>
            <button type="button" class="workflow-stage-btn" role="tab" aria-selected="false" data-workflow-stage="4">
              <span class="workflow-stage-num">05</span>
              <span>
                <span class="workflow-stage-title">OPTIMIZE</span>
                <span class="workflow-stage-sub">Monitor, improve and maintain the implemented system.</span>
              </span>
            </button>
          </div>

          <div class="workflow-detail-card">
            <canvas id="workflow-canvas" aria-label="Interactive AI Workflow Network"></canvas>
            <div id="workflow-detail-content">
              <div class="wf-detail-pane is-active" data-wf-pane="0">
                <span class="eyebrow">Stage 01 · Discover</span>
                <h3 class="wf-detail-title">Audit &amp; Operational Mapping</h3>
                <p class="wf-detail-desc">We map your current tools, team bottlenecks, data sources, and customer touchpoints so every AI initiative solves a real operational problem.</p>
              </div>
              <div class="wf-detail-pane" data-wf-pane="1">
                <span class="eyebrow">Stage 02 · Strategize</span>
                <h3 class="wf-detail-title">Architecture &amp; ROI Roadmap</h3>
                <p class="wf-detail-desc">We identify high-impact AI opportunities, select the right models and integrations, and define a clear phased implementation plan.</p>
              </div>
              <div class="wf-detail-pane" data-wf-pane="2">
                <span class="eyebrow">Stage 03 · Build</span>
                <h3 class="wf-detail-title">Custom AI Engineering</h3>
                <p class="wf-detail-desc">We develop custom AI agents, RAG knowledge systems, automation workflows, and APIs with reliability and data security built in.</p>
              </div>
              <div class="wf-detail-pane" data-wf-pane="3">
                <span class="eyebrow">Stage 04 · Deploy</span>
                <h3 class="wf-detail-title">Production Launch &amp; Integration</h3>
                <p class="wf-detail-desc">We test edge cases, connect systems into your live environment, and onboard your team with clear operational documentation.</p>
              </div>
              <div class="wf-detail-pane" data-wf-pane="4">
                <span class="eyebrow">Stage 05 · Optimize</span>
                <h3 class="wf-detail-title">Continuous Monitoring &amp; Refinement</h3>
                <p class="wf-detail-desc">We track system performance, refine prompts and workflows based on real usage, and expand automation as your business scales.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 07: INDUSTRIES WE TRANSFORM
         ===================================================================== -->
    <section class="section section--white" id="industries">
      <div class="container">
        <div class="section-header-center">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Industries We Transform</span>
          <h2 class="section-heading section-heading--wide">AI Solutions for Every Ambitious Industry.</h2>
        </div>

        <div class="industries-layout">
          <div class="industry-spotlight" id="industry-spotlight">
            <div class="ind-spot-progress" aria-hidden="true">
              <span class="ind-spot-progress-fill" id="ind-spot-progress-fill"></span>
            </div>

            <div class="ind-spot-pane is-active" data-industry-pane="0">
              <div>
                <div class="industry-spotlight-meta">
                  <span class="eyebrow eyebrow--flush"><span class="eyebrow-dot pulse-dot"></span>01 · Healthcare</span>
                  <span class="globe-stack-pill">Voice AI · RAG · HIPAA-Ready APIs</span>
                </div>
                <h3 class="industry-spotlight-title">Healthcare AI Operations</h3>
                <p class="industry-spotlight-desc">Streamline patient enquiries, automate appointment scheduling, and reduce administrative load across clinics and care teams.</p>
                <div class="industry-spotlight-divider"></div>
                <div class="industry-spotlight-label">Key AI Implementations</div>
                <ul class="industry-spotlight-list">
                  <li><i data-lucide="check-circle-2"></i><span>24/7 patient triage and enquiry handling</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Automated appointment booking and reminders</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Digital intake forms and EHR/CRM synchronization</span></li>
                </ul>
              </div>
              <div class="industry-spotlight-footer">
                <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="Healthcare AI Operations">
                  Discuss Healthcare AI
                  <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
              </div>
            </div>

            <div class="ind-spot-pane" data-industry-pane="1">
              <div>
                <div class="industry-spotlight-meta">
                  <span class="eyebrow eyebrow--flush"><span class="eyebrow-dot pulse-dot"></span>02 · Real Estate</span>
                  <span class="globe-stack-pill">AI Agents · WhatsApp · n8n</span>
                </div>
                <h3 class="industry-spotlight-title">Real Estate Lead Intelligence</h3>
                <p class="industry-spotlight-desc">Qualify property buyers around the clock, answer listing questions instantly, and automate site visit scheduling.</p>
                <div class="industry-spotlight-divider"></div>
                <div class="industry-spotlight-label">Key AI Implementations</div>
                <ul class="industry-spotlight-list">
                  <li><i data-lucide="check-circle-2"></i><span>Instant WhatsApp &amp; web lead qualification</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Automated property matching by budget &amp; location</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Site visit booking and CRM follow-up sequences</span></li>
                </ul>
              </div>
              <div class="industry-spotlight-footer">
                <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="Real Estate Lead Intelligence">
                  Discuss Real Estate AI
                  <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
              </div>
            </div>

            <div class="ind-spot-pane" data-industry-pane="2">
              <div>
                <div class="industry-spotlight-meta">
                  <span class="eyebrow eyebrow--flush"><span class="eyebrow-dot pulse-dot"></span>03 · E-commerce</span>
                  <span class="globe-stack-pill">RAG Knowledge · Storefront API · Chat</span>
                </div>
                <h3 class="industry-spotlight-title">E-commerce Support &amp; Discovery</h3>
                <p class="industry-spotlight-desc">Deliver instant order tracking, policy answers, and guided product discovery to convert more shoppers without extra support overhead.</p>
                <div class="industry-spotlight-divider"></div>
                <div class="industry-spotlight-label">Key AI Implementations</div>
                <ul class="industry-spotlight-list">
                  <li><i data-lucide="check-circle-2"></i><span>Automated order status and return handling</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>AI shopping assistant trained on your catalog</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Seamless escalation to human support with context</span></li>
                </ul>
              </div>
              <div class="industry-spotlight-footer">
                <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="E-commerce Support &amp; Discovery">
                  Discuss E-commerce AI
                  <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
              </div>
            </div>

            <div class="ind-spot-pane" data-industry-pane="3">
              <div>
                <div class="industry-spotlight-meta">
                  <span class="eyebrow eyebrow--flush"><span class="eyebrow-dot pulse-dot"></span>04 · Education</span>
                  <span class="globe-stack-pill">Multimodal AI · Knowledge Base · Web</span>
                </div>
                <h3 class="industry-spotlight-title">Education &amp; Admissions AI</h3>
                <p class="industry-spotlight-desc">Support prospective students, automate admissions FAQs, and provide tailored learning assistance at scale.</p>
                <div class="industry-spotlight-divider"></div>
                <div class="industry-spotlight-label">Key AI Implementations</div>
                <ul class="industry-spotlight-list">
                  <li><i data-lucide="check-circle-2"></i><span>24/7 admissions and course eligibility guidance</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Automated counselor call scheduling</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Curriculum-grounded AI study assistants</span></li>
                </ul>
              </div>
              <div class="industry-spotlight-footer">
                <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="Education &amp; Admissions AI">
                  Discuss Education AI
                  <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
              </div>
            </div>

            <div class="ind-spot-pane" data-industry-pane="4">
              <div>
                <div class="industry-spotlight-meta">
                  <span class="eyebrow eyebrow--flush"><span class="eyebrow-dot pulse-dot"></span>05 · Manufacturing</span>
                  <span class="globe-stack-pill">Python · Document AI · ERP Sync</span>
                </div>
                <h3 class="industry-spotlight-title">Manufacturing Process Intelligence</h3>
                <p class="industry-spotlight-desc">Automate vendor document processing, production reporting, and operational visibility across plants and supply chains.</p>
                <div class="industry-spotlight-divider"></div>
                <div class="industry-spotlight-label">Key AI Implementations</div>
                <ul class="industry-spotlight-list">
                  <li><i data-lucide="check-circle-2"></i><span>Automated invoice &amp; purchase order extraction</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Daily shift and operational summary reporting</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>ERP integration and exception alerts</span></li>
                </ul>
              </div>
              <div class="industry-spotlight-footer">
                <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="Manufacturing Process Intelligence">
                  Discuss Manufacturing AI
                  <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
              </div>
            </div>

            <div class="ind-spot-pane" data-industry-pane="5">
              <div>
                <div class="industry-spotlight-meta">
                  <span class="eyebrow eyebrow--flush"><span class="eyebrow-dot pulse-dot"></span>06 · Professional Services</span>
                  <span class="globe-stack-pill">Anthropic Claude · pgvector · Webhooks</span>
                </div>
                <h3 class="industry-spotlight-title">Professional Services Automation</h3>
                <p class="industry-spotlight-desc">Accelerate document review, client onboarding, and appointment workflows for consulting, legal, and financial firms.</p>
                <div class="industry-spotlight-divider"></div>
                <div class="industry-spotlight-label">Key AI Implementations</div>
                <ul class="industry-spotlight-list">
                  <li><i data-lucide="check-circle-2"></i><span>AI-assisted contract &amp; document summarization</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Automated client onboarding and task routing</span></li>
                  <li><i data-lucide="check-circle-2"></i><span>Smart scheduling and client communication</span></li>
                </ul>
              </div>
              <div class="industry-spotlight-footer">
                <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="Professional Services Automation">
                  Discuss Services AI
                  <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
              </div>
            </div>
          </div>

          <div class="industries-grid">
            <button type="button" class="industry-card is-active" data-industry="healthcare" data-index="0">
              <div class="industry-num">01</div>
              <h3 class="industry-name">Healthcare</h3>
              <p class="industry-desc">Patient enquiries, appointment automation and administrative workflows.</p>
            </button>
            <button type="button" class="industry-card" data-industry="real-estate" data-index="1">
              <div class="industry-num">02</div>
              <h3 class="industry-name">Real Estate</h3>
              <p class="industry-desc">Lead qualification, property enquiries and follow-up automation.</p>
            </button>
            <button type="button" class="industry-card" data-industry="ecommerce" data-index="2">
              <div class="industry-num">03</div>
              <h3 class="industry-name">E-commerce</h3>
              <p class="industry-desc">Customer support, order tracking and intelligent shopping assistance.</p>
            </button>
            <button type="button" class="industry-card" data-industry="education" data-index="3">
              <div class="industry-num">04</div>
              <h3 class="industry-name">Education</h3>
              <p class="industry-desc">Student support, admission enquiries and learning assistants.</p>
            </button>
            <button type="button" class="industry-card" data-industry="manufacturing" data-index="4">
              <div class="industry-num">05</div>
              <h3 class="industry-name">Manufacturing</h3>
              <p class="industry-desc">Operational automation, reporting and process intelligence.</p>
            </button>
            <button type="button" class="industry-card" data-industry="professional-services" data-index="5">
              <div class="industry-num">06</div>
              <h3 class="industry-name">Professional Services</h3>
              <p class="industry-desc">Document automation, appointment management and client communication.</p>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 08: FEATURED WORK & CASE STUDIES (DEMO PROJECTS)
         ===================================================================== -->
    <section class="section section--secondary" id="case-studies">
      <div class="container">
        <div class="section-header-center">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Featured Work &amp; Illustrative Demos</span>
          <h2 class="section-heading section-heading--wide">Real Problems. Intelligent Solutions.</h2>
          <p class="section-lead">Explore illustrative demo architectures showing how we design practical AI workflows for real-world business challenges.</p>
        </div>

        <div class="case-tabs" role="tablist" aria-label="Demo Projects">
          <button type="button" class="case-tab-btn is-active" role="tab" aria-selected="true" data-case-tab="0">
            <span class="case-tab-num">01</span>
            <span>Real Estate AI Lead Assistant</span>
          </button>
          <button type="button" class="case-tab-btn" role="tab" aria-selected="false" data-case-tab="1">
            <span class="case-tab-num">02</span>
            <span>E-commerce Support Automation</span>
          </button>
          <button type="button" class="case-tab-btn" role="tab" aria-selected="false" data-case-tab="2">
            <span class="case-tab-num">03</span>
            <span>Automated Invoice Processing</span>
          </button>
        </div>

        <article class="case-showcase is-active" data-case-pane="0">
          <div class="case-showcase-info">
            <span class="demo-badge">DEMO PROJECT 01 · Illustrative Concept</span>
            <h3 class="case-title">Real Estate AI Lead Assistant</h3>
            <div class="case-meta-block">
              <div class="case-meta-label">Business Challenge</div>
              <p class="case-meta-text">High volume of inbound property enquiries across web forms and WhatsApp leading to delayed agent follow-ups.</p>
            </div>
            <div class="case-meta-block">
              <div class="case-meta-label">Implemented Solution</div>
              <p class="case-meta-text">An AI assistant that qualifies buyer budget, preferred location, and timeline, schedules site visits, and syncs structured leads into the CRM.</p>
            </div>
            <div class="case-tech-tags">
              <span class="case-tech-tag">OpenAI</span>
              <span class="case-tech-tag">WhatsApp Business API</span>
              <span class="case-tech-tag">n8n</span>
              <span class="case-tech-tag">PostgreSQL</span>
            </div>
            <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="Real Estate AI Lead Assistant">
              View Project Architecture
              <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>
          <div class="case-preview">
            <div class="case-dashboard-mock">
              <div class="mock-topbar">
                <div class="mock-dots"><span></span><span></span><span></span></div>
                <span>DEMO WORKFLOW · LEAD QUALIFICATION</span>
              </div>
              <div class="mock-arch-flow">
                <div class="mock-arch-node">
                  <span class="mock-arch-kicker">01 · Trigger</span>
                  <strong>Enquiry Captured</strong>
                  <span>WhatsApp / Web lead received</span>
                </div>
                <div class="mock-arch-arrow" aria-hidden="true">↓</div>
                <div class="mock-arch-node mock-arch-node--ai">
                  <span class="mock-arch-kicker">02 · AI Processing</span>
                  <strong>AI Lead Qualification</strong>
                  <span>Budget, location &amp; timeline parsed</span>
                </div>
                <div class="mock-arch-arrow" aria-hidden="true">↓</div>
                <div class="mock-arch-node">
                  <span class="mock-arch-kicker">03 · Output</span>
                  <strong>CRM &amp; Site Visit Synced</strong>
                  <span>Calendar slot &amp; CRM record updated</span>
                </div>
              </div>
            </div>
          </div>
        </article>

        <article class="case-showcase" data-case-pane="1">
          <div class="case-showcase-info">
            <span class="demo-badge">DEMO PROJECT 02 · Illustrative Concept</span>
            <h3 class="case-title">E-commerce Customer Support Automation</h3>
            <div class="case-meta-block">
              <div class="case-meta-label">Business Challenge</div>
              <p class="case-meta-text">Support teams overwhelmed by repetitive order status, return policy, and product compatibility questions.</p>
            </div>
            <div class="case-meta-block">
              <div class="case-meta-label">Implemented Solution</div>
              <p class="case-meta-text">A RAG-powered support assistant connected to order management APIs that answers policy questions and escalates complex tickets with full context.</p>
            </div>
            <div class="case-tech-tags">
              <span class="case-tech-tag">Anthropic Claude</span>
              <span class="case-tech-tag">LangChain</span>
              <span class="case-tech-tag">pgvector</span>
              <span class="case-tech-tag">Next.js</span>
            </div>
            <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="E-commerce Customer Support Automation">
              View Project Architecture
              <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>
          <div class="case-preview">
            <div class="case-dashboard-mock">
              <div class="mock-topbar">
                <div class="mock-dots"><span></span><span></span><span></span></div>
                <span>DEMO WORKFLOW · SUPPORT RAG</span>
              </div>
              <div class="mock-arch-flow">
                <div class="mock-arch-node">
                  <span class="mock-arch-kicker">01 · Trigger</span>
                  <strong>Customer Query</strong>
                  <span>Order status or policy question asked</span>
                </div>
                <div class="mock-arch-arrow" aria-hidden="true">↓</div>
                <div class="mock-arch-node mock-arch-node--ai">
                  <span class="mock-arch-kicker">02 · AI Processing</span>
                  <strong>RAG + Order API Lookup</strong>
                  <span>Store docs &amp; live order status checked</span>
                </div>
                <div class="mock-arch-arrow" aria-hidden="true">↓</div>
                <div class="mock-arch-node">
                  <span class="mock-arch-kicker">03 · Output</span>
                  <strong>Verified Resolution</strong>
                  <span>Instant reply or clean agent handoff</span>
                </div>
              </div>
            </div>
          </div>
        </article>

        <article class="case-showcase" data-case-pane="2">
          <div class="case-showcase-info">
            <span class="demo-badge">DEMO PROJECT 03 · Illustrative Concept</span>
            <h3 class="case-title">Automated Invoice Processing System</h3>
            <div class="case-meta-block">
              <div class="case-meta-label">Business Challenge</div>
              <p class="case-meta-text">Finance teams manually reading PDF vendor invoices, checking line items, and entering figures into accounting tools.</p>
            </div>
            <div class="case-meta-block">
              <div class="case-meta-label">Implemented Solution</div>
              <p class="case-meta-text">A multimodal document pipeline that extracts vendor fields, validates totals against purchase orders, and queues exceptions for human approval.</p>
            </div>
            <div class="case-tech-tags">
              <span class="case-tech-tag">Google Gemini</span>
              <span class="case-tech-tag">Python FastAPI</span>
              <span class="case-tech-tag">Supabase</span>
              <span class="case-tech-tag">Webhooks</span>
            </div>
            <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-project-context="Automated Invoice Processing System">
              View Project Architecture
              <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>
          <div class="case-preview">
            <div class="case-dashboard-mock">
              <div class="mock-topbar">
                <div class="mock-dots"><span></span><span></span><span></span></div>
                <span>DEMO WORKFLOW · DOCUMENT AI</span>
              </div>
              <div class="mock-arch-flow">
                <div class="mock-arch-node">
                  <span class="mock-arch-kicker">01 · Trigger</span>
                  <strong>Invoice Ingested</strong>
                  <span>PDF / Email vendor invoice received</span>
                </div>
                <div class="mock-arch-arrow" aria-hidden="true">↓</div>
                <div class="mock-arch-node mock-arch-node--ai">
                  <span class="mock-arch-kicker">02 · AI Processing</span>
                  <strong>Multimodal Extraction</strong>
                  <span>Line items, GST/tax &amp; PO validated</span>
                </div>
                <div class="mock-arch-arrow" aria-hidden="true">↓</div>
                <div class="mock-arch-node">
                  <span class="mock-arch-kicker">03 · Output</span>
                  <strong>ERP &amp; Approval Sync</strong>
                  <span>Accounting entry &amp; exception alert sent</span>
                </div>
              </div>
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 09: OUR IMPLEMENTATION PROCESS
         ===================================================================== -->
    <section class="section process-section" id="process">
      <div class="container">
        <div class="process-pin-track" id="process-pin-track">
          <div class="process-sticky-frame" id="process-sticky-frame">
            <div class="process-header section-header-center">
              <span class="eyebrow"><span class="eyebrow-dot"></span>Our Implementation Process</span>
              <h2 class="section-heading section-heading--wide">Simple Process. Powerful Outcomes.</h2>
              <p class="section-lead">A transparent, five-stage delivery model designed to take your business from exploration to production AI without disruption.</p>
            </div>

            <div class="process-split">
          <div class="process-rail" role="tablist" aria-label="Implementation Stages">
            <div class="process-rail-line" aria-hidden="true">
              <span class="process-rail-fill" id="process-progress-fill"></span>
            </div>

            <button type="button" class="process-rail-item is-active" role="tab" aria-selected="true" data-process-step="0">
              <span class="process-rail-num">01</span>
              <span>
                <strong>Discover</strong>
                <span>Audit workflows, data sources &amp; automation opportunities.</span>
              </span>
            </button>

            <button type="button" class="process-rail-item" role="tab" aria-selected="false" data-process-step="1">
              <span class="process-rail-num">02</span>
              <span>
                <strong>Design</strong>
                <span>Architect AI models, RAG pipelines &amp; security boundaries.</span>
              </span>
            </button>

            <button type="button" class="process-rail-item" role="tab" aria-selected="false" data-process-step="2">
              <span class="process-rail-num">03</span>
              <span>
                <strong>Develop</strong>
                <span>Build custom AI agents, integrations &amp; automated workflows.</span>
              </span>
            </button>

            <button type="button" class="process-rail-item" role="tab" aria-selected="false" data-process-step="3">
              <span class="process-rail-num">04</span>
              <span>
                <strong>Deploy</strong>
                <span>Launch into production with testing &amp; team onboarding.</span>
              </span>
            </button>

            <button type="button" class="process-rail-item" role="tab" aria-selected="false" data-process-step="4">
              <span class="process-rail-num">05</span>
              <span>
                <strong>Optimize</strong>
                <span>Monitor performance, refine prompts &amp; scale capabilities.</span>
              </span>
            </button>
          </div>

          <div class="process-detail-panel" id="process-detail-panel">
            <div class="proc-pane is-active" data-proc-pane="0">
              <div class="process-detail-top">
                <span class="eyebrow eyebrow--flush">Stage 01 · Discover</span>
                <span class="globe-stack-pill">Phase 1 · Blueprinting</span>
              </div>
              <h3 class="process-detail-title">Workflow Audit &amp; Opportunity Mapping</h3>
              <p class="process-detail-desc">We analyze your daily operations, customer touchpoints, and existing software stack to pinpoint where AI delivers immediate, practical value.</p>
              <div class="industry-spotlight-divider"></div>
              <div class="industry-spotlight-label">Key Deliverables</div>
              <ul class="industry-spotlight-list">
                <li><i data-lucide="check-circle-2"></i><span>Current workflow &amp; bottleneck audit</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Data readiness &amp; integration assessment</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Prioritized AI implementation roadmap</span></li>
              </ul>
            </div>

            <div class="proc-pane" data-proc-pane="1">
              <div class="process-detail-top">
                <span class="eyebrow eyebrow--flush">Stage 02 · Design</span>
                <span class="globe-stack-pill">Phase 2 · Architecture</span>
              </div>
              <h3 class="process-detail-title">System &amp; Prompt Architecture</h3>
              <p class="process-detail-desc">We design the model selection, RAG knowledge structure, API integrations, guardrails, and user experience tailored to your business.</p>
              <div class="industry-spotlight-divider"></div>
              <div class="industry-spotlight-label">Key Deliverables</div>
              <ul class="industry-spotlight-list">
                <li><i data-lucide="check-circle-2"></i><span>AI agent &amp; data pipeline architecture</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Security, privacy &amp; fallback guardrails</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Interactive UI / conversation flow specs</span></li>
              </ul>
            </div>

            <div class="proc-pane" data-proc-pane="2">
              <div class="process-detail-top">
                <span class="eyebrow eyebrow--flush">Stage 03 · Develop</span>
                <span class="globe-stack-pill">Phase 3 · Engineering</span>
              </div>
              <h3 class="process-detail-title">Custom Build &amp; Integration</h3>
              <p class="process-detail-desc">We engineer your AI agents, automation workflows, and custom interfaces, connecting cleanly with your CRM, ERP, WhatsApp, or internal tools.</p>
              <div class="industry-spotlight-divider"></div>
              <div class="industry-spotlight-label">Key Deliverables</div>
              <ul class="industry-spotlight-list">
                <li><i data-lucide="check-circle-2"></i><span>Custom AI workflows &amp; agent logic</span></li>
                <li><i data-lucide="check-circle-2"></i><span>API, webhook &amp; database integrations</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Automated evaluation &amp; edge-case testing</span></li>
              </ul>
            </div>

            <div class="proc-pane" data-proc-pane="3">
              <div class="process-detail-top">
                <span class="eyebrow eyebrow--flush">Stage 04 · Deploy</span>
                <span class="globe-stack-pill">Phase 4 · Launch</span>
              </div>
              <h3 class="process-detail-title">Production Rollout &amp; Training</h3>
              <p class="process-detail-desc">We deploy into your live environment with controlled rollout, monitoring dashboards, and hands-on training for your operations team.</p>
              <div class="industry-spotlight-divider"></div>
              <div class="industry-spotlight-label">Key Deliverables</div>
              <ul class="industry-spotlight-list">
                <li><i data-lucide="check-circle-2"></i><span>Cloud deployment &amp; live monitoring setup</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Team onboarding &amp; operational playbooks</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Full technical handover documentation</span></li>
              </ul>
            </div>

            <div class="proc-pane" data-proc-pane="4">
              <div class="process-detail-top">
                <span class="eyebrow eyebrow--flush">Stage 05 · Optimize</span>
                <span class="globe-stack-pill">Phase 5 · Growth</span>
              </div>
              <h3 class="process-detail-title">Continuous Tuning &amp; Scaling</h3>
              <p class="process-detail-desc">We monitor real-world usage, refine prompts and retrieval accuracy, and expand automation to new departments as your business grows.</p>
              <div class="industry-spotlight-divider"></div>
              <div class="industry-spotlight-label">Key Deliverables</div>
              <ul class="industry-spotlight-list">
                <li><i data-lucide="check-circle-2"></i><span>Accuracy &amp; latency performance reviews</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Prompt, model &amp; knowledge base updates</span></li>
                <li><i data-lucide="check-circle-2"></i><span>Ongoing feature expansion &amp; support</span></li>
              </ul>
            </div>
          </div>
        </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 10: TECHNOLOGY STACK (3D CUBES)
         ===================================================================== -->
    <section class="section section--white" id="tech-stack">
      <div class="container">
        <div class="section-header-center">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Technology Stack</span>
          <h2 class="section-heading section-heading--wide">Built with the Right Intelligence.</h2>
          <p class="section-lead">We select proven models, frameworks, and cloud infrastructure matched to your performance, privacy, and budget needs.</p>
        </div>

        <div class="stack-layout">
          <div class="stack-3d-stage">
            <canvas id="stack-cubes-canvas" aria-label="Floating 3D Translucent Technology Cubes"></canvas>
          </div>

          <div class="stack-categories">
            <div class="stack-panel" data-stack-panel>
              <div class="stack-cat-title">AI Models</div>
              <div class="stack-chips">
                <span class="stack-chip">OpenAI</span>
                <span class="stack-chip">Anthropic Claude</span>
                <span class="stack-chip">Google Gemini</span>
              </div>
            </div>

            <div class="stack-panel" data-stack-panel>
              <div class="stack-cat-title">Automation</div>
              <div class="stack-chips">
                <span class="stack-chip">n8n</span>
                <span class="stack-chip">API Integrations</span>
                <span class="stack-chip">Webhooks</span>
              </div>
            </div>

            <div class="stack-panel" data-stack-panel>
              <div class="stack-cat-title">Development</div>
              <div class="stack-chips">
                <span class="stack-chip">Next.js</span>
                <span class="stack-chip">React</span>
                <span class="stack-chip">Laravel</span>
                <span class="stack-chip">Python</span>
                <span class="stack-chip">FastAPI</span>
              </div>
            </div>

            <div class="stack-panel" data-stack-panel>
              <div class="stack-cat-title">Data &amp; Vector</div>
              <div class="stack-chips">
                <span class="stack-chip">PostgreSQL</span>
                <span class="stack-chip">Supabase</span>
                <span class="stack-chip">Redis</span>
                <span class="stack-chip">pgvector</span>
              </div>
            </div>

            <div class="stack-panel stack-panel--wide" data-stack-panel>
              <div class="stack-cat-title">Infrastructure &amp; Deployment</div>
              <div class="stack-chips">
                <span class="stack-chip">AWS</span>
                <span class="stack-chip">Cloud Hosting</span>
                <span class="stack-chip">Docker</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 11: ENGAGEMENT MODELS & PRICING
         ===================================================================== -->
    <section class="section section--alternate" id="pricing">
      <div class="container">
        <div class="text-center">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Engagement Models &amp; Starting Estimates</span>
          <h2 class="section-heading section-heading--center">Flexible Ways to Build with AI.</h2>
          <p class="section-lead section-lead--center">Choose the engagement model that fits your business goals. All figures below are transparent starting estimates scoped to your project.</p>
        </div>

        <div class="pricing-controls">
          <div class="pricing-toggle" role="group" aria-label="Select Pricing Region">
            <button type="button" class="pricing-toggle-btn is-active" data-region="india">India (₹)</button>
            <button type="button" class="pricing-toggle-btn" data-region="international">International ($)</button>
          </div>
        </div>

        <div class="pricing-grid" id="pricing-grid">
          <article class="pricing-card" data-pricing-card>
            <div>
              <h3 class="pricing-tier">AI Starter</h3>
              <div class="pricing-estimate-label">Starting Estimate</div>
              <div class="pricing-amount" data-price-india="₹9,999" data-price-intl="$199">₹9,999</div>
              <ul class="pricing-features">
                <li><i data-lucide="check"></i>AI readiness &amp; opportunity audit</li>
                <li><i data-lucide="check"></i>Focused workflow or chatbot setup</li>
                <li><i data-lucide="check"></i>Clear implementation roadmap</li>
              </ul>
            </div>
            <button type="button" class="btn btn--secondary btn--sm" data-open-modal="consultation" data-plan="AI Starter">Discuss Your Project</button>
          </article>

          <article class="pricing-card pricing-card--featured" data-pricing-card>
            <div>
              <h3 class="pricing-tier">AI Business</h3>
              <div class="pricing-estimate-label">Starting Estimate</div>
              <div class="pricing-amount" data-price-india="₹24,999" data-price-intl="$499">₹24,999</div>
              <ul class="pricing-features">
                <li><i data-lucide="check"></i>Multi-step AI business automation</li>
                <li><i data-lucide="check"></i>CRM, WhatsApp, or email integration</li>
                <li><i data-lucide="check"></i>Custom knowledge base setup</li>
              </ul>
            </div>
            <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation" data-plan="AI Business">Discuss Your Project</button>
          </article>

          <article class="pricing-card" data-pricing-card>
            <div>
              <h3 class="pricing-tier">AI Growth</h3>
              <div class="pricing-estimate-label">Starting Estimate</div>
              <div class="pricing-amount" data-price-india="₹49,999" data-price-intl="$999">₹49,999</div>
              <ul class="pricing-features">
                <li><i data-lucide="check"></i>Custom AI agents or Voice AI</li>
                <li><i data-lucide="check"></i>RAG knowledge &amp; tool integrations</li>
                <li><i data-lucide="check"></i>Monitoring &amp; team handover</li>
              </ul>
            </div>
            <button type="button" class="btn btn--secondary btn--sm" data-open-modal="consultation" data-plan="AI Growth">Discuss Your Project</button>
          </article>

          <article class="pricing-card" data-pricing-card>
            <div>
              <h3 class="pricing-tier">Custom AI Development</h3>
              <div class="pricing-estimate-label">Starting at</div>
              <div class="pricing-amount" data-price-india="₹99,999" data-price-intl="$2,000">₹99,999</div>
              <ul class="pricing-features">
                <li><i data-lucide="check"></i>End-to-end custom AI software</li>
                <li><i data-lucide="check"></i>Dedicated architecture &amp; APIs</li>
                <li><i data-lucide="check"></i>Enterprise cloud deployment</li>
              </ul>
            </div>
            <button type="button" class="btn btn--secondary btn--sm" data-open-modal="consultation" data-plan="Custom AI Development">Discuss Your Project</button>
          </article>
        </div>

        <div class="support-plans-bar">
          <div>
            <span class="eyebrow eyebrow--tight">Ongoing Monthly Support Plans</span>
            <h3 class="support-plans-title">Continuous Reliability &amp; Optimization</h3>
            <p class="support-plans-desc">Keep your AI systems accurate, monitored, and updated as your business evolves.</p>
          </div>
          <div class="support-plans-list">
            <div class="support-plan-item">
              <strong>AI Care</strong>
              <span>Essential monitoring &amp; maintenance</span>
            </div>
            <div class="support-plan-item">
              <strong>AI Business Support</strong>
              <span>Regular workflow updates &amp; tuning</span>
            </div>
            <div class="support-plan-item">
              <strong>AI Growth Partner</strong>
              <span>Dedicated monthly AI engineering</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 12: FAQ
         ===================================================================== -->
    <section class="section section--white" id="faq">
      <div class="container faq-layout">
        <div class="faq-sticky-col">
          <span class="eyebrow"><span class="eyebrow-dot"></span>Clarity First</span>
          <h2 class="section-heading">Frequently Asked Questions.</h2>
          <p class="section-lead">Clear, honest answers about how we work, what AI can realistically deliver, and how to get started.</p>

          <div class="faq-ai-widget" aria-label="Interactive AI Quick Help">
            <div class="faq-ai-top">
              <div class="faq-wave" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span>
              </div>
              <span class="faq-ai-status"><span class="auto-status-dot"></span>Ask Our AI Team</span>
            </div>
            <h3 class="faq-ai-title">Jump to a specific topic or talk to us directly.</h3>
            <div class="faq-quick-chips">
              <button type="button" class="faq-chip-btn" data-faq-jump="2">Custom Agents</button>
              <button type="button" class="faq-chip-btn" data-faq-jump="3">Integrations</button>
              <button type="button" class="faq-chip-btn" data-faq-jump="4">Pricing</button>
              <button type="button" class="faq-chip-btn" data-faq-jump="5">Timeline</button>
            </div>
            <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation">
              Ask a Question
              <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>
        </div>

        <div class="faq-list" id="faq-accordion">
          <div class="faq-item is-open">
            <button type="button" class="faq-trigger" aria-expanded="true">
              <span>1. What does an AI consulting agency do?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">We help businesses identify where AI creates practical value, design the right technical architecture, and build, integrate, and maintain production AI systems such as workflow automations, AI agents, chatbots, and custom software.</div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>2. How can AI automation help my business?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">AI automation reduces repetitive manual work—such as lead qualification, customer enquiry handling, invoice extraction, and CRM updates—so your team can focus on higher-value decisions and faster customer service.</div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>3. Do you build custom AI agents?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">Yes. We design and develop custom AI agents tailored to your business rules, connected to your knowledge base and internal tools with clear guardrails and human-in-the-loop controls where needed.</div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>4. Can you integrate AI with our existing software?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">Yes. We integrate AI capabilities with CRMs, ERPs, WhatsApp Business, helpdesks, databases, and custom web applications using APIs, webhooks, and orchestration tools like n8n and LangChain.</div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>5. How much does an AI implementation cost?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">Focused starter automations begin at ₹9,999 ($199 internationally), while custom AI applications start at ₹99,999 ($2,000 internationally). Final pricing depends on scope, integrations, and security requirements.</div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>6. How long does an AI project take?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">Focused automation workflows and chatbots typically take 1 to 3 weeks, while custom multi-agent systems or full-stack AI applications generally take 4 to 8+ weeks depending on complexity.</div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>7. Do you provide ongoing support?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">Yes. We offer monthly support plans—AI Care, AI Business Support, and AI Growth Partner—covering monitoring, model updates, prompt refinement, and feature enhancements.</div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>8. Can you work with international clients?</span>
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-panel">
              <div class="faq-answer">Yes. While we serve businesses across India, we actively work with startups, SMEs, and enterprises in the USA, UK, UAE, and other international markets.</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         SECTION 13: FINAL CTA
         ===================================================================== -->
    <section class="final-cta" id="cta">
      <div class="container final-cta-grid">
        <div>
          <span class="eyebrow"><span class="eyebrow-dot"></span>Start Your AI Transformation</span>
          <h2 class="section-heading final-cta-heading">
            Ready to Make Your Business <span class="text-gradient">Smarter?</span>
          </h2>
          <p class="section-lead final-cta-lead">
            Let's discover how intelligent automation and custom AI solutions can transform the way your business works.
          </p>
          <div class="final-cta-actions">
            <button type="button" class="btn btn--primary" data-open-modal="consultation">
              Book Your AI Consultation
              <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
            <a href="#services" class="btn btn--secondary">Explore Our Services</a>
          </div>
        </div>

        <div class="final-cta-visual">
          <canvas id="cta-portal-canvas" aria-label="Interactive 3D Translucent Glass AI Portal"></canvas>
        </div>
      </div>
    </section>
  </main>

  <!-- =======================================================================
       GLOBAL FOOTER
       ======================================================================= -->
  <footer class="site-footer" id="footer">
    <div class="footer-glow footer-glow--left" aria-hidden="true"></div>
    <div class="footer-glow footer-glow--right" aria-hidden="true"></div>
    <div class="container footer-inner">
      <div class="footer-grid">
        <div>
          <a href="#hero" class="brand-logo">
            <span class="brand-mark" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z" /></svg>
            </span>
            <span>AI Consultant</span>
          </a>
          <p class="footer-tagline">We Make AI Work for Your Business.</p>
          <p class="footer-desc">Helping ambitious businesses transform operations with intelligent automation, AI agents and custom AI solutions.</p>
          <div class="footer-socials">
            <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" class="footer-social-link">LinkedIn</a>
            <a href="mailto:hello@ai-consultant.agency" class="footer-social-link">Email</a>
          </div>
        </div>

        <div>
          <h3 class="footer-col-title">Company</h3>
          <ul class="footer-links">
            <li><a href="#hero">About Us</a></li>
            <li><a href="#process">Our Process</a></li>
            <li><a href="#case-studies">Case Studies</a></li>
            <li><a href="#cta" data-open-modal="consultation">Contact Us</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-col-title">Services</h3>
          <ul class="footer-links">
            <li><a href="#services">AI Consulting</a></li>
            <li><a href="#services">AI Automation</a></li>
            <li><a href="#services">AI Agents</a></li>
            <li><a href="#services">AI Chatbots</a></li>
            <li><a href="#services">Voice AI</a></li>
            <li><a href="#services">Custom AI Development</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-col-title">Industries</h3>
          <ul class="footer-links">
            <li><a href="#industries" data-industry-jump="healthcare">Healthcare</a></li>
            <li><a href="#industries" data-industry-jump="real-estate">Real Estate</a></li>
            <li><a href="#industries" data-industry-jump="ecommerce">E-commerce</a></li>
            <li><a href="#industries" data-industry-jump="education">Education</a></li>
            <li><a href="#industries" data-industry-jump="manufacturing">Manufacturing</a></li>
            <li><a href="#industries" data-industry-jump="professional-services">Professional Services</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>Copyright &copy; 2026 AI Consultant.</div>
        <div class="footer-legal">
          <a href="#footer" data-open-modal="legal-privacy">Privacy Policy</a>
          <a href="#footer" data-open-modal="legal-terms">Terms &amp; Conditions</a>
          <a href="#footer" data-open-modal="legal-cookies">Cookie Policy</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- =======================================================================
       CONSULTATION BOOKING MODAL
       ======================================================================= -->
  <div class="modal-backdrop" id="consultation-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-header">
        <div>
          <span class="eyebrow eyebrow--modal">Book a Free Consultation</span>
          <h2 class="modal-title" id="modal-title">Let's Make AI Work for You</h2>
        </div>
        <button type="button" class="modal-close" id="modal-close-btn" aria-label="Close modal">✕</button>
      </div>

      <form id="consultation-form" novalidate>
        <div class="form-grid">
          <div class="form-field">
            <label for="lead-name">Full Name *</label>
            <input type="text" id="lead-name" name="name" placeholder="Aarav Sharma" required />
            <span class="form-error" data-error-for="name"></span>
          </div>

          <div class="form-field">
            <label for="lead-email">Work Email *</label>
            <input type="email" id="lead-email" name="email" placeholder="you@company.com" required />
            <span class="form-error" data-error-for="email"></span>
          </div>

          <div class="form-field">
            <label for="lead-company">Company / Organization</label>
            <input type="text" id="lead-company" name="company" placeholder="Your Business Name" />
            <span class="form-error" data-error-for="company"></span>
          </div>

          <div class="form-field">
            <label for="lead-service">Service Interest *</label>
            <select id="lead-service" name="service" required>
              <option value="">Select a service...</option>
              <option value="AI Consulting & Strategy">AI Consulting &amp; Strategy</option>
              <option value="AI Business Automation">AI Business Automation</option>
              <option value="AI Agents & Chatbots">AI Agents &amp; Chatbots</option>
              <option value="Voice AI">Voice AI</option>
              <option value="Custom AI Development">Custom AI Development</option>
              <option value="AI Starter">AI Starter</option>
              <option value="AI Business">AI Business</option>
              <option value="AI Growth">AI Growth</option>
            </select>
            <span class="form-error" data-error-for="service"></span>
          </div>

          <div class="form-field form-field--full">
            <label for="lead-message">Project Goals &amp; Current Challenges *</label>
            <textarea id="lead-message" name="message" rows="4" placeholder="Tell us what workflows you want to automate or what AI solution you want to build..." required></textarea>
            <span class="form-error" data-error-for="message"></span>
          </div>
        </div>

        <div class="modal-form-footer">
          <span class="modal-email-hint">Or email directly: <a href="mailto:hello@ai-consultant.agency" class="modal-email-link">hello@ai-consultant.agency</a></span>
          <button type="submit" class="btn btn--primary" id="consultation-submit">
            Submit Enquiry
          </button>
        </div>

        <div class="form-status" id="form-status" role="status" aria-live="polite"></div>
      </form>
    </div>
  </div>

  <!-- Scripts: GSAP + ScrollTrigger + Lenis + Lucide -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>
  <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>
  <script type="module" src="{{ asset('js/main.js') }}"></script>
</body>
</html>
