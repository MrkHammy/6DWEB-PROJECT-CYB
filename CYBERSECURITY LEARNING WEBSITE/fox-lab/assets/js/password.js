/**
 * Fox Lab - Password Strength Tester
 * Real-time password analysis and validation
 */

document.addEventListener('DOMContentLoaded', function() {
    initPasswordTester();
});

/**
 * Initialize Password Tester
 */
function initPasswordTester() {
    const passwordInput = document.getElementById('passwordInput');
    const toggleBtn = document.getElementById('togglePassword');
    const analyzeBtn = document.getElementById('analyzeBtn');
    
    if (!passwordInput) return;
    
    // Real-time password analysis
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        analyzePassword(password);
    });
    
    // Toggle password visibility
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            
            // Update icon
            const icon = this.querySelector('svg');
            if (type === 'text') {
                icon.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                `;
            } else {
                icon.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        });
    }
    
    // Analyze button
    if (analyzeBtn) {
        analyzeBtn.addEventListener('click', function() {
            const password = passwordInput.value;
            if (password) {
                analyzePassword(password);
                checkCompromise(password);
            }
        });
    }
}

/**
 * Analyze Password Strength
 */
function analyzePassword(password) {
    const criteria = {
        length: password.length >= 8,
        uppercase: /[A-Z]/.test(password),
        lowercase: /[a-z]/.test(password),
        numbers: /[0-9]/.test(password),
        special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
    };
    
    // Calculate strength score
    let score = 0;
    let passedCriteria = 0;
    
    if (criteria.length) { score += 20; passedCriteria++; }
    if (criteria.uppercase) { score += 20; passedCriteria++; }
    if (criteria.lowercase) { score += 20; passedCriteria++; }
    if (criteria.numbers) { score += 20; passedCriteria++; }
    if (criteria.special) { score += 20; passedCriteria++; }
    
    // Bonus for length
    if (password.length >= 12) score += 10;
    if (password.length >= 16) score += 10;
    
    // Cap at 100
    score = Math.min(score, 100);
    
    // Determine strength level
    let strengthLevel = 'weak';
    let strengthText = 'Weak';
    
    if (password.length === 0) {
        strengthLevel = '';
        strengthText = 'Waiting for Input...';
    } else if (score >= 80) {
        strengthLevel = 'strong';
        strengthText = 'Strong';
    } else if (score >= 60) {
        strengthLevel = 'good';
        strengthText = 'Good';
    } else if (score >= 40) {
        strengthLevel = 'fair';
        strengthText = 'Fair';
    } else {
        strengthLevel = 'weak';
        strengthText = 'Weak';
    }
    
    // Update UI
    updateStrengthMeter(strengthLevel, strengthText);
    updateCriteriaList(criteria);
}

/**
 * Update Strength Meter UI
 */
function updateStrengthMeter(level, text) {
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    
    if (strengthFill) {
        // Remove all level classes
        strengthFill.classList.remove('weak', 'fair', 'good', 'strong');
        
        if (level) {
            strengthFill.classList.add(level);
        } else {
            strengthFill.style.width = '0%';
        }
    }
    
    if (strengthText) {
        strengthText.textContent = text;
        
        // Update color
        const colors = {
            weak: '#ef4444',
            fair: '#f59e0b',
            good: '#22c55e',
            strong: '#10b981'
        };
        
        strengthText.style.color = colors[level] || '#9ca3af';
    }
}

/**
 * Update Criteria List UI
 */
function updateCriteriaList(criteria) {
    const criteriaItems = {
        length: document.getElementById('criteriaLength'),
        uppercase: document.getElementById('criteriaUppercase'),
        lowercase: document.getElementById('criteriaLowercase'),
        numbers: document.getElementById('criteriaNumbers'),
        special: document.getElementById('criteriaSpecial')
    };
    
    for (const [key, element] of Object.entries(criteriaItems)) {
        if (!element) continue;
        
        const icon = element.querySelector('.criteria-icon');
        const status = element.querySelector('.criteria-status');
        const passed = criteria[key];
        
        if (icon) {
            icon.classList.remove('pass', 'fail');
            icon.classList.add(passed ? 'pass' : 'fail');
            
            icon.innerHTML = passed 
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
        }
        
        if (status) {
            status.classList.remove('pass', 'fail');
            status.classList.add(passed ? 'pass' : 'fail');
            status.textContent = passed ? 'PASS' : 'PENDING';
        }
    }
}

/**
 * Check if password has been compromised (simulated)
 * In production, this would use the Have I Been Pwned API
 */
async function checkCompromise(password) {
    const compromiseSection = document.getElementById('compromiseCheck');
    if (!compromiseSection) return;
    
    // Show checking state
    compromiseSection.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="spin">
            <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
        </svg>
        <div>
            <h4>Compromise Check</h4>
            <p>Checking against known compromised password databases...</p>
        </div>
    `;
    
    // Simulate API call delay
    await new Promise(resolve => setTimeout(resolve, 1500));
    
    // Common weak passwords for demo
    const commonPasswords = [
        'password', '123456', '12345678', 'qwerty', 'abc123',
        'password123', 'admin', 'letmein', 'welcome', 'monkey'
    ];
    
    const isCompromised = commonPasswords.includes(password.toLowerCase());
    
    if (isCompromised) {
        compromiseSection.className = 'compromise-check compromised';
        compromiseSection.style.backgroundColor = '#fee2e2';
        compromiseSection.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <div>
                <h4 style="color: #ef4444;">Password Compromised!</h4>
                <p>This password has been found in known data breaches. Please choose a different password.</p>
            </div>
        `;
    } else {
        compromiseSection.className = 'compromise-check safe';
        compromiseSection.style.backgroundColor = '#d1fae5';
        compromiseSection.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <polyline points="9 12 12 15 16 10"/>
            </svg>
            <div>
                <h4 style="color: #10b981;">No Breaches Found</h4>
                <p>This password was not found in known compromised password databases.</p>
            </div>
        `;
    }
}

/**
 * Generate Strong Password
 */
function generatePassword(length = 16) {
    const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    const lowercase = 'abcdefghijklmnopqrstuvwxyz';
    const numbers = '0123456789';
    const special = '!@#$%^&*()_+-=[]{}|;:,.<>?';
    
    const allChars = uppercase + lowercase + numbers + special;
    let password = '';
    
    // Ensure at least one of each type
    password += uppercase[Math.floor(Math.random() * uppercase.length)];
    password += lowercase[Math.floor(Math.random() * lowercase.length)];
    password += numbers[Math.floor(Math.random() * numbers.length)];
    password += special[Math.floor(Math.random() * special.length)];
    
    // Fill the rest randomly
    for (let i = password.length; i < length; i++) {
        password += allChars[Math.floor(Math.random() * allChars.length)];
    }
    
    // Shuffle the password
    password = password.split('').sort(() => Math.random() - 0.5).join('');
    
    return password;
}

// Add spin animation for loading
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .spin {
        animation: spin 1s linear infinite;
    }
`;
document.head.appendChild(style);

// Export for external use
window.PasswordTester = {
    analyzePassword,
    generatePassword,
    checkCompromise
};
