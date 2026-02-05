<?php
/**
 * Fox Lab - Partner Organizations
 * Showcase of partner organizations and benefits
 */

$pageTitle = 'Partner Organizations - Fox Lab';

require_once __DIR__ . '/../includes/db.php';

// Fetch organizations from database
$organizations = fetchAll("SELECT * FROM organizations WHERE is_partner = 1 ORDER BY name ASC");

// Default organizations if database is empty
if (empty($organizations)) {
    $organizations = [
        [
            'name' => 'CSIA',
            'type' => 'school',
            'tagline' => 'Cybersecurity Intelligence Alliance',
            'features_json' => '["500+ Member Companies", "Industrial Automation Focus", "Professional Certification"]'
        ],
        [
            'name' => 'CISCO',
            'type' => 'enterprise',
            'tagline' => 'Networking Technology Leader',
            'features_json' => '["Networking Infrastructure", "Cybersecurity Solutions", "Cloud Technologies"]'
        ],
        [
            'name' => 'GDG',
            'type' => 'global',
            'tagline' => 'Google Developers Group on Campus',
            'features_json' => '["Student Developer Community", "Google Technologies", "Regular Workshops & Events"]'
        ]
    ];
}

// Type labels
$typeLabels = [
    'school' => 'SCHOOL ORGANIZATION',
    'enterprise' => 'ENTERPRISE',
    'global' => 'GLOBAL SCHOOL ORGANIZATION',
    'nonprofit' => 'NONPROFIT'
];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="organizations-page">
    <div class="organizations-container">
        <!-- Page Header -->
        <div class="organizations-header">
            <h1>Partner Organizations</h1>
            <p>Discover our network of professional technology organizations and industry partners driving innovation and collaboration in the tech community.</p>
        </div>
        
        <!-- Organizations Grid -->
        <div class="organizations-grid">
            <?php foreach ($organizations as $org): ?>
            <div class="org-card">
                <div class="org-header">
                    <div class="org-logo"></div>
                    <span class="org-type"><?php echo $typeLabels[$org['type']] ?? strtoupper($org['type']); ?></span>
                </div>
                <h3><?php echo htmlspecialchars($org['name']); ?></h3>
                <p class="tagline"><?php echo htmlspecialchars($org['tagline']); ?></p>
                
                <div class="org-image">
                    <div class="image-placeholder"></div>
                </div>
                
                <ul class="org-features">
                    <?php
                    $features = json_decode($org['features_json'], true) ?? [];
                    foreach ($features as $feature):
                    ?>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 11 12 14 22 4"/>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                        <?php echo htmlspecialchars($feature); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                
                <a href="#" class="btn btn-secondary">Learn More</a>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Partnership Benefits Section -->
        <div class="benefits-section">
            <h2>Partnership Benefits</h2>
            <div class="benefits-grid">
                <!-- Collaboration -->
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3>Collaboration</h3>
                    <p>Joint projects and initiatives</p>
                </div>
                
                <!-- Learning -->
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h3>Learning</h3>
                    <p>Shared knowledge and training</p>
                </div>
                
                <!-- Networking -->
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="2"/>
                            <path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"/>
                        </svg>
                    </div>
                    <h3>Networking</h3>
                    <p>Professional connections</p>
                </div>
                
                <!-- Innovation -->
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                        </svg>
                    </div>
                    <h3>Innovation</h3>
                    <p>Technology advancement</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
