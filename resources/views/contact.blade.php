<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Contact - MatrixPress</title>
        <meta name="description" content="Get in touch with MatrixPress. Have questions about our platform or want to collaborate? We'd love to hear from you.">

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
                    <li><a href="/about">About</a></li>
                    <li><a href="/contact" class="active">Contact</a></li>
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
        <section class="contact-hero">
            <div class="container">
                <div class="contact-hero-content">
                    <h1 class="contact-title">Get In <span class="text-red">Touch</span></h1>
                    <p class="contact-subtitle">
                        Ready to break free? Have questions? Let's start a conversation.
                    </p>
                </div>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section class="contact-form-section">
            <div class="container">
                <div class="contact-content">
                    <!-- Contact Form -->
                    <div class="contact-form-container">
                        <h2 class="form-title">Send us a <span class="text-red">Message</span></h2>
                        
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-error">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
                            @csrf
                            
                            <div class="form-group">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       class="form-input @error('name') error @enderror" 
                                       value="{{ old('name') }}" 
                                       required>
                                @error('name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       class="form-input @error('email') error @enderror" 
                                       value="{{ old('email') }}" 
                                       required>
                                @error('email')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" 
                                       id="subject" 
                                       name="subject" 
                                       class="form-input @error('subject') error @enderror" 
                                       value="{{ old('subject') }}" 
                                       required>
                                @error('subject')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" 
                                          name="message" 
                                          rows="6" 
                                          class="form-textarea @error('message') error @enderror" 
                                          required>{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-full">
                                Send Message
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div class="contact-info">
                        <h3 class="info-title">Connect With <span class="text-red">Us</span></h3>
                        
                        <div class="contact-methods">
                            <div class="contact-method">
                                <div class="method-icon">📧</div>
                                <div class="method-content">
                                    <h4>Email</h4>
                                    <p>hello@matrixpress.com</p>
                                </div>
                            </div>

                            <div class="contact-method">
                                <div class="method-icon">💬</div>
                                <div class="method-content">
                                    <h4>Community</h4>
                                    <p>Join our Discord community for real-time discussions</p>
                                </div>
                            </div>

                            <div class="contact-method">
                                <div class="method-icon">🚀</div>
                                <div class="method-content">
                                    <h4>Collaboration</h4>
                                    <p>Interested in writing for us? Let's talk!</p>
                                </div>
                            </div>
                        </div>

                        <div class="social-links">
                            <h4>Follow the Movement</h4>
                            <div class="social-icons">
                                <a href="#" class="social-link">Twitter</a>
                                <a href="#" class="social-link">LinkedIn</a>
                                <a href="#" class="social-link">YouTube</a>
                                <a href="#" class="social-link">Discord</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="contact-faq">
            <div class="container">
                <h2 class="section-title text-center">Frequently Asked <span class="text-red">Questions</span></h2>
                <div class="faq-grid">
                    <div class="faq-item">
                        <h3 class="faq-question">How can I contribute to MatrixPress?</h3>
                        <p class="faq-answer">
                            We're always looking for passionate writers and thought leaders. Send us your ideas and writing samples through the contact form above.
                        </p>
                    </div>
                    <div class="faq-item">
                        <h3 class="faq-question">What topics do you cover?</h3>
                        <p class="faq-answer">
                            We focus on entrepreneurship, mindset transformation, business strategy, personal development, and breaking free from conventional limitations.
                        </p>
                    </div>
                    <div class="faq-item">
                        <h3 class="faq-question">How do I join the community?</h3>
                        <p class="faq-answer">
                            Start by creating an account and engaging with our content. Join our Discord community for deeper discussions and networking opportunities.
                        </p>
                    </div>
                    <div class="faq-item">
                        <h3 class="faq-question">Can I republish MatrixPress content?</h3>
                        <p class="faq-answer">
                            Please contact us for permission and guidelines on republishing our content. We're open to partnerships that align with our mission.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.footer')
    </body>
</html>
