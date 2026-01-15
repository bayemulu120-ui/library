<?php
session_start();
include 'config.php';
$page_title = "LibraFlow - Discover Your Next Great Read";

// Get user info for personalized greeting
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Reader';

// Get real-time stats
$total_books = $conn->query("SELECT COUNT(*) as count FROM books")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_downloads = $conn->query("SELECT COUNT(*) as count FROM file_downloads")->fetch_assoc()['count'];
$books_with_files = $conn->query("SELECT COUNT(*) as count FROM books WHERE file_name IS NOT NULL")->fetch_assoc()['count'];

// Get trending books (most downloaded)
$trending_books = $conn->query("
    SELECT b.*, COUNT(fd.id) as download_count 
    FROM books b 
    LEFT JOIN file_downloads fd ON b.id = fd.book_id 
    WHERE b.file_name IS NOT NULL 
    GROUP BY b.id 
    ORDER BY download_count DESC 
    LIMIT 3
")->fetch_all(MYSQLI_ASSOC);

// Get new arrivals
$new_books = $conn->query("
    SELECT * FROM books 
    WHERE file_name IS NOT NULL 
    ORDER BY created_at DESC 
    LIMIT 6
")->fetch_all(MYSQLI_ASSOC);

// Get categories
$categories = $conn->query("
    SELECT category, COUNT(*) as book_count 
    FROM books 
    WHERE category IS NOT NULL 
    GROUP BY category 
    ORDER BY book_count DESC 
    LIMIT 6
")->fetch_all(MYSQLI_ASSOC);

// Get reading progress for logged in users
$reading_progress = [];
if (isset($_SESSION['user_id'])) {
    $reading_progress = $conn->query("
        SELECT b.*, fd.downloaded_at 
        FROM file_downloads fd 
        JOIN books b ON fd.book_id = b.id 
        WHERE fd.user_id = " . $_SESSION['user_id'] . " 
        ORDER BY fd.downloaded_at DESC 
        LIMIT 3
    ")->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="shortcut icon" href="./img/download.jfif" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-orange: #f97316;
            --orange-light: #fb923c;
            --orange-dark: #ea580c;
            --orange-gradient: linear-gradient(135deg, #f97316, #fb923c);
            --orange-gradient-dark: linear-gradient(135deg, #ea580c, #c2410c);
            --background: #fff7ed;
            --card-bg: #ffffff;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --shadow: 0 4px 20px rgba(249, 115, 22, 0.1);
            --shadow-hover: 0 8px 30px rgba(249, 115, 22, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--background);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Hero Section - Enhanced */
        .hero-section {
            background: var(--orange-gradient);
            color: white;
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }

        .greeting {
            font-size: 1.2rem;
            color: #ffedd5;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            max-width: 600px;
            margin: 0 auto 2.5rem;
            color: #ffedd5;
            opacity: 0.95;
        }

        /* Search Bar */
        .search-container {
            max-width: 700px;
            margin: 0 auto 3rem;
            position: relative;
        }

        .search-box {
            background: white;
            border-radius: 50px;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }

        .search-icon {
            color: var(--primary-orange);
            font-size: 1.2rem;
        }

        .search-input {
            flex: 1;
            border: none;
            font-size: 1.1rem;
            outline: none;
            color: var(--text-dark);
            background: transparent;
        }

        .search-input::placeholder {
            color: var(--text-light);
        }

        .search-btn {
            background: var(--orange-gradient);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-btn:hover {
            background: var(--orange-gradient-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(249, 115, 22, 0.3);
        }

        /* Quick Stats */
        .quick-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #ffedd5;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Features Grid */
        .features-section {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            border: 1px solid #fed7aa;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-orange);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #ffedd5, #fed7aa);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--primary-orange);
            font-size: 1.8rem;
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .feature-desc {
            color: var(--text-light);
            font-size: 0.95rem;
        }

        /* Books Section */
        .books-section {
            padding: 5rem 2rem;
            background: white;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            max-width: 1200px;
            margin: 0 auto 3rem;
        }

        .section-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .view-all {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .view-all:hover {
            color: var(--orange-dark);
            transform: translateX(5px);
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .book-card {
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            border: 1px solid #fed7aa;
        }

        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-orange);
        }

        .book-cover {
            height: 320px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #ffedd5, #fed7aa);
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .book-card:hover .book-cover img {
            transform: scale(1.1);
        }

        .book-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--orange-gradient);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .book-info {
            padding: 1.5rem;
        }

        .book-category {
            color: var(--primary-orange);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            display: block;
        }

        .book-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            line-height: 1.3;
            height: 2.6em;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .book-author {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .book-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #fed7aa;
        }

        .download-count {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-orange);
            font-weight: 600;
        }

        .book-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.6rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: var(--orange-gradient);
            color: white;
        }

        .btn-primary:hover {
            background: var(--orange-gradient-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(249, 115, 22, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-orange);
            border: 2px solid var(--primary-orange);
        }

        .btn-outline:hover {
            background: var(--primary-orange);
            color: white;
            transform: translateY(-2px);
        }

        /* Categories Section */
        .categories-section {
            padding: 5rem 2rem;
            background: var(--background);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .category-card:hover {
            border-color: var(--primary-orange);
            transform: translateY(-5px);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffedd5, #fed7aa);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: var(--primary-orange);
            font-size: 1.5rem;
        }

        .category-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .category-count {
            color: var(--primary-orange);
            font-weight: 600;
            font-size: 1.2rem;
        }

        /* CTA Section */
        .cta-section {
            background: var(--orange-gradient);
            color: white;
            padding: 5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            right: -50%;
            bottom: -50%;
            background: radial-gradient(circle at center, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(30deg);
        }

        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .cta-description {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto 2.5rem;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cta {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-cta-primary {
            background: white;
            color: var(--primary-orange);
        }

        .btn-cta-primary:hover {
            background: #ffedd5;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-cta-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-cta-outline:hover {
            background: white;
            color: var(--primary-orange);
            transform: translateY(-3px);
        }

        /* Quick Add Button */
        .quick-add-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background: var(--orange-gradient);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 6px 20px rgba(249, 115, 22, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
            text-decoration: none;
        }

        .quick-add-btn:hover {
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 10px 30px rgba(249, 115, 22, 0.4);
        }

        /* Reading Progress (for logged in users) */
        .reading-progress {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow);
            margin: 2rem auto;
            max-width: 1200px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .progress-header h3 {
            color: var(--text-dark);
            font-size: 1.5rem;
        }

        .progress-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .progress-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 10px;
            background: #fff7ed;
            transition: all 0.3s ease;
        }

        .progress-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .progress-item img {
            width: 60px;
            height: 90px;
            border-radius: 8px;
            object-fit: cover;
        }

        .progress-info h4 {
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .progress-info p {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-title {
                font-size: 3rem;
            }
            
            .quick-stats {
                gap: 2rem;
            }
            
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 3rem 0;
                min-height: auto;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .search-box {
                flex-direction: column;
                border-radius: 15px;
                padding: 1.5rem;
            }
            
            .search-btn {
                width: 100%;
                justify-content: center;
            }
            
            .quick-stats {
                gap: 1.5rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .section-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .cta-title {
                font-size: 2.5rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-cta {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .books-grid {
                grid-template-columns: 1fr;
            }
            
            .categories-grid {
                grid-template-columns: 1fr;
            }
            
            .progress-items {
                grid-template-columns: 1fr;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Hero Section -->
        <section class="hero-section fade-in-up">
            <div class="hero-content">
                <div class="greeting">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        Welcome back, <?php echo htmlspecialchars($user_name); ?>! 👋
                    <?php else: ?>
                        Hello, Book Lover! 📚
                    <?php endif; ?>
                </div>
                <h1 class="hero-title">Find Your Perfect <span style="color:#ffedd5;">Free</span> Book</h1>
                <p class="hero-subtitle">Explore thousands of digital books, curated collections, and personalized recommendations. All completely free!</p>
                
                <div class="search-container">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search by title, author, genre, or ISBN..." id="globalSearch">
                        <button class="search-btn" onclick="performSearch()">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                    
                    <div class="quick-stats">
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $total_books; ?></div>
                            <div class="stat-label">Free Books</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $books_with_files; ?></div>
                            <div class="stat-label">Ready to Download</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $total_users; ?>+</div>
                            <div class="stat-label">Readers</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <h2 class="section-title">Why Choose LibraFlow?</h2>
            <p class="section-subtitle">Your gateway to endless reading possibilities</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3 class="feature-title">Free Forever</h3>
                    <p class="feature-desc">Access thousands of books without any subscription fees. Our mission is to make reading accessible to everyone.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <h3 class="feature-title">Instant Downloads</h3>
                    <p class="feature-desc">Get your favorite books in PDF, EPUB, and other formats instantly. No waiting, no limits.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="feature-title">Read Anywhere</h3>
                    <p class="feature-desc">Access your library on any device - phone, tablet, or computer. Your books sync automatically.</p>
                </div>
            </div>
        </section>

        <!-- Trending Books -->
        <section class="books-section">
            <div class="section-header">
                <h2>🔥 Trending Now</h2>
                <a href="catalog.php?sort=popular" class="view-all">
                    View All Trending <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="books-grid">
                <?php if (!empty($trending_books)): ?>
                    <?php foreach ($trending_books as $book): ?>
                    <div class="book-card">
                        <div class="book-cover">
                            <img src="<?php echo htmlspecialchars($book['cover_url'] ?? 'https://picsum.photos/seed/book' . $book['id'] . '/400/320'); ?>" 
                                 alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <span class="book-badge">
                                <i class="fas fa-fire"></i> <?php echo $book['download_count'] ?? 0; ?> downloads
                            </span>
                        </div>
                        <div class="book-info">
                            <span class="book-category"><?php echo htmlspecialchars($book['category'] ?? 'General'); ?></span>
                            <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                            <p class="book-author">by <?php echo htmlspecialchars($book['author'] ?? 'Unknown Author'); ?></p>
                            
                            <div class="book-stats">
                                <div class="download-count">
                                    <i class="fas fa-download"></i> <?php echo $book['download_count'] ?? 0; ?>
                                </div>
                                <?php if ($book['file_name']): ?>
                                    <span style="color: var(--primary-orange); font-weight: 600;">
                                        <?php echo strtoupper(pathinfo($book['file_name'], PATHINFO_EXTENSION)); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="book-actions">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="catalog.php?book=<?php echo $book['id']; ?>" class="btn btn-outline">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="download.php?book_id=<?php echo $book['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                <?php else: ?>
                                    <a href="auth.php" class="btn btn-outline">
                                        <i class="fas fa-eye"></i> Preview
                                    </a>
                                    <a href="auth.php" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt"></i> Login to Download
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="grid-column: 1 / -1; text-align: center; color: var(--text-light);">
                        No trending books yet. Be the first to download!
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <!-- New Arrivals -->
        <section class="books-section" style="background: var(--background);">
            <div class="section-header">
                <h2>✨ New Arrivals</h2>
                <a href="catalog.php?sort=newest" class="view-all">
                    View All New <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="books-grid">
                <?php if (!empty($new_books)): ?>
                    <?php foreach ($new_books as $book): ?>
                    <div class="book-card">
                        <div class="book-cover">
                            <img src="<?php echo htmlspecialchars($book['cover_url'] ?? 'https://picsum.photos/seed/book' . $book['id'] . '/400/320'); ?>" 
                                 alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <span class="book-badge" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                <i class="fas fa-star"></i> New
                            </span>
                        </div>
                        <div class="book-info">
                            <span class="book-category"><?php echo htmlspecialchars($book['category'] ?? 'General'); ?></span>
                            <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                            <p class="book-author">by <?php echo htmlspecialchars($book['author'] ?? 'Unknown Author'); ?></p>
                            
                            <div class="book-actions">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="catalog.php?book=<?php echo $book['id']; ?>" class="btn btn-outline">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <?php if ($book['file_name']): ?>
                                        <a href="download.php?book_id=<?php echo $book['id']; ?>" class="btn btn-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-outline" style="color: var(--text-light); cursor: not-allowed;">
                                            <i class="fas fa-clock"></i> Coming Soon
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="auth.php" class="btn btn-outline">
                                        <i class="fas fa-eye"></i> Preview
                                    </a>
                                    <a href="auth.php" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt"></i> Login
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="grid-column: 1 / -1; text-align: center; color: var(--text-light);">
                        No new books yet. Check back soon!
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Reading Progress (for logged in users) -->
        <?php if (isset($_SESSION['user_id']) && !empty($reading_progress)): ?>
        <section class="reading-progress">
            <div class="progress-header">
                <h3><i class="fas fa-history"></i> Continue Reading</h3>
                <a href="user-dashboard.php" class="view-all">View All History</a>
            </div>
            <div class="progress-items">
                <?php foreach ($reading_progress as $book): ?>
                <div class="progress-item">
                    <img src="<?php echo htmlspecialchars($book['cover_url'] ?? 'https://picsum.photos/seed/book' . $book['id'] . '/100/150'); ?>" 
                         alt="<?php echo htmlspecialchars($book['title']); ?>">
                    <div class="progress-info">
                        <h4><?php echo htmlspecialchars($book['title']); ?></h4>
                        <p><?php echo htmlspecialchars($book['author'] ?? 'Unknown Author'); ?></p>
                        <small>Downloaded: <?php echo date('M j', strtotime($book['downloaded_at'])); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Categories -->
        <section class="categories-section">
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-subtitle">Find books that match your interests</p>
            
            <div class="categories-grid">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                    <a href="catalog.php?category=<?php echo urlencode($category['category']); ?>" class="category-card">
                        <div class="category-icon">
                            <?php 
                            // Different icons for different categories
                            $icons = [
                                'Fiction' => 'fas fa-book',
                                'Non-Fiction' => 'fas fa-scroll',
                                'Technology' => 'fas fa-laptop-code',
                                'Science' => 'fas fa-flask',
                                'History' => 'fas fa-landmark',
                                'Biography' => 'fas fa-user-tie',
                                'default' => 'fas fa-book'
                            ];
                            $icon = $icons[$category['category']] ?? $icons['default'];
                            ?>
                            <i class="<?php echo $icon; ?>"></i>
                        </div>
                        <h4 class="category-name"><?php echo htmlspecialchars($category['category']); ?></h4>
                        <div class="category-count"><?php echo $category['book_count']; ?> Books</div>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; color: var(--text-light);">
                        Categories will appear here as books are added.
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2 class="cta-title">Start Your Reading Journey Today</h2>
                <p class="cta-description">Join thousands of readers who have discovered their next favorite book on LibraFlow. It's free, it's easy, and it's waiting for you.</p>
                
                <div class="cta-buttons">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="catalog.php" class="btn-cta btn-cta-primary">
                            <i class="fas fa-book-open"></i> Browse Catalog
                        </a>
                        <a href="user-dashboard.php" class="btn-cta btn-cta-outline">
                            <i class="fas fa-user"></i> My Dashboard
                        </a>
                    <?php else: ?>
                        <a href="auth.php" class="btn-cta btn-cta-primary">
                            <i class="fas fa-user-plus"></i> Join Free
                        </a>
                        <a href="catalog.php" class="btn-cta btn-cta-outline">
                            <i class="fas fa-eye"></i> Browse as Guest
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Quick Add Button (for admins) -->
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="addbook.php" class="quick-add-btn" title="Add New Book">
                <i class="fas fa-plus"></i>
            </a>
        <?php endif; ?>
    </main>

    <script>
        // Global search functionality
        function performSearch() {
            const searchTerm = document.getElementById('globalSearch').value.trim();
            if (searchTerm) {
                window.location.href = 'catalog.php?search=' + encodeURIComponent(searchTerm);
            } else {
                window.location.href = 'catalog.php';
            }
        }

        // Enter key to search
        document.getElementById('globalSearch').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all cards for animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.feature-card, .book-card, .category-card');
            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });

            // Update stats with animation
            const stats = document.querySelectorAll('.stat-number');
            stats.forEach(stat => {
                const finalValue = parseInt(stat.textContent);
                let current = 0;
                const increment = finalValue / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= finalValue) {
                        stat.textContent = finalValue;
                        clearInterval(timer);
                    } else {
                        stat.textContent = Math.floor(current);
                    }
                }, 30);
            });
        });

        // Book card hover effects
        document.querySelectorAll('.book-card').forEach(card => {
            const cover = card.querySelector('.book-cover img');
            const originalSrc = cover.src;
            
            card.addEventListener('mouseenter', function() {
                // Add a subtle zoom effect
                this.style.transform = 'translateY(-15px) rotate(1deg)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-10px) rotate(0deg)';
            });
        });

        // Quick stats counter animation
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                element.innerHTML = Math.floor(progress * (end - start) + start);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // Initialize animations when page loads
        window.addEventListener('load', function() {
            // Animate hero section
            const hero = document.querySelector('.hero-content');
            if (hero) {
                hero.style.animation = 'fadeInUp 1s ease-out';
            }
        });

        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId !== '#') {
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    </script>
</body>
</html>