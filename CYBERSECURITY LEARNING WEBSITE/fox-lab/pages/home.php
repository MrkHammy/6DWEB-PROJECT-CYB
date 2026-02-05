<?php
/**
 * Fox Lab - Home Page
 * Main landing page with hero, features, stats, and tips
 */

$pageTitle = 'Fox Lab - Strengthen Your Cybersecurity Awareness';

// Include database connection
require_once __DIR__ . '/../includes/db.php';

// Fetch security tips
$securityTips = fetchAll("SELECT * FROM security_tips WHERE is_active = 1 ORDER BY order_index ASC LIMIT 3");

// Include header
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-container">
        <div class="hero-content">
            <h1><em>Strengthen Your</em><br>Cybersecurity Awareness</h1>
            <p>Train your team to identify and prevent phishing attacks with our comprehensive simulation platform and educational resources.</p>
            <div class="hero-buttons">
                <a href="/fox-lab/pages/phishing-sim.php" class="btn btn-primary btn-lg">Get Started</a>
                <a href="/fox-lab/pages/terminologies.php" class="btn btn-outline btn-lg">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="image-placeholder"></div>
        </div>
    </div>
</section>

<!-- Platform Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2>Platform Features</h2>
            <p>Comprehensive tools for cybersecurity training and assessment</p>
        </div>
        
        <div class="features-grid">
            <!-- Phishing Simulations -->
            <div class="feature-card">
                <div class="image-placeholder" style="aspect-ratio: 16/10; margin-bottom: 1rem; border-radius: 8px;"></div>
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                </div>
                <h3>Phishing Simulations</h3>
                <p>Realistic email simulations to test and train your team ability to identify phishing attempts.</p>
                <a href="/fox-lab/pages/phishing-sim.php" class="feature-link">
                    Learn More 
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <!-- Password Tester -->
            <div class="feature-card">
                <div class="image-placeholder" style="aspect-ratio: 16/10; margin-bottom: 1rem; border-radius: 8px;"></div>
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="16" r="1"/>
                        <rect x="3" y="10" width="18" height="12" rx="2"/>
                        <path d="M7 10V7a5 5 0 0 1 10 0v3"/>
                    </svg>
                </div>
                <h3>How Strong is your Password?</h3>
                <p>Interactive assessments to evaluate knowledge and reinforce security best practices.</p>
                <a href="/fox-lab/pages/password-tester.php" class="feature-link">
                    Learn More 
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <!-- Online Coding -->
            <div class="feature-card">
                <div class="image-placeholder" style="aspect-ratio: 16/10; margin-bottom: 1rem; border-radius: 8px;"></div>
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="16 18 22 12 16 6"/>
                        <polyline points="8 6 2 12 8 18"/>
                    </svg>
                </div>
                <h3>Online Coding</h3>
                <p>Accessible and free online compiler available to all!</p>
                <a href="/fox-lab/pages/compiler.php" class="feature-link">
                    Learn More 
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-item">
            <h3>10K+</h3>
            <p>Active Users</p>
        </div>
        <div class="stat-item">
            <h3>500+</h3>
            <p>Organizations</p>
        </div>
        <div class="stat-item">
            <h3>95%</h3>
            <p>Success Rate</p>
        </div>
        <div class="stat-item">
            <h3>24/7</h3>
            <p>Support</p>
        </div>
    </div>
</section>

<!-- Security Tips Section -->
<section class="tips-section">
    <div class="tips-container">
        <div class="tips-image">
            <div class="image-placeholder"></div>
        </div>
        <div class="tips-content">
            <h2>Latest Security Tips</h2>
            <div class="tips-list">
                <?php if (!empty($securityTips)): ?>
                    <?php foreach ($securityTips as $tip): ?>
                        <div class="tip-item">
                            <h4><?php echo htmlspecialchars($tip['title']); ?></h4>
                            <p><?php echo htmlspecialchars($tip['description']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="tip-item">
                        <h4>Verify Sender Addresses</h4>
                        <p>Always check the email sender's address carefully. Phishers often use addresses that look similar to legitimate ones.</p>
                    </div>
                    <div class="tip-item">
                        <h4>Think Before You Click</h4>
                        <p>Hover over links to preview the URL before clicking. Be wary of shortened URLs or suspicious domains.</p>
                    </div>
                    <div class="tip-item">
                        <h4>Enable Two-Factor Authentication</h4>
                        <p>Add an extra layer of security to your accounts with 2FA. This significantly reduces the risk of unauthorized access.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="tips-actions">
                <a href="/fox-lab/pages/terminologies.php" class="btn btn-dark">View All Tips</a>
                <div class="scroll-indicator">
                    <div class="scroll-indicator-bar"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="partners-section">
    <div class="partners-container">
        <h2>Organizations We Have Partnered With</h2>
        <div class="partners-logos">
            <div class="partner-logo"></div>
            <div class="partner-logo"></div>
            <div class="partner-logo"></div>
            <div class="partner-logo"></div>
        </div>
        <div class="partners-buttons">
            <a href="/fox-lab/pages/organizations.php" class="btn btn-secondary">View Organizations</a>
            <a href="/fox-lab/pages/blog.php" class="btn btn-dark">See Blogs</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
