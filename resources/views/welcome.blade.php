<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ config('app.name', 'Laravel') }} — Portfolio</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Inline styles (self-contained for easy paste) -->
    <style>
        :root{
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #60a5fa;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
            --bg-white: #ffffff;
            --header-height: 72px;
            --container-max: 1200px;
        }

        *{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body{
            font-family: "Instrument Sans", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        /* ---------- HEADER & NAV ---------- */
        .site-header{
            position: sticky;
            top: 0;
            z-index: 1100;
            width: 100%;
            height: var(--header-height);
            display:flex;
            align-items:center;
            background: linear-gradient(135deg,var(--primary-color),var(--secondary-color));
            box-shadow: 0 4px 18px rgba(16,24,40,0.12);
        }

        .nav-wrap{
            width:100%;
            max-width:var(--container-max);
            margin:0 auto;
            padding:0 1.25rem;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;
        }

        .logo{
            color:#fff;
            font-weight:700;
            font-size:1.15rem;
            text-decoration:none;
            letter-spacing:.2px;
        }

        /* main nav desktop */
        .main-nav{ display:flex; align-items:center; gap:1.25rem; }
        .main-nav ul{ list-style:none; display:flex; gap:1.2rem; margin:0; padding:0; align-items:center }
        .main-nav a{ color:#fff; text-decoration:none; font-weight:500; padding:.25rem .25rem; transition:opacity .15s, transform .12s }
        .main-nav a:hover{ opacity:.9; transform:translateY(-2px) }

        .nav-cta {
            background: #fff;
            color: var(--primary-color);
        }
        .nav-cta {
            background: transparent;
            color: #fff;
            border: 2px solid rgba(255,255,255,0.7);
            padding: 0.5rem 1.2rem;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.25s ease;
        }

        .nav-cta:hover {
            background: rgba(255,255,255,0.2);
            border-color: #fff;
        }


        /* hamburger */
        .nav-toggle{ display:none; background:transparent; border:0; cursor:pointer; padding:.5rem; }
        .hamburger, .hamburger::before, .hamburger::after{
            content:"";
            display:block;
            width:22px;
            height:2px;
            background:#fff;
            border-radius:2px;
            transition:transform .18s ease, opacity .18s ease;
            position:relative;
        }
        .hamburger::before, .hamburger::after{ position:absolute; left:0; width:22px; height:2px; background:#fff; border-radius:2px; content:""; }
        .hamburger::before{ top:-7px; }
        .hamburger::after{ top:7px; }

        /* ---------- HERO ---------- */
        .hero{
            background: linear-gradient(135deg,var(--primary-color),var(--secondary-color));
            color:#fff;
            padding:4rem 1rem;
            min-height: calc(100vh - var(--header-height));
            display:flex;
            align-items:center;
            justify-content:center;
            box-sizing:border-box;
        }

        .hero-inner{
            width:100%;
            max-width:980px;
            text-align:center;
            padding: 2rem;
        }

        .hero h1{ font-size:clamp(1.6rem,4vw,3rem); margin-bottom:.5rem; font-weight:800; line-height:1.05;}
        .hero h1 strong{ color: #fff; font-weight:900; }
        .hero-sub{ font-size:clamp(1rem,2.2vw,1.25rem); margin-bottom:1.25rem; opacity:.95; color:rgba(255,255,255,0.95) }

        .cta-button{
            display:inline-block;
            background:#fff;
            color:var(--primary-color);
            padding:.9rem 1.75rem;
            border-radius:999px;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 10px 34px rgba(0,0,0,0.15);
            transition:transform .18s ease;
        }
        .cta-button:hover{ transform:translateY(-4px) }

        /* ---------- CONTAINER & SECTIONS ---------- */
        .container{ width:100%; max-width:var(--container-max); margin:0 auto; padding:3.5rem 1.25rem; box-sizing:border-box; }

        section { margin-bottom:3.5rem; }

        h2{
            font-size:2rem;
            margin-bottom:1rem;
            position:relative;
            color:var(--text-dark);
            padding-bottom:.5rem;
        }
        h2::after{
            content:"";
            position:absolute;
            left:0;
            bottom:0;
            width:72px;
            height:4px;
            background:var(--primary-color);
            border-radius:3px;
        }

        /* About */
        .about-content{
            display:grid;
            grid-template-columns: 1fr 2fr;
            gap:2rem;
            background:var(--bg-white);
            padding:2.25rem;
            border-radius:12px;
            box-shadow: 0 8px 30px rgba(16,24,40,0.06);
            align-items:center;
        }

        .profile-image{
            width:100%;
            max-width:300px;
            height:300px;
            border-radius:50%;
            background: linear-gradient(135deg,var(--accent-color),var(--primary-color));
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:5rem;
            color:#fff;
            margin:0 auto;
        }

        .about-text h3{ color:var(--primary-color); margin-bottom:.7rem; font-size:1.2rem }
        .skills-list{ display:flex; gap:.5rem; flex-wrap:wrap; margin-top:1rem }
        .skill-tag{ background:var(--accent-color); color:#fff; padding:.45rem .9rem; border-radius:20px; font-size:.9rem }

        /* Projects */
        .projects-grid{ display:grid; grid-template-columns: repeat(auto-fit,minmax(300px,1fr)); gap:1.25rem }
        .project-card{ background:var(--bg-white); border-radius:12px; overflow:hidden; box-shadow:0 8px 28px rgba(16,24,40,0.06); transition:transform .18s, box-shadow .18s }
        .project-card:hover{ transform:translateY(-6px); box-shadow:0 14px 36px rgba(16,24,40,0.12) }
        .project-image{ height:180px; display:flex; align-items:center; justify-content:center; font-size:2.5rem; color:#fff; background:linear-gradient(135deg,var(--accent-color),var(--primary-color)) }
        .project-content{ padding:1.25rem }
        .project-content h3{ color:var(--primary-color); margin-bottom:.4rem }

        .project-tech{ display:flex; gap:.5rem; flex-wrap:wrap; margin-top:.75rem }
        .tech-tag{ background:#f3f4f6; padding:.35rem .7rem; border-radius:999px; font-size:.85rem; color:var(--text-dark) }

        /* skills Grid */
        .skills-grid{ display:grid; grid-template-columns: repeat(auto-fit,minmax(250px,1fr)); gap:1.25rem }
        .skill-category{ background:var(--bg-white); padding:1.25rem; border-radius:12px; box-shadow:0 8px 28px rgba(16,24,40,0.06) }
        .skill-category h3{ color:var(--primary-color); margin-bottom:.5rem }
        .skill-category li{ padding:.45rem 0; border-bottom:1px solid #f3f4f6 }
        .skill-category li:last-child{ border-bottom: none }

        /* Testimonials */
        .testimonials-grid{ display:grid; grid-template-columns: repeat(auto-fit,minmax(300px,1fr)); gap:1.25rem }
        .testimonial-card{ background:var(--bg-white); padding:1.25rem; border-radius:12px; box-shadow:0 8px 28px rgba(16,24,40,0.06); position:relative }
        .quote-icon{ position:absolute; top:1rem; right:1rem; font-size:2.5rem; color:rgba(96,165,250,0.12) }
        .testimonial-text{ font-style:italic; color:var(--text-light); margin-bottom:.75rem }
        .testimonial-author{ font-weight:700; color:var(--primary-color) }

        /* Contact */
        .contact-content{ background:var(--bg-white); padding:2rem; border-radius:12px; box-shadow:0 8px 28px rgba(16,24,40,0.06); text-align:center }
        .contact-links{ display:flex; gap:1rem; justify-content:center; flex-wrap:wrap; margin-top:1rem }
        .contact-link{ display:inline-block; padding:.85rem 1.25rem; background:var(--primary-color); color:#fff; border-radius:999px; text-decoration:none; font-weight:700 }
        .contact-link:hover{ background:var(--secondary-color) }

        /* footer */
        footer{ text-align:center; padding:2rem; color:#fff; background:#111827; margin-top:2rem }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 900px){
            .main-nav{ display:none }
            .nav-toggle{ display:inline-flex }
            body.nav-open .main-nav{
                display:flex;
                position:fixed;
                inset:var(--header-height) 0 0 0;
                background:linear-gradient(180deg, rgba(30,64,175,0.96), rgba(37,99,235,0.96));
                flex-direction:column;
                padding:1.25rem;
                gap:1.25rem;
                align-items:center;
                z-index:1050;
                overflow:auto;
            }
            body.nav-open .main-nav ul{ flex-direction:column; gap:1rem }
            body.nav-open .nav-cta{ width:90%; text-align:center; margin-top:.5rem }
            .about-content{ grid-template-columns: 1fr; gap:1rem }
        }

        @media (max-width: 480px){
            .hero-inner{ padding:1.25rem }
            .profile-image{ height:220px; max-width:220px; font-size:3.5rem }
        }

        /* small animation helper (applies when we set inline style with IntersectionObserver) */
        [data-animate="true"]{ animation: fadeInUp .72s ease both; }
        @keyframes fadeInUp { from { transform: translateY(20px); opacity:0 } to { transform: translateY(0); opacity:1 } }
        .profile-image{
            width:100%;
            max-width:300px;
            height:300px;
            border-radius:50%;
            overflow:hidden;
            margin:0 auto;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#e5e7eb; /* fallback */
        }

        .profile-image img{
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:center;
            display:block;
        }

    </style>
</head>
<body>

<!-- HEADER -->
<header class="site-header" role="banner">
    <div class="nav-wrap">
        <a href="#" class="logo">{{ config('app.name', 'Your Name') }}</a>

        <button id="navToggle" class="nav-toggle" aria-expanded="false" aria-controls="mainNav" aria-label="Toggle navigation">
            <span class="hamburger"></span>
        </button>

        <nav id="mainNav" class="main-nav" role="navigation" aria-label="Primary">
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <a href="#contact" class="nav-cta">Get In Touch</a>
        </nav>
    </div>
</header>

<!-- HERO -->
<section class="hero" id="home" aria-labelledby="hero-heading">
    <div class="hero-inner">
        <h1 id="hero-heading">Hi, I'm <strong>[Your Name]</strong></h1>
        <p class="hero-sub">Full Stack Developer • Creative Problem Solver • Passionate About Building Impactful Solutions</p>
        <a href="#contact" class="cta-button">Get In Touch</a>
    </div>
</section>

<!-- PAGE CONTENT -->
<main class="container" role="main">
    <!-- ABOUT -->
    <section id="about" aria-labelledby="about-heading">
        <h2 id="about-heading">About Me</h2>
        <div class="about-content" data-animate="true">
{{--            <div class="profile-image" aria-hidden="true">--}}
{{--                <img src="{{ asset('profile/izahar.jpg') }}" alt="Profile Image"/>--}}
{{--            </div>--}}
            <div class="profile-image">
                <img
                    src="{{ asset('profile/izahar.jpg') }}"
                    alt="Profile Image"
                    loading="lazy"
                />
            </div>

            <div class="about-text">
                <h3>Professional Journey</h3>
                <p>I'm a passionate developer with over <strong>[X]</strong> years of experience creating innovative digital solutions. My journey began with a curiosity about how things work and evolved into a career dedicated to building elegant, user-centric applications.</p>
                <p>I specialize in full-stack development with a focus on scalable, maintainable code and delightful user experiences. I combine technical knowledge with creative problem solving to deliver real-world value.</p>

                <h3 style="margin-top:1.5rem">Key Strengths</h3>
                <div class="skills-list">
                    <span class="skill-tag">Problem Solving</span>
                    <span class="skill-tag">Team Collaboration</span>
                    <span class="skill-tag">Agile Development</span>
                    <span class="skill-tag">User-Centric Design</span>
                    <span class="skill-tag">Performance Optimization</span>
                </div>
            </div>
        </div>
    </section>

    <!-- PROJECTS -->
    <section id="projects" aria-labelledby="projects-heading">
        <h2 id="projects-heading">Featured Projects</h2>
        <div class="projects-grid">
            <div class="project-card" data-animate="true">
                <div class="project-image">🚀</div>
                <div class="project-content">
                    <h3>E-Commerce Platform</h3>
                    <p><strong>Role:</strong> Lead Developer</p>
                    <p>Built a full-featured e-commerce platform handling 10,000+ daily transactions. Implemented secure payment processing, inventory management, and real-time analytics.</p>
                    <p><strong>Results:</strong> Increased conversion rate by 35% and reduced page load time by 50%.</p>
                    <div class="project-tech">
                        <span class="tech-tag">React</span>
                        <span class="tech-tag">Node.js</span>
                        <span class="tech-tag">MongoDB</span>
                        <span class="tech-tag">AWS</span>
                    </div>
                </div>
            </div>

            <div class="project-card" data-animate="true">
                <div class="project-image">📱</div>
                <div class="project-content">
                    <h3>Mobile Task Manager</h3>
                    <p><strong>Role:</strong> Full Stack Developer</p>
                    <p>Cross-platform mobile app for team collaboration and task management with offline-first sync and real-time updates.</p>
                    <p><strong>Results:</strong> 50,000+ downloads and a 4.8-star rating.</p>
                    <div class="project-tech">
                        <span class="tech-tag">React Native</span>
                        <span class="tech-tag">Firebase</span>
                        <span class="tech-tag">Redux</span>
                    </div>
                </div>
            </div>

            <div class="project-card" data-animate="true">
                <div class="project-image">🎨</div>
                <div class="project-content">
                    <h3>Design Portfolio Website</h3>
                    <p><strong>Role:</strong> UI/UX Developer</p>
                    <p>Interactive portfolio for a design agency with smooth animations and dynamic content loading.</p>
                    <p><strong>Results:</strong> 200% increase in client inquiries within 3 months.</p>
                    <div class="project-tech">
                        <span class="tech-tag">HTML/CSS</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">GSAP</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SKILLS -->
    <section id="skills" aria-labelledby="skills-heading">
        <h2 id="skills-heading">Skills & Tools</h2>
        <div class="skills-grid">
            <div class="skill-category" data-animate="true">
                <h3>Frontend Development</h3>
                <ul>
                    <li>HTML5 & CSS3</li>
                    <li>JavaScript (ES6+)</li>
                    <li>React.js & Next.js</li>
                    <li>Vue.js</li>
                    <li>Responsive Design</li>
                    <li>Tailwind CSS</li>
                </ul>
            </div>

            <div class="skill-category" data-animate="true">
                <h3>Backend Development</h3>
                <ul>
                    <li>Node.js & Express</li>
                    <li>Python & Django</li>
                    <li>RESTful APIs</li>
                    <li>GraphQL</li>
                    <li>Database Design</li>
                    <li>Authentication & Security</li>
                </ul>
            </div>

            <div class="skill-category" data-animate="true">
                <h3>Tools & Technologies</h3>
                <ul>
                    <li>Git & GitHub</li>
                    <li>Docker</li>
                    <li>AWS & Cloud Services</li>
                    <li>CI/CD Pipelines</li>
                    <li>Agile/Scrum</li>
                    <li>VS Code</li>
                </ul>
            </div>

            <div class="skill-category" data-animate="true">
                <h3>Certifications</h3>
                <ul>
                    <li>AWS Certified Developer</li>
                    <li>Google UX Design Certificate</li>
                    <li>MongoDB Developer Certification</li>
                    <li>Scrum Master Certified</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" aria-labelledby="testimonials-heading">
        <h2 id="testimonials-heading">What People Say</h2>
        <div class="testimonials-grid">
            <div class="testimonial-card" data-animate="true">
                <div class="quote-icon">“</div>
                <p class="testimonial-text">Working with [Your Name] was an absolute pleasure. They delivered a product that exceeded our expectations and provided valuable insights throughout the development process.</p>
                <p class="testimonial-author">— Sarah Johnson, CEO at TechStart</p>
            </div>

            <div class="testimonial-card" data-animate="true">
                <div class="quote-icon">“</div>
                <p class="testimonial-text">Exceptional technical skills combined with great communication. The project was delivered on time and the code quality was outstanding. Highly recommended!</p>
                <p class="testimonial-author">— Michael Chen, Product Manager at InnovateCo</p>
            </div>

            <div class="testimonial-card" data-animate="true">
                <div class="quote-icon">“</div>
                <p class="testimonial-text">[Your Name] transformed our vision into reality. Their attention to detail and commitment to excellence made all the difference in our project's success.</p>
                <p class="testimonial-author">— Emily Rodriguez, Founder at DesignHub</p>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" aria-labelledby="contact-heading">
        <h2 id="contact-heading">Let's Work Together</h2>
        <div class="contact-content" data-animate="true">
            <p>I'm always interested in hearing about new projects and opportunities. Whether you have a question or just want to say hi, feel free to reach out!</p>
            <div class="contact-links">
                <a class="contact-link" href="mailto:your.email@example.com">📧 Email Me</a>
                <a class="contact-link" href="https://linkedin.com/in/yourprofile" target="_blank" rel="noopener">💼 LinkedIn</a>
                <a class="contact-link" href="https://github.com/yourprofile" target="_blank" rel="noopener">💻 GitHub</a>
                <a class="contact-link" href="#" download>📄 Download Resume</a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container" style="text-align:center;">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Your Name') }}. All rights reserved.</p>
    </div>
</footer>

<!-- ---------- SCRIPTS: mobile nav, smooth scroll, simple intersection animations ---------- -->
<script>
    (function () {
        const navToggle = document.getElementById('navToggle');
        const mainNav = document.getElementById('mainNav');

        function toggleNav() {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!expanded));
            document.body.classList.toggle('nav-open');
        }

        navToggle.addEventListener('click', toggleNav);

        // Close nav on internal link click
        document.querySelectorAll('#mainNav a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                // If mobile nav open, close it, then scroll
                if (document.body.classList.contains('nav-open')) {
                    navToggle.setAttribute('aria-expanded', 'false');
                    document.body.classList.remove('nav-open');
                }
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || href === '#') return;
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    // ensure header offset is accounted for
                    const headerHeight = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-height')) || 72;
                    const top = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 12;
                    window.scrollTo({ top, behavior: 'smooth' });
                }
            });
        });

        // Simple IntersectionObserver for fade-in animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.setAttribute('data-animate','true');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -80px 0px' });

        document.querySelectorAll('.project-card, .skill-category, .testimonial-card, .about-content, .contact-content').forEach(el => {
            observer.observe(el);
        });

        // Close nav on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && document.body.classList.contains('nav-open')) {
                navToggle.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('nav-open');
            }
        });
    })();
</script>
</body>
</html>
