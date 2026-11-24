<style>
/* ==========================================================================
   Apricode Agency Design System - Full-Width Editorial Navbar
   Dominant Palette: #B9E4E8 (Soft Aqua Cyan) & #EEEEEE (Platinum Surface)
   ========================================================================== */
:root {
    --apri-nav-bg: transparent;
    --apri-nav-scrolled: rgba(238, 238, 238, 0.96);
    --apri-aqua: #B9E4E8;
    --apri-aqua-light: #E0F5F7;
    --apri-periwinkle: #B9E4E8;
    --apri-periwinkle-light: #E0F5F7;
    --apri-cream: #EEEEEE;
    --apri-cream-bg: #EEEEEE;
    --apri-ink: #111625;
    --apri-ink-muted: #4B5568;
    --apri-border: #B9E4E8;
    --apri-border-subtle: rgba(185, 228, 232, 0.65);
    --apri-gradient-btn: linear-gradient(135deg, #B9E4E8 0%, #EEEEEE 100%);
    --apri-nav-trans: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

.apri-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1200;
    padding: 24px 48px;
    background: transparent;
    transition: var(--apri-nav-trans);
}

.apri-header.scrolled {
    padding: 14px 48px;
    background: var(--apri-nav-scrolled);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1.5px solid var(--apri-border-subtle);
    box-shadow: 0 10px 30px -5px rgba(185, 228, 232, 0.45);
}

.apri-nav-inner {
    max-width: 1560px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
}

/* Brand Logo (Apricode style: Icon Glyph + Clean Modern Text) */
.apri-brand-wrap {
    display: flex;
    align-items: center;
}

.apri-logo-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: var(--apri-ink);
    transition: opacity 0.25s ease;
}

.apri-logo-link:hover {
    opacity: 0.9;
}

.apri-logo-glyph {
    font-size: 1.15rem;
    color: #236B73;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    filter: drop-shadow(0 2px 6px rgba(185, 228, 232, 0.6));
}

.apri-logo-mark {
    height: 65px;
    max-height: 56px;
    width: auto;
    object-fit: contain;
    filter: drop-shadow(0 2px 6px rgba(185, 228, 232, 0.5));
    transition: transform 0.3s ease;
}

.apri-logo-link:hover .apri-logo-mark {
    transform: scale(1.04);
}

.apri-brand-text {
    font-size: 1.08rem;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--apri-ink);
    font-family: "Montserrat", sans-serif;
    display: flex;
    align-items: center;
    gap: 8px;
}

.apri-brand-sub {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    padding: 3px 8px;
    border-radius: 9999px;
    background: var(--apri-cream);
    border: 1px solid var(--apri-border);
    color: #4F5CA8;
}

/* Nav Links Right (Apricode style: Clean text links + outline pill button) */
.apri-nav-right {
    display: flex;
    align-items: center;
    gap: 36px;
}

.apri-nav-links {
    display: flex;
    align-items: center;
    gap: 32px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.apri-nav-item {
    position: relative;
}

.apri-nav-link {
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--apri-ink-muted);
    text-decoration: none;
    letter-spacing: 0.3px;
    transition: color 0.25s ease;
    padding: 6px 2px;
    position: relative;
}

.apri-nav-link::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: #236B73;
    transition: width 0.3s ease;
    border-radius: 2px;
}

.apri-nav-link:hover {
    color: var(--apri-ink);
}

.apri-nav-link:hover::after,
.apri-nav-link.active::after {
    width: 100%;
}

.apri-nav-link.active {
    color: var(--apri-ink);
    font-weight: 700;
}

/* Apricode Signature Outlined Pill Button */
.apri-outline-pill-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 24px;
    border-radius: 9999px;
    border: 1.5px solid var(--apri-ink);
    background: transparent;
    color: var(--apri-ink) !important;
    font-size: 0.92rem;
    font-weight: 700;
    letter-spacing: 0.4px;
    text-decoration: none;
    transition: var(--apri-nav-trans);
    cursor: pointer;
}

.apri-outline-pill-btn:hover {
    background: var(--apri-ink);
    color: var(--apri-cream) !important;
    box-shadow: 0 4px 18px rgba(20, 23, 38, 0.25);
    transform: translateY(-1px);
}

.apri-portal-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--apri-ink);
    background: var(--apri-cream);
    border: 1.5px solid var(--apri-border);
    padding: 6px 16px;
    border-radius: 9999px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(185, 228, 232, 0.35);
    transition: var(--apri-nav-trans);
}

.apri-portal-link:hover {
    background: var(--apri-aqua);
    border-color: #7DC4CA;
    color: var(--apri-ink);
    box-shadow: 0 6px 18px rgba(185, 228, 232, 0.55);
}

/* Mobile Toggle Hamburger */
.apri-mobile-toggle {
    display: none;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #FFFFFF;
    border: 1.5px solid var(--apri-border);
    cursor: pointer;
    padding: 10px;
    transition: var(--apri-nav-trans);
}

.apri-mobile-toggle span {
    display: block;
    width: 100%;
    height: 2px;
    background: var(--apri-ink);
    border-radius: 2px;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.apri-mobile-toggle.active span:nth-child(1) {
    transform: translateY(7px) rotate(45deg);
}

.apri-mobile-toggle.active span:nth-child(2) {
    opacity: 0;
}

.apri-mobile-toggle.active span:nth-child(3) {
    transform: translateY(-7px) rotate(-45deg);
}

/* Responsive Drawer */
@media (max-width: 1024px) {
    .apri-header {
        padding: 18px 24px;
    }
    
    .apri-header.scrolled {
        padding: 14px 24px;
    }

    .apri-nav-right {
        gap: 20px;
    }

    .apri-nav-links {
        gap: 20px;
    }
}

@media (max-width: 900px) {
    .apri-mobile-toggle {
        display: flex;
    }

    .apri-nav-right {
        position: fixed;
        top: 76px;
        left: 16px;
        right: 16px;
        background: #FFFFFF;
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 2px solid var(--apri-border);
        border-radius: 24px;
        flex-direction: column;
        padding: 28px 20px;
        gap: 16px;
        box-shadow: 0 20px 50px rgba(185, 228, 232, 0.6), 0 5px 20px rgba(0, 0, 0, 0.08);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-15px);
        transition: var(--apri-nav-trans);
        pointer-events: none;
    }

    .apri-nav-right.open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        pointer-events: auto;
    }

    .apri-nav-links {
        flex-direction: column;
        width: 100%;
        gap: 12px;
        text-align: center;
    }

    .apri-nav-link {
        font-size: 1.05rem;
        display: block;
        padding: 10px;
        color: var(--apri-ink);
    }

    .apri-outline-pill-btn,
    .apri-portal-link {
        width: 100%;
        justify-content: center;
        padding: 12px 24px;
    }
}

/* ==========================================================================
   Universal Client Portal Modal (#EEEEEE & #B9E4E8)
   ========================================================================== */
.modal-overlay,
.apri-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(17, 22, 37, 0.6);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    z-index: 2500;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
}

.modal-overlay.active,
.apri-modal-overlay.active {
    display: block;
    opacity: 1;
    pointer-events: auto;
}

.login-modal,
.apri-login-modal {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.92);
    /* background: #FFFFFF; */
    border: 2px solid var(--apri-border);
    padding: 36px 32px;
    border-radius: 28px;
    /* box-shadow: 0 25px 60px rgba(185, 228, 232, 0.65), 0 5px 20px rgba(0, 0, 0, 0.1); */
    z-index: 2501;
    width: 90%;
    max-width: 440px;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    color: var(--apri-ink);
}

.login-modal.active,
.apri-login-modal.active {
    transform: translate(-50%, -50%) scale(1);
}

.modal-header,
.apri-modal-header {
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    margin-bottom: 24px;
    border-bottom: 1.5px solid var(--apri-border);
    padding-bottom: 16px;
}

.modal-header h2,
.apri-modal-header h2 {
    font-size: 1.35rem;
    font-weight: 800;
    color: white;
    text-align: center;
    margin: 0;
    font-family: "Montserrat", sans-serif;
}

.close-modal,
.apri-close-modal {
    position: absolute;
    right: 0;
    background: var(--apri-cream);
    border: 1.5px solid var(--apri-border);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: var(--apri-ink);
    font-size: 1rem;
    transition: var(--apri-nav-trans);
}

.close-modal:hover,
.apri-close-modal:hover {
    background: var(--apri-aqua);
    color: var(--apri-ink);
    transform: rotate(90deg);
}

.login-options,
.apri-login-options {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.login-option,
.apri-login-option {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 18px 20px;
    border-radius: 20px;
    background: #FFFFFF;
    border: 1.5px solid var(--apri-border);
    text-decoration: none;
    color: var(--apri-ink);
    box-shadow: 0 4px 15px rgba(185, 228, 232, 0.25);
    transition: var(--apri-nav-trans);
}

.login-option:hover,
.apri-login-option:hover {
    background: var(--apri-cream);
    border-color: #7DC4CA;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(185, 228, 232, 0.5);
    color: var(--apri-ink);
}

.login-option i,
.apri-login-option i {
    font-size: 1.6rem;
    color: #236B73;
    background: #E0F5F7;
    width: 50px;
    height: 50px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: var(--apri-nav-trans);
}

.login-option:hover i,
.apri-login-option:hover i {
    background: var(--apri-aqua);
    color: var(--apri-ink);
}

.option-title,
.apri-option-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--apri-ink);
    margin-bottom: 2px;
}

.option-description,
.apri-option-description {
    font-size: 0.86rem;
    color: var(--apri-ink-muted);
}
</style>

<header class="apri-header" id="mainHeader">
    <div class="apri-nav-inner">
        
        <!-- Left: Brand Logo (assets/logo.webp) -->
        <div class="apri-brand-wrap">
            <a href="./" class="apri-logo-link" aria-label="Liyas Gold Savings Home">
                <img src="./assets/logo.webp" alt="Liyas Gold Savings" class="apri-logo-mark">
            </a>
        </div>

        <!-- Right: Apricode Navigation Links + Outline Pill Button -->
        <?php $activePage = basename($_SERVER['PHP_SELF'] ?? ''); ?>
        <div class="apri-nav-right" id="navDrawer">
            <ul class="apri-nav-links">
                <li class="apri-nav-item">
                    <a href="./" class="apri-nav-link <?php echo ($activePage == 'index.php' || $activePage == 'index' || $activePage == '') ? 'active' : ''; ?>">Home</a>
                </li>
                <li class="apri-nav-item">
                    <a href="./about.php" class="apri-nav-link <?php echo ($activePage == 'about.php') ? 'active' : ''; ?>">About</a>
                </li>
                <li class="apri-nav-item">
                    <a href="./#gallery" class="apri-nav-link">Milestones</a>
                </li>
                <li class="apri-nav-item">
                    <a href="./career.php" class="apri-nav-link <?php echo ($activePage == 'career.php') ? 'active' : ''; ?>">Careers</a>
                </li>
                <li class="apri-nav-item">
                    <a href="javascript:void(0)" onclick="openLoginModal()" class="apri-portal-link">
                        <i class="far fa-user-circle"></i>
                        <span>Portal</span>
                    </a>
                </li>
            </ul>

            <!-- Apricode Signature Outlined Pill Button -->
            <a href="<?php echo ($activePage == 'index.php' || $activePage == 'index' || $activePage == '') ? '#contact' : './#contact'; ?>" class="apri-outline-pill-btn" aria-label="Contact Us">
                <span>Contact</span>
            </a>
        </div>

        <!-- Mobile Toggle Hamburger -->
        <button class="apri-mobile-toggle" aria-label="Toggle Navigation Menu" onclick="toggleApricodeMenu()">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>
</header>

<!-- Universal Portal Modal -->
<div class="modal-overlay apri-modal-overlay" id="loginModal">
    <div class="login-modal apri-login-modal">
        <div class="modal-header apri-modal-header">
            <h2>Choose Portal</h2>
            <button class="close-modal apri-close-modal" onclick="closeLoginModal()" aria-label="Close Modal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="login-options apri-login-options">
            <a href="<?php echo (strpos($_SERVER['PHP_SELF'] ?? '', '/landing') !== false) ? '../customer/' : './customer/'; ?>" class="login-option apri-login-option">
                <i class="fas fa-user-circle"></i>
                <div class="option-content">
                    <div class="option-title apri-option-title">Customer Portal</div>
                    <!-- <div class="option-description apri-option-description">Access your investment & savings dashboard</div> -->
                </div>
            </a>
            <a href="<?php echo (strpos($_SERVER['PHP_SELF'] ?? '', '/landing') !== false) ? '../promoter/' : './promoter/'; ?>" class="login-option apri-login-option">
                <i class="fas fa-user-tie"></i>
                <div class="option-content">
                    <div class="option-title apri-option-title">Promoter Portal</div>
                    <!-- <div class="option-description apri-option-description">Manage network performance & incentives</div> -->
                </div>
            </a>
        </div>
    </div>
</div>

<script>
    function toggleApricodeMenu() {
        const toggle = document.querySelector('.apri-mobile-toggle');
        const drawer = document.getElementById('navDrawer');
        if (toggle && drawer) {
            toggle.classList.toggle('active');
            drawer.classList.toggle('open');
        }
    }

    // Close menu on link click (mobile)
    document.querySelectorAll('.apri-nav-link, .apri-outline-pill-btn, .apri-portal-link').forEach(item => {
        item.addEventListener('click', () => {
            const toggle = document.querySelector('.apri-mobile-toggle');
            const drawer = document.getElementById('navDrawer');
            if (toggle && drawer && drawer.classList.contains('open')) {
                toggle.classList.remove('active');
                drawer.classList.remove('open');
            }
        });
    });

    // Glass header on scroll
    window.addEventListener('scroll', function() {
        const header = document.getElementById('mainHeader');
        if (header) {
            if (window.scrollY > 20) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
    }, { passive: true });

    // Universal Portal Modal Handlers
    function openLoginModal() {
        const overlay = document.getElementById('loginModal');
        if (overlay) {
            overlay.style.display = 'block';
            setTimeout(() => {
                overlay.classList.add('active');
                const modal = overlay.querySelector('.login-modal, .apri-login-modal');
                if (modal) modal.classList.add('active');
            }, 10);
        }
    }

    function closeLoginModal() {
        const overlay = document.getElementById('loginModal');
        if (overlay) {
            overlay.classList.remove('active');
            const modal = overlay.querySelector('.login-modal, .apri-login-modal');
            if (modal) modal.classList.remove('active');
            setTimeout(() => {
                overlay.style.display = 'none';
            }, 300);
        }
    }

    document.getElementById('loginModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeLoginModal();
    });
</script>
