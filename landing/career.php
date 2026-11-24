<?php 
require_once(__DIR__ . '/../config/config.php');
require_once(__DIR__ . '/../config/email.php');

$successMessage = "";
$errorMessage = "";
$openings = [];

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Fetch active openings if database connected
    if ($conn) {
        $stmt = $conn->prepare("SELECT * FROM CareerOpenings WHERE Status = 'Active' ORDER BY CreatedAt DESC");
        $stmt->execute();
        $openings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Handle form submission
    if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_application'])) {
        $fullName = trim($_POST['fullName']);
        $email = trim($_POST['emailAddress']);
        $phone = trim($_POST['phoneNumber']);
        $targetPosition = trim($_POST['targetPosition']);
        $coverLetter = trim($_POST['coverLetter']);
        
        // Find opening ID if matched
        $openingID = null;
        if ($targetPosition !== 'Other' && $conn) {
            $stmt = $conn->prepare("SELECT OpeningID FROM CareerOpenings WHERE Title = ? LIMIT 1");
            $stmt->execute([$targetPosition]);
            $foundId = $stmt->fetchColumn();
            if ($foundId) {
                $openingID = $foundId;
            }
        }
        
        // Handle file upload
        if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Resume file upload is required.");
        }
        
        $file = $_FILES['resume'];
        $allowedExtensions = ['pdf', 'doc', 'docx'];
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileSize = $file['size'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            throw new Exception("Invalid file type. Only PDF and Word documents (.doc, .docx) are allowed.");
        }
        
        if ($fileSize > $maxSize) {
            throw new Exception("File size exceeds the 5MB limit.");
        }
        
        // Create directory if it doesn't exist
        $uploadDir = '../uploads/resumes/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Unique filename
        $fileName = 'resume_' . time() . '_' . uniqid() . '.' . $fileExtension;
        $uploadPath = $uploadDir . $fileName;
        
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception("Failed to save the uploaded file.");
        }
        
        $resumeURL = 'uploads/resumes/' . $fileName;
        
        // Insert into db if database connection is available
        if ($conn) {
            $insertStmt = $conn->prepare("INSERT INTO CareerApplications (OpeningID, FullName, Email, Phone, Position, CoverLetter, ResumeURL) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insertStmt->execute([$openingID, $fullName, $email, $phone, $targetPosition, $coverLetter, $resumeURL]);
        }
        
        // Send Confirmation Email
        $emailSubject = "Application Received - " . $targetPosition;
        $emailBody = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1.5px solid #B9E4E8; border-radius: 12px; background: #F8FAFA;'>
                <div style='text-align: center; margin-bottom: 20px;'>
                    <h2 style='color: #141726; margin: 0;'>Liyas Gold Savings</h2>
                    <p style='color: #525A77; font-size: 14px; margin: 5px 0 0 0;'>Careers & Opportunities</p>
                </div>
                <hr style='border: 0; border-top: 1px solid #B9E4E8; margin: 20px 0;'>
                <p>Dear <strong>" . htmlspecialchars($fullName) . "</strong>,</p>
                <p>Thank you for submitting your application for the <strong>" . htmlspecialchars($targetPosition) . "</strong> position at Liyas Gold Savings.</p>
                <p>We have successfully received your details and uploaded resume. Our talent team will review your qualifications and contact you if your profile aligns with our current requirements.</p>
                <p style='margin-top: 25px;'>Best regards,<br><strong>Talent Acquisition Team</strong><br>Liyas Gold Savings</p>
                <hr style='border: 0; border-top: 1px solid #B9E4E8; margin: 20px 0;'>
                <p style='font-size: 11px; color: #7982A3; text-align: center;'>This is an automated notification from Pro Gee Dee Ventures. Please do not reply directly to this message.</p>
            </div>
        ";
        
        try {
            sendSMTPMail($email, $emailSubject, $emailBody);
        } catch (Exception $mailEx) {
            error_log("Failed to send career application email to $email: " . $mailEx->getMessage());
        }
        
        $successMessage = "Thank you for your interest! Your application has been successfully submitted. Our talent acquisition team will review your profile and reach out shortly.";
        
    }
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers - Liyas Gold Savings & Pro Gee Dee Ventures</title>
    <link rel="icon" type="image/webp" href="./assets/logo.webp">
    <link rel="shortcut icon" type="image/webp" href="./assets/logo.webp">
    <link rel="apple-touch-icon" href="./assets/logo.webp">
    <meta name="description" content="Join the fast-growing team at Liyas Gold Savings. Explore exciting career opportunities in finance, tech, customer success, and strategic investments.">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- GSAP & Lenis Smooth Scroll -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
        /* ==========================================================================
           Apricode Agency Design System - Career Template (Light Ivory & Periwinkle)
           Dominant Color Palette: #B9E4E8 (Periwinkle) & #EEEEEE (Warm Cream)
           ========================================================================== */
        :root {
            --apri-cream-bg: #F8FAFA;
            --apri-cream: #EEEEEE;
            --apri-cream-dark: #E0E4E5;
            --apri-periwinkle: #B9E4E8;
            --apri-periwinkle-light: #E0F5F7;
            --apri-periwinkle-subtle: rgba(185, 228, 232, 0.28);
            --apri-ink: #141726;
            --apri-ink-deep: #0B0D17;
            --apri-text-muted: #525A77;
            --apri-text-subtle: #7982A3;
            --apri-card-bg: #FFFFFF;
            --apri-border: #B9E4E8;
            --apri-border-subtle: rgba(185, 228, 232, 0.55);
            --apri-border-hover: #7DC4CA;
            --apri-glow: 0 10px 30px rgba(185, 228, 232, 0.35);
            --apri-gradient-btn: linear-gradient(135deg, #B9E4E8 0%, #EEEEEE 100%);
            --apri-gradient-text: linear-gradient(135deg, #141726 0%, #3B4673 100%);
            --apri-radius-card: 28px;
            --apri-radius-pill: 9999px;
            --apri-transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: auto !important;
            overflow-x: hidden;
            overflow-y: auto !important;
        }

        html.lenis, html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }

        .lenis.lenis-stopped {
            overflow: visible !important;
        }

        .lenis.lenis-smooth iframe {
            pointer-events: none;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--apri-cream-bg);
            color: var(--apri-ink);
            line-height: 1.6;
            overflow-x: hidden;
            overflow-y: visible !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Ambient Cursor Follower */
        .apri-cursor-glow {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(185, 228, 232, 0.25) 0%, rgba(255, 242, 224, 0.25) 45%, transparent 70%);
            pointer-events: none !important;
            transform: translate3d(-50%, -50%, 0);
            z-index: 0;
            opacity: 0;
            will-change: transform;
        }

        /* Card visibility safety guarantee: NEVER blank */
        .benefit-card, .position-card, .apply-card, .apply-sculpture-card, .career-hero-content > * {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            will-change: transform;
        }

        .hero-headline-accent {
            background: linear-gradient(135deg, #141726 0%, #46517D 60%, #7DC4CA 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline;
        }

        .apri-pill-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 18px;
            border-radius: var(--apri-radius-pill);
            background: var(--apri-cream);
            border: 1.5px solid var(--apri-border);
            color: var(--apri-ink);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-family: 'JetBrains Mono', monospace;
            box-shadow: 0 4px 15px rgba(185, 228, 232, 0.25);
            margin-bottom: 20px;
        }

        .apri-pill-tag .pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #7DC4CA;
            box-shadow: 0 0 10px rgba(143, 157, 214, 0.7);
        }

        /* Apricode Signature Explore Cue */
        .apri-explore-cue {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 30px;
            padding: 8px 0;
            text-decoration: none;
            transition: var(--apri-transition);
        }

        .explore-text {
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--apri-ink);
            letter-spacing: 0.3px;
            position: relative;
        }

        .explore-text::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 100%;
            height: 1.5px;
            background: var(--apri-border);
            transition: width 0.3s ease;
        }

        .explore-line-pin {
            display: flex;
            align-items: center;
            position: relative;
            width: 55px;
            height: 16px;
        }

        .explore-line {
            width: 44px;
            height: 1.5px;
            background: var(--apri-ink);
            transition: width 0.35s ease;
        }

        .explore-pin {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #236B73;
            box-shadow: 0 0 10px rgba(79, 92, 168, 0.7);
            margin-left: -1px;
            transition: transform 0.35s ease;
        }

        .apri-explore-cue:hover .explore-line {
            width: 58px;
        }

        .apri-explore-cue:hover .explore-pin {
            transform: scale(1.3);
        }

        .btn-apri-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--apri-gradient-btn);
            color: var(--apri-ink) !important;
            font-size: 0.92rem;
            font-weight: 700;
            padding: 13px 30px;
            border-radius: var(--apri-radius-pill);
            text-decoration: none;
            border: 1.5px solid var(--apri-border);
            transition: var(--apri-transition);
            box-shadow: 0 4px 20px rgba(185, 228, 232, 0.4);
            cursor: pointer;
        }

        .btn-apri-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(185, 228, 232, 0.65);
            background: linear-gradient(135deg, #EEEEEE 0%, #B9E4E8 100%);
            border-color: var(--apri-border-hover);
        }

        /* Career Hero Section */
        .career-hero {
            position: relative;
            padding: 150px 0 90px;
            text-align: center;
            overflow: hidden;
            background: 
                radial-gradient(ellipse 70% 60% at 50% 20%, rgba(185, 228, 232, 0.45) 0%, transparent 75%),
                var(--apri-cream-bg);
        }

        .career-hero-content {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        .career-hero h1 {
            font-size: clamp(2.8rem, 5.5vw, 4.8rem);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -0.03em;
            color: var(--apri-ink);
            margin-bottom: 20px;
        }

        .career-hero p {
            color: var(--apri-text-muted);
            font-size: 1.15rem;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        /* Benefits Grid */
        .benefits-section {
            padding: 80px 0 100px;
            max-width: 1560px;
            margin: 0 auto;
            padding-inline: 48px;
        }

        .section-header {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 55px;
        }

        .section-header h2 {
            font-size: clamp(2.3rem, 4.2vw, 3.4rem);
            font-weight: 800;
            color: var(--apri-ink);
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }

        .section-header p {
            color: var(--apri-text-muted);
            font-size: 1.05rem;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .benefit-card {
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            border-radius: var(--apri-radius-card);
            padding: 42px 34px;
            transition: var(--apri-transition);
            box-shadow: 0 14px 40px -5px rgba(185, 228, 232, 0.35);
        }

        .benefit-card:hover {
            border-color: var(--apri-border-hover);
            transform: translateY(-8px);
            box-shadow: 0 22px 55px -5px rgba(185, 228, 232, 0.55);
        }

        .benefit-icon {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            background: var(--apri-cream);
            border: 1.5px solid var(--apri-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3B4673;
            font-size: 1.6rem;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(185, 228, 232, 0.25);
        }

        .benefit-card h3 {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--apri-ink);
            margin-bottom: 12px;
        }

        .benefit-card p {
            color: var(--apri-text-muted);
            font-size: 0.96rem;
            line-height: 1.7;
            margin: 0;
        }

        /* Open Positions Section */
        .positions-section {
            padding: 110px 0;
            border-top: 1.5px solid var(--apri-border);
            border-bottom: 1.5px solid var(--apri-border);
            background: var(--apri-cream);
        }

        .positions-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .position-card {
            background: #FFFFFF;
            border: 1.5px solid var(--apri-border);
            border-radius: 28px;
            padding: 36px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            transition: var(--apri-transition);
            box-shadow: 0 10px 30px rgba(185, 228, 232, 0.25);
        }

        .position-card:hover {
            border-color: var(--apri-border-hover);
            transform: translateX(8px);
            box-shadow: 0 18px 45px rgba(185, 228, 232, 0.45);
        }

        .position-details h3 {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--apri-ink);
            margin-bottom: 10px;
        }

        .position-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .position-meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--apri-ink);
            background: var(--apri-cream);
            padding: 5px 14px;
            border-radius: var(--apri-radius-pill);
            border: 1px solid var(--apri-border);
        }

        .position-desc {
            color: var(--apri-text-muted);
            font-size: 0.96rem;
            line-height: 1.6;
            margin: 0;
        }

        /* Application Form Section */
        .apply-section {
            padding: 110px 0 140px;
            max-width: 960px;
            margin: 0 auto;
            padding-inline: 24px;
        }

        .apply-sculpture-card {
            position: relative;
            background: #FFFFFF;
            border: 2px solid var(--apri-border);
            border-radius: 40px;
            padding: 60px 50px;
            box-shadow: 0 25px 70px rgba(185, 228, 232, 0.4);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 22px;
        }

        .form-group label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--apri-ink);
            letter-spacing: 0.5px;
        }

        .form-control, .form-select {
            background: #F8FAFA !important;
            border: 1.5px solid var(--apri-border) !important;
            border-radius: 14px !important;
            color: var(--apri-ink) !important;
            padding: 14px 18px !important;
            font-size: 0.95rem !important;
            font-weight: 500 !important;
            transition: var(--apri-transition) !important;
        }

        .form-control:focus, .form-select:focus {
            border-color: #7DC4CA !important;
            box-shadow: 0 0 18px rgba(185, 228, 232, 0.5) !important;
            outline: none !important;
            background: #FFFFFF !important;
        }

        .form-control::placeholder {
            color: #7982A3 !important;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991px) {
            .benefits-section {
                padding-inline: 24px;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .position-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .apply-sculpture-card {
                padding: 38px 24px;
            }
        }
    </style>
</head>

<body>
    <!-- Ambient Cursor Follower -->
    <div class="apri-cursor-glow" id="cursorGlow"></div>

    <!-- Header Navigation (Apricode Full-Width Top Bar) -->
    <?php include __DIR__ . '/../components/navbar.php'; ?>

    <!-- ==========================================================================
         CAREER HERO SECTION (Apricode Editorial Style)
         ========================================================================== -->
    <section class="career-hero">
        <div class="career-hero-content">
            <div class="apri-pill-tag">
                <span class="pill-dot"></span>
                <span>Careers & Opportunities · 2026</span>
            </div>
            <h1>
                Architect tomorrow with <br>
                <span class="hero-headline-accent">high-impact teams.</span>
            </h1>
            <p>
                Join an elite, fast-scaling collective of innovators, investment architects, and technologists shaping the future of sustainable multi-venture capital.
            </p>

            <!-- Apricode Explore Cue -->
            <div class="apri-explore-cue" onclick="document.getElementById('openings').scrollIntoView({behavior: 'smooth'})">
                <span class="explore-text">Explore open positions</span>
                <div class="explore-line-pin">
                    <span class="explore-line"></span>
                    <span class="explore-pin"></span>
                </div>
            </div>

            <div>
                <a href="#openings" class="btn-apri-primary">
                    <span>View Open Positions</span>
                    <i class="fas fa-arrow-down"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         BENEFITS SECTION
         ========================================================================== -->
    <section class="benefits-section">
        <div class="section-header">
            <div class="apri-pill-tag">
                <span class="pill-dot"></span>
                <span>Why Join Us</span>
            </div>
            <h2>Why Work with <span class="hero-headline-accent">Liyas Gold?</span></h2>
            <p>We nurture ambition, reward excellence, and cultivate long-term leadership.</p>
        </div>

        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Accelerated Growth</h3>
                <p>High-autonomy roles, continuous professional education, and clear trajectories toward executive leadership.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="fas fa-wallet"></i></div>
                <h3>Competitive Rewards</h3>
                <p>Above-market compensation tiers, equity and performance bonuses, and transparent incentive frameworks.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon"><i class="fas fa-gem"></i></div>
                <h3>Prestige & Integrity</h3>
                <p>Collaborate in a culture built on statutory transparency, audited commodities, and visionary venture scaling.</p>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         OPEN POSITIONS SECTION
         ========================================================================== -->
    <section class="positions-section" id="openings">
        <div class="positions-container">
            <div class="section-header">
                <div class="apri-pill-tag">
                    <span class="pill-dot"></span>
                    <span>Opportunities</span>
                </div>
                <h2>Current <span class="hero-headline-accent">Openings</span></h2>
                <p>Find the position that matches your craft and long-term vision.</p>
            </div>

            <?php if (!empty($openings)): ?>
                <?php foreach ($openings as $opening): ?>
                    <div class="position-card">
                        <div class="position-details">
                            <h3><?php echo htmlspecialchars($opening['Title']); ?></h3>
                            <div class="position-meta">
                                <span><i class="fas fa-map-marker-alt" style="color: #236B73;"></i> <?php echo htmlspecialchars($opening['Location']); ?></span>
                                <span><i class="fas fa-briefcase" style="color: #236B73;"></i> <?php echo htmlspecialchars($opening['Type']); ?></span>
                            </div>
                            <p class="position-desc"><?php echo htmlspecialchars($opening['Description']); ?></p>
                            <?php if (!empty($opening['Requirements'])): ?>
                                <p class="position-desc" style="margin-top: 10px; color: var(--apri-ink); font-size: 0.9rem;"><strong>Requirements:</strong> <?php echo htmlspecialchars($opening['Requirements']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <a href="#apply" class="btn-apri-primary" style="padding: 10px 24px; font-size: 0.88rem;" onclick="preselectPosition('<?php echo htmlspecialchars(addslashes($opening['Title'])); ?>')">
                                <span>Apply</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="position-card" style="text-align: center; justify-content: center; padding: 48px;">
                    <p style="margin: 0; color: var(--apri-text-muted); font-size: 1.05rem;">
                        No active openings at this moment. You can still submit an open application below and our talent team will review your profile!
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ==========================================================================
         APPLICATION FORM SECTION
         ========================================================================== -->
    <section class="apply-section" id="apply">
        <div class="section-header">
            <div class="apri-pill-tag">
                <span class="pill-dot"></span>
                <span>Direct Application</span>
            </div>
            <h2>Submit Your <span class="hero-headline-accent">Application</span></h2>
            <p>Take the first step toward your journey with Liyas Gold Savings.</p>
        </div>

        <div class="apply-sculpture-card">
            <?php if (!empty($successMessage)): ?>
                <div style="background: rgba(82, 183, 136, 0.15); border: 1.5px solid #52B788; color: #2D6A4F; padding: 18px; border-radius: 14px; margin-bottom: 24px; text-align: center; font-weight: 700;">
                    <i class="fas fa-check-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($successMessage); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($errorMessage)): ?>
                <div style="background: rgba(239, 68, 68, 0.15); border: 1.5px solid #EF4444; color: #B91C1C; padding: 18px; border-radius: 14px; margin-bottom: 24px; text-align: center; font-weight: 700;">
                    <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>

            <form id="careerForm" action="" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="fullName" class="form-control" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="emailAddress">Email Address *</label>
                        <input type="email" id="emailAddress" name="emailAddress" class="form-control" placeholder="john@example.com" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phoneNumber">Mobile Number *</label>
                        <input type="tel" id="phoneNumber" name="phoneNumber" class="form-control" placeholder="+91 98765 43210" required>
                    </div>
                    <div class="form-group">
                        <label for="targetPosition">Target Position *</label>
                        <select id="targetPosition" name="targetPosition" class="form-select" required>
                            <option value="" disabled selected>Select a role...</option>
                            <?php if (!empty($openings)): ?>
                                <?php foreach ($openings as $opening): ?>
                                    <option value="<?php echo htmlspecialchars($opening['Title']); ?>"><?php echo htmlspecialchars($opening['Title']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <option value="Other">General / Open Application</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="coverLetter">Statement / Experience Summary *</label>
                    <textarea id="coverLetter" name="coverLetter" class="form-control" rows="4" placeholder="Briefly highlight your core expertise, past achievements, and why you are interested in joining..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="resume">Upload Resume (PDF or DOCX, max 5MB) *</label>
                    <input type="file" id="resume" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
                </div>

                <div style="margin-top: 10px;">
                    <button type="submit" name="submit_application" class="btn-apri-primary" style="width: 100%; justify-content: center; padding: 16px;">
                        <span>Submit Application</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/../components/footer.php'; ?>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Lenis Smooth Scroll Single Pipeline
        let lenis = null;

        // Global smooth anchor scroll utility
        function apriScrollTo(target) {
            const el = typeof target === 'string' ? document.querySelector(target) : target;
            if (!el) return;
            if (lenis) {
                lenis.scrollTo(el, { offset: -80, duration: 1.05, easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)) });
            } else {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        }

        try {
            if (typeof Lenis !== 'undefined') {
                lenis = new Lenis({
                    duration: 1.05,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    orientation: 'vertical',
                    gestureOrientation: 'vertical',
                    smoothWheel: true,
                    wheelMultiplier: 1.0,
                    touchMultiplier: 1.0,
                    infinite: false
                });

                if (typeof gsap !== 'undefined') {
                    if (typeof ScrollTrigger !== 'undefined') {
                        lenis.on('scroll', ScrollTrigger.update);
                    }
                    gsap.ticker.add((time) => lenis.raf(time * 1000));
                    gsap.ticker.lagSmoothing(0);
                } else {
                    function raf(time) {
                        lenis.raf(time);
                        requestAnimationFrame(raf);
                    }
                    requestAnimationFrame(raf);
                }
                lenis.start();
                window.lenis = lenis;
            }
        } catch(e) {}

        // Bind all local anchor links to smooth scroller
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('a[href^="#"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    const hash = this.getAttribute('href');
                    if (hash && hash !== '#' && document.querySelector(hash)) {
                        e.preventDefault();
                        apriScrollTo(hash);
                    }
                });
            });
        });

        // Preselect position handler
        function preselectPosition(title) {
            const selectEl = document.getElementById('targetPosition');
            if (selectEl) {
                let found = false;
                for (let i = 0; i < selectEl.options.length; i++) {
                    if (selectEl.options[i].value === title) {
                        selectEl.selectedIndex = i;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    selectEl.value = 'Other';
                }
            }
        }

        // GSAP & Interactions
        document.addEventListener('DOMContentLoaded', function() {
            // High-performance Cursor Glow (quickTo, Centered, GPU Accelerated)
            const cursorGlow = document.getElementById('cursorGlow');
            if (cursorGlow && window.innerWidth > 991 && typeof gsap !== 'undefined') {
                cursorGlow.style.opacity = '1';
                gsap.set(cursorGlow, { xPercent: -50, yPercent: -50 });
                const xTo = gsap.quickTo(cursorGlow, "x", { duration: 0.3, ease: "power3" });
                const yTo = gsap.quickTo(cursorGlow, "y", { duration: 0.3, ease: "power3" });
                window.addEventListener('mousemove', (e) => {
                    xTo(e.clientX);
                    yTo(e.clientY);
                }, { passive: true });
            }

            // Safe Non-Destructive GSAP Progressive Enhancements (NEVER blank)
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                gsap.from('.career-hero-content', {
                    y: 25,
                    duration: 0.85,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                gsap.from('.benefit-card', {
                    scrollTrigger: {
                        trigger: '.benefits-grid',
                        start: 'top 85%',
                    },
                    y: 25,
                    stagger: 0.1,
                    duration: 0.7,
                    ease: 'power3.out',
                    clearProps: 'all'
                });

                gsap.from('.position-card', {
                    scrollTrigger: {
                        trigger: '.positions-section',
                        start: 'top 85%',
                    },
                    y: 20,
                    stagger: 0.08,
                    duration: 0.65,
                    ease: 'power3.out',
                    clearProps: 'all'
                });
            }
        });

        // Universal Portal Modal Handlers
        function openLoginModal() {
            const overlay = document.getElementById('loginModal');
            if (overlay) {
                overlay.style.display = 'block';
                setTimeout(() => {
                    overlay.classList.add('active');
                    const modal = overlay.querySelector('.login-modal, .apri-login-modal') || overlay;
                    if (modal) modal.classList.add('active');
                }, 10);
            } else {
                window.location.href = './';
            }
        }

        function closeLoginModal() {
            const overlay = document.getElementById('loginModal');
            if (overlay) {
                overlay.classList.remove('active');
                const modal = overlay.querySelector('.login-modal, .apri-login-modal') || overlay;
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
</body>
</html>