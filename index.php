<?php
$page_title = 'Home';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%); color: white; padding: 4rem 0;">
    <div class="container">
        <div class="row align-center">
            <div class="col-6">
                <h1 style="font-size: 3rem; margin-bottom: 1rem;">
                    Find the Perfect Freelancer for Your Project
                </h1>
                <p style="font-size: 1.25rem; margin-bottom: 2rem; color: rgba(255,255,255,0.9);">
                    Connect with talented professionals worldwide. Post your project and get proposals from skilled freelancers ready to bring your vision to life.
                </p>
                <div style="display: flex; gap: 1rem;">
                    <a href="jobs/post.php" class="btn btn-lg" style="background: white; color: var(--primary-color);">
                        <i class="fas fa-plus"></i>
                        Post a Job
                    </a>
                    <a href="freelancers/" class="btn btn-lg btn-outline" style="border-color: white; color: white;">
                        <i class="fas fa-search"></i>
                        Find Freelancers
                    </a>
                </div>
            </div>
            <div class="col-6 text-center">
                <img src="/placeholder.svg?height=400&width=500" 
                     alt="Freelancer working" 
                     style="max-width: 100%; height: auto; border-radius: 1rem;">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section style="padding: 4rem 0; background: var(--surface-color);">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Why Choose <?php echo APP_NAME; ?>?</h2>
            <p style="font-size: 1.125rem; color: var(--text-secondary);">
                Everything you need to manage your freelance projects successfully
            </p>
        </div>
        
        <div class="row">
            <div class="col-4 text-center mb-4">
                <div class="card" style="height: 100%; border: none; box-shadow: var(--shadow-lg);">
                    <div class="card-body">
                        <i class="fas fa-shield-alt fa-3x mb-3" style="color: var(--primary-color);"></i>
                        <h4>Secure & Trusted</h4>
                        <p>Your projects and payments are protected with enterprise-grade security and escrow services.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-4 text-center mb-4">
                <div class="card" style="height: 100%; border: none; box-shadow: var(--shadow-lg);">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x mb-3" style="color: var(--success-color);"></i>
                        <h4>Global Talent Pool</h4>
                        <p>Access thousands of skilled freelancers from around the world, ready to work on your projects.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-4 text-center mb-4">
                <div class="card" style="height: 100%; border: none; box-shadow: var(--shadow-lg);">
                    <div class="card-body">
                        <i class="fas fa-clock fa-3x mb-3" style="color: var(--warning-color);"></i>
                        <h4>Fast Delivery</h4>
                        <p>Get your projects completed quickly with our streamlined workflow and communication tools.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section style="padding: 4rem 0; background: var(--background-color);">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Popular Categories</h2>
            <p style="font-size: 1.125rem; color: var(--text-secondary);">
                Find freelancers in these trending categories
            </p>
        </div>
        
        <div class="row">
            <div class="col-3 mb-3">
                <a href="jobs/?category=web-development" class="card" style="text-decoration: none; display: block; transition: transform 0.2s ease;">
                    <div class="card-body text-center">
                        <i class="fas fa-code fa-2x mb-2" style="color: var(--primary-color);"></i>
                        <h5>Web Development</h5>
                        <p class="text-secondary">PHP, JavaScript, React</p>
                    </div>
                </a>
            </div>
            
            <div class="col-3 mb-3">
                <a href="jobs/?category=design" class="card" style="text-decoration: none; display: block;">
                    <div class="card-body text-center">
                        <i class="fas fa-paint-brush fa-2x mb-2" style="color: var(--success-color);"></i>
                        <h5>Design</h5>
                        <p class="text-secondary">UI/UX, Graphics, Logos</p>
                    </div>
                </a>
            </div>
            
            <div class="col-3 mb-3">
                <a href="jobs/?category=writing" class="card" style="text-decoration: none; display: block;">
                    <div class="card-body text-center">
                        <i class="fas fa-pen fa-2x mb-2" style="color: var(--warning-color);"></i>
                        <h5>Writing</h5>
                        <p class="text-secondary">Content, Copywriting, SEO</p>
                    </div>
                </a>
            </div>
            
            <div class="col-3 mb-3">
                <a href="jobs/?category=marketing" class="card" style="text-decoration: none; display: block;">
                    <div class="card-body text-center">
                        <i class="fas fa-bullhorn fa-2x mb-2" style="color: var(--error-color);"></i>
                        <h5>Marketing</h5>
                        <p class="text-secondary">Social Media, SEO, Ads</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="padding: 4rem 0; background: var(--surface-color);">
    <div class="container text-center">
        <h2>Ready to Get Started?</h2>
        <p style="font-size: 1.125rem; color: var(--text-secondary); margin-bottom: 2rem;">
            Join thousands of clients and freelancers who trust <?php echo APP_NAME; ?> for their projects
        </p>
        
        <?php if (!isLoggedIn()): ?>
            <div style="display: flex; justify-content: center; gap: 1rem;">
                <a href="auth/register.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-user-plus"></i>
                    Sign Up Free
                </a>
                <a href="auth/login.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </a>
            </div>
        <?php else: ?>
            <a href="dashboard/" class="btn btn-primary btn-lg">
                <i class="fas fa-tachometer-alt"></i>
                Go to Dashboard
            </a>
        <?php endif; ?>
    </div>
</section>

<style>
.hero .card:hover {
    transform: translateY(-5px);
}

.hero a.card {
    transition: transform 0.2s ease;
}
</style>

<?php require_once 'includes/footer.php'; ?>
