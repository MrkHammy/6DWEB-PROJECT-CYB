/**
 * Fox Lab - Online Code Compiler
 * Code editor and execution simulation
 */

document.addEventListener('DOMContentLoaded', function() {
    initCompiler();
});

// Language configurations
const LANGUAGES = {
    python: {
        name: 'Python 3.11',
        extension: '.py',
        comment: '#',
        keywords: ['def', 'class', 'if', 'else', 'elif', 'for', 'while', 'return', 'import', 'from', 'try', 'except', 'with', 'as', 'lambda', 'True', 'False', 'None', 'and', 'or', 'not', 'in', 'is', 'print', 'input']
    },
    javascript: {
        name: 'JavaScript ES6',
        extension: '.js',
        comment: '//',
        keywords: ['function', 'const', 'let', 'var', 'if', 'else', 'for', 'while', 'return', 'class', 'import', 'export', 'async', 'await', 'try', 'catch', 'true', 'false', 'null', 'undefined', 'console', 'this']
    },
    java: {
        name: 'Java 17',
        extension: '.java',
        comment: '//',
        keywords: ['public', 'private', 'protected', 'class', 'interface', 'extends', 'implements', 'static', 'void', 'int', 'String', 'boolean', 'if', 'else', 'for', 'while', 'return', 'new', 'this', 'super', 'try', 'catch', 'throw']
    },
    cpp: {
        name: 'C++ 17',
        extension: '.cpp',
        comment: '//',
        keywords: ['#include', 'using', 'namespace', 'int', 'void', 'class', 'public', 'private', 'if', 'else', 'for', 'while', 'return', 'cout', 'cin', 'endl', 'string', 'vector', 'bool', 'true', 'false']
    }
};

// Current state
let currentProject = null;
let currentLanguage = 'python';
let isModified = false;

/**
 * Initialize Compiler
 */
function initCompiler() {
    const codeTextarea = document.getElementById('codeEditor');
    const languageSelect = document.getElementById('languageSelect');
    const runBtn = document.getElementById('runBtn');
    const saveBtn = document.getElementById('saveBtn');
    const shareBtn = document.getElementById('shareBtn');
    const newProjectBtn = document.getElementById('newProjectBtn');
    
    if (!codeTextarea) return;
    
    // Initialize line numbers
    updateLineNumbers();
    
    // Code editor events
    codeTextarea.addEventListener('input', function() {
        updateLineNumbers();
        isModified = true;
        updateFileTab();
    });
    
    codeTextarea.addEventListener('scroll', function() {
        const lineNumbers = document.getElementById('lineNumbers');
        if (lineNumbers) {
            lineNumbers.scrollTop = this.scrollTop;
        }
    });
    
    // Handle tab key for indentation
    codeTextarea.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            e.preventDefault();
            const start = this.selectionStart;
            const end = this.selectionEnd;
            
            this.value = this.value.substring(0, start) + '    ' + this.value.substring(end);
            this.selectionStart = this.selectionEnd = start + 4;
            
            updateLineNumbers();
        }
    });
    
    // Language select
    if (languageSelect) {
        languageSelect.addEventListener('change', function() {
            currentLanguage = this.value;
            updateFileTab();
        });
    }
    
    // Run button
    if (runBtn) {
        runBtn.addEventListener('click', runCode);
    }
    
    // Save button
    if (saveBtn) {
        saveBtn.addEventListener('click', saveProject);
    }
    
    // Share button
    if (shareBtn) {
        shareBtn.addEventListener('click', shareProject);
    }
    
    // New project button
    if (newProjectBtn) {
        newProjectBtn.addEventListener('click', createNewProject);
    }
    
    // Project list items
    const projectItems = document.querySelectorAll('.project-item');
    projectItems.forEach(item => {
        item.addEventListener('click', function() {
            loadProject(this.dataset.projectId);
        });
    });
    
    // Output tabs
    const outputTabs = document.querySelectorAll('.output-tab');
    outputTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            switchOutputTab(this.dataset.tab);
        });
    });
}

/**
 * Update Line Numbers
 */
function updateLineNumbers() {
    const codeTextarea = document.getElementById('codeEditor');
    const lineNumbers = document.getElementById('lineNumbers');
    
    if (!codeTextarea || !lineNumbers) return;
    
    const lines = codeTextarea.value.split('\n');
    let numbersHTML = '';
    
    for (let i = 1; i <= lines.length; i++) {
        numbersHTML += `<div>${i}</div>`;
    }
    
    lineNumbers.innerHTML = numbersHTML;
}

/**
 * Update File Tab Display
 */
function updateFileTab() {
    const fileTab = document.querySelector('.file-tab span');
    if (!fileTab) return;
    
    const lang = LANGUAGES[currentLanguage];
    const projectName = currentProject?.name || 'Untitled';
    const extension = lang?.extension || '.txt';
    
    fileTab.textContent = projectName + extension + (isModified ? ' •' : '');
}

/**
 * Run Code (Simulated Execution)
 */
async function runCode() {
    const codeTextarea = document.getElementById('codeEditor');
    const outputContent = document.getElementById('outputContent');
    const runBtn = document.getElementById('runBtn');
    
    if (!codeTextarea || !outputContent) return;
    
    const code = codeTextarea.value;
    
    // Disable run button during execution
    runBtn.disabled = true;
    runBtn.innerHTML = `
        <svg class="spin" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
        </svg>
        Running...
    `;
    
    // Show loading state
    outputContent.innerHTML = `
        <div class="output-loading">
            <svg class="spin" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
            </svg>
            <p>Executing code...</p>
        </div>
    `;
    
    // Switch to output tab
    switchOutputTab('output');
    
    // Simulate execution delay
    await new Promise(resolve => setTimeout(resolve, 1000 + Math.random() * 1000));
    
    // Execute code (simulated)
    const result = simulateExecution(code, currentLanguage);
    
    // Display result
    displayOutput(result);
    
    // Update memory usage
    updateMemoryUsage();
    
    // Re-enable run button
    runBtn.disabled = false;
    runBtn.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <polygon points="5 3 19 12 5 21 5 3"/>
        </svg>
        Run Code
    `;
}

/**
 * Simulate Code Execution
 */
function simulateExecution(code, language) {
    const startTime = performance.now();
    let output = '';
    let errors = [];
    let success = true;
    
    try {
        // Basic syntax check
        if (!code.trim()) {
            return {
                success: false,
                output: '',
                errors: ['No code to execute'],
                executionTime: 0
            };
        }
        
        // Language-specific simulation
        switch (language) {
            case 'python':
                output = simulatePython(code);
                break;
            case 'javascript':
                output = simulateJavaScript(code);
                break;
            case 'java':
                output = simulateJava(code);
                break;
            default:
                output = 'Execution simulated successfully.\n[Output would appear here in a real compiler]';
        }
        
    } catch (e) {
        success = false;
        errors.push(e.message);
    }
    
    const executionTime = ((performance.now() - startTime) / 1000).toFixed(2);
    
    return {
        success,
        output,
        errors,
        executionTime
    };
}

/**
 * Simulate Python Execution
 */
function simulatePython(code) {
    let output = '';
    
    // Extract print statements
    const printRegex = /print\s*\((.*?)\)/g;
    let match;
    
    while ((match = printRegex.exec(code)) !== null) {
        let content = match[1].trim();
        
        // Handle f-strings and string literals
        if (content.startsWith('f"') || content.startsWith("f'")) {
            content = content.slice(2, -1);
            // Simple variable substitution for demo
            content = content.replace(/\{(\w+)\}/g, '[value]');
        } else if (content.startsWith('"') || content.startsWith("'")) {
            content = content.slice(1, -1);
        }
        
        output += content + '\n';
    }
    
    // Check for input() and simulate
    if (code.includes('input(')) {
        output += 'Enter your name: _\n';
    }
    
    // If no output found, provide generic response
    if (!output.trim()) {
        output = 'Program executed successfully.\n(No output)';
    }
    
    return output;
}

/**
 * Simulate JavaScript Execution
 */
function simulateJavaScript(code) {
    let output = '';
    
    // Extract console.log statements
    const logRegex = /console\.log\s*\((.*?)\)/g;
    let match;
    
    while ((match = logRegex.exec(code)) !== null) {
        let content = match[1].trim();
        
        // Handle template literals
        if (content.startsWith('`')) {
            content = content.slice(1, -1);
            content = content.replace(/\$\{(\w+)\}/g, '[value]');
        } else if (content.startsWith('"') || content.startsWith("'")) {
            content = content.slice(1, -1);
        }
        
        output += content + '\n';
    }
    
    if (!output.trim()) {
        output = 'Program executed successfully.\n(No console output)';
    }
    
    return output;
}

/**
 * Simulate Java Execution
 */
function simulateJava(code) {
    let output = '';
    
    // Extract System.out.println statements
    const printRegex = /System\.out\.println\s*\((.*?)\)/g;
    let match;
    
    while ((match = printRegex.exec(code)) !== null) {
        let content = match[1].trim();
        
        if (content.startsWith('"')) {
            content = content.slice(1, -1);
        }
        
        output += content + '\n';
    }
    
    if (!output.trim()) {
        output = 'Program executed successfully.\n(No output)';
    }
    
    return output;
}

/**
 * Display Output
 */
function displayOutput(result) {
    const outputContent = document.getElementById('outputContent');
    const consoleContent = document.getElementById('consoleContent');
    const errorsContent = document.getElementById('errorsContent');
    
    if (!outputContent) return;
    
    if (result.success) {
        outputContent.innerHTML = `
            <div class="output-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>Compilation successful</span>
                <small>Executed in ${result.executionTime}s</small>
            </div>
            <div class="program-output">
                <h4>Program Output:</h4>
                <pre>${escapeHtml(result.output)}</pre>
            </div>
        `;
    } else {
        outputContent.innerHTML = `
            <div class="output-error" style="background: #fee2e2; border-radius: 8px; padding: 12px; display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
                <span style="color: #ef4444; font-weight: 500;">Compilation failed</span>
            </div>
            <div class="program-errors">
                <h4>Errors:</h4>
                <pre style="color: #ef4444;">${escapeHtml(result.errors.join('\n'))}</pre>
            </div>
        `;
    }
    
    // Update console tab
    if (consoleContent) {
        consoleContent.innerHTML = `<pre>${escapeHtml(result.output || 'No console output')}</pre>`;
    }
    
    // Update errors tab
    if (errorsContent) {
        if (result.errors.length > 0) {
            errorsContent.innerHTML = result.errors.map(err => `
                <div class="error-item" style="padding: 8px; background: #fee2e2; border-radius: 4px; margin-bottom: 8px;">
                    <span style="color: #ef4444;">${escapeHtml(err)}</span>
                </div>
            `).join('');
        } else {
            errorsContent.innerHTML = '<p style="color: #10b981;">No errors found</p>';
        }
    }
}

/**
 * Switch Output Tab
 */
function switchOutputTab(tabName) {
    const tabs = document.querySelectorAll('.output-tab');
    const panels = {
        output: document.getElementById('outputContent'),
        console: document.getElementById('consoleContent'),
        errors: document.getElementById('errorsContent')
    };
    
    tabs.forEach(tab => {
        tab.classList.toggle('active', tab.dataset.tab === tabName);
    });
    
    Object.entries(panels).forEach(([name, panel]) => {
        if (panel) {
            panel.style.display = name === tabName ? 'block' : 'none';
        }
    });
}

/**
 * Update Memory Usage Display
 */
function updateMemoryUsage() {
    const memoryFill = document.querySelector('.memory-fill');
    const memoryText = document.querySelector('.memory-usage span:last-child');
    
    if (memoryFill && memoryText) {
        const usage = (Math.random() * 20 + 5).toFixed(1);
        const percentage = (usage / 50) * 100;
        
        memoryFill.style.width = `${percentage}%`;
        memoryText.textContent = `${usage} MB`;
    }
}

/**
 * Save Project
 */
function saveProject() {
    const codeTextarea = document.getElementById('codeEditor');
    if (!codeTextarea) return;
    
    // In production, this would make an AJAX call to save to database
    const projectData = {
        name: currentProject?.name || 'Untitled',
        code: codeTextarea.value,
        language: currentLanguage,
        savedAt: new Date().toISOString()
    };
    
    // Simulate save
    console.log('Saving project:', projectData);
    
    isModified = false;
    updateFileTab();
    
    if (window.FoxLab?.showToast) {
        window.FoxLab.showToast('Project saved successfully!', 'success');
    }
}

/**
 * Share Project
 */
function shareProject() {
    const shareUrl = window.location.origin + '/fox-lab/pages/compiler.php?share=' + generateShareToken();
    
    if (navigator.clipboard) {
        navigator.clipboard.writeText(shareUrl);
        if (window.FoxLab?.showToast) {
            window.FoxLab.showToast('Share link copied to clipboard!', 'success');
        }
    }
}

/**
 * Create New Project
 */
function createNewProject() {
    const codeTextarea = document.getElementById('codeEditor');
    
    if (isModified) {
        if (!confirm('You have unsaved changes. Create new project anyway?')) {
            return;
        }
    }
    
    if (codeTextarea) {
        codeTextarea.value = getDefaultCode(currentLanguage);
        updateLineNumbers();
    }
    
    currentProject = { name: 'NewProject' };
    isModified = false;
    updateFileTab();
}

/**
 * Load Project
 */
function loadProject(projectId) {
    // In production, this would fetch from the server
    console.log('Loading project:', projectId);
    
    // Update active state in sidebar
    const projectItems = document.querySelectorAll('.project-item');
    projectItems.forEach(item => {
        item.classList.toggle('active', item.dataset.projectId === projectId);
    });
}

/**
 * Get Default Code Template
 */
function getDefaultCode(language) {
    const templates = {
        python: `# Welcome to Fox Lab Python Compiler

def main():
    name = input("Enter your name: ")
    print(f"Hello, {name}!")

if __name__ == "__main__":
    main()
`,
        javascript: `// Welcome to Fox Lab JavaScript Compiler

function greet(name) {
    return \`Hello, \${name}!\`;
}

const name = "World";
console.log(greet(name));
`,
        java: `// Welcome to Fox Lab Java Compiler

public class Main {
    public static void main(String[] args) {
        System.out.println("Hello, World!");
    }
}
`,
        cpp: `// Welcome to Fox Lab C++ Compiler

#include <iostream>
using namespace std;

int main() {
    cout << "Hello, World!" << endl;
    return 0;
}
`
    };
    
    return templates[language] || '// Start coding here...\n';
}

/**
 * Generate Share Token
 */
function generateShareToken() {
    return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
}

/**
 * Escape HTML
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Add loading spinner animation
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .spin {
        animation: spin 1s linear infinite;
    }
    .output-loading {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        color: #6b7280;
    }
    .output-loading p {
        margin-top: 1rem;
    }
`;
document.head.appendChild(style);

// Export for external use
window.Compiler = {
    runCode,
    saveProject,
    shareProject,
    createNewProject,
    loadProject
};
