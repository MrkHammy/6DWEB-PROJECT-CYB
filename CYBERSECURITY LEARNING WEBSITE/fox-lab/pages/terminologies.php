<?php
/**
 * Fox Lab - Cybersecurity Terminologies
 * Interactive terminology dictionary with definitions and related concepts
 */

$pageTitle = 'Cybersecurity Terminologies - Fox Lab';

require_once __DIR__ . '/../includes/db.php';

// Get the selected term from URL or default to first term
$selectedSlug = $_GET['term'] ?? 'api-security';
$selectedCategory = $_GET['category'] ?? null;
$selectedLetter = $_GET['letter'] ?? null;

// Fetch all terminologies
$allTerms = fetchAll("SELECT * FROM terminologies ORDER BY term ASC");

// Build category counts
$categoryCounts = [];
foreach ($allTerms as $term) {
    $cat = $term['category'];
    $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
}

// Filter terms based on category or letter
$filteredTerms = $allTerms;
if ($selectedCategory) {
    $filteredTerms = array_filter($allTerms, fn($t) => $t['category'] === $selectedCategory);
}
if ($selectedLetter) {
    $filteredTerms = array_filter($allTerms, fn($t) => strtoupper(substr($t['term'], 0, 1)) === strtoupper($selectedLetter));
}

// Group terms by first letter
$groupedTerms = [];
foreach ($filteredTerms as $term) {
    $letter = strtoupper(substr($term['term'], 0, 1));
    $groupedTerms[$letter][] = $term;
}
ksort($groupedTerms);

// Get selected term details
$selectedTerm = fetchOne("SELECT * FROM terminologies WHERE slug = ?", [$selectedSlug]);

// If no term found, use first available
if (!$selectedTerm && !empty($allTerms)) {
    $selectedTerm = $allTerms[0];
}

// Parse JSON fields
$keyConcepts = [];
$relatedTerms = [];
$usageExamples = [];
$commonThreats = [];

if ($selectedTerm) {
    $keyConcepts = json_decode($selectedTerm['key_concepts_json'] ?? '[]', true) ?: [];
    $relatedTerms = json_decode($selectedTerm['related_terms_json'] ?? '[]', true) ?: [];
    $usageExamples = json_decode($selectedTerm['usage_examples_json'] ?? '[]', true) ?: [];
    $commonThreats = json_decode($selectedTerm['common_threats_json'] ?? '[]', true) ?: [];
}

// Default term data if database is empty
if (!$selectedTerm) {
    $selectedTerm = [
        'term' => 'API Security',
        'slug' => 'api-security',
        'pronunciation' => 'ey-pee-ahy si-kyoor-i-tee',
        'definition' => 'API Security refers to the practices, protocols, and tools used to protect Application Programming Interfaces (APIs) from malicious attacks, unauthorized access, and data breaches. It encompasses authentication, authorization, encryption, rate limiting, input validation, and monitoring to ensure that APIs remain secure throughout their lifecycle.

As APIs serve as the backbone of modern applications and facilitate communication between different software systems, securing them is critical to maintaining the integrity, confidentiality, and availability of data and services.',
        'category' => 'Protocols'
    ];
    $keyConcepts = [
        'Authentication & Authorization: Verifying the identity of API consumers and ensuring they have proper permissions to access specific resources.',
        'Rate Limiting & Throttling: Controlling the number of API requests to prevent abuse and ensure fair resource allocation.',
        'Input Validation: Sanitizing and validating all incoming data to prevent injection attacks and malformed requests.',
        'Encryption: Using TLS/SSL to encrypt data in transit and protecting sensitive information at rest.'
    ];
    $relatedTerms = ['OAuth 2.0', 'REST API', 'JWT Token', 'API Gateway', 'Rate Limiting', 'TLS/SSL'];
    $usageExamples = [
        'Example 1: Our team implemented comprehensive API security measures including OAuth 2.0 authentication and JWT tokens to protect our RESTful services.',
        'Example 2: The security audit revealed vulnerabilities in our API security framework, prompting immediate implementation of rate limiting and enhanced logging.'
    ];
    $commonThreats = [
        'Injection Attacks: SQL, NoSQL, or command injection through API endpoints.',
        'Broken Authentication: Weak or compromised authentication mechanisms.',
        'Data Exposure: Sensitive data leaked through API responses.',
        'DDoS Attacks: Overwhelming API endpoints with requests.'
    ];
    
    // Sample grouped terms
    $groupedTerms = [
        'A' => [
            ['term' => 'Access Control', 'slug' => 'access-control'],
            ['term' => 'Advanced Persistent Threat', 'slug' => 'advanced-persistent-threat'],
            ['term' => 'Antivirus', 'slug' => 'antivirus'],
            ['term' => 'API Security', 'slug' => 'api-security'],
            ['term' => 'Authentication', 'slug' => 'authentication'],
        ]
    ];
}

// Learning resources (static for demo)
$learningResources = [
    ['icon' => 'book', 'title' => 'OWASP API Security Top 10'],
    ['icon' => 'video', 'title' => 'API Security Best Practices Course'],
    ['icon' => 'file', 'title' => 'API Security Whitepaper']
];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="terminologies-page">
    <!-- Left Sidebar - Terms List -->
    <aside class="terms-sidebar">
        <!-- Search -->
        <div class="terms-search">
            <input type="text" placeholder="Search terms..." id="termSearch">
        </div>
        
        <!-- Category Filters -->
        <div class="filter-section">
            <h3>Categories</h3>
            <div class="category-filters">
                <button class="category-btn <?php echo !$selectedCategory ? 'active' : ''; ?>" data-category="">
                    <span>All Terms</span>
                    <span class="category-count"><?php echo count($allTerms); ?></span>
                </button>
                <?php 
                $categories = ['Protocols', 'Threats', 'Tools', 'Concepts'];
                foreach ($categories as $cat): 
                    $count = $categoryCounts[$cat] ?? 0;
                ?>
                <button class="category-btn <?php echo $selectedCategory === $cat ? 'active' : ''; ?>" data-category="<?php echo $cat; ?>">
                    <span><?php echo $cat; ?></span>
                    <span class="category-count"><?php echo $count; ?></span>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Alphabet Filter -->
        <div class="alphabet-filter">
            <?php foreach (range('A', 'Z') as $letter): ?>
            <button class="alpha-btn <?php echo $selectedLetter === $letter ? 'active' : ''; ?>" data-letter="<?php echo $letter; ?>">
                <?php echo $letter; ?>
            </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Terms List -->
        <div class="terms-list" id="termsList">
            <?php foreach ($groupedTerms as $letter => $terms): ?>
            <div class="terms-list-header"><?php echo $letter; ?></div>
            <?php foreach ($terms as $term): ?>
            <div class="term-item <?php echo ($term['slug'] ?? '') === $selectedSlug ? 'active' : ''; ?>" data-slug="<?php echo $term['slug'] ?? ''; ?>">
                <span><?php echo htmlspecialchars($term['term']); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </div>
            <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    </aside>
    
    <!-- Main Content Area -->
    <div class="terms-main">
        <!-- Term Details -->
        <div class="terms-content">
            <!-- Term Header -->
            <div class="term-header">
                <div class="term-title">
                    <button class="back-btn" id="backBtn" title="Back to list">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    <div>
                        <h1><?php echo htmlspecialchars($selectedTerm['term']); ?> <span class="tag"><?php echo htmlspecialchars($selectedTerm['category']); ?></span></h1>
                        <div class="pronunciation">
                            <span>/<?php echo htmlspecialchars($selectedTerm['pronunciation'] ?? ''); ?>/</span>
                            <button type="button" id="pronounceBtn" title="Listen to pronunciation">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="term-actions">
                    <button type="button" id="bookmarkBtn" title="Bookmark">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                        </svg>
                    </button>
                    <button type="button" id="shareBtn" title="Share">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="18" cy="5" r="3"></circle>
                            <circle cx="6" cy="12" r="3"></circle>
                            <circle cx="18" cy="19" r="3"></circle>
                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Definition Section -->
            <div class="content-section">
                <div class="section-label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    <span>Definition</span>
                </div>
                <div class="definition-text">
                    <?php 
                    $paragraphs = explode("\n\n", $selectedTerm['definition']);
                    foreach ($paragraphs as $p): 
                        if (trim($p)):
                    ?>
                    <p><?php echo nl2br(htmlspecialchars(trim($p))); ?></p>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
            
            <!-- Key Concepts Section -->
            <?php if (!empty($keyConcepts)): ?>
            <div class="content-section">
                <div class="section-label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <span>Key Concepts</span>
                </div>
                <div class="concepts-list">
                    <?php foreach ($keyConcepts as $i => $concept): 
                        // Parse concept if it has a colon separator
                        $parts = explode(':', $concept, 2);
                        $title = trim($parts[0]);
                        $desc = isset($parts[1]) ? trim($parts[1]) : '';
                    ?>
                    <div class="concept-item">
                        <div class="concept-number"><?php echo $i + 1; ?></div>
                        <div class="concept-content">
                            <h4><?php echo htmlspecialchars($title); ?></h4>
                            <?php if ($desc): ?>
                            <p><?php echo htmlspecialchars($desc); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Usage Context Section -->
            <?php if (!empty($usageExamples)): ?>
            <div class="content-section">
                <div class="section-label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>Usage Context</span>
                </div>
                <div class="usage-list">
                    <?php foreach ($usageExamples as $example): 
                        // Parse example to bold the "Example X:" prefix
                        $parts = explode(':', $example, 2);
                        $prefix = trim($parts[0]);
                        $text = isset($parts[1]) ? trim($parts[1]) : $example;
                    ?>
                    <div class="usage-item">
                        <?php if (count($parts) > 1): ?>
                        <strong><?php echo htmlspecialchars($prefix); ?>:</strong> <?php echo htmlspecialchars($text); ?>
                        <?php else: ?>
                        <?php echo htmlspecialchars($example); ?>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Common Threats Section -->
            <?php if (!empty($commonThreats)): ?>
            <div class="content-section">
                <div class="section-label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <span>Common Threats & Vulnerabilities</span>
                </div>
                <div class="threats-grid">
                    <?php foreach ($commonThreats as $threat): 
                        // Parse threat
                        $parts = explode(':', $threat, 2);
                        $title = trim($parts[0]);
                        $desc = isset($parts[1]) ? trim($parts[1]) : '';
                    ?>
                    <div class="threat-card">
                        <h4><?php echo htmlspecialchars($title); ?></h4>
                        <?php if ($desc): ?>
                        <p><?php echo htmlspecialchars($desc); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Right Sidebar -->
        <aside class="terms-aside">
            <!-- Related Terms -->
            <?php if (!empty($relatedTerms)): ?>
            <div class="aside-section">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                    Related Terms
                </h3>
                <div class="related-list">
                    <?php foreach ($relatedTerms as $related): ?>
                    <div class="related-item" data-term="<?php echo htmlspecialchars($related); ?>">
                        <span><?php echo htmlspecialchars($related); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Learning Resources -->
            <div class="aside-section">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Learning Resources
                </h3>
                <div class="resource-list">
                    <?php foreach ($learningResources as $resource): 
                        $iconSvg = match($resource['icon']) {
                            'video' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>',
                            'file' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>',
                            default => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>'
                        };
                    ?>
                    <div class="resource-item">
                        <?php echo $iconSvg; ?>
                        <span><?php echo htmlspecialchars($resource['title']); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Term Image -->
            <div class="aside-section term-image">
                <div class="image-placeholder"></div>
            </div>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Term search functionality
    const termSearch = document.getElementById('termSearch');
    const termsList = document.getElementById('termsList');
    
    if (termSearch) {
        termSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const termItems = termsList.querySelectorAll('.term-item');
            const headers = termsList.querySelectorAll('.terms-list-header');
            
            termItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(query) ? 'flex' : 'none';
            });
            
            // Hide headers with no visible items
            headers.forEach(header => {
                const letter = header.textContent.trim();
                const hasVisible = Array.from(termItems).some(item => {
                    const itemLetter = item.querySelector('span').textContent.charAt(0).toUpperCase();
                    return itemLetter === letter && item.style.display !== 'none';
                });
                header.style.display = hasVisible ? 'block' : 'none';
            });
        });
    }
    
    // Category filter buttons
    const categoryBtns = document.querySelectorAll('.category-btn');
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            const url = new URL(window.location);
            if (category) {
                url.searchParams.set('category', category);
            } else {
                url.searchParams.delete('category');
            }
            url.searchParams.delete('letter');
            window.location = url;
        });
    });
    
    // Alphabet filter buttons
    const alphaBtns = document.querySelectorAll('.alpha-btn');
    alphaBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const letter = this.dataset.letter;
            const url = new URL(window.location);
            url.searchParams.set('letter', letter);
            url.searchParams.delete('category');
            window.location = url;
        });
    });
    
    // Term item click
    const termItems = document.querySelectorAll('.term-item');
    termItems.forEach(item => {
        item.addEventListener('click', function() {
            const slug = this.dataset.slug;
            if (slug) {
                window.location.href = '?term=' + encodeURIComponent(slug);
            }
        });
    });
    
    // Related term click
    const relatedItems = document.querySelectorAll('.related-item');
    relatedItems.forEach(item => {
        item.addEventListener('click', function() {
            const term = this.dataset.term;
            // Convert term to slug format
            const slug = term.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
            window.location.href = '?term=' + encodeURIComponent(slug);
        });
    });
    
    // Pronunciation button (using Web Speech API)
    const pronounceBtn = document.getElementById('pronounceBtn');
    if (pronounceBtn && 'speechSynthesis' in window) {
        pronounceBtn.addEventListener('click', function() {
            const term = '<?php echo addslashes($selectedTerm['term']); ?>';
            const utterance = new SpeechSynthesisUtterance(term);
            utterance.rate = 0.8;
            speechSynthesis.speak(utterance);
        });
    }
    
    // Bookmark button
    const bookmarkBtn = document.getElementById('bookmarkBtn');
    if (bookmarkBtn) {
        bookmarkBtn.addEventListener('click', function() {
            const icon = this.querySelector('svg');
            if (icon.getAttribute('fill') === 'none') {
                icon.setAttribute('fill', 'currentColor');
                showToast('Term bookmarked!');
            } else {
                icon.setAttribute('fill', 'none');
                showToast('Bookmark removed');
            }
        });
    }
    
    // Share button
    const shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
        shareBtn.addEventListener('click', function() {
            const url = window.location.href;
            if (navigator.share) {
                navigator.share({
                    title: '<?php echo addslashes($selectedTerm['term']); ?> - Fox Lab',
                    url: url
                });
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(url);
                showToast('Link copied to clipboard!');
            }
        });
    }
    
    // Toast notification helper
    function showToast(message) {
        // Check if main.js toast function exists
        if (typeof window.showToast === 'function') {
            window.showToast(message);
        } else {
            // Fallback toast
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = message;
            toast.style.cssText = 'position:fixed;bottom:20px;right:20px;background:#333;color:#fff;padding:12px 24px;border-radius:8px;z-index:9999;animation:fadeIn 0.3s';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
    }
    
    // Back button (mobile)
    const backBtn = document.getElementById('backBtn');
    if (backBtn) {
        backBtn.addEventListener('click', function() {
            window.history.back();
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
