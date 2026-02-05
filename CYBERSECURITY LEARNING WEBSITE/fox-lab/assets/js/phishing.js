/**
 * Fox Lab - Phishing Email Simulator
 * Interactive phishing detection training
 */

document.addEventListener('DOMContentLoaded', function() {
    initPhishingSimulator();
});

// Sample phishing emails for training
const SAMPLE_EMAILS = [
    {
        id: 1,
        isPhishing: true,
        difficulty: 'easy',
        from: 'security@paypa1-verification.com',
        fromName: 'PayPal Security Team',
        to: 'john.doe@company.com',
        subject: 'Urgent: Verify Your PayPal Account - Action Required NOW!!!',
        date: 'January 05, 2026, 2:34 PM',
        body: `
            <p>Dear Valued Customers,</p>
            <p>We have detected unusual activity on your PayPal account. For your security, we have temporarily limited access to your account.</p>
            <p>To restore full access to your account, please verify your identity by click the button below:</p>
            <div class="email-cta">
                <button class="btn btn-primary email-action-btn">Verify Account Now</button>
            </div>
            <p class="email-warning">This verification must be completed within 24 hours to avoid permanent account suspension.</p>
            <div class="email-signature">
                <p>PayPal Security Team</p>
                <p>Email: security@paypa1-verification.com</p>
                <p>Reference ID: PP-012-2025-0315-7891</p>
            </div>
        `,
        redFlags: [
            {
                icon: 'alert-triangle',
                title: 'Suspicious Domain',
                description: 'The sender domain "paypal-verification.com" uses a capital "I" instead of lowercase "l" to mimic PayPal\'s official domain.'
            },
            {
                icon: 'clock',
                title: 'Urgency Tactics',
                description: 'The email creates false urgency by threatening account suspension within 24 hours.'
            },
            {
                icon: 'link',
                title: 'Suspicious Call-to-Action',
                description: 'The "Verify Account Now" button likely leads to a malicious website designed to steal credentials.'
            }
        ],
        indicators: ['suspicious-domain', 'urgent-action', 'generic-greeting', 'suspicious-links', 'threats']
    },
    {
        id: 2,
        isPhishing: true,
        difficulty: 'medium',
        from: 'support@amaz0n-orders.com',
        fromName: 'Amazon Customer Service',
        to: 'john.doe@company.com',
        subject: 'Your order has been placed - Order #112-4589632-7456321',
        date: 'January 04, 2026, 9:15 AM',
        body: `
            <p>Hello Customer,</p>
            <p>Thank you for your order! We're getting your package ready.</p>
            <p><strong>Order Total:</strong> $499.99</p>
            <p><strong>Delivery:</strong> January 6-8, 2026</p>
            <p>If you did not place this order, please click the link below to cancel immediately:</p>
            <div class="email-cta">
                <button class="btn btn-primary email-action-btn">Cancel This Order</button>
            </div>
            <div class="email-signature">
                <p>Thank you for shopping with us!</p>
                <p>Amazon Customer Service</p>
            </div>
        `,
        redFlags: [
            {
                icon: 'alert-triangle',
                title: 'Suspicious Domain',
                description: 'The email comes from "amaz0n-orders.com" (with a zero) instead of amazon.com.'
            },
            {
                icon: 'user',
                title: 'Generic Greeting',
                description: 'Amazon typically addresses customers by name, not "Hello Customer".'
            },
            {
                icon: 'credit-card',
                title: 'Unexpected Order',
                description: 'The email claims an order was placed to create panic and urgency.'
            }
        ],
        indicators: ['suspicious-domain', 'generic-greeting', 'suspicious-links']
    },
    {
        id: 3,
        isPhishing: false,
        difficulty: 'easy',
        from: 'noreply@amazon.com',
        fromName: 'Amazon',
        to: 'john.doe@company.com',
        subject: 'Your Amazon.com order of "Wireless Mouse" has shipped!',
        date: 'January 03, 2026, 3:22 PM',
        body: `
            <p>Hello John,</p>
            <p>Great news! Your package is on its way.</p>
            <p><strong>Arriving:</strong> Friday, January 5</p>
            <p>Track your package on Amazon.com or in the Amazon app.</p>
            <div class="email-signature">
                <p>We hope to see you again soon.</p>
                <p>Amazon.com</p>
            </div>
        `,
        redFlags: [],
        indicators: []
    }
];

// Session state
let sessionState = {
    mode: 'training',
    currentEmailIndex: 0,
    totalEmails: SAMPLE_EMAILS.length,
    correct: 0,
    incorrect: 0,
    completed: []
};

/**
 * Initialize Phishing Simulator
 */
function initPhishingSimulator() {
    const startTestBtn = document.getElementById('startTestBtn');
    const reportBtn = document.getElementById('reportBtn');
    const legitBtn = document.getElementById('legitBtn');
    const indicatorCheckboxes = document.querySelectorAll('.indicator-item input');
    
    // Load first email
    loadEmail(0);
    updateProgress();
    
    // Start new test
    if (startTestBtn) {
        startTestBtn.addEventListener('click', startNewTest);
    }
    
    // Response buttons
    if (reportBtn) {
        reportBtn.addEventListener('click', () => submitResponse(true));
    }
    
    if (legitBtn) {
        legitBtn.addEventListener('click', () => submitResponse(false));
    }
    
    // Indicator checkboxes
    indicatorCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateIndicatorScore);
    });
    
    // Email action buttons (prevent actual navigation)
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('email-action-btn')) {
            e.preventDefault();
            showWarning('Be careful! In a real scenario, this link could lead to a malicious website.');
        }
    });
}

/**
 * Load Email by Index
 */
function loadEmail(index) {
    if (index >= SAMPLE_EMAILS.length) {
        showResults();
        return;
    }
    
    const email = SAMPLE_EMAILS[index];
    sessionState.currentEmailIndex = index;
    
    // Update email display
    updateEmailField('emailFrom', email.from);
    updateEmailField('emailTo', email.to);
    updateEmailField('emailSubject', email.subject);
    updateEmailField('emailDate', email.date);
    
    const emailBody = document.getElementById('emailBody');
    if (emailBody) {
        emailBody.innerHTML = email.body;
    }
    
    // Reset indicators
    const checkboxes = document.querySelectorAll('.indicator-item input');
    checkboxes.forEach(cb => cb.checked = false);
    
    // Hide analysis section
    const analysisSection = document.getElementById('analysisSection');
    if (analysisSection) {
        analysisSection.style.display = 'none';
    }
    
    // Update progress
    updateProgress();
}

/**
 * Update Email Field
 */
function updateEmailField(id, value) {
    const element = document.getElementById(id);
    if (element) {
        element.textContent = value;
    }
}

/**
 * Submit User Response
 */
function submitResponse(reportedAsPhishing) {
    const email = SAMPLE_EMAILS[sessionState.currentEmailIndex];
    const isCorrect = email.isPhishing === reportedAsPhishing;
    
    // Update score
    if (isCorrect) {
        sessionState.correct++;
    } else {
        sessionState.incorrect++;
    }
    
    sessionState.completed.push({
        emailId: email.id,
        correct: isCorrect,
        userResponse: reportedAsPhishing
    });
    
    // Show feedback
    showFeedback(email, isCorrect, reportedAsPhishing);
    
    // Update progress
    updateProgress();
}

/**
 * Show Feedback After Response
 */
function showFeedback(email, isCorrect, userResponse) {
    const analysisSection = document.getElementById('analysisSection');
    const redFlagsContainer = document.getElementById('redFlagsContainer');
    
    if (!analysisSection) return;
    
    // Show analysis section
    analysisSection.style.display = 'block';
    
    // Create feedback header
    const feedbackHeader = document.createElement('div');
    feedbackHeader.className = isCorrect ? 'feedback-correct' : 'feedback-incorrect';
    feedbackHeader.style.cssText = `
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        background: ${isCorrect ? '#d1fae5' : '#fee2e2'};
        border-left: 4px solid ${isCorrect ? '#10b981' : '#ef4444'};
    `;
    feedbackHeader.innerHTML = `
        <h3 style="color: ${isCorrect ? '#10b981' : '#ef4444'}; margin-bottom: 0.5rem;">
            ${isCorrect ? '✓ Correct!' : '✗ Incorrect'}
        </h3>
        <p style="color: #6b7280; font-size: 0.875rem;">
            This email ${email.isPhishing ? 'IS' : 'is NOT'} a phishing attempt.
            ${!isCorrect ? `You marked it as ${userResponse ? 'phishing' : 'legitimate'}.` : ''}
        </p>
    `;
    
    // Update red flags
    if (redFlagsContainer) {
        redFlagsContainer.innerHTML = '';
        
        if (email.redFlags.length > 0) {
            email.redFlags.forEach(flag => {
                const flagElement = document.createElement('div');
                flagElement.className = 'flag-item';
                flagElement.innerHTML = `
                    <div class="flag-icon">
                        ${getIcon(flag.icon)}
                    </div>
                    <div class="flag-content">
                        <h4>${flag.title}</h4>
                        <p>${flag.description}</p>
                    </div>
                `;
                redFlagsContainer.appendChild(flagElement);
            });
        } else {
            redFlagsContainer.innerHTML = `
                <div style="padding: 1rem; background: #d1fae5; border-radius: 8px; text-align: center;">
                    <p style="color: #10b981;">No red flags - This is a legitimate email.</p>
                </div>
            `;
        }
    }
    
    // Insert feedback at the top of analysis section
    const analysisContent = analysisSection.querySelector('.analysis-content');
    if (analysisContent) {
        const existingFeedback = analysisContent.querySelector('.feedback-correct, .feedback-incorrect');
        if (existingFeedback) {
            existingFeedback.remove();
        }
        analysisContent.insertBefore(feedbackHeader, analysisContent.firstChild);
    }
    
    // Scroll to analysis
    analysisSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    // Add "Next Email" button
    addNextButton();
}

/**
 * Add Next Email Button
 */
function addNextButton() {
    const responseSection = document.querySelector('.response-buttons');
    if (!responseSection) return;
    
    // Remove existing next button
    const existingBtn = responseSection.querySelector('.next-btn');
    if (existingBtn) existingBtn.remove();
    
    // Check if there are more emails
    if (sessionState.currentEmailIndex < SAMPLE_EMAILS.length - 1) {
        const nextBtn = document.createElement('button');
        nextBtn.className = 'btn btn-primary next-btn';
        nextBtn.style.marginTop = '1rem';
        nextBtn.innerHTML = 'Next Email →';
        nextBtn.addEventListener('click', () => {
            loadEmail(sessionState.currentEmailIndex + 1);
        });
        responseSection.appendChild(nextBtn);
    } else {
        const finishBtn = document.createElement('button');
        finishBtn.className = 'btn btn-primary next-btn';
        finishBtn.style.marginTop = '1rem';
        finishBtn.innerHTML = 'View Results';
        finishBtn.addEventListener('click', showResults);
        responseSection.appendChild(finishBtn);
    }
}

/**
 * Update Progress Display
 */
function updateProgress() {
    const progressLabel = document.getElementById('progressLabel');
    const progressFill = document.getElementById('progressFill');
    const progressPercent = document.getElementById('progressPercent');
    const correctCount = document.getElementById('correctCount');
    const incorrectCount = document.getElementById('incorrectCount');
    
    const completed = sessionState.completed.length;
    const total = SAMPLE_EMAILS.length;
    const percent = Math.round((completed / total) * 100);
    
    if (progressLabel) {
        progressLabel.textContent = `Email ${completed + 1} of ${total}`;
    }
    
    if (progressFill) {
        progressFill.style.width = `${percent}%`;
    }
    
    if (progressPercent) {
        progressPercent.textContent = `${percent}% Complete`;
    }
    
    if (correctCount) {
        correctCount.textContent = sessionState.correct;
    }
    
    if (incorrectCount) {
        incorrectCount.textContent = sessionState.incorrect;
    }
}

/**
 * Update Indicator Score
 */
function updateIndicatorScore() {
    const email = SAMPLE_EMAILS[sessionState.currentEmailIndex];
    const checkboxes = document.querySelectorAll('.indicator-item input:checked');
    const selectedIndicators = Array.from(checkboxes).map(cb => cb.value);
    
    // Calculate how many correct indicators were selected
    const correctSelections = selectedIndicators.filter(ind => 
        email.indicators.includes(ind)
    ).length;
    
    console.log(`Selected ${correctSelections} correct indicators out of ${email.indicators.length}`);
}

/**
 * Start New Test
 */
function startNewTest() {
    sessionState = {
        mode: 'training',
        currentEmailIndex: 0,
        totalEmails: SAMPLE_EMAILS.length,
        correct: 0,
        incorrect: 0,
        completed: []
    };
    
    loadEmail(0);
    
    // Hide results if shown
    const resultsSection = document.getElementById('resultsSection');
    if (resultsSection) {
        resultsSection.style.display = 'none';
    }
    
    // Show email section
    const emailSection = document.getElementById('emailPanel');
    if (emailSection) {
        emailSection.style.display = 'block';
    }
}

/**
 * Show Final Results
 */
function showResults() {
    const total = sessionState.completed.length;
    const correct = sessionState.correct;
    const percentage = Math.round((correct / total) * 100);
    
    let grade = 'F';
    let gradeColor = '#ef4444';
    let message = 'Keep practicing! Phishing detection is a crucial skill.';
    
    if (percentage >= 90) {
        grade = 'A';
        gradeColor = '#10b981';
        message = 'Excellent! You have strong phishing detection skills!';
    } else if (percentage >= 80) {
        grade = 'B';
        gradeColor = '#22c55e';
        message = 'Great job! You can identify most phishing attempts.';
    } else if (percentage >= 70) {
        grade = 'C';
        gradeColor = '#f59e0b';
        message = 'Good effort! Some areas need improvement.';
    } else if (percentage >= 60) {
        grade = 'D';
        gradeColor = '#f97316';
        message = 'You need more practice to stay safe online.';
    }
    
    // Create or update results section
    let resultsSection = document.getElementById('resultsSection');
    
    if (!resultsSection) {
        resultsSection = document.createElement('div');
        resultsSection.id = 'resultsSection';
        resultsSection.className = 'results-section';
        document.querySelector('.phishing-container').appendChild(resultsSection);
    }
    
    resultsSection.style.display = 'block';
    resultsSection.innerHTML = `
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 2rem; text-align: center; margin-top: 2rem;">
            <h2 style="margin-bottom: 1rem;">Training Complete!</h2>
            <div style="width: 100px; height: 100px; border-radius: 50%; background: ${gradeColor}; color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2.5rem; font-weight: bold;">
                ${grade}
            </div>
            <p style="font-size: 1.25rem; margin-bottom: 0.5rem;">
                You got <strong>${correct}</strong> out of <strong>${total}</strong> correct
            </p>
            <p style="color: #6b7280; margin-bottom: 1.5rem;">${message}</p>
            <div style="display: flex; justify-content: center; gap: 1rem;">
                <button class="btn btn-primary" onclick="window.PhishingSim.startNewTest()">Try Again</button>
                <a href="/fox-lab/pages/home.php" class="btn btn-secondary">Back to Home</a>
            </div>
        </div>
    `;
    
    // Hide email panel
    const emailPanel = document.getElementById('emailPanel');
    if (emailPanel) {
        emailPanel.style.display = 'none';
    }
    
    // Hide analysis
    const analysisSection = document.getElementById('analysisSection');
    if (analysisSection) {
        analysisSection.style.display = 'none';
    }
}

/**
 * Show Warning Modal
 */
function showWarning(message) {
    const modal = document.createElement('div');
    modal.className = 'phishing-warning-modal';
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    `;
    modal.innerHTML = `
        <div style="background: white; padding: 2rem; border-radius: 16px; max-width: 400px; text-align: center;">
            <div style="width: 48px; height: 48px; background: #fef3c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <h3 style="margin-bottom: 0.5rem;">Warning!</h3>
            <p style="color: #6b7280; margin-bottom: 1rem;">${message}</p>
            <button class="btn btn-primary" onclick="this.closest('.phishing-warning-modal').remove()">I Understand</button>
        </div>
    `;
    document.body.appendChild(modal);
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.remove();
        }
    });
}

/**
 * Get Icon SVG
 */
function getIcon(name) {
    const icons = {
        'alert-triangle': '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        'clock': '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'link': '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
        'user': '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'credit-card': '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>'
    };
    
    return icons[name] || icons['alert-triangle'];
}

// Export for external use
window.PhishingSim = {
    startNewTest,
    loadEmail,
    submitResponse,
    showResults
};
