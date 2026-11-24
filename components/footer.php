    <style>
        /* --- Apricode Agency Design System: Footer (#EEEEEE & #B9E4E8 Theme) --- */
        :root {
            --apri-cream-bg: #EEEEEE;
            --apri-cream: #EEEEEE;
            --apri-cream-dark: #E2E6E7;
            --apri-aqua: #B9E4E8;
            --apri-periwinkle: #B9E4E8;
            --apri-periwinkle-light: #E0F5F7;
            --apri-periwinkle-subtle: rgba(185, 228, 232, 0.35);
            --apri-ink: #111625;
            --apri-text-muted: #4B5568;
            --apri-border-subtle: #B9E4E8;
            --apri-gradient-btn: linear-gradient(135deg, #B9E4E8 0%, #EEEEEE 100%);
        }

        .apricode-footer {
            background: linear-gradient(180deg, #FFFFFF 0%, #EEEEEE 100%);
            color: var(--apri-ink);
            padding: 90px 0 35px;
            position: relative;
            overflow: hidden;
            border-top: 2px solid var(--apri-aqua);
            font-family: "Montserrat", -apple-system, BlinkMacSystemFont, sans-serif;
        }

        /* Top decorative accent bar */
        .apricode-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            max-width: 1200px;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, #B9E4E8 50%, transparent 100%);
            box-shadow: 0 0 25px rgba(185, 228, 232, 0.8);
        }

        /* Ambient background glow orb */
        .apricode-footer .ambient-orb {
            position: absolute;
            top: -120px;
            right: 10%;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(185, 228, 232, 0.35) 0%, transparent 70%);
            pointer-events: none;
        }

        .footer-container {
            max-width: 1560px;
            margin: 0 auto;
            padding: 0 48px;
            position: relative;
            z-index: 2;
        }

        .footer-main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 48px;
            margin-bottom: 60px;
        }

        /* Brand Column */
        .footer-brand-col {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .footer-logo {
            height: 44px;
            max-height: 48px;
            width: auto;
            align-self: flex-start;
            object-fit: contain;
            filter: drop-shadow(0 2px 8px rgba(185, 228, 232, 0.55));
        }

        .footer-tagline {
            color: var(--apri-text-muted);
            font-size: 0.95rem;
            line-height: 1.7;
            max-width: 380px;
            margin: 0;
        }

        /* Social Links */
        .footer-socials {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }

        .footer-social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1.5px solid var(--apri-aqua);
            color: var(--apri-ink);
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(185, 228, 232, 0.3);
        }

        .footer-social-btn:hover {
            background: var(--apri-gradient-btn);
            color: var(--apri-ink);
            border-color: #7DC4CA;
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(185, 228, 232, 0.6);
        }

        /* Section Headings */
        .footer-col-title {
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #1B494F;
            margin-bottom: 24px;
            position: relative;
            display: inline-block;
        }

        /* Links List */
        .footer-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-nav-item a {
            color: var(--apri-text-muted);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .footer-nav-item a .hover-arrow {
            opacity: 0;
            transform: translateX(-4px);
            transition: all 0.25s ease;
            color: #236B73;
            font-size: 0.75rem;
        }

        .footer-nav-item a:hover {
            color: var(--apri-ink);
            transform: translateX(4px);
        }

        .footer-nav-item a:hover .hover-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        /* Contact Details */
        .footer-contact-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .contact-entry {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            color: var(--apri-text-muted);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .contact-icon-box {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 8px;
            background: #FFFFFF;
            border: 1.5px solid var(--apri-aqua);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #236B73;
            font-size: 0.85rem;
            box-shadow: 0 2px 8px rgba(185, 228, 232, 0.35);
        }

        /* Bottom Bar */
        .footer-bottom-bar {
            padding-top: 30px;
            border-top: 1.5px solid var(--apri-border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .copyright-text {
            color: var(--apri-text-muted);
            font-size: 0.88rem;
            margin: 0;
        }

        .copyright-text .brand-glow {
            color: var(--apri-ink);
            font-weight: 700;
        }

        .bottom-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .bottom-links a {
            color: var(--apri-text-muted);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .bottom-links a:hover {
            color: #1B494F;
        }

        .back-to-top-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 9999px;
            background: #FFFFFF;
            border: 1.5px solid var(--apri-aqua);
            color: var(--apri-ink);
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(185, 228, 232, 0.25);
        }

        .back-to-top-pill:hover {
            background: var(--apri-aqua);
            border-color: #7DC4CA;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(185, 228, 232, 0.5);
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .footer-container {
                padding: 0 24px;
            }

            .footer-main-grid {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 640px) {
            .apricode-footer {
                padding: 60px 0 30px;
            }

            .footer-main-grid {
                grid-template-columns: 1fr;
                gap: 36px;
            }

            .footer-bottom-bar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <footer class="apricode-footer" id="contact">
        <div class="ambient-orb"></div>
        <div class="footer-container">
            <div class="footer-main-grid">
                
                <!-- Col 1: Brand & Bio -->
                <div class="footer-brand-col">
                    <img src="./assets/logo.webp" alt="Liyas Gold Savings Logo" class="footer-logo">
                    <p class="footer-tagline">
                        Building a diverse business ecosystem through innovation, quality and trust. Creating opportunities and lasting value across industries
                    </p>
                    <div class="footer-socials">
                        <a href="https://www.instagram.com/pro_gd_ventures_pvt/" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.youtube.com/@goldendream23" target="_blank" rel="noopener" class="footer-social-btn" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://linkedin.com/company/goldendream" target="_blank" rel="noopener" class="footer-social-btn" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Navigation -->
                <div>
                    <span class="footer-col-title">Navigation</span>
                    <ul class="footer-nav-list">
                        <li class="footer-nav-item"><a href="./"><i class="fas fa-chevron-right hover-arrow"></i> Home</a></li>
                        <li class="footer-nav-item"><a href="./about.php"><i class="fas fa-chevron-right hover-arrow"></i> About Us</a></li>
                        <li class="footer-nav-item"><a href="./#ventures"><i class="fas fa-chevron-right hover-arrow"></i> Ventures</a></li>
                        <li class="footer-nav-item"><a href="./#gallery"><i class="fas fa-chevron-right hover-arrow"></i> Gallery Showcase</a></li>
                        <li class="footer-nav-item"><a href="./career.php"><i class="fas fa-chevron-right hover-arrow"></i> Careers</a></li>
                        <li class="footer-nav-item"><a href="javascript:void(0)" onclick="openLoginModal()"><i class="fas fa-chevron-right hover-arrow"></i> Client Portal</a></li>
                    </ul>
                </div>

                <!-- Col 3: Ventures Portfolio -->
                <div>
                    <span class="footer-col-title">Our Ventures</span>
                    <ul class="footer-nav-list">
                        <li class="footer-nav-item"><a href="https://liyasgoldanddiamonds.com/" target="_blank"><i class="fas fa-chevron-right hover-arrow"></i> Gold & Diamonds</a></li>
                        <li class="footer-nav-item"><a href="./#ventures"><i class="fas fa-chevron-right hover-arrow"></i> Liyas International</a></li>
                        <li class="footer-nav-item"><a href="https://gdedutech.com/" target="_blank"><i class="fas fa-chevron-right hover-arrow"></i> GD Edu Tech</a></li>
                        <li class="footer-nav-item"><a href="https://thebrandweave.com/" target="_blank"><i class="fas fa-chevron-right hover-arrow"></i> The Brand Weave</a></li>
                        <li class="footer-nav-item"><a href="./#ventures"><i class="fas fa-chevron-right hover-arrow"></i> Liyas Builders</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact & Headquarters -->
                <div>
                    <span class="footer-col-title">Headquarters</span>
                    <div class="footer-contact-list">
                        <div class="contact-entry">
                            <div class="contact-icon-box"><i class="fas fa-map-marker-alt"></i></div>
                            <span>2-108/C-7, Ground Floor, Sri Mantame Complex, Near Soorya Infotech Park, Kurnadu Post, Mudipu Road, Bantwal - 574153</span>
                        </div>
                        <div class="contact-entry">
                            <div class="contact-icon-box"><i class="fas fa-phone-alt"></i></div>
                            <span>+91 99951 94472</span>
                        </div>
                        <div class="contact-entry">
                            <div class="contact-icon-box"><i class="fas fa-envelope"></i></div>
                            <span>liyasinternationalgd@gmail.com</span>
                        </div>
                        <div class="contact-entry">
                            <div class="contact-icon-box"><i class="fas fa-clock"></i></div>
                            <span>Mon - Sun: 9:30 AM - 6:00 PM</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom-bar">
                <p class="copyright-text">
                    &copy; <?php echo date('Y'); ?> <span class="brand-glow">Liyas International</span> &middot; All rights reserved.
                </p>
                <div class="bottom-links">
                    <a href="./about.php">Privacy & Compliance</a>
                    <a href="./about.php">Terms of Service</a>
                    <button class="back-to-top-pill" onclick="if(window.lenis){window.lenis.scrollTo(0, {duration: 0.9});}else{window.scrollTo({top: 0, behavior: 'smooth'});}" aria-label="Back to Top">
                        <span>Top</span>
                        <i class="fas fa-arrow-up"></i>
                    </button>
                </div>
            </div>

        </div>
    </footer>
