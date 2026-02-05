<?php
/**
 * Fox Lab - Online Code Compiler
 * Browser-based code editor and execution environment
 */

$pageTitle = 'Online Code Compiler - Fox Lab';
$pageScripts = ['/fox-lab/assets/js/compiler.js'];

require_once __DIR__ . '/../includes/db.php';

// Check if user is logged in for personalized features
session_start();
$userId = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? 'Charlie Kirk';

// Fetch user projects if logged in
$projects = [];
$recentProjects = [];

if ($userId) {
    $projects = fetchAll("SELECT * FROM projects WHERE user_id = ? ORDER BY last_modified DESC", [$userId]);
    $recentProjects = array_slice($projects, 0, 2);
}

// Default projects for demo
if (empty($projects)) {
    $projects = [
        ['id' => 1, 'name' => 'HelloWorld', 'filename' => 'HelloWorld.py', 'language' => 'python'],
        ['id' => 2, 'name' => 'Calculator', 'filename' => 'Calculator.js', 'language' => 'javascript'],
        ['id' => 3, 'name' => 'WebScraper', 'filename' => 'WebScraper.py', 'language' => 'python'],
        ['id' => 4, 'name' => 'APITest', 'filename' => 'APITest.java', 'language' => 'java'],
    ];
    $recentProjects = [
        ['id' => 5, 'name' => 'SortAlgo', 'filename' => 'SortAlgo.java', 'language' => 'java'],
        ['id' => 6, 'name' => 'DataParser', 'filename' => 'DataParser.py', 'language' => 'python'],
    ];
}

// Default code
$defaultCode = 'def greet(name):
    return f"Hello, {name}!"

if __name__ == "__main__":
    name = input("Enter your name: ")
    message = greet(name)
    print(message)

# Output: Hello, [Your Name]!';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="compiler-page">
    <!-- Sidebar -->
    <aside class="compiler-sidebar">
        <div class="sidebar-header">
            <h2>My Projects</h2>
            <button class="btn btn-primary new-project-btn" id="newProjectBtn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                New Project
            </button>
        </div>
        
        <div class="project-list">
            <?php foreach ($projects as $project): ?>
            <div class="project-item <?php echo $project['id'] === 1 ? 'active' : ''; ?>" data-project-id="<?php echo $project['id']; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <span><?php echo htmlspecialchars($project['filename']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="recent-section">
            <h3>Recent</h3>
            <?php foreach ($recentProjects as $project): ?>
            <div class="project-item" data-project-id="<?php echo $project['id']; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
                <span><?php echo htmlspecialchars($project['filename']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="sidebar-courses">
            <h3>Python Courses:</h3>
            <div class="course-image">
                <div class="image-placeholder" style="aspect-ratio: 1;"></div>
            </div>
        </div>
        
        <div class="sidebar-user">
            <div class="user-info">
                <div class="avatar"></div>
                <div class="details">
                    <h4><?php echo htmlspecialchars($username); ?></h4>
                    <p>Student</p>
                </div>
            </div>
            <button class="settings-btn" aria-label="Settings">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M12 1v6m0 6v6m8.66-9h-6m-6 0h-6m15.36-5.36l-4.24 4.24m-6 6l-4.24 4.24m0-14.48l4.24 4.24m6 6l4.24 4.24"/>
                </svg>
            </button>
        </div>
    </aside>
    
    <!-- Main Editor Area -->
    <main class="compiler-main">
        <!-- Toolbar -->
        <div class="compiler-toolbar">
            <div class="toolbar-left">
                <div class="file-tab">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <span>HelloWorld.py</span>
                </div>
                <select class="language-select" id="languageSelect">
                    <option value="python" selected>Python 3.11</option>
                    <option value="javascript">JavaScript ES6</option>
                    <option value="java">Java 17</option>
                    <option value="cpp">C++ 17</option>
                </select>
            </div>
            <div class="toolbar-right">
                <button class="btn btn-secondary" id="saveBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Save
                </button>
                <button class="btn btn-secondary" id="shareBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="18" cy="5" r="3"/>
                        <circle cx="6" cy="12" r="3"/>
                        <circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                    Share
                </button>
                <button class="btn btn-primary run-btn" id="runBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <polygon points="5 3 19 12 5 21 5 3"/>
                    </svg>
                    Run Code
                </button>
            </div>
        </div>
        
        <!-- Editor Content -->
        <div class="compiler-content">
            <div class="editor-container">
                <div class="code-editor">
                    <div class="line-numbers" id="lineNumbers">
                        <div>1</div>
                        <div>2</div>
                        <div>3</div>
                        <div>4</div>
                        <div>5</div>
                        <div>6</div>
                        <div>7</div>
                        <div>8</div>
                        <div>9</div>
                        <div>10</div>
                    </div>
                    <div class="code-content">
                        <textarea id="codeEditor" spellcheck="false"><?php echo htmlspecialchars($defaultCode); ?></textarea>
                    </div>
                </div>
                
                <div class="tutorial-section">
                    <h3>Basic Python Commands:</h3>
                    <div class="tutorial-image">
                        <div class="image-placeholder"></div>
                    </div>
                </div>
            </div>
            
            <!-- Output Panel -->
            <div class="output-panel">
                <div class="output-tabs">
                    <button class="output-tab active" data-tab="output">Output</button>
                    <button class="output-tab" data-tab="console">Console</button>
                    <button class="output-tab" data-tab="errors">Errors</button>
                    <button class="close-output" aria-label="Close output">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>
                
                <div class="output-content" id="outputContent">
                    <div class="output-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>Compilation successful</span>
                        <small>Executed in 0.23s</small>
                    </div>
                    <div class="program-output">
                        <h4>Program Output:</h4>
                        <pre>Enter your name: _</pre>
                    </div>
                </div>
                
                <div class="output-content" id="consoleContent" style="display: none;">
                    <pre>Console output will appear here...</pre>
                </div>
                
                <div class="output-content" id="errorsContent" style="display: none;">
                    <p style="color: #10b981;">No errors found</p>
                </div>
                
                <div class="memory-usage">
                    <span>Memory Usage</span>
                    <span>12.4 MB</span>
                    <div class="memory-bar">
                        <div class="memory-fill"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
