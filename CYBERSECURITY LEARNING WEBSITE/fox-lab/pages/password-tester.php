<?php
/**
 * Fox Lab - Password Security Tester
 * Real-time password strength analysis
 */

$pageTitle = 'Password Security Tester - Fox Lab';
$pageScripts = ['/fox-lab/assets/js/password.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="password-page">
    <div class="password-container">
        <!-- Page Header -->
        <div class="password-header">
            <h1>Password Security Tester</h1>
            <p>Test the strength of your password and get instant feedback on security criteria. Ensure your passwords meet industry standards for maximum protection.</p>
        </div>
        
        <!-- Main Content Grid -->
        <div class="password-main">
            <!-- Left Panel: Password Input -->
            <div class="password-panel">
                <div class="panel-header">
                    <h2>
                        <svg class="panel-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
                        </svg>
                        Test Your Password
                    </h2>
                </div>
                <div class="panel-body">
                    <!-- Password Input -->
                    <div class="password-input-wrapper">
                        <label for="passwordInput">Enter Password</label>
                        <div class="password-field">
                            <input 
                                type="password" 
                                id="passwordInput" 
                                placeholder="Type your password here..."
                                autocomplete="off"
                            >
                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Toggle password visibility">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Privacy Notice -->
                    <div class="password-notice">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <p>Your password is never stored or transmitted. All testing happens locally in your browser.</p>
                    </div>
                    
                    <!-- Analyze Button -->
                    <button type="button" class="btn btn-primary analyze-btn" id="analyzeBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        Analyze Password Strength
                    </button>
                    
                    <!-- Illustration Placeholder -->
                    <div class="password-image">
                        <div class="image-placeholder"></div>
                    </div>
                </div>
            </div>
            
            <!-- Right Panel: Security Analysis -->
            <div class="password-panel">
                <div class="panel-header">
                    <h2>
                        <svg class="panel-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m19 9-5 5-4-4-3 3"/>
                        </svg>
                        Security Analysis
                    </h2>
                </div>
                <div class="panel-body">
                    <!-- Strength Meter -->
                    <div class="strength-meter">
                        <div class="strength-label">
                            <span>Overall Strength</span>
                            <span class="strength-text" id="strengthText">Waiting for Input...</span>
                        </div>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                    </div>
                    
                    <!-- Criteria List -->
                    <h3 class="criteria-title">Security Criteria</h3>
                    <div class="criteria-list">
                        <!-- Minimum Length -->
                        <div class="criteria-item" id="criteriaLength">
                            <div class="criteria-info">
                                <div class="criteria-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                    </svg>
                                </div>
                                <span class="criteria-text">Minimum 8 characters</span>
                            </div>
                            <span class="criteria-status">PENDING</span>
                        </div>
                        
                        <!-- Uppercase -->
                        <div class="criteria-item" id="criteriaUppercase">
                            <div class="criteria-info">
                                <div class="criteria-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                    </svg>
                                </div>
                                <span class="criteria-text">Contains uppercase letters</span>
                            </div>
                            <span class="criteria-status">PENDING</span>
                        </div>
                        
                        <!-- Lowercase -->
                        <div class="criteria-item" id="criteriaLowercase">
                            <div class="criteria-info">
                                <div class="criteria-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                    </svg>
                                </div>
                                <span class="criteria-text">Contains lowercase letters</span>
                            </div>
                            <span class="criteria-status">PENDING</span>
                        </div>
                        
                        <!-- Numbers -->
                        <div class="criteria-item" id="criteriaNumbers">
                            <div class="criteria-info">
                                <div class="criteria-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                    </svg>
                                </div>
                                <span class="criteria-text">Contains numbers</span>
                            </div>
                            <span class="criteria-status">PENDING</span>
                        </div>
                        
                        <!-- Special Characters -->
                        <div class="criteria-item" id="criteriaSpecial">
                            <div class="criteria-info">
                                <div class="criteria-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                    </svg>
                                </div>
                                <span class="criteria-text">Contains special symbols</span>
                            </div>
                            <span class="criteria-status">PENDING</span>
                        </div>
                    </div>
                    
                    <!-- Compromise Check -->
                    <div class="compromise-check" id="compromiseCheck">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                        <div>
                            <h4>Compromise Check</h4>
                            <p>Checking against known compromised password databases...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Best Practices Section -->
        <div class="practices-section">
            <h2>Password Security Best Practices</h2>
            <div class="practices-grid">
                <!-- Length Matters -->
                <div class="practice-card">
                    <div class="practice-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                        </svg>
                    </div>
                    <h3>Length Matters</h3>
                    <p>Use at least 12-16 characters. Longer passwords are exponentially harder to crack than shorter ones.</p>
                </div>
                
                <!-- Mix Character Types -->
                <div class="practice-card">
                    <div class="practice-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    <h3>Mix Character Types</h3>
                    <p>Combine uppercase, lowercase, numbers, and special characters for maximum complexity.</p>
                </div>
                
                <!-- Avoid Common Patterns -->
                <div class="practice-card">
                    <div class="practice-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                        </svg>
                    </div>
                    <h3>Avoid Common Patterns</h3>
                    <p>Don't use dictionary words, personal information, or predictable patterns like "123" or "abc".</p>
                </div>
                
                <!-- Unique for Each Account -->
                <div class="practice-card">
                    <div class="practice-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                            <line x1="20" y1="8" x2="20" y2="14"/>
                            <line x1="23" y1="11" x2="17" y2="11"/>
                        </svg>
                    </div>
                    <h3>Unique for Each Account</h3>
                    <p>Never reuse passwords across multiple accounts. Each service should have its own unique password.</p>
                </div>
                
                <!-- Use a Password Manager -->
                <div class="practice-card">
                    <div class="practice-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <line x1="3" y1="9" x2="21" y2="9"/>
                            <line x1="9" y1="21" x2="9" y2="9"/>
                        </svg>
                    </div>
                    <h3>Use a Password Manager</h3>
                    <p>Let a password manager generate and store complex passwords for you. It's the safest approach.</p>
                </div>
                
                <!-- Enable 2FA -->
                <div class="practice-card">
                    <div class="practice-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3>Enable 2FA</h3>
                    <p>Add two-factor authentication whenever possible for an extra layer of security beyond passwords.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
