<?php
require_once 'includes/db_connect.php';

$pageTitle = "Applied Research | AKC-PTARC - From Material Science to Industrial Innovation";
$metaDescription = "Developing new materials, products and technologies through application-oriented research and industry collaboration at AKC-PTARC.";
$metaKeywords = "applied research, material science, industrial innovation, polymer research, nanocomposites, sustainable packaging, AKC-PTARC";
include 'includes/header.php';
?>

<link rel="stylesheet" href="assets/css/technical-support.css?v=1.3">

<style>
    :root {
        --primary-blue: #2B7EC0;
        --primary-blue-hover: #2369A1;
        --deep-blue: #373435;
        --accent-red: #CF3438;
        --text-main: #373435;
        --text-muted: #64748B;
        --bg-light: #F8FAFC;
    }

    .ar-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--accent-red);
        margin-bottom: 10px;
    }

    .ar-eyebrow .slash {
        display: inline-block;
        width: 4px;
        height: 18px;
        background: var(--accent-red);
        transform: skewX(-18deg);
        border-radius: 1px;
    }

    .ar-section {
        padding: 72px 5%;
    }

    .ar-section.bg-white {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
    }

    .ar-section.bg-light {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .ar-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .ar-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 24px;
        margin-bottom: 36px;
        flex-wrap: wrap;
    }

    .ar-section-header {
        max-width: 780px;
    }

    .ar-section-header h2 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--deep-blue);
        margin: 4px 0 10px;
        line-height: 1.25;
    }

    .ar-section-header p {
        font-size: 0.98rem;
        line-height: 1.65;
        color: var(--text-muted);
        margin: 0;
    }

    /* 2. Research Framework (4 cards) */
    .ar-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .ar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid var(--accent-red);
        border-radius: 14px;
        padding: 26px 22px;
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
    }

    .ar-card:hover {
        transform: translateY(-4px);
        border-color: #cbd5e1;
        border-top-color: var(--accent-red);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
    }

    .ar-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: rgba(207, 52, 56, 0.09);
        border: 1px solid rgba(207, 52, 56, 0.2);
        color: var(--accent-red);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 16px;
    }

    .ar-card h3 {
        font-size: 1.06rem;
        font-weight: 700;
        color: var(--deep-blue);
        margin: 0 0 12px;
        line-height: 1.35;
    }

    .ar-list {
        list-style: disc;
        padding-left: 18px;
        margin: 0;
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    .ar-list li {
        margin-bottom: 5px;
    }

    .ar-list li::marker {
        color: var(--accent-red);
    }

    /* 3. Our Approach - Connected Journey Pathway */
    .ar-journey-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .ar-journey-step {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 20px;
        position: relative;
        transition: all 0.25s ease;
    }

    .ar-journey-step:hover {
        background: #ffffff;
        border-color: var(--primary-blue);
        box-shadow: 0 10px 24px rgba(10, 88, 202, 0.08);
        transform: translateY(-3px);
    }

    .ar-journey-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .ar-journey-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: linear-gradient(135deg, var(--primary-blue), var(--deep-blue));
        color: #ffffff;
        font-weight: 700;
        font-size: 13px;
    }

    .ar-journey-icon {
        color: var(--primary-blue);
        font-size: 18px;
        opacity: 0.85;
    }

    .ar-journey-step h3 {
        font-size: 0.98rem;
        font-weight: 700;
        color: var(--deep-blue);
        margin: 0 0 8px;
        line-height: 1.35;
    }

    .ar-journey-step p {
        font-size: 0.87rem;
        line-height: 1.55;
        color: var(--text-muted);
        margin: 0;
    }

    /* 4. Interactive Technology & Innovation Platforms Explorer (Reference Flow) */
    .ar-platforms-layout {
        display: grid;
        grid-template-columns: 330px 1fr;
        gap: 24px;
        align-items: stretch;
    }

    .ar-platform-tabs {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ar-platform-tab {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        transition: all 0.2s ease;
        color: var(--deep-blue);
    }

    .ar-platform-tab:hover {
        border-color: #93c5fd;
        background: #eff6ff;
    }

    .ar-platform-tab.active {
        background: linear-gradient(135deg, var(--deep-blue) 0%, var(--primary-blue) 100%);
        border-color: var(--deep-blue);
        color: #ffffff;
        box-shadow: 0 8px 20px rgba(8, 29, 51, 0.18);
    }

    .ar-platform-tab-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ar-platform-tab-left i {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background: rgba(207, 52, 56, 0.09);
        color: var(--accent-red);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .ar-platform-tab.active .ar-platform-tab-left i {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }

    .ar-platform-tab-title {
        font-size: 0.88rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .ar-tab-arrow {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
        color: #94a3b8;
    }

    .ar-platform-tab.active .ar-tab-arrow {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    .ar-platform-detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
    }

    .ar-platform-detail-header {
        background: linear-gradient(135deg, var(--deep-blue) 0%, var(--primary-blue) 100%);
        color: #ffffff;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .ar-platform-detail-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .ar-platform-detail-header h3 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 700;
        color: #ffffff;
    }

    .ar-platform-detail-body {
        display: grid;
        grid-template-columns: 260px 1fr;
        flex: 1;
    }

    .ar-subtopics-col {
        background: #f8fafc;
        border-right: 1px solid #e2e8f0;
        padding: 22px 18px;
    }

    .ar-subtopics-col h4 {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--deep-blue);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin: 0 0 14px;
        padding-left: 6px;
    }

    .ar-subtopic-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ar-subtopic-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        transition: all 0.2s ease;
    }

    .ar-subtopic-btn:hover {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
    }

    .ar-subtopic-btn.active {
        background: var(--primary-blue);
        border-color: var(--primary-blue);
        color: #ffffff;
    }

    .ar-subtopic-detail-col {
        padding: 26px 30px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .ar-subtopic-detail-col h4 {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--deep-blue);
        margin: 0 0 10px;
    }

    .ar-subtopic-desc {
        font-size: 0.94rem;
        line-height: 1.65;
        color: var(--text-muted);
        margin: 0 0 22px;
    }

    .ar-focus-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px 20px;
        margin-bottom: 20px;
    }

    .ar-focus-box h5 {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--deep-blue);
        margin: 0 0 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ar-check-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 9px;
    }

    .ar-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.9rem;
        color: #334155;
        line-height: 1.45;
    }

    .ar-check-list li i {
        color: var(--accent-red);
        margin-top: 3px;
        flex-shrink: 0;
    }

    /* 5. Research In Focus (4 Theme Cards) */
    .ar-focus-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .ar-focus-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
    }

    .ar-focus-card:hover {
        transform: translateY(-4px);
        border-color: #bfdbfe;
        box-shadow: 0 14px 30px rgba(10, 88, 202, 0.09);
    }

    .ar-focus-banner {
        height: 120px;
        background: linear-gradient(135deg, var(--deep-blue) 0%, var(--primary-blue) 100%);
        border-bottom: 3px solid var(--accent-red);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .ar-focus-banner i {
        position: relative;
        z-index: 2;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--accent-red);
        border: 2px solid var(--accent-red);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }

    .ar-focus-banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(56, 189, 248, 0.28), transparent 60%);
    }

    .ar-focus-body {
        padding: 22px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .ar-focus-body h3 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--deep-blue);
        margin: 0 0 10px;
    }

    .ar-focus-body p {
        font-size: 0.88rem;
        line-height: 1.6;
        color: var(--text-muted);
        margin: 0 0 16px;
        flex: 1;
    }

    .ar-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }

    .ar-tag {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
    }

    /* 6. Collaborative Research Banner */
    .ar-collab-banner {
        background: linear-gradient(135deg, var(--deep-blue) 0%, var(--primary-blue) 100%);
        padding: 60px 5%;
        color: #ffffff;
    }

    .ar-collab-box {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.1fr 1fr auto;
        gap: 35px;
        align-items: center;
    }

    .ar-collab-title-wrap {
        display: flex;
        align-items: flex-start;
        gap: 18px;
    }

    .ar-collab-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #38BDF8;
        flex-shrink: 0;
    }

    .ar-collab-title-wrap h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 8px;
    }

    .ar-collab-title-wrap p {
        font-size: 0.94rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.85);
        margin: 0;
    }

    .ar-collab-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .ar-collab-pill {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .btn-ar-primary {
        background: #ffffff;
        color: var(--deep-blue);
        padding: 15px 26px;
        border-radius: 8px;
        font-size: 0.94rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
        transition: all 0.25s ease;
        box-shadow: 0 8px 20px rgba(8, 29, 51, 0.25);
    }

    .btn-ar-primary:hover {
        background: #f0f9ff;
        color: var(--primary-blue);
        transform: translateY(-2px);
    }

    @media (max-width: 1200px) {
        .ar-grid-4,
        .ar-journey-grid,
        .ar-focus-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .ar-platforms-layout {
            grid-template-columns: 1fr;
        }

        /* Hide desktop right-hand detail card on tablet/mobile; inline accordion is used instead */
        #arDesktopDetailCard {
            display: none;
        }

        .ar-collab-box {
            grid-template-columns: 1fr;
            gap: 24px;
        }
    }

    @media (min-width: 1200px) {
        .ar-mobile-accordion-body {
            display: none !important;
        }
    }

    @media (max-width: 768px) {
        .ts-hero-section {
            padding: 48px 18px !important;
        }

        .ts-hero-title {
            font-size: 28px !important;
            margin-bottom: 16px !important;
        }

        .ts-hero-desc {
            font-size: 14.5px !important;
            margin-bottom: 26px !important;
        }

        .ts-hero-btns {
            flex-direction: column !important;
            gap: 12px !important;
            margin-bottom: 28px !important;
        }

        .ts-hero-btns .btn-ts-primary,
        .ts-hero-btns .btn-ts-outline {
            width: 100%;
            justify-content: center;
            padding: 13px 20px;
            font-size: 0.92rem;
        }

        .ts-stats-row {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 16px 12px !important;
        }

        .ts-contact-widget {
            padding: 26px 20px !important;
        }

        .ts-contact-widget .widget-phone {
            font-size: 1.45rem !important;
        }

        .ts-contact-widget .widget-email-row {
            font-size: 13px !important;
            gap: 8px !important;
            white-space: nowrap !important;
        }

        .ts-contact-widget .btn-widget-submit {
            padding: 13px 16px !important;
            font-size: 0.92rem !important;
        }

        .ar-section {
            padding: 48px 18px;
        }

        .ar-section-header {
            margin-bottom: 28px;
        }

        .ar-section-header h2 {
            font-size: 1.5rem;
        }

        /* Vertical accordion platform tabs on mobile */
        .ar-platform-tabs {
            flex-direction: column;
            gap: 10px;
        }

        .ar-platform-tab {
            width: 100%;
            padding: 13px 16px;
        }

        .ar-mobile-accordion-body {
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            overflow: hidden;
            margin-top: -4px;
            margin-bottom: 6px;
            box-shadow: 0 8px 20px rgba(10, 88, 202, 0.08);
        }

        .ar-platform-detail-header {
            padding: 18px 18px;
        }

        .ar-platform-detail-header h3 {
            font-size: 1.1rem;
        }

        .ar-platform-detail-body {
            grid-template-columns: 1fr;
        }

        .ar-subtopics-col {
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 16px;
        }

        .ar-subtopic-detail-col {
            padding: 20px 16px;
        }

        .ar-subtopic-detail-col h4 {
            font-size: 1.15rem;
        }

        .ar-grid-4,
        .ar-journey-grid,
        .ar-focus-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .ar-collab-banner {
            padding: 48px 18px;
        }

        .ar-collab-title-wrap {
            flex-direction: column;
            gap: 14px;
        }

        .ar-collab-title-wrap h2 {
            font-size: 1.45rem;
        }

        .btn-ar-primary {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<main>
    <!-- 1. HERO SECTION -->
    <section class="ts-hero-section">
        <div class="ts-hero-container">

            <!-- Left Info Block -->
            <div class="ts-hero-info">
                <div class="ts-subtitle">
                    <span class="dot"></span>— APPLIED RESEARCH
                </div>

                <h1 class="ts-hero-title">
                    From Material Science to <span class="text-accent">Industrial Innovation</span>
                </h1>

                <p class="ts-hero-desc">
                    Developing new materials, products and technologies through application-oriented research and
                    industry collaboration.
                </p>

                <div class="ts-hero-btns">
                    <a href="#platforms" class="btn-ts-primary">
                        Explore Research Areas <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#collaborate" class="btn-ts-outline">
                        Collaborate With Us
                    </a>
                </div>

                <!-- Stats Row -->
                <div class="ts-stats-row">
                    <div class="ts-stat-item">
                        <i class="fa-solid fa-microscope"></i>
                        <div class="ts-stat-text">
                            <span class="ts-stat-value">40+</span>
                            <span class="ts-stat-label">Expert Scientists</span>
                        </div>
                    </div>
                    <div class="ts-stat-item">
                        <i class="fa-solid fa-award"></i>
                        <div class="ts-stat-text">
                            <span class="ts-stat-value">ISO</span>
                            <span class="ts-stat-label">17025 Accredited</span>
                        </div>
                    </div>
                    <div class="ts-stat-item">
                        <i class="fa-solid fa-layer-group"></i>
                        <div class="ts-stat-text">
                            <span class="ts-stat-value">8</span>
                            <span class="ts-stat-label">Tech Platforms</span>
                        </div>
                    </div>
                    <div class="ts-stat-item">
                        <i class="fa-solid fa-handshake"></i>
                        <div class="ts-stat-text">
                            <span class="ts-stat-value">R&amp;D</span>
                            <span class="ts-stat-label">Industry Collaboration</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Glassmorphic Floating Widget -->
            <div class="ts-contact-widget">
                <div class="widget-header">
                    <span class="red-bar"></span>
                    <h5>RESEARCH DESK</h5>
                </div>

                <h3 class="widget-phone"><a href="tel:+911234567890" style="color: inherit; text-decoration: none;">+91 12345 67890</a></h3>

                <div class="widget-email-row">
                    <i class="fa-regular fa-envelope"></i>
                    <span>Email Us: <a href="mailto:info@akc-ptarc.com">info@akc-ptarc.com</a></span>
                </div>

                <button class="btn-widget-submit"
                    onclick="window.location.href='mailto:info@akc-ptarc.com?subject=Applied%20Research%20Collaboration%20Enquiry'">
                    Start a Research Collaboration
                </button>
            </div>

        </div>
    </section>

    <!-- 2. OUR RESEARCH FRAMEWORK -->
    <section class="ar-section bg-light" id="research-framework">
        <div class="ar-container">
            <div class="ar-section-header reveal">
                <div class="ts-subtitle red">
                    <span class="line"></span> OUR RESEARCH FRAMEWORK
                </div>
                <h2>Research, Innovation &amp; Industry Impact</h2>
                <p>An integrated framework connecting knowledge creation, scientific interpretation, collaborative research and improved technologies.</p>
            </div>

            <div class="ar-grid-4 reveal-group">
                <div class="ar-card reveal-child">
                    <div class="ar-card-icon"><i class="fa-solid fa-lightbulb"></i></div>
                    <h3>Applied Research &amp; Knowledge Creation</h3>
                    <ul class="ar-list">
                        <li>New scientific knowledge</li>
                        <li>Solutions to industry challenges</li>
                        <li>Publications, patents and research participation</li>
                        <li>Technology development</li>
                    </ul>
                </div>

                <div class="ar-card reveal-child">
                    <div class="ar-card-icon"><i class="fa-solid fa-people-arrows"></i></div>
                    <h3>Collaborative Research</h3>
                    <ul class="ar-list">
                        <li>Industry–academia collaboration</li>
                        <li>Industry-relevant research problems</li>
                        <li>Joint projects and funded research</li>
                        <li>Knowledge exchange and talent development</li>
                    </ul>
                </div>

                <div class="ar-card reveal-child">
                    <div class="ar-card-icon"><i class="fa-solid fa-flask-vial"></i></div>
                    <h3>Testing &amp; Scientific Interpretation</h3>
                    <ul class="ar-list">
                        <li>Applied scientific evaluation</li>
                        <li>Material and product characterisation</li>
                        <li>Data analysis and technical interpretation</li>
                        <li>Evidence to support innovation</li>
                    </ul>
                </div>

                <div class="ar-card reveal-child">
                    <div class="ar-card-icon"><i class="fa-solid fa-rocket"></i></div>
                    <h3>Improved Technologies &amp; Solutions</h3>
                    <ul class="ar-list">
                        <li>Process innovations</li>
                        <li>Scalable and sustainable solutions</li>
                        <li>Product and application development</li>
                        <li>Technology transfer and commercialisation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. OUR APPROACH -->
    <section class="ar-section bg-white" id="our-approach">
        <div class="ar-container">
            <div class="ar-section-header reveal">
                <div class="ts-subtitle red">
                    <span class="line"></span> OUR APPROACH
                </div>
                <h2>The Innovation Journey</h2>
                <p>A structured process to translate research ideas and industrial challenges into material, product and process solutions.</p>
            </div>

            <div class="ar-journey-grid reveal-group">
                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">01</span>
                        <i class="fa-solid fa-compass ar-journey-icon"></i>
                    </div>
                    <h3>Opportunity Identification</h3>
                    <p>Identify industrial challenges, emerging requirements and research opportunities.</p>
                </div>

                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">02</span>
                        <i class="fa-solid fa-flask ar-journey-icon"></i>
                    </div>
                    <h3>Materials Development</h3>
                    <p>Explore material compositions, formulations, blends and alternative material systems.</p>
                </div>

                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">03</span>
                        <i class="fa-solid fa-cubes ar-journey-icon"></i>
                    </div>
                    <h3>Product Design &amp; Development</h3>
                    <p>Translate concepts into product designs, components and prototypes.</p>
                </div>

                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">04</span>
                        <i class="fa-solid fa-microscope ar-journey-icon"></i>
                    </div>
                    <h3>Characterisation &amp; Analysis</h3>
                    <p>Study material composition, structure, morphology and relevant properties.</p>
                </div>

                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">05</span>
                        <i class="fa-solid fa-shield-halved ar-journey-icon"></i>
                    </div>
                    <h3>Performance Evaluation &amp; Validation</h3>
                    <p>Evaluate functionality, durability, reliability and application suitability.</p>
                </div>

                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">06</span>
                        <i class="fa-solid fa-leaf ar-journey-icon"></i>
                    </div>
                    <h3>Sustainability &amp; Environmental Impact</h3>
                    <p>Consider resource efficiency, recyclability, material recovery and environmental impact.</p>
                </div>

                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">07</span>
                        <i class="fa-solid fa-scale-balanced ar-journey-icon"></i>
                    </div>
                    <h3>Safety, Regulatory &amp; Social Impact</h3>
                    <p>Consider relevant safety requirements, regulatory considerations and societal implications.</p>
                </div>

                <div class="ar-journey-step reveal-child">
                    <div class="ar-journey-top">
                        <span class="ar-journey-num">08</span>
                        <i class="fa-solid fa-rocket ar-journey-icon"></i>
                    </div>
                    <h3>Technology Transfer &amp; Commercialisation</h3>
                    <p>Support industrial application through collaboration, knowledge transfer and commercialization pathways.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. TECHNOLOGY & INNOVATION PLATFORMS (Interactive Tabbed Explorer) -->
    <section class="ar-section bg-light" id="platforms">
        <div class="ar-container">
            <div class="ar-header-flex">
                <div class="ar-section-header">
                    <div class="ts-subtitle red">
                        <span class="line"></span> TECHNOLOGY &amp; INNOVATION PLATFORMS
                    </div>
                    <h2>Technology &amp; Innovation Platforms</h2>
                    <p>Research themes covering advanced materials, sustainability, packaging, product engineering and manufacturing technologies.</p>
                </div>
            </div>

            <div class="ar-platforms-layout">
                <!-- Left Tabs -->
                <div class="ar-platform-tabs" id="arPlatformTabs">
                    <!-- Populated via JS -->
                </div>

                <!-- Right Detail View (Desktop) -->
                <div class="ar-platform-detail-card" id="arDesktopDetailCard">
                    <div class="ar-platform-detail-header">
                        <div class="ar-platform-detail-header-icon">
                            <i class="fa-solid fa-atom" id="arDetailIcon"></i>
                        </div>
                        <h3 id="arDetailPlatformTitle">Advanced &amp; Engineered Materials</h3>
                    </div>

                    <div class="ar-platform-detail-body">
                        <div class="ar-subtopics-col">
                            <h4>Research Subtopics</h4>
                            <div class="ar-subtopic-list" id="arSubtopicList">
                                <!-- Populated via JS -->
                            </div>
                        </div>

                        <div class="ar-subtopic-detail-col">
                            <div>
                                <h4 id="arSubtopicTitle">High-Performance Polymers</h4>
                                <p class="ar-subtopic-desc" id="arSubtopicDesc"></p>

                                <div class="ar-focus-box">
                                    <h5>Platform Capabilities</h5>
                                    <ul class="ar-check-list" id="arSubtopicChecks"></ul>
                                </div>
                            </div>

                            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                                <a href="contact-us.php" class="btn-ts-primary" style="padding: 12px 22px; font-size: 0.88rem;">
                                    Enquire About This Platform <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. RESEARCH IN FOCUS -->
    <section class="ar-section bg-white" id="research-focus">
        <div class="ar-container">
            <div class="ar-section-header reveal">
                <div class="ts-subtitle red">
                    <span class="line"></span> RESEARCH IN FOCUS
                </div>
                <h2>Exploring New Material Frontiers</h2>
                <p>Research interests spanning emerging materials, sustainable technologies and application-driven product innovation.</p>
            </div>

            <div class="ar-focus-grid reveal-group">
                <div class="ar-focus-card reveal-child">
                    <div class="ar-focus-banner"><i class="fa-solid fa-leaf"></i></div>
                    <div class="ar-focus-body">
                        <h3>Sustainable Packaging Materials</h3>
                        <p>Exploring bio-based, biodegradable and recyclable materials for next-generation packaging.</p>
                        <div class="ar-tags">
                            <span class="ar-tag">Bio-based films</span>
                            <span class="ar-tag">Biodegradable polymers</span>
                            <span class="ar-tag">Recyclable packaging</span>
                            <span class="ar-tag">Barrier technologies</span>
                        </div>
                    </div>
                </div>

                <div class="ar-focus-card reveal-child">
                    <div class="ar-focus-banner"><i class="fa-solid fa-cubes"></i></div>
                    <div class="ar-focus-body">
                        <h3>High-Performance Composites</h3>
                        <p>Exploring reinforced polymer systems and engineered composites for enhanced performance and reduced weight.</p>
                        <div class="ar-tags">
                            <span class="ar-tag">Fibre-reinforced composites</span>
                            <span class="ar-tag">Hybrid materials</span>
                            <span class="ar-tag">Impact resistance</span>
                            <span class="ar-tag">Lightweight structures</span>
                        </div>
                    </div>
                </div>

                <div class="ar-focus-card reveal-child">
                    <div class="ar-focus-banner"><i class="fa-solid fa-heart-pulse"></i></div>
                    <div class="ar-focus-body">
                        <h3>Medical &amp; Healthcare Materials</h3>
                        <p>Exploring specialised polymeric and functional materials for healthcare products and medical applications.</p>
                        <div class="ar-tags">
                            <span class="ar-tag">Medical-grade polymers</span>
                            <span class="ar-tag">Healthcare components</span>
                            <span class="ar-tag">Wound-care materials</span>
                            <span class="ar-tag">Specialised formulations</span>
                        </div>
                    </div>
                </div>

                <div class="ar-focus-card reveal-child">
                    <div class="ar-focus-banner"><i class="fa-solid fa-arrows-spin"></i></div>
                    <div class="ar-focus-body">
                        <h3>Circular &amp; Recycled Material Solutions</h3>
                        <p>Exploring material recovery, recycled polymer utilisation and waste-derived material systems.</p>
                        <div class="ar-tags">
                            <span class="ar-tag">Post-consumer recycled polymers</span>
                            <span class="ar-tag">Material recovery</span>
                            <span class="ar-tag">Waste valorisation</span>
                            <span class="ar-tag">Circular design</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. COLLABORATIVE RESEARCH -->
    <section class="ar-collab-banner" id="collaborate">
        <div class="ar-collab-box">
            <div class="ar-collab-title-wrap">
                <div class="ar-collab-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <div>
                    <h2>Collaborate on Future Technologies</h2>
                    <p>Partner with AKC–PTARC to explore material possibilities, address engineering challenges and develop application-oriented research solutions.</p>
                </div>
            </div>

            <div class="ar-collab-pills">
                <span class="ar-collab-pill">Industry–academia collaboration</span>
                <span class="ar-collab-pill">Industry-sponsored research</span>
                <span class="ar-collab-pill">Joint R&amp;D programmes</span>
                <span class="ar-collab-pill">Material, product and process development</span>
                <span class="ar-collab-pill">Technology development</span>
                <span class="ar-collab-pill">Knowledge exchange</span>
            </div>

            <div>
                <a href="contact-us.php" class="btn-ar-primary">
                    Start a Research Collaboration <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
</main>

<script>
const arPlatforms = [
    {
        id: 1,
        title: "Advanced & Engineered Materials",
        icon: "fa-atom",
        subtopics: [
            "High-Performance Polymers",
            "Polymer Blends & Alloys",
            "Reinforced Composites",
            "Speciality & Functional Materials",
            "Nanocomposites & Hybrid Materials"
        ]
    },
    {
        id: 2,
        title: "Sustainable & Circular Materials",
        icon: "fa-recycle",
        subtopics: [
            "Bio-based Polymers",
            "Biodegradable Materials",
            "Recycled Polymer Engineering",
            "Material Recovery & Upcycling",
            "Circular Material Systems"
        ]
    },
    {
        id: 3,
        title: "Packaging & Barrier Technologies",
        icon: "fa-box-open",
        subtopics: [
            "Multilayer Film Technologies",
            "Advanced Barrier Materials",
            "Sustainable Packaging Systems",
            "Active & Intelligent Packaging",
            "Functional Coatings & Laminates",
            "Packaging Lightweighting"
        ]
    },
    {
        id: 4,
        title: "Functional Materials & Formulations",
        icon: "fa-vials",
        subtopics: [
            "Polymer Additives & Masterbatches",
            "Pigments & Colour Technologies",
            "Functional Coatings",
            "Resins, Binders & Adhesives",
            "Flame Retardant & Stabilising Systems",
            "Surface Modification & Functionalisation"
        ]
    },
    {
        id: 5,
        title: "Product & Component Engineering",
        icon: "fa-cube",
        subtopics: [
            "Product Design & Development",
            "Material Substitution",
            "Lightweight Product Engineering",
            "Component Development",
            "Prototype Development",
            "Performance-led Product Improvement"
        ]
    },
    {
        id: 6,
        title: "Process & Manufacturing Technologies",
        icon: "fa-gears",
        subtopics: [
            "Polymer Processing Technologies",
            "Process Parameter Optimisation",
            "Compounding & Formulation Processing",
            "Advanced Manufacturing Methods",
            "Process Efficiency & Resource Optimisation",
            "Scale-up & Process Translation"
        ]
    },
    {
        id: 7,
        title: "Bio-based & Waste-to-Value Technologies",
        icon: "fa-seedling",
        subtopics: [
            "Agricultural Residue Valorisation",
            "Industrial Waste Utilisation",
            "Bio-polymer & Natural Material Systems",
            "Waste-derived Composites",
            "Resource Recovery Technologies",
            "Biodegradable Product Systems"
        ]
    },
    {
        id: 8,
        title: "Emerging & Specialised Technologies",
        icon: "fa-bolt",
        subtopics: [
            "Advanced Energy Materials",
            "Biomedical & Healthcare Materials",
            "Smart & Responsive Materials",
            "Functional Surface Technologies",
            "Specialised Engineering Solutions"
        ]
    }
];

let activePlatformIdx = 0;
let activeSubtopicIdx = 0;

function buildDetailBodyHtml(platform) {
    const currentSub = platform.subtopics[activeSubtopicIdx] || platform.subtopics[0];
    const subButtonsHtml = platform.subtopics.map((sub, sIdx) => `
        <button type="button" class="ar-subtopic-btn ${sIdx === activeSubtopicIdx ? 'active' : ''}" onclick="selectSubtopic(${sIdx})">
            <span>${sub}</span><i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>
        </button>
    `).join('');

    const checksHtml = platform.subtopics.map(item => `
        <li><i class="fa-solid fa-circle-check"></i> <span>${item}</span></li>
    `).join('');

    return `
        <div class="ar-platform-detail-body">
            <div class="ar-subtopics-col">
                <h4>Research Subtopics</h4>
                <div class="ar-subtopic-list">${subButtonsHtml}</div>
            </div>
            <div class="ar-subtopic-detail-col">
                <div>
                    <h4>${currentSub}</h4>
                    <p class="ar-subtopic-desc">Application-oriented research and development in ${currentSub} under our ${platform.title} platform, tailored for industrial scalability, performance validation, and material innovation.</p>
                    <div class="ar-focus-box">
                        <h5>Platform Capabilities</h5>
                        <ul class="ar-check-list">${checksHtml}</ul>
                    </div>
                </div>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="contact-us.php" class="btn-ts-primary" style="padding: 12px 22px; font-size: 0.88rem;">
                        Enquire About This Platform <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    `;
}

function selectSubtopic(sIdx) {
    activeSubtopicIdx = sIdx;
    renderPlatforms();
}

function renderPlatforms() {
    const isMobileOrTablet = window.innerWidth < 1200;
    if (!isMobileOrTablet && activePlatformIdx < 0) {
        activePlatformIdx = 0;
    }

    const tabsEl = document.getElementById('arPlatformTabs');
    tabsEl.innerHTML = '';

    arPlatforms.forEach((p, idx) => {
        const isOpen = (idx === activePlatformIdx);
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'ar-platform-tab' + (isOpen ? ' active' : '');
        btn.onclick = () => {
            if (isMobileOrTablet && activePlatformIdx === idx) {
                // Re-clicking active heading on mobile closes it so user can easily tap another
                activePlatformIdx = -1;
            } else {
                activePlatformIdx = idx;
                activeSubtopicIdx = 0;
            }
            renderPlatforms();
        };
        const arrowIcon = isMobileOrTablet
            ? (isOpen ? 'fa-chevron-up' : 'fa-chevron-down')
            : 'fa-arrow-right';
        btn.innerHTML = `
            <span class="ar-platform-tab-left">
                <i class="fa-solid ${p.icon}"></i>
                <span class="ar-platform-tab-title">${p.title}</span>
            </span>
            <span class="ar-tab-arrow"><i class="fa-solid ${arrowIcon}"></i></span>
        `;
        tabsEl.appendChild(btn);

        // On mobile/tablet, render detail panel inline directly below the active heading
        if (isMobileOrTablet && isOpen) {
            const accBody = document.createElement('div');
            accBody.className = 'ar-mobile-accordion-body';
            accBody.innerHTML = buildDetailBodyHtml(p);
            tabsEl.appendChild(accBody);
        }
    });

    if (activePlatformIdx >= 0) {
        const platform = arPlatforms[activePlatformIdx];
        document.getElementById('arDetailIcon').className = 'fa-solid ' + platform.icon;
        document.getElementById('arDetailPlatformTitle').innerText = platform.title;

        const subListEl = document.getElementById('arSubtopicList');
        subListEl.innerHTML = '';
        platform.subtopics.forEach((sub, sIdx) => {
            const sBtn = document.createElement('button');
            sBtn.type = 'button';
            sBtn.className = 'ar-subtopic-btn' + (sIdx === activeSubtopicIdx ? ' active' : '');
            sBtn.onclick = () => selectSubtopic(sIdx);
            sBtn.innerHTML = `<span>${sub}</span><i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>`;
            subListEl.appendChild(sBtn);
        });

        const currentSub = platform.subtopics[activeSubtopicIdx];
        document.getElementById('arSubtopicTitle').innerText = currentSub;
        document.getElementById('arSubtopicDesc').innerText =
            `Application-oriented research and development in ${currentSub} under our ${platform.title} platform, tailored for industrial scalability, performance validation, and material innovation.`;

        const checksEl = document.getElementById('arSubtopicChecks');
        checksEl.innerHTML = '';
        platform.subtopics.forEach(item => {
            const li = document.createElement('li');
            li.innerHTML = `<i class="fa-solid fa-circle-check"></i> <span>${item}</span>`;
            checksEl.appendChild(li);
        });
    }
}

document.addEventListener('DOMContentLoaded', renderPlatforms);
window.addEventListener('resize', renderPlatforms);
</script>

<?php include 'includes/footer.php'; ?>
