<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Leafline Co. — Santa Barbara's Premier Landscaping & Garden Design</title>
  <meta name="description" content="Leafline Co. creates beautiful, sustainable landscapes across Santa Barbara, CA. Specializing in native plant gardens, custom irrigation, hardscaping, and full-service maintenance." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Raleway:wght@300;400;500;600;700" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<nav class="nav" id="mainNav">
  <div class="container nav__inner">
    <a href="index.html" class="nav__logo">Leaf<span>line</span></a>
    <div class="nav__links">
      <a href="index.html" class="nav__link" data-page="index.html">Home</a>
      <a href="about.html" class="nav__link" data-page="about.html">About</a>
      <a href="services.html" class="nav__link" data-page="services.html">Services</a>
      <a href="blog.html" class="nav__link" data-page="blog.html">Blog</a>
      <a href="contact.html" class="nav__link" data-page="contact.html">Contact</a>
    </div>
    <button class="btn btn--forest nav__cta" data-modal="lead" data-context="Get a Free Consultation">Free Consult</button>
    <button class="nav__burger" id="navBurger" aria-label="Open menu"><span></span><span></span><span></span></button>
  </div>
</nav>
<div class="nav__mobile" id="mobileNav">
  <button class="nav__mobile-close" id="mobileClose">✕</button>
  <a href="index.html" class="nav__link">Home</a>
  <a href="about.html" class="nav__link">About</a>
  <a href="services.html" class="nav__link">Services</a>
  <a href="blog.html" class="nav__link">Blog</a>
  <a href="contact.html" class="nav__link">Contact</a>
  <a href="tel:8054539551" style="font-family:var(--font-head);font-size:1.375rem;color:var(--gold);font-weight:600;padding:1rem;display:block">(805) 453-9551</a>
  <button class="btn btn--forest" data-modal="lead" data-context="Get a Free Consultation" style="margin-top:0.5rem;width:100%;justify-content:center">Free Consultation</button>
</div>

<!-- Hero -->
<section class="hero">
  <div class="hero__bg"></div>
  <div class="hero__overlay"></div>
  <div class="hero__inner">
    <span class="hero__eyebrow">Santa Barbara's Garden Studio</span>
    <h1 class="hero__headline">Your Garden,<br><em>Beautifully</em><br>Reimagined.</h1>
    <p class="hero__sub">From native plant sanctuaries to sculptured hardscapes — Leafline Co. designs and maintains gardens that thrive in Santa Barbara's unique climate, season after season.</p>
    <div class="hero__actions">
      <button class="btn btn--gold btn--xl" data-modal="lead" data-context="Get a Free Consultation">Get a Free Consultation</button>
      <a href="services.html" class="btn btn--outline-white btn--xl">Explore Services</a>
    </div>
    <div class="hero__scroll">
      <div class="hero__scroll-line"></div>
      <span>Scroll</span>
    </div>
  </div>
</section>

<!-- Stats Bar -->
<div class="stats-bar">
  <div class="container stats-bar__inner">
    <div class="stat-item fade-up">
      <div class="stat-item__num">18+</div>
      <div class="stat-item__label">Years in Santa Barbara</div>
    </div>
    <div class="stat-item fade-up">
      <div class="stat-item__num">1,200+</div>
      <div class="stat-item__label">Gardens Completed</div>
    </div>
    <div class="stat-item fade-up">
      <div class="stat-item__num">98%</div>
      <div class="stat-item__label">Client Satisfaction</div>
    </div>
    <div class="stat-item fade-up">
      <div class="stat-item__num">22</div>
      <div class="stat-item__label">Crew Members</div>
    </div>
  </div>
</div>

<!-- Services -->
<section class="section" style="background:var(--white)">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-eyebrow">What We Do</span>
      <h2 class="section-title">Landscaping for the Way You Live</h2>
      <p>Every property is different. We bring the expertise, the plants, and the plan — you enjoy the result.</p>
    </div>
    <div class="service-cards-grid">
      <div class="svc-card fade-up">
        <div class="svc-card__img">
          <img src="https://images.unsplash.com/photo-1528360983277-13d401cdc186?w=600&q=85&fit=crop" alt="Landscape design" />
          <div class="svc-card__img-overlay"></div>
        </div>
        <div class="svc-card__body">
          <div class="svc-card__tag">Design</div>
          <h3 class="svc-card__title">Landscape Design</h3>
          <p class="svc-card__desc">Concept to completion. Our ASLA-certified designers create custom plans tailored to your soil, climate, and lifestyle.</p>
          <a href="services.html" class="svc-card__link">Learn More →</a>
        </div>
      </div>
      <div class="svc-card fade-up">
        <div class="svc-card__img">
          <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=600&q=85&fit=crop" alt="Native plant gardens" />
          <div class="svc-card__img-overlay"></div>
        </div>
        <div class="svc-card__body">
          <div class="svc-card__tag">Ecology</div>
          <h3 class="svc-card__title">Native Plant Gardens</h3>
          <p class="svc-card__desc">Species native to the Pacific Northwest that thrive with minimal water, support pollinators, and look stunning year-round.</p>
          <a href="services.html" class="svc-card__link">Learn More →</a>
        </div>
      </div>
      <div class="svc-card fade-up">
        <div class="svc-card__img">
          <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600&q=85&fit=crop" alt="Irrigation systems" />
          <div class="svc-card__img-overlay"></div>
        </div>
        <div class="svc-card__body">
          <div class="svc-card__tag">Water</div>
          <h3 class="svc-card__title">Smart Irrigation</h3>
          <p class="svc-card__desc">Drip systems, smart controllers, and rainwater harvesting that cut your water bill and keep every plant perfectly hydrated.</p>
          <a href="services.html" class="svc-card__link">Learn More →</a>
        </div>
      </div>
      <div class="svc-card fade-up">
        <div class="svc-card__img">
          <img src="https://images.unsplash.com/photo-1588880331179-bc9b93a8cb5e?w=600&q=85&fit=crop" alt="Hardscaping and patios" />
          <div class="svc-card__img-overlay"></div>
        </div>
        <div class="svc-card__body">
          <div class="svc-card__tag">Structure</div>
          <h3 class="svc-card__title">Hardscaping & Patios</h3>
          <p class="svc-card__desc">Natural stone patios, retaining walls, garden paths, and pergolas that extend your living space into the outdoors.</p>
          <a href="services.html" class="svc-card__link">Learn More →</a>
        </div>
      </div>
      <div class="svc-card fade-up">
        <div class="svc-card__img">
          <img src="https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?w=600&q=85&fit=crop" alt="Seasonal maintenance" />
          <div class="svc-card__img-overlay"></div>
        </div>
        <div class="svc-card__body">
          <div class="svc-card__tag">Care</div>
          <h3 class="svc-card__title">Seasonal Maintenance</h3>
          <p class="svc-card__desc">Regular visits to prune, mulch, fertilize, and keep your garden looking its best through every season — handled entirely by us.</p>
          <a href="services.html" class="svc-card__link">Learn More →</a>
        </div>
      </div>
      <div class="svc-card fade-up">
        <div class="svc-card__img">
          <img src="https://images.unsplash.com/photo-1484154218962-a197022b5858?w=600&q=85&fit=crop" alt="Tree and shrub care" />
          <div class="svc-card__img-overlay"></div>
        </div>
        <div class="svc-card__body">
          <div class="svc-card__tag">Trees</div>
          <h3 class="svc-card__title">Tree & Shrub Care</h3>
          <p class="svc-card__desc">Certified arborist consultations, structural pruning, deep-root fertilization, and hazard tree assessments for healthy, safe trees.</p>
          <a href="services.html" class="svc-card__link">Learn More →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Approach -->
<section class="approach">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-eyebrow">Our Philosophy</span>
      <h2 class="section-title">How We Approach Every Garden</h2>
      <p>Great landscaping doesn't happen by accident. It's the result of careful listening, thoughtful planning, and precise craft.</p>
    </div>
    <div class="approach-grid">
      <div class="approach-card fade-up">
        <div class="approach-card__num">01</div>
        <h3 class="approach-card__title">Listen First, Design Second</h3>
        <p class="approach-card__desc">We spend time understanding how you use your outdoor space — entertaining, quiet mornings, children playing, evening walks — before we put pencil to paper. Your habits shape your garden.</p>
      </div>
      <div class="approach-card fade-up">
        <div class="approach-card__num">02</div>
        <h3 class="approach-card__title">Work With the Land</h3>
        <p class="approach-card__desc">Santa Barbara's Mediterranean climate demands plants and systems designed for this region — not imported ideas that struggle here. We select species and materials that belong in coastal California.</p>
      </div>
      <div class="approach-card fade-up">
        <div class="approach-card__num">03</div>
        <h3 class="approach-card__title">Build to Last</h3>
        <p class="approach-card__desc">We use proper soil prep, premium materials, and installation methods that hold up over years — not just for the photo shoot. Every project we complete is still standing strong a decade later.</p>
      </div>
    </div>
  </div>
</section>

<!-- Process -->
<section class="section process-section">
  <div class="container">
    <div class="section-header section-header--center fade-up">
      <span class="section-eyebrow">How It Works</span>
      <h2 class="section-title">From Conversation to Garden</h2>
      <p>A clear, four-step process with no surprises — just a beautifully finished outdoor space.</p>
    </div>
    <div class="process-track">
      <div class="process-step fade-up">
        <div class="process-step__num">1</div>
        <h3 class="process-step__title">Free Consultation</h3>
        <p class="process-step__desc">We visit your property, listen to your vision, and assess your soil, drainage, and sun conditions at no charge.</p>
      </div>
      <div class="process-step fade-up">
        <div class="process-step__num">2</div>
        <h3 class="process-step__title">Custom Design</h3>
        <p class="process-step__desc">Our designers produce a detailed plan with plant lists, material specs, and a phased timeline. You review and approve before anything begins.</p>
      </div>
      <div class="process-step fade-up">
        <div class="process-step__num">3</div>
        <h3 class="process-step__title">Expert Installation</h3>
        <p class="process-step__desc">Our own licensed crew handles every aspect — no subcontractors. You receive daily progress updates and a clean site at the end of each day.</p>
      </div>
      <div class="process-step fade-up">
        <div class="process-step__num">4</div>
        <h3 class="process-step__title">Ongoing Care</h3>
        <p class="process-step__desc">Optional maintenance plans keep your garden thriving through every season. Plus a 2-year plant guarantee on all installed material.</p>
      </div>
    </div>
  </div>
</section>

<!-- Portfolio -->
<section class="section" style="background:var(--white)">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-eyebrow">Our Work</span>
      <h2 class="section-title">Recent Santa Barbara Projects</h2>
    </div>
    <div class="portfolio-grid fade-up">
      <div class="portfolio-item">
        <img src="https://images.unsplash.com/photo-1465146344425-f00d5f5c8f07?w=900&q=85&fit=crop" alt="Native perennial garden, SE Portland" />
        <div class="portfolio-item__overlay">
          <span class="portfolio-item__label">Native Perennial Garden — Santa Barbara</span>
        </div>
      </div>
      <div class="portfolio-item">
        <img src="https://images.unsplash.com/photo-1501854140801-50d01698950b?w=500&q=85&fit=crop" alt="Courtyard hardscape" />
        <div class="portfolio-item__overlay">
          <span class="portfolio-item__label">Courtyard Hardscape — NW Hills</span>
        </div>
      </div>
      <div class="portfolio-item">
        <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=500&q=85&fit=crop" alt="Drip irrigation install" />
        <div class="portfolio-item__overlay">
          <span class="portfolio-item__label">Smart Drip System — Lake Oswego</span>
        </div>
      </div>
      <div class="portfolio-item">
        <img src="https://images.unsplash.com/photo-1484154218962-a197022b5858?w=900&q=85&fit=crop" alt="Backyard landscape transformation" />
        <div class="portfolio-item__overlay">
          <span class="portfolio-item__label">Full Backyard Transformation — Beaverton</span>
        </div>
      </div>
      <div class="portfolio-item">
        <img src="https://images.unsplash.com/photo-1588880331179-bc9b93a8cb5e?w=500&q=85&fit=crop" alt="Stone pathway" />
        <div class="portfolio-item__overlay">
          <span class="portfolio-item__label">Bluestone Pathway — Sellwood</span>
        </div>
      </div>
      <div class="portfolio-item">
        <img src="https://images.unsplash.com/photo-1476231682828-37e571bc172f?w=500&q=85&fit=crop" alt="Herb and kitchen garden" />
        <div class="portfolio-item__overlay">
          <span class="portfolio-item__label">Kitchen Garden — Irvington</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="testimonials-section">
  <div class="container">
    <div class="section-header section-header--center fade-up">
      <span class="section-eyebrow">Client Stories</span>
      <h2 class="section-title">What Our Clients Say</h2>
    </div>
    <div class="testimonial-slider fade-up">
      <div class="testimonial-slide active">
        <div class="testimonial-quote-icon">"</div>
        <p class="testimonial-text">"Leafline transformed our muddy, overgrown backyard into a native plant haven that practically maintains itself. Two years on and it looks better every season. I genuinely didn't know Portland gardens could look like this."</p>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=85&fit=crop&crop=face" alt="Sarah M." class="testimonial-author__img" />
          <div>
            <span class="testimonial-author__name">Sarah M.</span>
            <span class="testimonial-author__detail">Santa Barbara — Native Garden Redesign</span>
          </div>
        </div>
      </div>
      <div class="testimonial-slide">
        <div class="testimonial-quote-icon">"</div>
        <p class="testimonial-text">"The design process was incredibly collaborative — they listened to what we actually wanted, not what they thought looked impressive. The stone patio and planting beds came out exactly as we imagined, and the crew was a pleasure to have around."</p>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=100&q=85&fit=crop&crop=face" alt="James K." class="testimonial-author__img" />
          <div>
            <span class="testimonial-author__name">James K.</span>
            <span class="testimonial-author__detail">Lake Oswego — Hardscape & Planting</span>
          </div>
        </div>
      </div>
      <div class="testimonial-slide">
        <div class="testimonial-quote-icon">"</div>
        <p class="testimonial-text">"We've used three landscapers over the years. Leafline is on a completely different level — the attention to detail, the plant knowledge, the communication. Our garden went from something we avoided looking at to the thing we're proudest of in our home."</p>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?w=100&q=85&fit=crop&crop=face" alt="Patricia W." class="testimonial-author__img" />
          <div>
            <span class="testimonial-author__name">Patricia W.</span>
            <span class="testimonial-author__detail">Beaverton — Full Landscape Overhaul</span>
          </div>
        </div>
      </div>
      <div class="testimonial-dots">
        <button class="testimonial-dot active" aria-label="Slide 1"></button>
        <button class="testimonial-dot" aria-label="Slide 2"></button>
        <button class="testimonial-dot" aria-label="Slide 3"></button>
      </div>
    </div>
    <p style="text-align:center;font-size:0.8125rem;color:var(--text-muted);margin-top:2rem">*Individual results vary. Testimonials reflect the experiences of specific clients and are not compensated.</p>
  </div>
</section>

<!-- Service Areas -->
<section class="areas-section">
  <div class="container">
    <div class="areas-inner">
      <div class="fade-up">
        <span class="section-eyebrow">Where We Work</span>
        <h2 class="section-title">Serving Greater Santa Barbara</h2>
        <p style="color:var(--text-muted);font-size:0.9375rem;line-height:1.75;margin-top:0.75rem">We serve homeowners and businesses throughout the Santa Barbara area and surrounding communities.</p>
      </div>
      <div class="area-tags fade-up">
        <span class="area-tag">Santa Barbara</span>
        <span class="area-tag">Beaverton</span>
        <span class="area-tag">Lake Oswego</span>
        <span class="area-tag">Tigard</span>
        <span class="area-tag">Hillsboro</span>
        <span class="area-tag">Gresham</span>
        <span class="area-tag">Tualatin</span>
        <span class="area-tag">Wilsonville</span>
        <span class="area-tag">Oregon City</span>
        <span class="area-tag">West Linn</span>
        <span class="area-tag">Sherwood</span>
        <span class="area-tag">Happy Valley</span>
      </div>
    </div>
  </div>
</section>

<!-- Pricing -->
<section class="section" style="background:var(--cream)">
  <div class="container">
    <div class="section-header section-header--center fade-up">
      <span class="section-eyebrow">Investment</span>
      <h2 class="section-title">Maintenance Plans</h2>
      <p>Flexible plans to keep your garden thriving year-round. All plans include our licensed crew and seasonal adjustments. Final pricing confirmed after site visit.</p>
    </div>
    <div class="pricing-grid fade-up">
      <div class="plan-card">
        <div class="plan-card__tier">Starter</div>
        <div class="plan-card__name">Essential Care</div>
        <div class="plan-card__price">$149<span>/mo</span></div>
        <div class="plan-card__period">Bi-monthly visits · Up to 2,000 sq ft</div>
        <div class="plan-card__divider"></div>
        <ul class="plan-card__features">
          <li>Bi-monthly maintenance visits</li>
          <li>Lawn mowing & edging</li>
          <li>Basic pruning & deadheading</li>
          <li>Seasonal leaf removal</li>
          <li>Weed control (borders)</li>
          <li>Written condition report</li>
        </ul>
        <button class="btn btn--outline-forest" data-modal="lead" data-context="Essential Care Plan" style="width:100%;justify-content:center">Get Started</button>
      </div>
      <div class="plan-card plan-card--featured">
        <div class="plan-card__badge">Most Popular</div>
        <div class="plan-card__tier">Signature</div>
        <div class="plan-card__name">Full Garden Care</div>
        <div class="plan-card__price">$289<span>/mo</span></div>
        <div class="plan-card__period">Monthly visits · Up to 5,000 sq ft</div>
        <div class="plan-card__divider"></div>
        <ul class="plan-card__features">
          <li>Monthly full-service visits</li>
          <li>Lawn care & fertilization program</li>
          <li>Ornamental pruning & shaping</li>
          <li>Seasonal planting rotations</li>
          <li>Full weed management</li>
          <li>Irrigation check & adjustment</li>
          <li>Priority scheduling</li>
        </ul>
        <button class="btn btn--gold btn--lg" data-modal="lead" data-context="Full Garden Care Plan" style="width:100%;justify-content:center">Get Started</button>
      </div>
      <div class="plan-card">
        <div class="plan-card__tier">Premium</div>
        <div class="plan-card__name">Estate Program</div>
        <div class="plan-card__price">$549<span>/mo</span></div>
        <div class="plan-card__period">Weekly visits · Unlimited area</div>
        <div class="plan-card__divider"></div>
        <ul class="plan-card__features">
          <li>Weekly dedicated crew visits</li>
          <li>Full horticulture program</li>
          <li>Seasonal display plantings</li>
          <li>Tree & shrub health monitoring</li>
          <li>Irrigation management & repair</li>
          <li>Pest & disease scouting</li>
          <li>Dedicated account manager</li>
        </ul>
        <button class="btn btn--outline-forest" data-modal="lead" data-context="Estate Program" style="width:100%;justify-content:center">Get Started</button>
      </div>
    </div>
    <p style="text-align:center;font-size:0.8125rem;color:var(--text-muted);margin-top:2.5rem">Pricing shown is indicative. Final quotes are provided after a complimentary site assessment.</p>
  </div>
</section>

<!-- FAQ -->
<section class="section faq-section">
  <div class="container">
    <div class="section-header section-header--center fade-up">
      <span class="section-eyebrow">Questions</span>
      <h2 class="section-title">Frequently Asked</h2>
    </div>
    <div class="faq-grid fade-up">
      <div class="faq-item">
        <button class="faq-question">How much does professional landscaping cost? <span class="faq-chevron">▼</span></button>
        <div class="faq-answer">Project costs vary widely depending on scope, materials, and site conditions. A basic garden refresh might start around $2,500, while a full landscape design and installation typically ranges from $8,000–$40,000+. We provide detailed written quotes after a free site visit — no surprises.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Do you provide ongoing maintenance after a project? <span class="faq-chevron">▼</span></button>
        <div class="faq-answer">Yes. We offer flexible maintenance plans starting at $149/month. Many clients combine a one-time installation with an ongoing care plan so their garden looks its best year-round without the work.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Why should I choose native plants? <span class="faq-chevron">▼</span></button>
        <div class="faq-answer">Native plants evolved in Oregon's climate — they're naturally adapted to our rainfall patterns, soil types, and temperature swings. Once established, they need far less water and fertilizer than conventional plants, support local pollinators and wildlife, and typically look better year-round in our conditions.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">How long does a typical landscaping project take? <span class="faq-chevron">▼</span></button>
        <div class="faq-answer">Smaller projects (garden bed renovation, patio installation) typically take 3–7 days. Full landscape design and installation projects range from 2–6 weeks depending on scope and permitting. We provide a clear timeline at the proposal stage and communicate throughout.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Can you work within HOA restrictions? <span class="faq-chevron">▼</span></button>
        <div class="faq-answer">Absolutely. We routinely work with HOA guidelines and can submit design plans for approval on your behalf if required. We're familiar with common Santa Barbara-area HOA requirements and factor these into every proposal.</div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Do you handle permits for hardscaping projects? <span class="faq-chevron">▼</span></button>
        <div class="faq-answer">Yes. We manage all required permits for structural work including retaining walls over 4 feet, drainage modifications, and certain paving projects. Permit costs are included in your project quote as a separate line item so there are no hidden fees.</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Split -->
<div class="cta-split">
  <div class="cta-split__content">
    <span class="section-eyebrow">Ready to Begin?</span>
    <h2 class="section-title">Let's Design Your Garden Together</h2>
    <p>Schedule a free on-site consultation. We'll assess your space, discuss your vision, and provide a clear written proposal — no pressure, no obligation.</p>
    <div style="display:flex;gap:1rem;flex-wrap:wrap">
      <button class="btn btn--gold btn--xl" data-modal="lead" data-context="Schedule a Free Consultation">Schedule a Free Consult</button>
      <a href="tel:8054539551" class="btn btn--outline-white btn--xl">(805) 453-9551</a>
    </div>
  </div>
  <div class="cta-split__image">
    <img src="https://images.pexels.com/photos/17506666/pexels-photo-17506666.jpeg?_gl=1*foi2m0*_ga*MTM2NjA3MTA1MS4xNzc0MTM5NzE0*_ga_8JE65Q40S6*czE3NzUzMjM1MzkkbzQkZzEkdDE3NzUzMjM1NzckajIyJGwwJGgw" alt="Leafline Co. crew at work in Santa Barbara garden" />
  </div>
</div>

<footer class="footer">
  <div class="container">
    <div class="footer__top">
      <div class="footer__brand">
        <a href="index.html" class="nav__logo">Leaf<span>line</span></a>
        <p class="footer__tagline">Rooted in Santa Barbara.<br>Grown for You.</p>
        <address class="footer__address">27 W Anapamu St #230<br>Santa Barbara, CA 93101</address>
        <a href="tel:8054539551" class="footer__phone">(805) 453-9551</a>
        <a href="mailto:hello@leafline.site" class="footer__email">hello@leafline.site</a>
      </div>
      <div class="footer__nav">
        <h5>Company</h5>
        <a href="about.html">About Us</a>
        <a href="services.html">Services</a>
        <a href="contact.html">Contact</a>
      </div>
      <div class="footer__nav">
        <h5>Services</h5>
        <a href="services.html">Landscape Design</a>
        <a href="services.html">Native Gardens</a>
        <a href="services.html">Smart Irrigation</a>
        <a href="services.html">Hardscaping</a>
        <a href="services.html">Maintenance</a>
      </div>
      <div class="footer__nav">
        <h5>Legal</h5>
        <a href="privacy-policy.html">Privacy Policy</a>
        <a href="terms-conditions.html">Terms & Conditions</a>
        <a href="disclaimer.html">Disclaimer</a>
      </div>
    </div>
    <div class="footer__bottom">
      <p class="footer__copy">© 2026 Leafline Co. All rights reserved. Oregon CCB #225847</p>
      <div class="footer__legal">
        <a href="privacy-policy.html" class="footer__legal-link">Privacy Policy</a>
        <a href="terms-conditions.html" class="footer__legal-link">Terms & Conditions</a>
        <a href="disclaimer.html" class="footer__legal-link">Disclaimer</a>
      </div>
    </div>
  </div>
</footer>

<div class="modal-overlay" id="leadModal"><div class="modal"><button class="modal__close" id="modalClose">✕</button><div id="formContent"><div class="modal__icon">🌿</div><h2 class="modal__title" id="modalTitle">Get a Free Consultation</h2><p class="modal__sub">Tell us about your garden. We'll schedule a free on-site visit within 48 hours.</p><form id="leadForm" novalidate><div class="form-group"><label for="formName">Full Name *</label><input type="text" id="formName" placeholder="Jane Smith" required /></div><div class="form-group"><label for="formEmail">Email Address *</label><input type="email" id="formEmail" placeholder="jane@example.com" required /></div><div class="form-group"><label for="formPhone">Phone Number *</label><input type="tel" id="formPhone" placeholder="(805) 000-0000" required /></div><div class="form-group"><label for="formMessage">Tell us about your project</label><textarea id="formMessage" placeholder="Garden size, what you're hoping to achieve, timeline..."></textarea></div><label class="form-consent"><input type="checkbox" id="formConsent" required /> I agree to the <a href="privacy-policy.html" target="_blank">Privacy Policy</a> and <a href="terms-conditions.html" target="_blank">Terms &amp; Conditions</a>.</label><button type="submit" class="btn btn--forest btn--lg" style="width:100%;justify-content:center">Book My Free Consultation →</button></form></div><div class="success-message" id="successMessage"><div class="success-message__icon">🌱</div><h3 class="success-message__title">We'll Be in Touch!</h3><p class="success-message__text">Expect a call within one business day to schedule your on-site visit.</p></div></div></div></div>
<div class="cookie-banner" id="cookieBanner"><div class="cookie-banner__inner"><p class="cookie-banner__text">We use cookies to improve your experience. See our <a href="privacy-policy.html">Privacy Policy</a>.</p><div class="cookie-banner__actions"><button class="cookie-btn cookie-btn--decline" id="cookieDecline">Decline</button><button class="cookie-btn cookie-btn--accept" id="cookieAccept">Accept Cookies</button></div></div></div>
<script src="js/script.js"></script>
</body>
</html>
