<?php
include 'config.php';
$current_page = basename($_SERVER['PHP_SELF']);

// Get user info if logged in
$user_name = "Guest";
$user_role = "guest";
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT name, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user_data = $result->fetch_assoc()) {
        $user_name = $user_data['name'];
        $user_role = $user_data['role'];
    }
    $stmt->close();
}
?>
<header class="header compact">
    <div class="header-content">
        <!-- Left: Logo and Main Navigation -->
        <div class="header-left">
            <a href="index.php" class="logo">
                <img style="width:45px" src="./img/library.png" alt="">
                <span class="logo-text">eLib</span>
            </a>
            
            <nav class="main-nav">
                <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                    <img style="width: 20px;"  src="./img/home.png">
                    <span>Home</span>
                </a>
                
                <a href="catalog.php" class="nav-link <?php echo $current_page == 'catalog.php' ? 'active' : ''; ?>">
                   <img style="width: 20px;"  src="./img/book.png">
                    <span>Books</span>
                </a>
                
                <?php if (isset($user_id)): ?>
                    <a href="user-dashboard.php" class="nav-link <?php echo $current_page == 'user-dashboard.php' ? 'active' : ''; ?>">
                       <img style="width: 20px;"  src="./img/dashboard.png">
                        <span>Dashboard</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
        
        <!-- Right: User Actions -->
        <div class="header-right">
            <!-- Quick Actions -->
            <div class="quick-actions">
                <button class="icon-btn" title="Search" onclick="document.getElementById('search-input')?.focus()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
                
                <?php if (isset($user_id)): ?>
                    <a href="edituser.php?id=<?php echo (int)$user_id; ?>" class="icon-btn" title="Edit Profile">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                        </svg>
                    </a>
                    
                    <?php if ($user_role === 'admin'): ?>
                        <a href="admin-dashboard.php" class="icon-btn admin" title="Admin Panel">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                            </svg>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            
            <!-- User Profile (Compact) -->
            <div class="user-profile-compact" onclick="toggleUserMenu()">
                <div class="user-avatar-small">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?php echo urlencode($user_name); ?>" 
                         alt="<?php echo htmlspecialchars($user_name); ?>">
                </div>
                <div class="user-info-small">
                    <span class="user-name-small"><?php echo htmlspecialchars($user_name); ?></span>
                    <span class="user-role-small"><?php echo ucfirst($user_role); ?></span>
                </div>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="dropdown-icon">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>
        </div>
    </div>
    
    <!-- User Menu Dropdown -->
    <div class="user-menu" id="user-menu">
        <div class="user-menu-header">
            <div class="user-avatar-menu">
                <img src="./img/home.png<?php echo urlencode($user_name); ?>" 
                     alt="<?php echo htmlspecialchars($user_name); ?>">
            </div>
            <div>
                <h4><?php echo htmlspecialchars($user_name); ?></h4>
                <p><?php echo ucfirst($user_role); ?></p>
            </div>
        </div>
        
        <div class="menu-items">
            <a href="index.php" class="menu-item">
                <img style="width: 20px;"  src="./img/home.png">
                 
                <span>Home</span>
            </a>
            
            <a href="catalog.php" class="menu-item">
                 <img style="width: 20px;"  src="./img/book.png">
                <span>Book Catalog</span>
            </a>
            
            <a href="about.php" class="menu-item">
                 <img style="width:15px" src="./img/profile.png" alt="">
                <span>About</span>
            </a>
            
            <?php if (isset($user_id)): ?>
                <div class="menu-divider"></div>
                
                <a href="edituser.php?id=<?php echo (int)$user_id; ?>" class="menu-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                    </svg>
                    <span>Edit Profile</span>
                </a>
                
                <a href="user-dashboard.php" class="menu-item">
                      <img style="width: 20px;"  src="./img/dashboard.png">
                    <span>My Dashboard</span>
                </a>
                
                <?php if ($user_role === 'admin'): ?>
                    <a href="admin-dashboard.php" class="menu-item admin">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                        </svg>
                        <span>Admin Panel</span>
                    </a>
                <?php endif; ?>
                
                <div class="menu-divider"></div>
                
                <a href="logout.php" class="menu-item logout">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Logout</span>
                </a>
            <?php else: ?>
                <div class="menu-divider"></div>
                
                <a href="auth.php" class="menu-item">
                     <img style="width: 20px;"  src="./img/login.png">
                    <span>Login / Register</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Search Bar (Hidden by default) -->


<style>
/* Compact Header Styles */
.header.compact {
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
    padding: 0.5rem 1rem;
    height: 60px;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 100%;
    max-width: 1400px;
    margin: 0 auto;
}

/* Left Section */
.header-left {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.logo {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    color: #1e40af;
    font-weight: 700;
    font-size: 1.2rem;
}

.logo svg {
    color: #1e40af;
}

.main-nav {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    text-decoration: none;
    color: #4b5563;
    font-size: 0.9rem;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.nav-link:hover {
    background: #f3f4f6;
    color: #1f2937;
}

.nav-link.active {
    background: #eff6ff;
    color: #1e40af;
    font-weight: 500;
}

/* Right Section */
.header-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.quick-actions {
    display: flex;
    gap: 0.25rem;
    align-items: center;
}

.icon-btn {
    width: 36px;
    height: 36px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    border: 1px solid transparent;
    color: #6b7280;
    cursor: pointer;
    transition: all 0.2s ease;
}

.icon-btn:hover {
    background: #f3f4f6;
    color: #374151;
}

.icon-btn.admin {
    color: #8b5cf6;
}

.icon-btn.admin:hover {
    background: #f5f3ff;
    color: #7c3aed;
}

/* Compact User Profile */
.user-profile-compact {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.25rem 0.5rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    min-width: 120px;
    border: 1px solid transparent;
}

.user-profile-compact:hover {
    background: #f3f4f6;
}

.user-avatar-small {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    overflow: hidden;
    flex-shrink: 0;
}

.user-avatar-small img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-info-small {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-width: 0;
}

.user-name-small {
    font-size: 0.85rem;
    font-weight: 500;
    color: #1f2937;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-role-small {
    font-size: 0.75rem;
    color: #6b7280;
}

.dropdown-icon {
    flex-shrink: 0;
    opacity: 0.5;
    transition: transform 0.2s ease;
}

/* User Menu */
.user-menu {
    position: absolute;
    top: calc(100% + 5px);
    right: 1rem;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    width: 280px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.2s ease;
    z-index: 1000;
    border: 1px solid #e5e7eb;
}

.user-menu.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-menu-header {
    padding: 1rem;
    display: flex;
    gap: 1rem;
    align-items: center;
    border-bottom: 1px solid #f3f4f6;
}

.user-avatar-menu {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.user-avatar-menu img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-menu-header h4 {
    margin: 0;
    font-size: 0.95rem;
    color: #1f2937;
    font-weight: 600;
}

.user-menu-header p {
    margin: 0.25rem 0 0;
    font-size: 0.8rem;
    color: #6b7280;
}

.menu-items {
    padding: 0.5rem;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    text-decoration: none;
    color: #4b5563;
    border-radius: 6px;
    transition: all 0.2s ease;
    font-size: 0.9rem;
}

.menu-item:hover {
    background: #f3f4f6;
    color: #1f2937;
}

.menu-item.admin {
    color: #8b5cf6;
}

.menu-item.admin:hover {
    background: #f5f3ff;
}

.menu-item.logout {
    color: #dc2626;
}

.menu-item.logout:hover {
    background: #fef2f2;
}

.menu-divider {
    height: 1px;
    background: #f3f4f6;
    margin: 0.5rem;
}

/* Search Overlay */
.search-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(8px);
    z-index: 1000;
    padding: 1rem;
    display: none;
    border-bottom: 1px solid #e5e7eb;
}

.search-overlay.show {
    display: block;
    animation: slideDown 0.2s ease;
}

@keyframes slideDown {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.search-container {
    max-width: 600px;
    margin: 0 auto;
}

.search-bar {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 0.5rem 1rem;
}

.search-bar:focus-within {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-bar input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 1rem;
    color: #1f2937;
    padding: 0.5rem 0;
}

.search-bar input:focus {
    outline: none;
}

.search-bar svg {
    color: #9ca3af;
}

.search-close {
    background: transparent;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.search-close:hover {
    background: #f3f4f6;
    color: #374151;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .header.compact {
        padding: 0.5rem;
    }
    
    .header-left {
        gap: 0.5rem;
    }
    
    .logo-text {
        display: none;
    }
    
    .main-nav {
        gap: 0.25rem;
    }
    
    .nav-link span {
        display: none;
    }
    
    .nav-link {
        padding: 0.5rem;
    }
    
    .user-name-small {
        display: none;
    }
    
    .user-profile-compact {
        min-width: auto;
        padding: 0.25rem;
    }
    
    .user-menu {
        right: 0.5rem;
        left: 0.5rem;
        width: auto;
    }
}

@media (min-width: 769px) {
    .header.compact {
        padding: 0.5rem 1.5rem;
    }
}

/* Focus styles */
.nav-link:focus,
.icon-btn:focus,
.user-profile-compact:focus,
.search-bar input:focus {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}

/* Active state for user menu */
.user-profile-compact.active {
    background: #eff6ff;
    border-color: #dbeafe;
}

.user-profile-compact.active .dropdown-icon {
    transform: rotate(180deg);
    opacity: 1;
}
</style>

<script>
// Toggle user menu
function toggleUserMenu() {
    const menu = document.getElementById('user-menu');
    const profile = document.querySelector('.user-profile-compact');
    menu.classList.toggle('show');
    profile.classList.toggle('active');
}

// Close user menu when clicking outside
document.addEventListener('click', function(e) {
    const menu = document.getElementById('user-menu');
    const profile = document.querySelector('.user-profile-compact');
    
    if (!e.target.closest('.user-profile-compact') && !e.target.closest('#user-menu')) {
        menu.classList.remove('show');
        profile.classList.remove('active');
    }
});

// Close user menu on escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const menu = document.getElementById('user-menu');
        const profile = document.querySelector('.user-profile-compact');
        menu.classList.remove('show');
        profile.classList.remove('active');
    }
});

// Search functionality
function openSearch() {
    const overlay = document.getElementById('search-overlay');
    const input = document.getElementById('search-input');
    overlay.classList.add('show');
    setTimeout(() => input.focus(), 100);
}

function closeSearch() {
    const overlay = document.getElementById('search-overlay');
    overlay.classList.remove('show');
}

// Listen for search shortcut (Ctrl+K or Cmd+K)
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        openSearch();
    }
    
    if (e.key === 'Escape') {
        closeSearch();
    }
});

// Close search when clicking outside
document.getElementById('search-overlay')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeSearch();
    }
});

// Mobile menu toggle (if needed)
document.querySelectorAll('.icon-btn[title="Search"]').forEach(btn => {
    btn.addEventListener('click', openSearch);
});

// Initialize active state based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = '<?php echo $current_page; ?>';
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href.includes(currentPage)) {
            link.classList.add('active');
        }
    });
});
</script>