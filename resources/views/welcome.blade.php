<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfolio of Ralph Zyron A. Namuag, BS Information System student.">

    <title>Ralph Zyron A. Namuag | Portfolio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header" id="top">
        <nav class="navbar" aria-label="Primary navigation">
            <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-controls="site-menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <a class="brand" href="#about" aria-label="Ralph Zyron A. Namuag home">
                <span class="brand-mark">RN</span>
                <span>
                    <strong>Ralph Zyron</strong>
                    <small>BSIS Student</small>
                </span>
            </a>

            <div class="nav-panel" id="site-menu">
                <a class="nav-link active" href="#about">About</a>
                <a class="nav-link" href="#skills">Skills</a>
                <a class="nav-link" href="#projects">Projects</a>
                <a class="nav-link" href="#certificates">Certificates</a>
                <a class="nav-link" href="#education">Education</a>
                <a class="nav-link" href="#contact">Contact</a>
            </div>
        </nav>
        <div class="menu-backdrop" data-close-menu></div>
    </header>

    <main>
        <section class="hero section reveal" id="about">
            <div class="hero-copy">
                <p class="eyebrow">3rd Year Bachelor of Science in Information System Student</p>
                <h1>Hi, I am Ralph Zyron A. Namuag.</h1>
                <p class="hero-text">
                    I build clean, useful digital experiences while sharpening my skills in systems analysis,
                    web development, database design, and problem solving.
                </p>
                <div class="hero-actions">
                    <a class="button primary" href="#projects">View Projects</a>
                    <a class="button secondary" href="#contact">Contact Me</a>
                </div>
            </div>

            <div class="profile-card" aria-label="Profile summary">
                <div class="portrait">
                    <img src="{{ asset('images/ralph-zyron-namuag-profile.jpg') }}" alt="Portrait of Ralph Zyron A. Namuag">
                </div>
                <div>
                    <p class="card-label">Portfolio Profile</p>
                    <p>Focused on practical software, organized data, and reliable user-centered systems.</p>
                </div>
                <div class="quick-stats">
                    <span><strong>3rd</strong> Year</span>
                    <span><strong>BS</strong> Information System</span>
                </div>
            </div>
        </section>

        <section class="section reveal" id="skills">
            <div class="section-heading">
                <p class="eyebrow">Technical foundation</p>
                <h2>Skills</h2>
            </div>
            <div class="skills-grid">
                <article>
                    <h3>Web Development</h3>
                    <p>HTML, CSS, JavaScript, responsive layouts, and Laravel basics.</p>
                </article>
                <article>
                    <h3>Information Systems</h3>
                    <p>Systems analysis, process mapping, documentation, and requirements gathering.</p>
                </article>
                <article>
                    <h3>Database</h3>
                    <p>Relational database design, SQL fundamentals, data organization, and normalization.</p>
                </article>
                <article>
                    <h3>Soft Skills</h3>
                    <p>Team collaboration, communication, time management, and continuous learning.</p>
                </article>
            </div>
        </section>

        <section class="section reveal" id="projects">
            <div class="section-heading">
                <p class="eyebrow">Practice work</p>
                <h2>Projects</h2>
            </div>
            <div class="project-grid">
                <article class="project-card featured-project">
                    <div class="project-showcase">
                        <img class="project-main-image" src="{{ asset('images/projects/triops/landing.png') }}" alt="TRiOPS capstone landing page screenshot">
                    </div>
                    <div class="project-content">
                        <span class="project-number">01</span>
                        <h3>TRiOPS Production Operations System</h3>
                        <p>
                            My current capstone project: a role-based production operations system for employees,
                            leadmen, production in-charge, HR/Admin, and finance workflows.
                        </p>
                        <div class="tags">
                            <span>Capstone</span>
                            <span>Role-Based System</span>
                            <span>Production Reports</span>
                            <span>Payroll Workflow</span>
                        </div>
                        <button class="button secondary project-gallery-button" type="button" data-gallery-open="triops-gallery">
                            View More
                        </button>
                    </div>
                </article>
                <article class="project-card featured-project">
                    <div class="project-showcase">
                        <img class="project-main-image" src="{{ asset('images/projects/panabo-fitness-hub/home.png') }}" alt="Panabo Fitness Hub homepage screenshot">
                    </div>
                    <div class="project-content">
                        <span class="project-number">02</span>
                        <h3>Panabo Fitness Hub</h3>
                        <p>
                            A multi-page fitness directory website for discovering gyms, trainers, and contact
                            information in Panabo City. I built the interface using HTML, CSS, and JavaScript.
                        </p>
                        <div class="tags">
                            <span>HTML</span>
                            <span>CSS</span>
                            <span>JavaScript</span>
                            <span>Responsive Design</span>
                        </div>
                        <button class="button secondary project-gallery-button" type="button" data-gallery-open="panabo-gallery">
                            View More
                        </button>
                    </div>
                </article>
                <article class="project-card featured-project">
                    <div class="project-showcase">
                        <img class="project-main-image" src="{{ asset('images/projects/evia/home.png') }}" alt="EVIA website homepage screenshot">
                    </div>
                    <div class="project-content">
                        <span class="project-number">03</span>
                        <h3>EVIA Website and App</h3>
                        <p>
                            A healthcare-focused digital platform for privacy, reproductive health support,
                            education, product browsing, profile management, and app promotion.
                        </p>
                        <div class="tags">
                            <span>Web App</span>
                            <span>Healthcare</span>
                            <span>UI Design</span>
                            <span>E-Commerce</span>
                        </div>
                        <button class="button secondary project-gallery-button" type="button" data-gallery-open="evia-gallery">
                            View More
                        </button>
                    </div>
                </article>
                <article class="project-card featured-project">
                    <div class="project-showcase">
                        <img class="project-main-image" src="{{ asset('images/projects/jk/about.jpg') }}" alt="Juan Karlos Labajo homepage screenshot">
                    </div>
                    <div class="project-content">
                        <span class="project-number">04</span>
                        <h3>JK Labajo Fan Website</h3>
                        <p>
                            A fan website page for Juan Karlos Labajo. I built the interface using HTML and CSS.
                        </p>
                        <div class="tags">
                            <span>HTML</span>
                            <span>CSS</span>
                        </div>
                        <button class="button secondary project-gallery-button" type="button" data-gallery-open="jk-gallery">
                            View More
                        </button>
                    </div>
                </article>
            </div>
        </section>

        <section class="section reveal" id="certificates">
            <div class="section-heading">
                <p class="eyebrow">Achievements</p>
                <h2>Certificates</h2>
            </div>
            <div class="certificate-grid">
                <article class="certificate-card">
                    <img src="{{ asset('images/certificates/cisco-junior-cybersecurity-analyst.png') }}" alt="Cisco Networking Academy Junior Cybersecurity Analyst certificate">
                    <div>
                        <p class="card-label">Cisco Networking Academy</p>
                        <h3>Junior Cybersecurity Analyst Career Path</h3>
                        <p>
                            Certificate of Course Completion for cybersecurity controls, network security,
                            threat mitigation, vulnerability assessment, and incident response planning.
                        </p>
                        <div class="tags">
                            <span>Cybersecurity</span>
                            <span>Networking</span>
                            <span>Issued May 12, 2026</span>
                        </div>
                    </div>
                </article>
            </div>
            <div class="timeline certificate-notes">
                <article>
                    <span></span>
                    <div>
                        <h3>IT Seminar or Workshop</h3>
                        <p>Include relevant school seminars, webinars, competitions, or bootcamps.</p>
                    </div>
                </article>
                <article>
                    <span></span>
                    <div>
                        <h3>Academic Recognition</h3>
                        <p>Use this space for honors, dean's list recognition, or completed coursework.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="section reveal" id="education">
            <div class="education-card">
                <div>
                    <p class="eyebrow">Academic journey</p>
                    <h2>Education</h2>
                    <p>
                        Currently a 3rd year Bachelor of Science in Information System student, building a strong
                        foundation in technology, business processes, data, and system development.
                    </p>
                </div>
                <div class="education-details">
                    <span>Program</span>
                    <strong>Bachelor of Science in Information System</strong>
                    <span>Year Level</span>
                    <strong>3rd Year</strong>
                    <span>Student</span>
                    <strong>Ralph Zyron A. Namuag</strong>
                </div>
            </div>
        </section>

        <section class="section contact-section reveal" id="contact">
            <div>
                <p class="eyebrow">Let us connect</p>
                <h2>Contact</h2>
                <p>
                    I am open to school collaborations, project discussions, and learning opportunities related to
                    information systems and web development.
                </p>
            </div>
            <div class="contact-grid">
                <a href="mailto:namuag.ralphzyron@dnsc.edu.ph">
                    <span class="contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" role="img">
                            <path d="M4 6h16v12H4z"></path>
                            <path d="m4 7 8 6 8-6"></path>
                        </svg>
                    </span>
                    <span class="contact-copy">
                        <span>Email</span>
                        <strong>namuag.ralphzyron@dnsc.edu.ph</strong>
                    </span>
                </a>
                <a href="tel:+639305746168">
                    <span class="contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" role="img">
                            <path d="M7 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L17 13l5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 3 4a2 2 0 0 1 2-2h2z"></path>
                        </svg>
                    </span>
                    <span class="contact-copy">
                        <span>Phone</span>
                        <strong>+63 930 574 6168</strong>
                    </span>
                </a>
                <a href="https://github.com/namuagralphzyron-source" target="_blank" rel="noopener noreferrer">
                    <span class="contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" role="img">
                            <path d="M12 2a10 10 0 0 0-3 19c.5.1.7-.2.7-.5v-2c-2.8.6-3.4-1.2-3.4-1.2-.5-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.6 1.1 1.6 1.1.9 1.5 2.4 1.1 3 .8.1-.7.4-1.1.7-1.3-2.2-.3-4.6-1.1-4.6-5A3.9 3.9 0 0 1 7 7.2c-.1-.3-.4-1.3.1-2.7 0 0 .9-.3 2.8 1a9.7 9.7 0 0 1 5.2 0c1.9-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7a3.9 3.9 0 0 1 1 2.7c0 3.9-2.4 4.7-4.7 5 .4.3.8 1 .8 2v3.6c0 .3.2.6.8.5A10 10 0 0 0 12 2z"></path>
                        </svg>
                    </span>
                    <span class="contact-copy">
                        <span>GitHub</span>
                        <strong>namuagralphzyron-source</strong>
                    </span>
                </a>
                <a href="#about">
                    <span class="contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" role="img">
                            <path d="m12 5-7 7"></path>
                            <path d="m12 5 7 7"></path>
                            <path d="M12 5v14"></path>
                        </svg>
                    </span>
                    <span class="contact-copy">
                        <span>Back to top</span>
                        <strong>Review portfolio</strong>
                    </span>
                </a>
            </div>
        </section>
    </main>

    <div class="gallery-modal" id="triops-gallery" aria-hidden="true">
        <div class="gallery-backdrop" data-gallery-close></div>
        <section class="gallery-dialog" role="dialog" aria-modal="true" aria-labelledby="triops-gallery-title">
            <div class="gallery-header">
                <div>
                    <p class="eyebrow">Capstone Preview</p>
                    <h2 id="triops-gallery-title">TRiOPS Production Operations System</h2>
                </div>
                <button class="gallery-close" type="button" aria-label="Close project gallery" data-gallery-close>Close</button>
            </div>
            <div class="gallery-grid">
                <figure>
                    <img src="{{ asset('images/projects/triops/landing.png') }}" alt="TRiOPS capstone landing page screenshot">
                    <figcaption>Landing Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/triops/login.png') }}" alt="TRiOPS login page screenshot">
                    <figcaption>Login Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/triops/admin-dashboard.png') }}" alt="TRiOPS admin department dashboard screenshot">
                    <figcaption>Admin Dashboard</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/triops/employee-portal.png') }}" alt="TRiOPS employee portal screenshot">
                    <figcaption>Employee Portal</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/triops/production-reports.png') }}" alt="TRiOPS production reports dashboard screenshot">
                    <figcaption>Production Reports</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/triops/leadman-reporting.png') }}" alt="TRiOPS leadman reporting dashboard screenshot">
                    <figcaption>Leadman Reporting</figcaption>
                </figure>
            </div>
        </section>
    </div>

    <div class="gallery-modal" id="panabo-gallery" aria-hidden="true">
        <div class="gallery-backdrop" data-gallery-close></div>
        <section class="gallery-dialog" role="dialog" aria-modal="true" aria-labelledby="gallery-title">
            <div class="gallery-header">
                <div>
                    <p class="eyebrow">Project Preview</p>
                    <h2 id="gallery-title">Panabo Fitness Hub</h2>
                </div>
                <button class="gallery-close" type="button" aria-label="Close project gallery" data-gallery-close>Close</button>
            </div>
            <div class="gallery-grid">
                <figure>
                    <img src="{{ asset('images/projects/panabo-fitness-hub/home.png') }}" alt="Panabo Fitness Hub homepage screenshot">
                    <figcaption>Homepage</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/panabo-fitness-hub/gyms.png') }}" alt="Featured gyms page screenshot">
                    <figcaption>Featured Gyms</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/panabo-fitness-hub/about.png') }}" alt="About page screenshot">
                    <figcaption>About Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/panabo-fitness-hub/trainers.png') }}" alt="Trainers page screenshot">
                    <figcaption>Trainers Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/panabo-fitness-hub/contact.png') }}" alt="Contact page screenshot">
                    <figcaption>Contact Page</figcaption>
                </figure>
            </div>
        </section>
    </div>

    <div class="gallery-modal" id="evia-gallery" aria-hidden="true">
        <div class="gallery-backdrop" data-gallery-close></div>
        <section class="gallery-dialog" role="dialog" aria-modal="true" aria-labelledby="evia-gallery-title">
            <div class="gallery-header">
                <div>
                    <p class="eyebrow">Project Preview</p>
                    <h2 id="evia-gallery-title">EVIA Website and App</h2>
                </div>
                <button class="gallery-close" type="button" aria-label="Close project gallery" data-gallery-close>Close</button>
            </div>
            <div class="gallery-grid">
                <figure>
                    <img src="{{ asset('images/projects/evia/login.png') }}" alt="EVIA login screen screenshot">
                    <figcaption>Login Screen</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/evia/home.png') }}" alt="EVIA homepage screenshot">
                    <figcaption>Homepage</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/evia/features.png') }}" alt="EVIA features page screenshot">
                    <figcaption>Features Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/evia/about-hero.png') }}" alt="EVIA about page hero screenshot">
                    <figcaption>About Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/evia/team.png') }}" alt="EVIA team section screenshot">
                    <figcaption>Team Section</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/evia/shop.png') }}" alt="EVIA shop page screenshot">
                    <figcaption>Shop Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/evia/profile.png') }}" alt="EVIA profile page screenshot">
                    <figcaption>Profile Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/evia/download.png') }}" alt="EVIA app download page screenshot">
                    <figcaption>Download Page</figcaption>
                </figure>
            </div>
        </section>
    </div>

    <div class="gallery-modal" id="jk-gallery" aria-hidden="true">
        <div class="gallery-backdrop" data-gallery-close></div>
        <section class="gallery-dialog" role="dialog" aria-modal="true" aria-labelledby="gallery-title">
            <div class="gallery-header">
                <div>
                    <p class="eyebrow">Project Preview</p>
                    <h2 id="gallery-title">JK Labajo Fan Website</h2>
                </div>
                <button class="gallery-close" type="button" aria-label="Close project gallery" data-gallery-close>Close</button>
            </div>
            <div class="gallery-grid">
                <figure>
                    <img src="{{ asset('images/projects/jk/about.jpg') }}" alt="Juan Karlos Labajo homepage screenshot">
                    <figcaption>About Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/jk/home.jpg') }}" alt="Featured JK's home page screenshot">
                    <figcaption>Home Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/jk/login.jpg') }}" alt="Login page screenshot">
                    <figcaption>Login Landing Page</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/projects/jk/register.jpg') }}" alt="Register page screenshot">
                    <figcaption>Register Landing Page</figcaption>
                </figure>
            </div>
        </section>
    </div>
</body>
</html>
