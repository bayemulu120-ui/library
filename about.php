<?php
session_start();
$page_title = "eLibrary - Development Team";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Main Content */
        .main-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Page Title */
        .page-title {
            text-align: center;
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            background: linear-gradient(90deg, #ff7e5f, #feb47b);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-transform: uppercase;
            letter-spacing: 3px;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #ff7e5f, #feb47b);
        }

        /* Team Section */
        .team-section {
            margin-bottom: 4rem;
            position: relative;
        }

        /* Slider Container */
        .slider-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            padding: 1rem 0;
            overflow: visible;
        }

        /* Developer Cards */
        .dev-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 126, 95, 0.2);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
            perspective: 1000px;
            box-shadow: 0 10px 30px rgba(255, 126, 95, 0.1);
        }

        .dev-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #ff7e5f, #feb47b);
            z-index: 2;
        }

        .dev-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(255, 126, 95, 0.4);
            box-shadow: 0 20px 40px rgba(255, 126, 95, 0.2);
        }

        /* Developer Image */
        .dev-image {
            position: relative;
            height: 280px;
            overflow: hidden;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }

        .dev-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .dev-card:hover .dev-image img {
            transform: scale(1.1);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to top, rgba(255, 126, 95, 0.3), transparent);
        }

        /* Developer Content */
        .dev-content {
            padding: 1.8rem;
            position: relative;
            z-index: 1;
        }

        .dev-content h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .dev-content .role {
            color: #feb47b;
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 1.2rem;
            display: inline-block;
            padding: 0.3rem 1rem;
            background: rgba(255, 126, 95, 0.15);
            border: 1px solid rgba(255, 126, 95, 0.3);
        }

        .contact {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
            color: #ccc;
            font-size: 0.95rem;
        }

        .contact i {
            color: #ff7e5f;
            font-size: 1.1rem;
        }

        /* Skills */
        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-bottom: 1.8rem;
        }

        .skills span {
            padding: 0.4rem 1rem;
            background: rgba(255, 126, 95, 0.1);
            color: #feb47b;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid rgba(255, 126, 95, 0.2);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .skills span:hover {
            background: rgba(255, 126, 95, 0.25);
            transform: translateY(-2px);
        }

        /* Social Links */
        .social-links {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .social-links a::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #ff7e5f, #feb47b);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .social-links a:hover::before {
            opacity: 1;
        }

        .social-links a i {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .social-links a:hover i {
            transform: scale(1.2);
        }

        .social-links a.github:hover {
            color: #fff;
        }

        .social-links a.linkedin:hover {
            color: #fff;
        }

        .social-links a.email:hover {
            color: #fff;
        }

        /* Tooltip */
        .social-links a[data-tooltip] {
            position: relative;
        }

        .social-links a[data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: #ff7e5f;
            color: white;
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            margin-bottom: 10px;
        }

        .social-links a[data-tooltip]:hover::after {
            opacity: 1;
            visibility: visible;
            margin-bottom: 5px;
        }

        /* Team Stats */
        .team-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
            padding: 3rem 2rem;
            background: rgba(255, 126, 95, 0.05);
            border: 1px solid rgba(255, 126, 95, 0.1);
            position: relative;
            overflow: hidden;
        }

        .team-stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #ff7e5f, #feb47b);
        }

        .stat-item {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(90deg, #ff7e5f, #feb47b);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1;
            margin-bottom: 0.8rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #ccc;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Background Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 126, 95, 0.1);
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-1000px) rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .slider-container {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }

            .page-title {
                font-size: 2.5rem;
            }

            .slider-container {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }

            .dev-image {
                height: 240px;
            }

            .dev-content h3 {
                font-size: 1.5rem;
            }

            .stat-number {
                font-size: 2.8rem;
            }

            .team-stats {
                grid-template-columns: repeat(2, 1fr);
                padding: 2rem 1rem;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 2rem;
            }

            .slider-container {
                grid-template-columns: 1fr;
            }

            .team-stats {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .dev-content {
                padding: 1.2rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 126, 95, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #ff7e5f, #feb47b);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #feb47b, #ff7e5f);
        }

        /* Loading Animation */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        .loading {
            background: linear-gradient(90deg, #2a2a3e 25%, #33334e 50%, #2a2a3e 75%);
            background-size: 1000px 100%;
            animation: shimmer 2s infinite linear;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <!-- Background Particles -->
    <div class="particles" id="particles"></div>

    <main class="main-content">
        <section class="team-section">
            <h2 class="page-title">Development Team</h2>
            <div class="slider-container">
                <!-- Developer 1 -->
                <div class="dev-card">
                    <div class="dev-image">
                        <img src="./img/mulu.jpg" alt="muluken gashaw" width="320" height="280" onerror="this.src='https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=500&fit=crop&auto=format'">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="dev-content">
                        <h3>muluken gashaw</h3>
                        <p class="role">Project Lead</p>
                        <div class="contact">
                            <i class="fas fa-envelope"></i>
                            <span>mulukengashaw21@email.com</span>
                        </div>
                        <div class="skills">
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>System Design</span>
                        </div>
                        <div class="social-links">
                            <a href="#" class="github" data-tooltip="GitHub"><i class="fab fa-github"></i></a>
                            <a href="#" class="linkedin" data-tooltip="LinkedIn"><i class="fab fa-linkedin"></i></a>
                            <a href="mailto:samuel@libraflow.dev" class="email" data-tooltip="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Developer 2 -->
                <div class="dev-card">
                    <div class="dev-image">
                        <img src="./img/mulul.jpg" alt="Muluken Gashaw" width="320" height="280" onerror="this.src='https://images.unsplash.com/photo-1494790108755-2616b612b786?w=400&h=500&fit=crop&auto=format'">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="dev-content">
                        <h3>Muluken Gashaw</h3>
                        <p class="role">Frontend Architect</p>
                        <div class="contact">
                            <i class="fas fa-envelope"></i>
                            <span>muluken@libraflow.dev</span>
                        </div>
                        <div class="skills">
                            <span>React</span>
                            <span>CSS3</span>
                            <span>JavaScript</span>
                        </div>
                        <div class="social-links">
                            <a href="#" class="github" data-tooltip="GitHub"><i class="fab fa-github"></i></a>
                            <a href="#" class="linkedin" data-tooltip="LinkedIn"><i class="fab fa-linkedin"></i></a>
                            <a href="mailto:muluken@libraflow.dev" class="email" data-tooltip="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Developer 3 -->
                <div class="dev-card">
                    <div class="dev-image">
                        <img src="./img/bet.jpg" alt="Bethelhem Teklu" width="320" height="280" onerror="this.src='https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=500&fit=crop&auto=format'">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="dev-content">
                        <h3>Bethelhem Teklu</h3>
                        <p class="role">Backend Developer</p>
                        <div class="contact">
                            <i class="fas fa-envelope"></i>
                            <span>bethelhem@libraflow.dev</span>
                        </div>
                        <div class="skills">
                            <span>Node.js</span>
                            <span>Python</span>
                            <span>API Design</span>
                        </div>
                        <div class="social-links">
                            <a href="#" class="github" data-tooltip="GitHub"><i class="fab fa-github"></i></a>
                            <a href="#" class="linkedin" data-tooltip="LinkedIn"><i class="fab fa-linkedin"></i></a>
                            <a href="mailto:bethelhem@libraflow.dev" class="email" data-tooltip="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Developer 4 -->
                <div class="dev-card">
                    <div class="dev-image">
                        <img src="./img/fev.jpg" alt="Fevronia Tadesse" width="320" height="280" onerror="this.src='https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&h=500&fit=crop&auto=format'">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="dev-content">
                        <h3>Fevronia Tadesse</h3>
                        <p class="role">Full Stack Developer</p>
                        <div class="contact">
                            <i class="fas fa-envelope"></i>
                            <span>fevronia@libraflow.dev</span>
                        </div>
                        <div class="skills">
                            <span>MERN</span>
                            <span>PHP</span>
                            <span>DevOps</span>
                        </div>
                        <div class="social-links">
                            <a href="#" class="github" data-tooltip="GitHub"><i class="fab fa-github"></i></a>
                            <a href="#" class="linkedin" data-tooltip="LinkedIn"><i class="fab fa-linkedin"></i></a>
                            <a href="mailto:fevronia@libraflow.dev" class="email" data-tooltip="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Developer 5 -->
                <div class="dev-card">
                    <div class="dev-image">
                        <img src="./img/yesh.jpg" alt="Eyuel Daniel" width="320" height="280" onerror="this.src='https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?w=400&h=500&fit=crop&auto=format'">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="dev-content">
                        <h3>Eyuel Daniel</h3>
                        <p class="role">UI/UX Designer</p>
                        <div class="contact">
                            <i class="fas fa-envelope"></i>
                            <span>eyuel@libraflow.dev</span>
                        </div>
                        <div class="skills">
                            <span>Figma</span>
                            <span>Adobe XD</span>
                            <span>Prototyping</span>
                        </div>
                        <div class="social-links">
                            <a href="#" class="github" data-tooltip="GitHub"><i class="fab fa-github"></i></a>
                            <a href="#" class="linkedin" data-tooltip="LinkedIn"><i class="fab fa-linkedin"></i></a>
                            <a href="mailto:eyuel@libraflow.dev" class="email" data-tooltip="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Developer 6 -->
                <div class="dev-card">
                    <div class="dev-image">
                        <img src="./img/arse.jpg" alt="Michael Carter" width="320" height="280" onerror="this.src='https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=500&fit=crop&auto=format'">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="dev-content">
                        <h3>Michael Carter</h3>
                        <p class="role">Database Architect</p>
                        <div class="contact">
                            <i class="fas fa-envelope"></i>
                            <span>michael@libraflow.dev</span>
                        </div>
                        <div class="skills">
                            <span>MySQL</span>
                            <span>MongoDB</span>
                            <span>Optimization</span>
                        </div>
                        <div class="social-links">
                            <a href="#" class="github" data-tooltip="GitHub"><i class="fab fa-github"></i></a>
                            <a href="#" class="linkedin" data-tooltip="LinkedIn"><i class="fab fa-linkedin"></i></a>
                            <a href="mailto:michael@libraflow.dev" class="email" data-tooltip="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Stats -->
        <div class="team-stats">
            <div class="stat-item">
                <div class="stat-number">6</div>
                <div class="stat-label">Dedicated Developers</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">Successful Projects</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">5+</div>
                <div class="stat-label">Years Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Passion & Dedication</div>
            </div>
        </div>
    </main>

    <script>
        // Create floating particles
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random size
                const size = Math.random() * 100 + 20;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Random position
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                
                // Random opacity
                particle.style.opacity = Math.random() * 0.2 + 0.05;
                
                // Random animation
                const duration = Math.random() * 20 + 15;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                
                particlesContainer.appendChild(particle);
            }

            // Developer card hover effects
            const devCards = document.querySelectorAll('.dev-card');
            devCards.forEach(card => {
                card.addEventListener('mouseenter', function(e) {
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    this.style.setProperty('--mouse-x', `${x}px`);
                    this.style.setProperty('--mouse-y', `${y}px`);
                });
            });

            // Add keyboard navigation for slider
            let currentFocus = 0;
            const cards = Array.from(document.querySelectorAll('.dev-card'));
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    currentFocus = (currentFocus + 1) % cards.length;
                    cards[currentFocus].focus();
                    cards[currentFocus].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    currentFocus = (currentFocus - 1 + cards.length) % cards.length;
                    cards[currentFocus].focus();
                    cards[currentFocus].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            // Make cards focusable
            cards.forEach((card, index) => {
                card.setAttribute('tabindex', '0');
                card.addEventListener('focus', function() {
                    currentFocus = index;
                });
            });
        });

        // Smooth hover animation
        const style = document.createElement('style');
        style.textContent = `
            .dev-card {
                --mouse-x: 0px;
                --mouse-y: 0px;
            }
            
            .dev-card:hover::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: radial-gradient(
                    600px circle at var(--mouse-x) var(--mouse-y),
                    rgba(255, 126, 95, 0.1),
                    transparent 40%
                );
                pointer-events: none;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>