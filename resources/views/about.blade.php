<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>About - MatrixPress</title>
        <meta name="description" content="Learn about MatrixPress and Escape Matrix Academy. Break free from limitations, master essential skills, and transform your mindset to build your empire.">

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="/favicon.ico">

        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <a href="/" class="navbar-brand">
                    Matrix<span class="text-red">Press</span>
                </a>
                <ul class="navbar-nav">
                    <li><a href="/">Home</a></li>
                    <li><a href="/blogs">Blogs</a></li>
                    <li><a href="/about" class="active">About</a></li>
                    <li><a href="/contact">Contact</a></li>
                    @if (Route::has('login'))
                        @auth
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li><a href="{{ route('posts.create') }}" class="btn btn-secondary">Write</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}" class="btn btn-primary">Get Started</a></li>
                        @endauth
                    @endif
                </ul>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="about-hero">
            <div class="container">
                <div class="about-hero-content">
                    <h1 class="about-title">About <span class="text-red">MatrixPress</span></h1>
                    <p class="about-subtitle">
                        An extension of Escape Matrix Academy - empowering rebels to break free from limitation
                    </p>
                </div>
            </div>
        </section>

        <!-- Mission Section -->
        <section class="about-mission">
            <div class="container">
                <div class="mission-content">
                    <div class="mission-text">
                        <h2 class="section-title">Our <span class="text-red">Mission</span></h2>
                        <p class="mission-description">
                            MatrixPress is more than just a publishing platform. We're a movement dedicated to helping individuals 
                            break free from the constraints of ordinary thinking and conventional limitations.
                        </p>
                        <p class="mission-description">
                            Born from the philosophy of Escape Matrix Academy, we believe that everyone has the potential to 
                            transcend their current reality and build something extraordinary. Through powerful content, 
                            transformative insights, and a community of like-minded rebels, we provide the tools and knowledge 
                            needed to escape the matrix of mediocrity.
                        </p>
                    </div>
                    <div class="mission-stats">
                        <div class="stat-item">
                            <div class="stat-number">1000+</div>
                            <div class="stat-label">Students Liberated</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Expert Contributors</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">10K+</div>
                            <div class="stat-label">Lives Transformed</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="about-values">
            <div class="container">
                <h2 class="section-title text-center">Core <span class="text-red">Values</span></h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">🚀</div>
                        <h3 class="value-title">Freedom</h3>
                        <p class="value-description">
                            We believe in breaking free from societal constraints and limiting beliefs that hold you back from your true potential.
                        </p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">⚡</div>
                        <h3 class="value-title">Transformation</h3>
                        <p class="value-description">
                            Real change comes from within. We provide the tools and mindset shifts needed for genuine transformation.
                        </p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">🎯</div>
                        <h3 class="value-title">Excellence</h3>
                        <p class="value-description">
                            We don't settle for mediocrity. Every piece of content is crafted to deliver maximum value and impact.
                        </p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">🔥</div>
                        <h3 class="value-title">Rebellion</h3>
                        <p class="value-description">
                            We challenge the status quo and encourage others to question everything, think differently, and forge their own path.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Story Section -->
        <section class="about-story">
            <div class="container">
                <div class="story-content">
                    <h2 class="section-title">The <span class="text-red">Story</span></h2>
                    <div class="story-text">
                        <p>
                            MatrixPress was born from a simple yet powerful realization: most people are trapped in a matrix of their own making, 
                            limited by beliefs, systems, and thinking patterns that keep them from achieving their true potential.
                        </p>
                        <p>
                            As an extension of Escape Matrix Academy, MatrixPress serves as the publishing arm where transformative ideas, 
                            strategies, and insights are shared with the world. Our platform brings together thought leaders, entrepreneurs, 
                            and rebels who have successfully broken free from conventional limitations.
                        </p>
                        <p>
                            Every article, every story, every piece of content published here is designed with one goal in mind: 
                            to help you escape your own matrix and build the life and business you truly desire.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="about-cta">
            <div class="container">
                <div class="cta-content">
                    <h2 class="cta-title">Ready to <span class="text-red">Escape</span>?</h2>
                    <p class="cta-description">
                        Join thousands of rebels who have already broken free from limitation. Start your transformation today.
                    </p>
                    <div class="cta-buttons">
                        <a href="{{ route('register') }}" class="btn btn-primary">Start Your Journey</a>
                        <a href="/blogs" class="btn btn-secondary">Explore Content</a>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.footer')
    </body>
</html>
