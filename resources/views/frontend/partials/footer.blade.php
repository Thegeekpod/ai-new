@php
  $isHome = request()->is('/');
  $resolveFooterUrl = function (string $url) use ($isHome): string {
      if (! $isHome && str_starts_with($url, '#')) {
          return url('/').$url;
      }
      return $url;
  };
@endphp

<!-- =======================================================================
     GLOBAL FOOTER
     ======================================================================= -->
<footer class="site-footer" id="footer">
  <div class="footer-glow footer-glow--left" aria-hidden="true"></div>
  <div class="footer-glow footer-glow--right" aria-hidden="true"></div>
  <div class="container footer-inner">
    <div class="footer-grid">
      <div>
        <a href="{{ $isHome ? '#hero' : url('/') }}" class="brand-logo">
          @if(!empty($siteSettings?->logo_path))
            <img src="{{ asset($siteSettings->logo_path) }}" alt="AI Consultant" class="brand-logo-img">
          @else
            <span class="brand-mark" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z" /></svg>
            </span>
            <span>AI Consultant</span>
          @endif
        </a>
        <p class="footer-tagline">We Make AI Work for Your Business.</p>
        <p class="footer-desc">Helping ambitious businesses transform operations with intelligent automation, AI agents and custom AI solutions.</p>
        <div class="footer-socials">
          <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" class="footer-social-link">LinkedIn</a>
          <a href="mailto:hello@ai-consultant.agency" class="footer-social-link">Email</a>
        </div>
      </div>

      <div>
        <h3 class="footer-col-title">{{ $footerMenu?->name ?? 'Company' }}</h3>
        <ul class="footer-links">
          @if(isset($footerMenu) && $footerMenu->rootItems->isNotEmpty())
            @foreach($footerMenu->rootItems as $fItem)
              <li><a href="{{ $resolveFooterUrl($fItem->url) }}" target="{{ $fItem->target }}">{{ $fItem->label }}</a></li>
            @endforeach
          @else
            <li><a href="{{ $resolveFooterUrl('#hero') }}">About Us</a></li>
            <li><a href="{{ $resolveFooterUrl('#process') }}">Our Process</a></li>
            <li><a href="{{ $resolveFooterUrl('#case-studies') }}">Case Studies</a></li>
            <li><a href="{{ $resolveFooterUrl('#cta') }}" data-open-modal="consultation">Contact Us</a></li>
          @endif
        </ul>
      </div>

      <div>
        <h3 class="footer-col-title">Services</h3>
        <ul class="footer-links">
          <li><a href="{{ $resolveFooterUrl('#services') }}">AI Consulting</a></li>
          <li><a href="{{ $resolveFooterUrl('#services') }}">AI Automation</a></li>
          <li><a href="{{ $resolveFooterUrl('#services') }}">AI Agents</a></li>
          <li><a href="{{ $resolveFooterUrl('#services') }}">AI Chatbots</a></li>
          <li><a href="{{ $resolveFooterUrl('#services') }}">Voice AI</a></li>
          <li><a href="{{ $resolveFooterUrl('#services') }}">Custom AI Development</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer-col-title">Industries</h3>
        <ul class="footer-links">
          <li><a href="{{ $resolveFooterUrl('#industries') }}" data-industry-jump="healthcare">Healthcare</a></li>
          <li><a href="{{ $resolveFooterUrl('#industries') }}" data-industry-jump="real-estate">Real Estate</a></li>
          <li><a href="{{ $resolveFooterUrl('#industries') }}" data-industry-jump="ecommerce">E-commerce</a></li>
          <li><a href="{{ $resolveFooterUrl('#industries') }}" data-industry-jump="education">Education</a></li>
          <li><a href="{{ $resolveFooterUrl('#industries') }}" data-industry-jump="manufacturing">Manufacturing</a></li>
          <li><a href="{{ $resolveFooterUrl('#industries') }}" data-industry-jump="professional-services">Professional Services</a></li>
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
