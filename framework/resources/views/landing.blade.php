<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <meta name="description" content="GYMRAT helps you manage your gym membership and keep track of your fitness journey.">
    <title>GYMRAT · Train smarter</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/landing.css">
    <link rel="stylesheet" href="/css/landing-theme.css">
</head>
<body class="landing-page">
<header class="landing-header">
    <nav class="navbar navbar-expand-lg container py-3" aria-label="Main navigation">
        <a class="navbar-brand landing-brand" href="/" aria-label="GYMRAT home"><img src="/gymrat-logo.png" alt="GYMRAT"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="landingNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <a class="btn landing-login" href="/login">Log In</a>
                <a class="btn landing-nav-cta" href="/register">Join GYMRAT</a>
            </div>
        </div>
    </nav>
</header>

<main>
    <section class="landing-hero" id="home">
        <div class="hero-gradient" aria-hidden="true"></div>
        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-2">
                <div class="col-lg-6 hero-copy">
                    <span class="hero-eyebrow"><span></span> GYMRAT FITNESS SYSTEM</span>
                    <h1>Train smarter.<br><span>Get stronger.</span></h1>
                    <p class="hero-description">Your gym membership, daily weight progress, and fitness goals—all organized in one place.</p>
                    <div class="d-flex flex-wrap gap-3 hero-actions">
                        <a class="btn hero-button-primary" href="#features">Explore Features</a>
                        <a class="btn hero-button-secondary" href="/register">Create Account <span aria-hidden="true">↗</span></a>
                    </div>
                    <p class="hero-note">Small steps every day lead to big changes.</p>
                </div>
                <div class="col-lg-6 hero-art-wrap">
                    <img class="hero-art" src="/gymrat-landing.svg" alt="Illustration of a gym progress dashboard with workout equipment">
                    <div class="hero-float-card"><span class="float-check">✓</span><span><strong>Progress, made clear</strong><small>Track one day at a time</small></span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-about section-space" id="about">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-5"><p class="section-kicker">ABOUT GYMRAT</p><h2>One place for your gym journey.</h2></div>
                <div class="col-lg-7"><p class="section-copy">GYMRAT makes everyday gym routines easier to organize. Check your membership, see your attendance, and follow your weight progress over time from a simple, easy-to-use dashboard.</p></div>
            </div>
        </div>
    </section>

    <section class="landing-features section-space" id="features">
        <div class="container">
            <div class="section-heading text-center"><p class="section-kicker">MADE FOR YOUR ROUTINE</p><h2>Everything you need to keep moving.</h2><p>Simple tools that help you stay consistent and see your progress.</p></div>
            <div class="row g-3 g-lg-4 mt-2">
                <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">01</span><div class="feature-icon feature-icon-blue" aria-hidden="true">BMI</div><h3>BMI Reader</h3><p>Check your BMI using your height and weight, then keep your readings together.</p></article></div>
                <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">02</span><div class="feature-icon feature-icon-orange" aria-hidden="true">↗</div><h3>Weight Progress</h3><p>Record your weight by day and see the changes clearly over time.</p></article></div>
                <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">03</span><div class="feature-icon feature-icon-green" aria-hidden="true">✓</div><h3>My Workout Plans</h3><p>Create your own routine with a workout name, focus, weekly schedule, and duration.</p></article></div>
                <div class="col-sm-6 col-xl-3"><article class="feature-card h-100"><span class="feature-number">04</span><div class="feature-icon feature-icon-blue" aria-hidden="true">GYM</div><h3>Gym Management</h3><p>Keep memberships, attendance, and gym records organized in one place.</p></article></div>
            </div>
        </div>
    </section>

    <section class="landing-faq section-space" id="faq">
        <div class="container faq-container">
            <div class="section-heading text-center"><p class="section-kicker">GOOD TO KNOW</p><h2>Frequently asked questions</h2></div>
            <div class="accordion mt-4" id="landingFaq">
                <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">How do I create an account?</button></h3><div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#landingFaq"><div class="accordion-body">Choose “Join GYMRAT” and register with your name, email, and password.</div></div></div>
                <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">Can I track my weight over time?</button></h3><div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#landingFaq"><div class="accordion-body">Yes. Add a check-in for a day and weight, then view your history in Fitness Progress.</div></div></div>
                <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">Where do I see my membership and attendance?</button></h3><div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#landingFaq"><div class="accordion-body">After you log in, those sections are available from your account dashboard.</div></div></div>
            </div>
        </div>
    </section>

    <section class="landing-cta">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-4">
            <div><p class="section-kicker">READY WHEN YOU ARE</p><h2>Make your next step count.</h2></div>
            <a class="btn landing-cta-button" href="/register">Join GYMRAT <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</main>

<footer class="landing-footer"><div class="container d-flex flex-wrap align-items-center justify-content-between gap-3"><a href="/" aria-label="GYMRAT home"><img src="/gymrat-logo.png" alt="GYMRAT"></a><span>© {{ date('Y') }} GYMRAT · Small steps every day.</span><a href="/login">Member Log In</a></div></footer>
<script src="/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
