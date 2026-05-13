<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WellMindly</title>
  <link rel="icon" type="image/png" href="./assets/img/Purple_logo.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/style/style.css" />
  <link rel="stylesheet" href="./assets/style/media.css" />
</head>

<body>
  <div class="page-wrap">
    <header class="wm-nav">
      <nav class="navbar navbar-expand-lg">
        <a href="#" class="wm-logo navbar-brand me-0" aria-label="WellMindly">
          <img src="./assets/img/Group 75.svg" alt="WellMindly logo" class="wm-logo-image" />
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas"
          data-bs-target="#mainNav" aria-controls="mainNav" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="mainNav" aria-labelledby="mainNavLabel">
          <div class="offcanvas-header">
            <a href="#" class="wm-logo" aria-label="WellMindly">
              <img src="./assets/img/Group 75.svg" alt="WellMindly logo" class="wm-logo-image" />
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav mx-lg-auto gap-lg-4">
              <li class="nav-item">
                <a class="nav-link" href="#">Home</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Service
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="#">Student Support</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="#">Wellness Tools</a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Contact</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Blog</a>
              </li>
              <li class="nav-item nav-btn-login ms-lg-3">
                <a class="nav-link" href="#">Login</a>
              </li>
              <li class="nav-item nav-btn-started">
                <a class="nav-link" href="#">Get Started</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <!-- Sticky Header Duplicate -->
    <div class="sticky-header">
      <div class="page-wrap" style="padding-bottom: 0;">
        <header class="wm-nav">
          <nav class="navbar navbar-expand-lg">
            <a href="#" class="wm-logo navbar-brand me-0" aria-label="WellMindly">
              <img src="./assets/img/Group 75.svg" alt="WellMindly logo" class="wm-logo-image" />
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas"
              data-bs-target="#stickyNav" aria-controls="stickyNav" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="stickyNav" aria-labelledby="stickyNavLabel">
              <div class="offcanvas-header">
                <a href="#" class="wm-logo" aria-label="WellMindly">
                  <img src="./assets/img/Group 75.svg" alt="WellMindly logo" class="wm-logo-image" />
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body">
                <ul class="navbar-nav mx-lg-auto gap-lg-4">
                  <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                      aria-expanded="false">
                      Service
                    </a>
                    <ul class="dropdown-menu">
                      <li>
                        <a class="dropdown-item" href="#">Student Support</a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="#">Wellness Tools</a>
                      </li>
                    </ul>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">Blog</a>
                  </li>
                  <li class="nav-item nav-btn-login ms-lg-3">
                    <a class="nav-link" href="#">Login</a>
                  </li>
                  <li class="nav-item nav-btn-started">
                    <a class="nav-link" href="#">Get Started</a>
                  </li>
                </ul>
              </div>
            </div>
          </nav>
        </header>
      </div>
    </div>



    <main>
      <section class="hero">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <h1 class="hero-title">You Don’t Have to Carry It Alone.</h1>
            <p class="hero-copy">
              WellMindly blends human care with smart tools to give you
              structured emotional support whenever you need it.
            </p>
            <button class="btn-primary-pill" type="button">
              Start Your 2 Minute Check In →
            </button>
          </div>
          <div class="col-lg-6">
            <div class="hero-art-wrap">
              <div class="illustration-placeholder">
                <img src="./assets/img/hero.svg" alt="Hero support illustration" />
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="highlight-banner mt-5">
        Designed for real student lives
      </section>

      <section class="card-row my-5">
        <div class="row g-3 g-lg-4">
          <div class="col-md-4">
            <article class="student-card">
              <div class="student-icon" aria-hidden="true"></div>
              <h3>For Students</h3>
              <p>
                Simple steps that make a real difference in your daily life.
              </p>
              <ul class="student-list">
                <li>Quick emotional check in</li>
                <li>Guided tools for anxiety</li>
                <li>Personal dashboards</li>
                <li>Connect with a counselor</li>
              </ul>
              <button class="student-btn" type="button">Explore tools</button>
            </article>
          </div>
          <div class="col-md-8">
            <article class="alone-card">
              <h3>You are not alone</h3>
              <div class="alone-placeholder">
                <img style="width: min(100%, 334px); height: auto; max-height: 338px"
                  src="./assets/img/Group 1000005307.svg" alt="You are not alone illustration" />
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="vision-band my-5">
        <div class="vision-inner">
          <div class="row align-items-center g-4">
            <div class="col-md-6">
              <div class="vision-placeholder">
                <img src="./assets/img/img3.png" alt="Our vision illustration" />
              </div>
            </div>
            <div class="col-md-6">
              <div class="vision-copy">
                <h2>Our Vision</h2>
                <p>
                  A future where emotional clarity is part of education.
                  Seeking help should feel natural and safe, built into the
                  everyday student experience.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="safety my-5">
        <h2>Safety and Ethics</h2>
        <p>
          Built with responsibility at the core. We are entirely transparent
          about what we are, and what we are not.
        </p>

        <div class="ethics-list">
          <div class="ethics-item">
            <span>Non-medical mental wellness platform</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item inactive">
            <span>Diagnoses or psychiatric treatment</span>
            <span class="ethics-mark">✕</span>
          </div>
          <div class="ethics-item">
            <span>Replaces emergency services</span>
            <span class="ethics-mark">✕</span>
          </div>
          <div class="ethics-item inactive">
            <span>Structured emotional support &amp; tools</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item">
            <span>Clear pathways for additional care</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item inactive">
            <span>Consent, privacy, and ethical boundaries</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item">
            <span>Meaningful engagement over rushed interactions</span>
            <span class="ethics-mark">✓</span>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer-row">
      <div class="row g-3 g-lg-4">
        <div class="col-md-6">
          <div class="footer-card footer-left">
            <a href="#" class="wm-logo" aria-label="WellMindly">
              <img src="./assets/img/Purple_logo.png" alt="WellMindly logo" class="wm-logo-image" />
            </a>

            <div class="footer-links row row-cols-1 row-cols-sm-3 gx-3 gy-2">
              <div class="col">
                <a href="#">About</a>
                <a href="#">Services</a>
                <a href="#">Therapists</a>
                <a href="#">Resources</a>
                <a href="#">Contact</a>
              </div>
              <div class="col">
                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">YouTube</a>
                <a href="#">LinkedIn</a>
              </div>
              <div class="col">
                <a href="#">Terms Of Use</a>
                <a href="#">Privacy Policy</a>
              </div>
            </div>

            <div class="footer-copy">
              © [2026] Well Mindly. All Rights Reserved
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="footer-card footer-right">
            <h3>Find Support, Guidance, and Balance.</h3>
            <button class="btn" type="button">Find Support Now</button>
          </div>
        </div>
      </div>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sticky Navbar on Scroll
    const stickyHeader = document.querySelector('.sticky-header');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 200) {
        stickyHeader.classList.add('show');
      } else {
        stickyHeader.classList.remove('show');
      }
    });
  </script>
</body>

</html>