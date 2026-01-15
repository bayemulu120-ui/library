<?php
include 'config.php';
$page_title = "elibrary - Admin Dashboard";

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: auth.php');
    exit;
}

// Get admin stats
$stats = [];
$result = $conn->query("SELECT COUNT(*) as total_books FROM books");
$stats['total_books'] = $result->fetch_assoc()['total_books'];

$result = $conn->query("SELECT COUNT(*) as books_with_files FROM books WHERE file_name IS NOT NULL");
$stats['books_with_files'] = $result->fetch_assoc()['books_with_files'];

$result = $conn->query("SELECT COUNT(*) as active_members FROM users WHERE role = 'member'");
$stats['active_members'] = $result->fetch_assoc()['active_members'];

$result = $conn->query("SELECT COUNT(*) as total_downloads FROM file_downloads");
$stats['total_downloads'] = $result->fetch_assoc()['total_downloads'];

// Get recent downloads
$downloads_result = $conn->query("
    SELECT fd.*, b.title as book_title, u.name as user_name, b.file_type
    FROM file_downloads fd
    JOIN books b ON fd.book_id = b.id
    JOIN users u ON fd.user_id = u.id
    ORDER BY fd.downloaded_at DESC
    LIMIT 10
");
$recent_downloads = $downloads_result->fetch_all(MYSQLI_ASSOC);

// Get all books for display
$books_result = $conn->query("SELECT * FROM books ORDER BY created_at DESC LIMIT 6");
$recent_books = $books_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Admin Dashboard Enhancements */
        .app-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .main-content {
            padding: 20px;
        }
        
        .content-area {
            background: white;
            border-radius: 20px;
            min-height: calc(100vh - 100px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        
        .admin-dashboard {
            padding: 2rem;
        }
        
        .admin-header {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #f1f5f9;
        }
        
        .header-info h2 {
            font-size: 2rem;
            color: #1e293b;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        
        .header-info p {
            color: #64748b;
            font-size: 1.1rem;
        }
        
        .admin-tabs {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
            background: #f8fafc;
            padding: 0.5rem;
            border-radius: 12px;
            max-width: max-content;
        }
        
        .tab-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            background: transparent;
            color: #64748b;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .tab-btn:hover {
            background: #e2e8f0;
            color: #475569;
        }
        
        .tab-btn.active {
            background: white;
            color: #4f46e5;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .tab-content {
            margin-top: 1rem;
        }
        
        .tab-pane {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        .tab-pane.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Stats Cards - Enhanced */
        .stats-grid.admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        
        .admin-stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        .admin-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border-color: #c7d2fe;
        }
        
        .admin-stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .admin-stat-icon svg {
            width: 28px;
            height: 28px;
            stroke: white;
        }
        
        .admin-stat-card .stat-info {
            flex: 1;
        }
        
        .admin-stat-card .stat-label {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .admin-stat-card .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
            line-height: 1;
        }
        
        .admin-stat-card .proof-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }
        
        .proof-badge.success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .proof-badge.info {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }
        
        .proof-badge.warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }
        
        /* Section Cards */
        .section-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .section-header h3 {
            font-size: 1.25rem;
            color: #1e293b;
            font-weight: 600;
        }
        
        /* Books Grid - Enhanced */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .book-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: #c7d2fe;
        }
        
        .book-cover {
            height: 280px;
            overflow: hidden;
            position: relative;
        }
        
        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .book-card:hover .book-cover img {
            transform: scale(1.05);
        }
        
        .book-status {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
        
        .book-status.available {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .book-status.unavailable {
            background: linear-gradient(135deg, #6b7280, #4b5563);
        }
        
        .book-info {
            padding: 1rem;
        }
        
        .book-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
            line-height: 1.4;
            height: 2.8em;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .book-author {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 0.75rem;
            height: 1.4em;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .book-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .book-category {
            font-size: 0.8rem;
            color: #4f46e5;
            background: #eef2ff;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-weight: 500;
        }
        
        /* Proof Container */
        .proof-container {
            margin-top: 2rem;
        }
        
        .proofs-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .action-proof {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s ease;
        }
        
        .action-proof:hover {
            background: #f1f5f9;
            border-color: #c7d2fe;
        }
        
        .action-proof-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .action-proof-title {
            font-weight: 600;
            color: #1e293b;
        }
        
        .action-proof-time {
            font-size: 0.875rem;
            color: #64748b;
        }
        
        .action-proof-content {
            font-size: 0.9rem;
            color: #475569;
            line-height: 1.5;
        }
        
        /* Table Card */
        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        .table-header {
            padding: 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
        }
        
        .table-header h3 {
            font-size: 1.25rem;
            color: #1e293b;
            font-weight: 600;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table thead {
            background: #f1f5f9;
        }
        
        .data-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
        }
        
        .data-table tr:hover {
            background: #f8fafc;
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        /* Book Cell */
        .book-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .book-cell img {
            width: 50px;
            height: 75px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }
        
        .book-cell .book-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
        }
        
        .book-cell .book-author {
            font-size: 0.85rem;
            color: #64748b;
        }
        
        /* User Cell */
        .user-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        
        /* Status Badge */
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-available {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-borrowed {
            background: #fef3c7;
            color: #92400e;
        }
        
        /* Download Count */
        .download-count {
            font-weight: 600;
            color: #1e293b;
            font-size: 1.1rem;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: 1px solid transparent;
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.8rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }
        
        .btn-outline {
            background: white;
            border: 1px solid #e2e8f0;
            color: #475569;
        }
        
        .btn-outline:hover {
            background: #f1f5f9;
            border-color: #c7d2fe;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-success {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }
        
        .alert-error {
            background: #fee2e2;
            border-color: #ef4444;
            color: #991b1b;
        }
        
        /* ISBN Cell */
        .isbn-cell {
            font-family: monospace;
            color: #4f46e5;
            font-weight: 500;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }
            
            .stats-grid.admin-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .admin-dashboard {
                padding: 1rem;
            }
            
            .main-content {
                padding: 10px;
            }
            
            .content-area {
                border-radius: 12px;
            }
            
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 1rem;
            }
            
            .book-cover {
                height: 220px;
            }
            
            .stats-grid.admin-stats {
                grid-template-columns: 1fr;
            }
            
            .admin-tabs {
                flex-wrap: wrap;
                max-width: 100%;
            }
            
            .tab-btn {
                flex: 1;
                min-width: 120px;
                text-align: center;
            }
            
            .table-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }
        
        @media (max-width: 480px) {
            .books-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .book-cover {
                height: 200px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 0.25rem;
            }
        }
        
        /* Loading Animation */
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #f8f8f8 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 8px;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body class="app-container">
    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Header -->
        <?php include 'includes/header.php'; ?>
        
        <!-- Content -->
        <div class="content-area">
            <div class="admin-dashboard">
                <div class="admin-header">
                    <div class="header-info">
                        <h2>Administrator Dashboard</h2>
                        <p>Manage your digital library system efficiently</p>
                    </div>
                    
                    <div class="admin-tabs">
                        <button class="tab-btn active" data-tab="overview">
                            <img style="width: 15px;" src="./img/overview.png">
                            Overview
                        </button>
                        <button class="tab-btn" data-tab="books">
                            <img style="width: 20px;"  src="./img/book.png">
                            Books
                        </button>
                        <button class="tab-btn" data-tab="users">
                            <img style="width: 20px;"  src="./img/profile.png">
                            Users
                        </button>
                        <button class="tab-btn" data-tab="downloads">
                            <img style="width: 20px;"  src="./img/downloading.png">
                            Downloads
                        </button>
                    </div>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
                <?php endif; ?>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- Overview Tab -->
                    <div id="overview-tab" class="tab-pane active">
                        <!-- Stats Cards -->
                        <div class="stats-grid admin-stats">
                            <div class="admin-stat-card">
                                <div class="admin-stat-icon bg-blue">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                </div>
                                <div class="stat-info">
                                    <p class="stat-label">Total Books</p>
                                    <h3 class="stat-value"><?php echo $stats['total_books']; ?></h3>
                                    <span class="proof-badge success">All Books</span>
                                </div>
                            </div>

                            <div class="admin-stat-card">
                                <div class="admin-stat-icon bg-purple">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                </div>
                                <div class="stat-info">
                                    <p class="stat-label">Digital Books</p>
                                    <h3 class="stat-value"><?php echo $stats['books_with_files']; ?></h3>
                                    <span class="proof-badge info">Ready to Download</span>
                                </div>
                            </div>

                            <div class="admin-stat-card">
                                <div class="admin-stat-icon bg-emerald">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                </div>
                                <div class="stat-info">
                                    <p class="stat-label">Total Downloads</p>
                                    <h3 class="stat-value"><?php echo $stats['total_downloads']; ?></h3>
                                    <span class="proof-badge success">Active</span>
                                </div>
                            </div>

                            <div class="admin-stat-card">
                                <div class="admin-stat-icon bg-orange">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                                <div class="stat-info">
                                    <p class="stat-label">Active Members</p>
                                    <h3 class="stat-value"><?php echo $stats['active_members']; ?></h3>
                                    <span class="proof-badge info">Registered Users</span>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Books -->
                        <div class="section-card">
                            <div class="section-header">
                                <h3>Recently Added Books</h3>
                                <a href="admin-dashboard.php?tab=books" class="btn btn-outline">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <line x1="10" y1="14" x2="21" y2="3"></line>
                                    </svg>
                                    View All Books
                                </a>
                            </div>
                            <div class="books-grid">
                                <?php foreach ($recent_books as $book): ?>
                                <div class="book-card">
                                    <div class="book-cover">
                                        <img src="<?php echo htmlspecialchars($book['cover_url']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" onerror="this.src='https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=600&fit=crop&auto=format'">
                                        <?php if ($book['file_name']): ?>
                                        <div class="book-status available">Free Download</div>
                                        <?php else: ?>
                                        <div class="book-status unavailable">No File</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="book-info">
                                        <h4 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h4>
                                        <p class="book-author"><?php echo htmlspecialchars($book['author']); ?></p>
                                        <div class="book-meta">
                                            <span class="book-category"><?php echo htmlspecialchars($book['category']); ?></span>
                                            <?php if ($book['file_name']): ?>
                                            <span class="proof-badge success"><?php echo strtoupper(pathinfo($book['file_name'], PATHINFO_EXTENSION)); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="proof-container">
                            <div class="section-card">
                                <div class="section-header">
                                    <h3>Recent Downloads</h3>
                                    <span class="proof-badge info">Live Updates</span>
                                </div>
                                <div class="proofs-list">
                                    <?php if (count($recent_downloads) > 0): ?>
                                        <?php foreach (array_slice($recent_downloads, 0, 5) as $download): ?>
                                        <div class="action-proof">
                                            <div class="action-proof-header">
                                                <div class="action-proof-title">Book Downloaded</div>
                                                <div class="action-proof-time"><?php echo date('M j, g:i A', strtotime($download['downloaded_at'])); ?></div>
                                            </div>
                                            <div class="action-proof-content">
                                                <strong><?php echo htmlspecialchars($download['book_title']); ?></strong><br>
                                                User: <?php echo htmlspecialchars($download['user_name']); ?><br>
                                                Format: <?php echo strtoupper($download['file_type']); ?>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="action-proof">
                                            <div class="action-proof-content">
                                                No downloads yet. Books will appear here when users start downloading.
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Books Management Tab -->
                    <div id="books-tab" class="tab-pane">
                        <div class="table-card">
                            <div class="table-header">
                                <h3>Books Management</h3>
                                <a href="addbook.php" class="btn btn-primary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 5v14M5 12h14"></path>
                                    </svg>
                                    Add New Book
                                </a>
                            </div>
                            
                            <?php
                            // Get all books
                            $books_result = $conn->query("SELECT * FROM books ORDER BY title");
                            $books = $books_result->fetch_all(MYSQLI_ASSOC);
                            ?>
                            
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Book Details</th>
                                            <th>ISBN</th>
                                            <th>Category</th>
                                            <th>File</th>
                                            <th>Downloads</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($books as $book): 
                                            $download_count = $conn->query("SELECT COUNT(*) as count FROM file_downloads WHERE book_id = " . $book['id'])->fetch_assoc()['count'];
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="book-cell">
                                                    <img src="<?php echo htmlspecialchars($book['cover_url']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" onerror="this.src='https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=100&h=150&fit=crop&auto=format'">
                                                    <div>
                                                        <div class="book-title"><?php echo htmlspecialchars($book['title']); ?></div>
                                                        <div class="book-author"><?php echo htmlspecialchars($book['author']); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="isbn-cell"><?php echo htmlspecialchars($book['isbn']); ?></td>
                                            <td><?php echo htmlspecialchars($book['category']); ?></td>
                                            <td>
                                                <?php if ($book['file_name']): ?>
                                                <span class="proof-badge success"><?php echo strtoupper(pathinfo($book['file_name'], PATHINFO_EXTENSION)); ?></span>
                                                <?php else: ?>
                                                <span class="proof-badge warning">No File</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="download-count"><?php echo $download_count; ?></span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($book['file_name']): ?>
                                                    <a href="download.php?book_id=<?php echo $book['id']; ?>" class="btn btn-sm btn-success">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="7 10 12 15 17 10"></polyline>
                                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                                        </svg>
                                                        Download
                                                    </a>
                                                    <?php endif; ?>
                                                    <a href="editbook.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                        </svg>
                                                        Edit
                                                    </a>
                                                    <form method="POST" action="deletebook.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this book? This will also delete all download records.')">
                                                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline" style="color: #dc2626;">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path d="M3 6h18"></path>
                                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                            </svg>
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Users Management Tab -->
                    <div id="users-tab" class="tab-pane">
                        <div class="table-card">
                            <div class="table-header">
                                <h3>Users Management</h3>
                                <a href="adduser.php" class="btn btn-primary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    Add New User
                                </a>
                            </div>
                            
                            <?php
                            // Get all users
                            $users_result = $conn->query("SELECT * FROM users ORDER BY name");
                            $users = $users_result->fetch_all(MYSQLI_ASSOC);
                            ?>
                            
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Downloads</th>
                                            <th>Joined</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): 
                                            $initials = getInitials($user['name']);
                                            $download_count = $conn->query("SELECT COUNT(*) as count FROM file_downloads WHERE user_id = " . $user['id'])->fetch_assoc()['count'];
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="user-cell">
                                                    <div class="user-avatar-small"><?php echo $initials; ?></div>
                                                    <div>
                                                        <div class="book-title"><?php echo htmlspecialchars($user['name']); ?></div>
                                                        <div class="book-author">ID: <?php echo $user['id']; ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $user['role'] === 'admin' ? 'status-borrowed' : 'status-available'; ?>">
                                                    <?php echo ucfirst($user['role']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="download-count"><?php echo $download_count; ?></span>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="edituser.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                        </svg>
                                                        Edit
                                                    </a>
                                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                    <form method="POST" action="deleteuser.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user? This will also delete all their download records.')">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline" style="color: #dc2626;">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path d="M3 6h18"></path>
                                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                            </svg>
                                                            Delete
                                                        </button>
                                                    </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Downloads Tab -->
                    <div id="downloads-tab" class="tab-pane">
                        <div class="table-card">
                            <div class="table-header">
                                <h3>Download History</h3>
                                <a href="export_downloads.php" class="btn btn-outline" target="_blank" rel="noopener">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    Export Report
                                </a>
                            </div>
                            
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Book</th>
                                            <th>User</th>
                                            <th>File Type</th>
                                            <th>Downloaded At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_downloads as $download): ?>
                                        <tr>
                                            <td>
                                                <div class="book-title"><?php echo htmlspecialchars($download['book_title']); ?></div>
                                            </td>
                                            <td><?php echo htmlspecialchars($download['user_name']); ?></td>
                                            <td>
                                                <span class="proof-badge info"><?php echo strtoupper($download['file_type']); ?></span>
                                            </td>
                                            <td><?php echo date('M j, Y g:i A', strtotime($download['downloaded_at'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');
            
            // Check if there's a tab parameter in URL
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab') || 'overview';
            
            // Activate the correct tab
            tabBtns.forEach(btn => {
                if (btn.getAttribute('data-tab') === activeTab) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
            
            tabPanes.forEach(pane => {
                if (pane.id === activeTab + '-tab') {
                    pane.classList.add('active');
                } else {
                    pane.classList.remove('active');
                }
            });
            
            // Handle tab clicks
            tabBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Update URL without reload
                    const url = new URL(window.location);
                    url.searchParams.set('tab', tabId);
                    window.history.pushState({}, '', url);
                    
                    // Update active state
                    tabBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show correct tab pane
                    tabPanes.forEach(pane => {
                        pane.classList.remove('active');
                        if (pane.id === tabId + '-tab') {
                            pane.classList.add('active');
                        }
                    });
                });
            });
            
            // Handle browser back/forward
            window.addEventListener('popstate', function() {
                const urlParams = new URLSearchParams(window.location.search);
                const activeTab = urlParams.get('tab') || 'overview';
                
                tabBtns.forEach(btn => {
                    if (btn.getAttribute('data-tab') === activeTab) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });
                
                tabPanes.forEach(pane => {
                    if (pane.id === activeTab + '-tab') {
                        pane.classList.add('active');
                    } else {
                        pane.classList.remove('active');
                    }
                });
            });
            
            // Animate stats cards on scroll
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
            
            // Observe stat cards
            document.querySelectorAll('.admin-stat-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
            
            // Book card hover effects
            document.querySelectorAll('.book-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-5px) scale(1)';
                });
            });
        });
        
        // Color classes for icons
        const style = document.createElement('style');
        style.textContent = `
            .bg-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
            .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
            .bg-emerald { background: linear-gradient(135deg, #10b981, #059669); }
            .bg-orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>

<?php
function getInitials($name) {
    $words = explode(' ', $name);
    $initials = '';
    foreach ($words as $word) {
        if (!empty($word)) {
            $initials .= strtoupper($word[0]);
        }
    }
    return $initials;
}
?>