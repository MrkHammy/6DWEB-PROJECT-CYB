<?php
/**
 * Fox Lab - Phishing Email Simulator
 * Interactive phishing detection training
 */

$pageTitle = 'Phishing Email Simulator - Fox Lab';
$pageScripts = ['/fox-lab/assets/js/phishing.js'];

require_once __DIR__ . '/../includes/db.php';

// Fetch a sample phishing email from database
$sampleEmail = fetchOne("SELECT * FROM phishing_emails WHERE is_phishing = 1 ORDER BY RAND() LIMIT 1");

// Default email if database is empty
if (!$sampleEmail) {
    $sampleEmail = [
        'sender_email' => 'security@paypa1-verification.com',
        'sender_name' => 'PayPal Security Team',
        'recipient_template' => 'john.doe@company.com',
        'subject' => 'Urgent: Verify Your PayPal Account - Action Required NOW!!!',
        'date' => 'January 05, 2026, 2:34 PM',
        'red_flags_json' => json_encode([
            ['title' => 'Suspicious Domain', 'description' => 'The sender domain "paypal-verification.com" uses a capital "I" instead of lowercase "l" to mimic PayPal\'s official domain.'],
            ['title' => 'Urgency Tactics', 'description' => 'The email creates false urgency by threatening account suspension within 24 hours.'],
            ['title' => 'Suspicious Call-to-Action', 'description' => 'The "Verify Account Now" button likely leads to a malicious website designed to steal credentials.']
        ])
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="phishing-page">
    <div class="phishing-container">
        <!-- Page Header -->
        <div class="phishing-header">
            <div>
                <h1>Phishing Email Simulator</h1>
                <p>Test your ability to identify phishing attempts in realistic email scenarios</p>
            </div>
            <div class="session-controls">
                <div class="session-mode">
                    Session: <span>Training Mode</span>
                </div>
                <button class="btn btn-dark start-test-btn" id="startTestBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <polygon points="5 3 19 12 5 21 5 3"/>
                    </svg>
                    Start New Test
                </button>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="phishing-main">
            <!-- Email Panel -->
            <div class="email-panel" id="emailPanel">
                <div class="email-header">
                    <h2>Email Simulation</h2>
                    <div class="email-meta">
                        <div class="email-field">
                            <span class="label">From:</span>
                            <span class="value" id="emailFrom"><?php echo htmlspecialchars($sampleEmail['sender_email']); ?></span>
                        </div>
                        <div class="email-field">
                            <span class="label">To:</span>
                            <span class="value" id="emailTo"><?php echo htmlspecialchars($sampleEmail['recipient_template']); ?></span>
                        </div>
                        <div class="email-field">
                            <span class="label">Subject:</span>
                            <span class="value" id="emailSubject"><?php echo htmlspecialchars($sampleEmail['subject']); ?></span>
                        </div>
                        <div class="email-field">
                            <span class="label">Date:</span>
                            <span class="value" id="emailDate"><?php echo $sampleEmail['date'] ?? 'January 05, 2026, 2:34 PM'; ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="email-body" id="emailBody">
                    <p class="email-greeting">Dear Valued Customers,</p>
                    
                    <div class="email-content">
                        <p>We have detected unusual activity on your PayPal account. For your security, we have temporarily limited access to your account.</p>
                        
                        <p>To restore full access to your account, please verify your identity by click the button below:</p>
                    </div>
                    
                    <div class="email-cta">
                        <button class="btn btn-primary email-action-btn" style="background-color: #0070ba;">Verify Account Now</button>
                    </div>
                    
                    <p class="email-warning">This verification must be completed within 24 hours to avoid permanent account suspension.</p>
                    
                    <div class="email-signature">
                        <p><strong>PayPal Security Team</strong></p>
                        <p>Email: security@paypa1-verification.com</p>
                        <p>Reference ID: PP-012-2025-0315-7891</p>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar Panels -->
            <div class="phishing-sidebar">
                <!-- Phishing Indicators -->
                <div class="sidebar-panel">
                    <div class="sidebar-panel-header">
                        <h3>Phishing Indicators</h3>
                    </div>
                    <div class="sidebar-panel-body">
                        <div class="indicators-list">
                            <label class="indicator-item">
                                <input type="checkbox" value="suspicious-domain">
                                <span>Suspicious sender domain</span>
                            </label>
                            <label class="indicator-item">
                                <input type="checkbox" value="urgent-action">
                                <span>Urgent action required</span>
                            </label>
                            <label class="indicator-item">
                                <input type="checkbox" value="generic-greeting">
                                <span>Generic greeting</span>
                            </label>
                            <label class="indicator-item">
                                <input type="checkbox" value="suspicious-links">
                                <span>Suspicious links/buttons</span>
                            </label>
                            <label class="indicator-item">
                                <input type="checkbox" value="grammar">
                                <span>Poor grammar/spelling</span>
                            </label>
                            <label class="indicator-item">
                                <input type="checkbox" value="threats">
                                <span>Threats of account closure</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Your Response -->
                <div class="sidebar-panel">
                    <div class="sidebar-panel-header">
                        <h3>Your Response</h3>
                    </div>
                    <div class="sidebar-panel-body">
                        <div class="response-buttons">
                            <button class="btn report-btn" id="reportBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                                    <line x1="12" y1="9" x2="12" y2="13"/>
                                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                                </svg>
                                Report as Phishing
                            </button>
                            <button class="btn legit-btn" id="legitBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                Mark as Legitimate
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Session Progress -->
                <div class="sidebar-panel">
                    <div class="sidebar-panel-header">
                        <h3>Session Progress</h3>
                    </div>
                    <div class="sidebar-panel-body">
                        <div class="progress-info">
                            <div class="progress-label">
                                <span id="progressLabel">Email 1 of 10</span>
                                <span id="progressPercent">0% Complete</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" id="progressFill" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="progress-stats">
                            <div class="stat-row">
                                <span class="label">Correct:</span>
                                <span class="value" id="correctCount">0</span>
                            </div>
                            <div class="stat-row">
                                <span class="label">Incorrect:</span>
                                <span class="value" id="incorrectCount">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Analysis & Feedback Section (Initially Hidden) -->
        <div class="analysis-section" id="analysisSection" style="display: none;">
            <div class="analysis-header">
                <h2>Analysis & Feedback</h2>
            </div>
            <div class="analysis-content">
                <div class="red-flags">
                    <h3>Detected Red Flags</h3>
                    <div class="flag-list" id="redFlagsContainer">
                        <!-- Red flags will be inserted here via JavaScript -->
                        <div class="flag-item">
                            <div class="flag-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                                    <line x1="12" y1="9" x2="12" y2="13"/>
                                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                                </svg>
                            </div>
                            <div class="flag-content">
                                <h4>Suspicious Domain</h4>
                                <p>The sender domain "paypal-verification.com" uses a capital "I" instead of lowercase "l" to mimic PayPal's official domain.</p>
                            </div>
                        </div>
                        <div class="flag-item">
                            <div class="flag-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <div class="flag-content">
                                <h4>Urgency Tactics</h4>
                                <p>The email creates false urgency by threatening account suspension within 24 hours.</p>
                            </div>
                        </div>
                        <div class="flag-item">
                            <div class="flag-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                                </svg>
                            </div>
                            <div class="flag-content">
                                <h4>Suspicious Call-to-Action</h4>
                                <p>The "Verify Account Now" button likely leads to a malicious website designed to steal credentials.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="analysis-image">
                    <div class="image-placeholder"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
