<?php
/**
 * Fox Lab - Blog Page
 * Cybersecurity news and articles
 */

$pageTitle = 'Cybersecurity Blog - Fox Lab';

require_once __DIR__ . '/../includes/db.php';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 6;
$offset = ($page - 1) * $perPage;

// Category filter
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Get featured article
$featuredArticle = fetchOne("SELECT * FROM blogs WHERE is_featured = 1 AND status = 'published' ORDER BY published_at DESC LIMIT 1");

// Get articles with optional category filter
$whereClause = "status = 'published' AND is_featured = 0";
$params = [];

if ($category !== 'all') {
    $whereClause .= " AND category = ?";
    $params[] = $category;
}

$articles = fetchAll(
    "SELECT * FROM blogs WHERE $whereClause ORDER BY published_at DESC LIMIT $perPage OFFSET $offset",
    $params
);

// Get total count for pagination
$totalResult = fetchOne("SELECT COUNT(*) as total FROM blogs WHERE $whereClause", $params);
$totalArticles = $totalResult ? $totalResult['total'] : 0;
$totalPages = ceil($totalArticles / $perPage);

// Get categories for filter
$categories = ['All Categories', 'Design', 'Business', 'Technology'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="blog-section">
    <div class="container">
        <!-- Page Header -->
        <div class="blog-header">
            <h1>Latest Cybersecurity News</h1>
            <div class="blog-filters">
                <select class="filter-select" id="categoryFilter" onchange="filterByCategory(this.value)">
                    <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>All Categories</option>
                    <option value="Design" <?php echo $category === 'Design' ? 'selected' : ''; ?>>Design</option>
                    <option value="Business" <?php echo $category === 'Business' ? 'selected' : ''; ?>>Business</option>
                    <option value="Technology" <?php echo $category === 'Technology' ? 'selected' : ''; ?>>Technology</option>
                </select>
                <button class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                    </svg>
                    Filter
                </button>
            </div>
        </div>
        
        <!-- Featured Article -->
        <?php if ($featuredArticle): ?>
        <article class="featured-article">
            <div class="featured-image">
                <div class="image-placeholder"></div>
            </div>
            <div class="featured-content">
                <div class="featured-meta">
                    <span class="tag"><?php echo htmlspecialchars($featuredArticle['category']); ?></span>
                    <span class="text-muted"><?php echo date('F, Y', strtotime($featuredArticle['published_at'])); ?></span>
                    <span class="text-muted"><?php echo $featuredArticle['read_time']; ?> min read</span>
                </div>
                <h2><?php echo htmlspecialchars($featuredArticle['title']); ?></h2>
                <p><?php echo htmlspecialchars($featuredArticle['excerpt']); ?></p>
                <div class="author-info">
                    <div class="author-avatar"></div>
                    <div class="author-details">
                        <h4><?php echo htmlspecialchars($featuredArticle['author_name']); ?></h4>
                        <p>Cybersecurity Intelligence Alliance</p>
                    </div>
                </div>
                <a href="/fox-lab/pages/article.php?slug=<?php echo urlencode($featuredArticle['slug']); ?>" class="btn btn-dark">Read Full Article</a>
            </div>
        </article>
        <?php endif; ?>
        
        <!-- Blog Grid -->
        <div class="blog-grid">
            <?php if (!empty($articles)): ?>
                <?php foreach ($articles as $article): ?>
                <article class="blog-card">
                    <div class="image-placeholder"></div>
                    <div class="blog-card-content">
                        <div class="blog-card-meta">
                            <span class="tag"><?php echo htmlspecialchars($article['category']); ?></span>
                            <span class="text-muted"><?php echo date('F j, Y', strtotime($article['published_at'])); ?></span>
                        </div>
                        <h3>
                            <a href="/fox-lab/pages/article.php?slug=<?php echo urlencode($article['slug']); ?>">
                                <?php echo htmlspecialchars($article['title']); ?>
                            </a>
                        </h3>
                        <p><?php echo htmlspecialchars($article['excerpt']); ?></p>
                        <div class="blog-card-footer">
                            <div class="author-info">
                                <div class="author-avatar" style="width: 32px; height: 32px;"></div>
                                <div class="author-details">
                                    <h4><?php echo htmlspecialchars($article['author_name']); ?></h4>
                                </div>
                            </div>
                            <span class="read-time"><?php echo $article['read_time']; ?> min read</span>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Sample articles when database is empty -->
                <?php for ($i = 0; $i < 6; $i++): ?>
                <article class="blog-card">
                    <div class="image-placeholder"></div>
                    <div class="blog-card-content">
                        <div class="blog-card-meta">
                            <span class="tag"><?php echo ['Design', 'Business', 'Technology'][$i % 3]; ?></span>
                            <span class="text-muted">March <?php echo 12 - ($i * 2); ?>, 2025</span>
                        </div>
                        <h3>
                            <a href="#">The Future of Cybersecurity: Trends to Watch in 2026</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et.</p>
                        <div class="blog-card-footer">
                            <div class="author-info">
                                <div class="author-avatar" style="width: 32px; height: 32px;"></div>
                                <div class="author-details">
                                    <h4><?php echo ['CSIA', 'Access Point', 'CSIA'][$i % 3]; ?></h4>
                                </div>
                            </div>
                            <span class="read-time"><?php echo [5, 7, 6, 4, 9, 6][$i]; ?> min read</span>
                        </div>
                    </div>
                </article>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <nav class="pagination">
            <button class="pagination-btn" <?php echo $page <= 1 ? 'disabled' : ''; ?> onclick="goToPage(<?php echo $page - 1; ?>)">
                Previous
            </button>
            
            <?php for ($i = 1; $i <= min(3, max($totalPages, 3)); $i++): ?>
                <button class="pagination-number <?php echo $i === $page ? 'active' : ''; ?>" onclick="goToPage(<?php echo $i; ?>)">
                    <?php echo $i; ?>
                </button>
            <?php endfor; ?>
            
            <?php if ($totalPages > 3): ?>
                <span class="pagination-ellipsis">...</span>
            <?php endif; ?>
            
            <button class="pagination-btn" <?php echo $page >= $totalPages ? 'disabled' : ''; ?> onclick="goToPage(<?php echo $page + 1; ?>)">
                Next
            </button>
        </nav>
    </div>
</div>

<script>
function filterByCategory(category) {
    const url = new URL(window.location.href);
    url.searchParams.set('category', category);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}

function goToPage(page) {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    window.location.href = url.toString();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
