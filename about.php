<?php
$pageTitle = "About AKC-PTARC | India's Premier Polymer Technology & Applied Research Centre – UFlex";
$metaDescription = "AKC-PTARC is a UFlex initiative and India's leading multidisciplinary polymer testing, R&D, and training centre. Discover our vision, mission, core values, and the team behind our scientific excellence.";
$metaKeywords = "about AKC, polymer research centre India, UFlex testing centre, AKC-PTARC vision mission, packaging technology research, NABL lab India";
include 'includes/header.php';
?>

<!-- Custom Stylesheet -->
<link rel="stylesheet" href="assets/css/about.css?v=1.4">

<main>
    <!-- Hero / Banner Section -->
    <section class="about-hero">
        <div class="hero-overlay"></div>
        <div class="hero-content" style="max-width: 1050px;">
            <div class="badge">
                <i class="fa-solid fa-shield-halved"></i> ABOUT AKC-PTARC
            </div>
            <h1 style="font-size: 36px; font-weight: 600;">Your Trusted Partner in Polymer Science, Testing & Industrial
                Innovation</h1>
            <p>A centre built to advance India's polymer and packaging industry through precision testing, applied
                research, and world-class education.</p>
            <div class="hero-btns">
                <a href="testing-and-certification.php" class="btn-primary">Discover More &rarr;</a>
                <a href="contact-us.php" class="btn-outline">Contact Us</a>
            </div>

            <div class="hero-stats"
                style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; max-width: 1000px; margin: 35px auto 0; width: 100%;">
                <div class="stat-item"
                    style="text-align: center; background: rgba(255, 255, 255, 0.1); padding: 18px 10px; border-radius: 12px; backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.15); display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <img src="assets/images/iso-9001.png" alt="ISO 9001"
                        style="height: 52px; width: auto; background: white; border-radius: 6px; padding: 4px; margin-bottom: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                    <div style="font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 3px;">ISO 9001</div>
                    <span style="display: block; font-size: 11px; opacity: 0.85; color: #fff; line-height: 1.3;">Quality
                        Management</span>
                </div>
                <div class="stat-item"
                    style="text-align: center; background: rgba(255, 255, 255, 0.1); padding: 18px 10px; border-radius: 12px; backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.15); display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <img src="assets/images/iso-14001.png" alt="ISO 14001"
                        style="height: 52px; width: auto; background: white; border-radius: 6px; padding: 4px; margin-bottom: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                    <div style="font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 3px;">ISO 14001</div>
                    <span
                        style="display: block; font-size: 11px; opacity: 0.85; color: #fff; line-height: 1.3;">Environmental
                        Management</span>
                </div>
                <div class="stat-item"
                    style="text-align: center; background: rgba(255, 255, 255, 0.1); padding: 18px 10px; border-radius: 12px; backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.15); display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <img src="assets/images/iso-45001.png" alt="ISO 45001"
                        style="height: 52px; width: auto; background: white; border-radius: 6px; padding: 4px; margin-bottom: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                    <div style="font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 3px;">ISO 45001</div>
                    <span
                        style="display: block; font-size: 11px; opacity: 0.85; color: #fff; line-height: 1.3;">Occupational
                        Health &amp; Safety</span>
                </div>
                <div class="stat-item"
                    style="text-align: center; background: rgba(255, 255, 255, 0.1); padding: 18px 10px; border-radius: 12px; backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.15); display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <img src="assets/images/iso-21001.png" alt="ISO 21001"
                        style="height: 52px; width: auto; background: white; border-radius: 6px; padding: 4px; margin-bottom: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                    <div style="font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 3px;">ISO 21001</div>
                    <span
                        style="display: block; font-size: 11px; opacity: 0.85; color: #fff; line-height: 1.3;">Educational
                        Organizations</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Who We Are Section -->
    <style>
        .trusted-partner {
            padding: 90px 0;
            background: #ffffff;
        }

        .trusted-grid {
            display: grid !important;
            grid-template-columns: 0.95fr 1.15fr !important;
            gap: 55px !important;
            align-items: stretch !important;
        }

        .trusted-image-col {
            display: flex !important;
            height: 100% !important;
        }

        .trusted-image-col .image-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
            width: 100%;
            height: 100%;
            min-height: 460px;
            display: flex;
        }

        .trusted-image-col .image-wrapper img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            aspect-ratio: auto !important;
        }

        .trusted-content-col {
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
        }

        .highlight-principles {
            background: #eff6ff;
            color: #0d47a1;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 600;
            border-bottom: 2px solid #2563eb;
        }

        .story-pillars-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .story-pillar-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .story-pillar-item .pillar-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #eff6ff;
            border: 1.5px solid #bfdbfe;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 19px;
            color: #0d47a1;
            transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease, color 0.25s ease;
        }

        .story-pillar-item:hover .pillar-icon {
            transform: translateY(-2px);
            background: #0d47a1;
            border-color: #0d47a1;
            color: #ffffff;
        }

        .story-pillar-item .pillar-text {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
        }

        .story-pillar-item .pillar-text strong {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .story-pillar-item .pillar-text span {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        @media (max-width: 991px) {
            .trusted-grid {
                grid-template-columns: 1fr !important;
                gap: 40px !important;
            }

            .trusted-image-col .image-wrapper {
                min-height: 380px;
                max-height: 440px;
            }

            .story-pillars-strip {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 520px) {
            .story-pillars-strip {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <section id="our-story" class="trusted-partner">
        <div class="container">
            <div class="trusted-grid reveal-group">
                <div class="trusted-image-col reveal-left">
                    <div class="image-wrapper">
                        <img src="assets/images/about_handshake.png"
                            alt="AKC-PTARC Polymer Technology & Applied Research Centre">
                    </div>
                </div>
                <div class="trusted-content-col reveal-right">
                    <div class="section-badge">
                        <span class="line"></span> OUR STORY
                    </div>
                    <h2 style="font-size: 32px; font-weight: 600; margin-top: 0; margin-bottom: 12px; color: #081D33;">Established to Solve. Built to Excel.</h2>
                    <p class="lead" style="font-size: 16px; line-height: 1.75; color: #334155; margin-top: 0; margin-bottom: 18px;">
                        Established as an independent, multidisciplinary centre, AKC-PTARC brings together advanced testing, research, innovation and industry-focused training under one roof. Built on the principles of <span class="highlight-principles">independence, impartiality and technical excellence</span>, we combine scientific expertise with state-of-the-art infrastructure to deliver trusted solutions.
                    </p>
                    <p style="font-size: 16px; line-height: 1.75; color: #475569; margin-bottom: 10px;">
                        Bridging industry needs with scientific capabilities, we serve manufacturers, academic institutions, startups and government organisations through reliable testing, certification, technical advisory and applied research—driving quality, compliance and innovation across diverse sectors.
                    </p>

                    <div class="story-pillars-strip">
                        <div class="story-pillar-item">
                            <div class="pillar-icon">
                                <i class="fa-solid fa-microscope"></i>
                            </div>
                            <div class="pillar-text">
                                <strong>Advanced</strong>
                                <span>Testing</span>
                            </div>
                        </div>
                        <div class="story-pillar-item">
                            <div class="pillar-icon">
                                <i class="fa-solid fa-flask-vial"></i>
                            </div>
                            <div class="pillar-text">
                                <strong>Applied</strong>
                                <span>Research</span>
                            </div>
                        </div>
                        <div class="story-pillar-item">
                            <div class="pillar-icon">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                            <div class="pillar-text">
                                <strong>Industry-Focused</strong>
                                <span>Training</span>
                            </div>
                        </div>
                        <div class="story-pillar-item">
                            <div class="pillar-icon">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </div>
                            <div class="pillar-text">
                                <strong>Trusted</strong>
                                <span>Certification</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why AKC Was Needed Section -->
    <section class="why-exist-section" style="background: var(--bg-light); padding: 100px 0;">
        <div class="container">
            <div class="section-header center reveal">
                <div class="section-badge center">
                    <span class="line"></span> WHY WE EXIST
                </div>
                <h2 style="font-size: 32px; font-weight: 600; margin-top: 0; margin-bottom: 8px;">Bridging the Gap
                    Between Industry and Science</h2>
                <p
                    style="font-size: 16px; max-width: 1000px; margin: 0 auto 20px; color: var(--text-muted); line-height: 1.7;">
                    As industries face increasingly stringent quality, safety and compliance requirements, access to reliable testing and technical expertise remains a challenge. AKC bridges this gap by bringing industry, academia and research together on a common platform.</p>
                <p
                    style="font-size: 16px; max-width: 1000px; margin: 0 auto 50px; color: var(--text-muted); line-height: 1.7;">
                    Built on the principles of <strong>independence, impartiality and confidentiality</strong>, AKC delivers <strong>metrologically traceable testing</strong> and technical services, backed by <strong>digital sample tracking</strong> for accuracy, transparency and reliability.
                </p>
            </div>

            <div class="reveal-group"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div class="reveal-child"
                    style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 4px solid #CF3438; text-align: center;">
                    <h3 style="color: #CF3438; margin-bottom: 15px; font-size: 1.3rem;">Industrial Need</h3>
                    <p style="font-size: 14px; line-height: 1.6; color: var(--text-muted); margin: 0 auto;">Quality
                        testing and
                        certification, advanced material characterisation, and import substitution support for polymer
                        and packaging manufacturers.</p>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 4px solid #CF3438; text-align: center;">
                    <h3 style="color: #CF3438; margin-bottom: 15px; font-size: 1.3rem;">Academic Need</h3>
                    <p style="font-size: 14px; line-height: 1.6; color: var(--text-muted); margin: 0 auto;">Research
                        infrastructure,
                        industry-oriented R&D facilities, and collaborative platforms for universities and research
                        institutions.</p>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 4px solid #CF3438; text-align: center;">
                    <h3 style="color: #CF3438; margin-bottom: 15px; font-size: 1.3rem;">Industry-Academic
                        Interface</h3>
                    <p style="font-size: 14px; line-height: 1.6; color: var(--text-muted); margin: 0 auto;">A shared
                        platform for joint
                        research, applied innovation, circular economy initiatives, and startup and MSME support.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section class="vision-mission" style="background: var(--bg-light); padding: 100px 0;">
        <div class="container">
            <div class="section-header center reveal">
                <div class="section-badge center">
                    <span class="line"></span> OUR DIRECTION
                </div>
                <h2 style="font-size: 32px; font-weight: 600; margin-top: 0; margin-bottom: 8px;">Vision, Mission &
                    Quality Policy</h2>
                <p style="font-size: 16px; line-height: 1.7;">Guided by purpose, driven by excellence — our vision,
                    mission, and quality policy shape<br>every
                    decision we make.</p>
            </div>

            <div class="vm-grid reveal-group">
                <!-- Vision Card -->
                <div class="vm-card reveal-child" id="card-vision"
                    style="background: var(--white); border: 1px solid var(--border-color); padding: 40px 30px; border-radius: 16px; border-top: 4px solid var(--primary-blue);">
                    <div class="icon-wrapper blue"
                        style="background: rgba(10, 88, 202, 0.1); color: var(--primary-blue); width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 20px;">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <h3 class="card-title"
                        style="font-size: 22px; font-weight: 600;     letter-spacing: normal; margin-bottom: 15px;">Our
                        Vision
                    </h3>
                    <p class="card-desc"
                        style="color: var(--text-muted); line-height: 1.65; margin-bottom: 15px; font-size: 0.92rem;">To
                        build a globally respected scientific institution where trusted evidence, advanced materials
                        research and technical excellence converge to move industry forward.</p>
                    <button onclick="openModal('card-vision')"
                        style="background: none; border: none; color: var(--primary-blue); font-weight: 600; cursor: pointer; padding: 0; margin-bottom: 20px; font-size: 0.95rem; display: flex; align-items: center; gap: 5px;">Read
                        More <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem;"></i></button>

                    <ul class="vm-list" style="list-style: none; padding: 0; margin: 0; display: none;">
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: var(--primary-blue); font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Set the Standard for Excellence:</strong> Build recognised capability in
                                polymer, packaging and materials science through rigorous testing, characterisation and
                                research.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: var(--primary-blue); font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Make Evidence Matter:</strong> Turn precise measurement and scientific
                                understanding into evidence that strengthens decisions, products and performance.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: var(--primary-blue); font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Advance What Industry Can Do:</strong> Translate science into technologies,
                                materials and solutions that address real industrial challenges and emerging
                                needs.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: var(--primary-blue); font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Connect Science with Opportunity:</strong> Create a powerful interface between
                                industry, academia, researchers, innovators and emerging enterprises.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: var(--primary-blue); font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Build for the Next Generation:</strong> Develop enduring scientific
                                capability, intellectual capital and future-ready talent for a rapidly evolving
                                materials economy.</span>
                        </li>
                    </ul>
                </div>

                <!-- Mission Card -->
                <div class="vm-card reveal-child" id="card-mission"
                    style="background: var(--white); border: 1px solid var(--border-color); padding: 40px 30px; border-radius: 16px; border-top: 4px solid #e11d48;">
                    <div class="icon-wrapper red"
                        style="background: rgba(225, 29, 72, 0.1); color: #e11d48; width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 20px;">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="card-title"
                        style="font-size: 22px; font-weight: 600;      letter-spacing: normal; margin-bottom: 15px;">Our
                        Mission
                    </h3>
                    <p class="card-desc"
                        style="color: var(--text-muted); line-height: 1.65; margin-bottom: 15px; font-size: 0.92rem;">To
                        create confidence in every result and value in every insight through competent science,
                        disciplined laboratory practice and continuous pursuit of better solutions.</p>
                    <button onclick="openModal('card-mission')"
                        style="background: none; border: none; color: #e11d48; font-weight: 600; cursor: pointer; padding: 0; margin-bottom: 20px; font-size: 0.95rem; display: flex; align-items: center; gap: 5px;">Read
                        More <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem;"></i></button>

                    <ul class="vm-list" style="list-style: none; padding: 0; margin: 0; display: none;">
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: #e11d48; font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Measure with Integrity:</strong> Operate with impartiality, competence,
                                traceability and scientific rigour in accordance with applicable BIS, ISO/IEC 17025,
                                NABL, GLP and other relevant national and international requirements.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: #e11d48; font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Protect the Integrity of Evidence:</strong> Embed validated and verified
                                methods, calibrated equipment, controlled processes, data integrity, quality assurance
                                and complete technical records across the laboratory lifecycle.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: #e11d48; font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Go Beyond the Test:</strong> Combine testing, characterisation, interpretation
                                and technical expertise to uncover why materials and products perform the way they do
                                and what can make them better.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: #e11d48; font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Turn Challenges into Solutions:</strong> Partner with manufacturers,
                                researchers and regulators to solve complex problems, strengthen quality, enable
                                innovation and support safer and more sustainable materials.</span>
                        </li>
                        <li
                            style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-weight: 500; font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-check"
                                style="color: #e11d48; font-size: 1rem; margin-top: 3px; flex-shrink: 0;"></i>
                            <span><strong>Multiply Knowledge:</strong> Advance industry-academia collaboration and
                                develop future talent through research, technical engagement and phased online, hybrid
                                and full-time learning programmes.</span>
                        </li>
                    </ul>
                </div>

                <!-- Quality Policy Card -->
                <div class="vm-card reveal-child" id="card-quality"
                    style="background: var(--white); border: 1px solid var(--border-color); padding: 40px 30px; border-radius: 16px; border-top: 4px solid #059669;">
                    <div class="icon-wrapper green"
                        style="background: rgba(5, 150, 105, 0.1); color: #059669; width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 20px;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="card-title"
                        style="font-size: 22px; font-weight: 600;    letter-spacing: normal; margin-bottom: 15px;">Our
                        Quality
                        Policy</h3>
                    <p class="card-desc"
                        style="color: var(--text-muted); line-height: 1.65; margin-bottom: 15px; font-size: 0.92rem;">
                        <strong>Advancing Science. Assuring Quality. Creating Confidence.</strong><br>AKC-PTARC is
                        committed to building a globally respected scientific institution where trusted evidence,
                        scientific excellence and innovation converge to advance industry and create lasting value.
                    </p>
                    <button onclick="openModal('card-quality')"
                        style="background: none; border: none; color: #059669; font-weight: 600; cursor: pointer; padding: 0; margin-bottom: 20px; font-size: 0.95rem; display: flex; align-items: center; gap: 5px;">Read
                        More <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem;"></i></button>

                    <div class="vm-list" style="display: none;">
                        <p style="color: var(--text-muted); font-size: 16px; margin-bottom: 20px;">
                            We provide testing, evaluation, characterisation, technical consultancy, conformity
                            assessment, applied research and scientific support across our areas of competence. Through
                            these activities, we enable informed decisions, strengthen product quality and performance,
                            support regulatory compliance, accelerate innovation and contribute to sustainable
                            industrial development.
                        </p>

                        <h4
                            style="color: #059669; font-weight: 700; margin-top: 15px; margin-bottom: 10px; font-size: 1.05rem;">
                            Our Commitment to Quality</h4>

                        <h5
                            style="font-weight: 700; margin-top: 15px; margin-bottom: 5px; font-size: 0.95rem; color: var(--dark-blue);">
                            1. Scientific Excellence & Integrity</h5>
                        <div
                            style="padding-left: 20px; margin-bottom: 15px; color: var(--text-muted); font-size: 16px;">
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Scientific Integrity:</strong> We
                                conduct our activities with integrity, objectivity and scientific rigour, ensuring that
                                decisions, conclusions and recommendations are founded on credible and technically valid
                                evidence.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Technical Competence:</strong> We
                                maintain and continually develop the competence of our personnel, infrastructure,
                                methods and technologies to ensure consistently high standards of technical performance.
                            </p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Impartiality &
                                    Confidentiality:</strong> We safeguard impartiality, independence and
                                confidentiality and ensure that commercial, financial or other pressures do not
                                compromise the integrity or validity of our activities.</p>
                        </div>

                        <h5
                            style="font-weight: 700; margin-top: 15px; margin-bottom: 5px; font-size: 0.95rem; color: var(--dark-blue);">
                            2. Confidence in Evidence</h5>
                        <div
                            style="padding-left: 20px; margin-bottom: 15px; color: var(--text-muted); font-size: 16px;">
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Validity & Reliability:</strong> We
                                are committed to generating accurate, reliable, consistent and technically valid results
                                that are fit for their intended purpose.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Traceability & Measurement
                                    Assurance:</strong> We maintain appropriate measurement traceability, calibration,
                                validated or verified methods, controlled conditions and suitable equipment and
                                facilities.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Data Integrity:</strong> We protect
                                the integrity, security, completeness and traceability of data, samples, records and
                                technical information throughout their lifecycle.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Quality Assurance:</strong> We
                                maintain robust quality assurance and technical controls to ensure that the evidence
                                generated by AKC-PTARC is dependable, reproducible and defensible.</p>
                        </div>

                        <h5
                            style="font-weight: 700; margin-top: 15px; margin-bottom: 5px; font-size: 0.95rem; color: var(--dark-blue);">
                            3. Compliance, Governance & Risk</h5>
                        <div
                            style="padding-left: 20px; margin-bottom: 15px; color: var(--text-muted); font-size: 16px;">
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>International Requirements:</strong>
                                We comply with applicable BIS, ISO/IEC 17025, NABL, GLP and other relevant national and
                                international requirements, standards and recognised good practices within our scope of
                                activities.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Risk & Opportunity:</strong> We
                                systematically identify, evaluate and address risks and opportunities that may affect
                                the validity of results, research integrity, operational performance and achievement of
                                institutional objectives.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Governance &
                                    Accountability:</strong> We promote transparency, accountability, ethical conduct
                                and clearly defined responsibilities throughout the Institution.</p>
                        </div>

                        <h5
                            style="font-weight: 700; margin-top: 15px; margin-bottom: 5px; font-size: 0.95rem; color: var(--dark-blue);">
                            4. Customer & Stakeholder Confidence</h5>
                        <div
                            style="padding-left: 20px; margin-bottom: 15px; color: var(--text-muted); font-size: 16px;">
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Customer Focus:</strong> We
                                understand and respond to the needs and expectations of our customers and interested
                                parties through technically competent, responsive and consistent services.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Value Creation:</strong> We
                                transform scientific evidence and technical expertise into insights that help
                                organisations improve quality, strengthen compliance, enhance performance and address
                                complex challenges.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Trust & Transparency:</strong> We
                                build enduring relationships through professional conduct, transparency, accountability
                                and a commitment to delivering on our responsibilities.</p>
                        </div>

                        <h5
                            style="font-weight: 700; margin-top: 15px; margin-bottom: 5px; font-size: 0.95rem; color: var(--dark-blue);">
                            5. Research, Innovation & Industrial Impact</h5>
                        <div
                            style="padding-left: 20px; margin-bottom: 15px; color: var(--text-muted); font-size: 16px;">
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Applied Research:</strong> We
                                advance applied research and knowledge creation to deepen scientific understanding and
                                address current and emerging challenges.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Innovation & Technology:</strong> We
                                integrate testing, characterisation, scientific interpretation and research to develop
                                improved materials, technologies, processes and solutions.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Industrial Advancement:</strong> We
                                translate science into practical outcomes that strengthen products, enable innovation,
                                support compliance and help organisations compete confidently in global markets.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Beyond Testing:</strong> We seek not
                                only to determine what a material or product is or how it performs, but to understand
                                why it performs as it does and what can make it better.</p>
                        </div>

                        <h5
                            style="font-weight: 700; margin-top: 15px; margin-bottom: 5px; font-size: 0.95rem; color: var(--dark-blue);">
                            6. People, Collaboration & Knowledge</h5>
                        <div
                            style="padding-left: 20px; margin-bottom: 15px; color: var(--text-muted); font-size: 16px;">
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Competent People:</strong> We
                                develop scientific and technical capability through continual learning, training,
                                professional development and knowledge sharing.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Industry–Academia
                                    Interface:</strong> We foster meaningful collaboration among industry, academia,
                                researchers, innovators, regulators and emerging enterprises.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Future-Ready Talent:</strong> We
                                contribute to developing future-ready professionals through academic up-skilling,
                                research partnerships, technical engagement and appropriate learning pathways.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Knowledge Exchange:</strong> We
                                promote the creation, application and responsible dissemination of scientific and
                                technical knowledge to multiply its value and impact.</p>
                        </div>

                        <h5
                            style="font-weight: 700; margin-top: 15px; margin-bottom: 5px; font-size: 0.95rem; color: var(--dark-blue);">
                            7. Continual Improvement & Sustainable Excellence</h5>
                        <div
                            style="padding-left: 20px; margin-bottom: 15px; color: var(--text-muted); font-size: 16px;">
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Continual Improvement:</strong> We
                                continually improve the effectiveness, suitability and performance of our Quality
                                Management System through objectives, performance evaluation, audits, management review,
                                feedback, corrective action, learning and innovation.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Operational Excellence:</strong> We
                                pursue excellence in our processes, services and institutional practices through
                                appropriate technologies, disciplined execution and evidence-based improvement.</p>
                            <p style="margin-bottom: 8px; font-size: 16px;"><strong>Responsible Growth:</strong> We use
                                resources responsibly, minimise adverse environmental impacts and support solutions
                                contributing to safer and more sustainable materials and industrial practices.</p>
                        </div>

                        <h4
                            style="color: #059669; font-weight: 700; margin-top: 25px; margin-bottom: 10px; font-size: 1.05rem;">
                            Management Commitment</h4>
                        <p style="color: var(--text-muted); font-size: 16px; margin-bottom: 15px;">
                            The Management of AKC-PTARC is committed to providing the leadership, resources,
                            infrastructure, technology, competent personnel and working environment necessary to
                            implement, maintain and continually improve the Quality Management System.<br><br>
                            The Senior Leadership Team shall actively promote a culture of quality, scientific
                            integrity, impartiality, accountability and continual improvement and shall ensure that this
                            Quality Policy is understood, implemented and supported at all levels of the
                            Institution.<br><br>
                            The Quality Policy shall be communicated to all personnel and persons working for and on
                            behalf of AKC-PTARC, made available to relevant interested parties, and periodically
                            reviewed to ensure its continuing suitability, adequacy and effectiveness.
                        </p>

                        <div
                            style="background: rgba(5, 150, 105, 0.1); border-left: 4px solid #059669; padding: 15px 20px; margin-top: 25px; border-radius: 4px;">
                            <h4 style="color: #059669; font-weight: 600; margin-bottom: 5px; font-size: 16px;">OUR
                                QUALITY PROMISE</h4>
                            <p
                                style="color: #059669; font-size: 16px; font-style: italic; font-weight: 600; margin: 0;">
                                "We create confidence in every result and value in every insight through competent
                                science, disciplined laboratory practice and the continuous pursuit of better
                                solutions."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="core-values" style="background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); padding: 85px 0;">
        <div class="container">
            <div class="section-header center reveal" style="text-align: center; margin-bottom: 35px;">
                <div class="section-badge center">
                    <span class="line"></span> WHAT WE STAND FOR
                </div>
                <h2 style="font-size: 34px; font-weight: 800; color: #081D33; margin-top: 0; margin-bottom: 0;">Our Core Values</h2>
            </div>

            <div class="values-grid reveal-group">
                <div class="value-card reveal-child">
                    <div class="value-icon-circle">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#081D33" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v18"/>
                            <path d="M6 7l6-2 6 2"/>
                            <path d="M6 7l-3 6h6l-3-6z"/>
                            <path d="M18 7l-3 6h6l-3-6z"/>
                            <path d="M8 21h8"/>
                        </svg>
                        <span class="badge-check"><i class="fa-solid fa-check"></i></span>
                    </div>
                    <h3>Integrity</h3>
                </div>

                <div class="value-card reveal-child">
                    <div class="value-icon-circle">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#081D33" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="5" stroke="#60A5FA"/>
                            <circle cx="12" cy="12" r="1.5" fill="#0A58CA" stroke="#0A58CA"/>
                            <path d="M21 3l-7.5 7.5" stroke="#0A58CA" stroke-width="2"/>
                            <path d="M17 3h4v4" stroke="#0A58CA" stroke-width="1.8"/>
                        </svg>
                    </div>
                    <h3>Precision</h3>
                </div>

                <div class="value-card reveal-child">
                    <div class="value-icon-circle">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#081D33" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 18h6"/>
                            <path d="M10 21h4"/>
                            <path d="M12 2v2" stroke="#0A58CA"/>
                            <path d="M12 6a4.5 4.5 0 0 0-2.8 8c.6.5.8 1.1.8 1.8h4c0-.7.2-1.3.8-1.8A4.5 4.5 0 0 0 12 6z"/>
                            <path d="M5 5l1.5 1.5" stroke="#0A58CA"/>
                            <path d="M19 5l-1.5 1.5" stroke="#0A58CA"/>
                            <path d="M2 12h2" stroke="#0A58CA"/>
                            <path d="M20 12h2" stroke="#0A58CA"/>
                        </svg>
                    </div>
                    <h3>Innovation</h3>
                </div>

                <div class="value-card reveal-child">
                    <div class="value-icon-circle">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#081D33" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M9 12l2 2 4-4" stroke="#0A58CA" stroke-width="2.2"/>
                        </svg>
                    </div>
                    <h3>Safety</h3>
                </div>

                <div class="value-card reveal-child">
                    <div class="value-icon-circle">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#081D33" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 15h2"/>
                            <path d="M6.8 11.5l2.7-2.7a2 2 0 0 1 2.8 0L14 10.5l4-4a2 2 0 0 1 2.8 0l1.2 1.2"/>
                            <path d="M2 13.5l1.2-1.2a2 2 0 0 1 2.8 0L10 16.3l1.5-1.5"/>
                            <path d="M14 14l2.5 2.5a2 2 0 0 0 2.8 0l2.7-2.7"/>
                            <path d="M9 3.5l.6 1.5" stroke="#0A58CA" stroke-width="1.6"/>
                            <path d="M12 2v2" stroke="#0A58CA" stroke-width="1.6"/>
                            <path d="M15 3.5l-.6 1.5" stroke="#0A58CA" stroke-width="1.6"/>
                        </svg>
                    </div>
                    <h3>Customer Commitment</h3>
                </div>

                <div class="value-card reveal-child">
                    <div class="value-icon-circle">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#081D33" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                            <circle cx="12" cy="12" r="7"/>
                            <polygon points="12 8.5 13.1 10.7 15.5 11.1 13.8 12.7 14.2 15.1 12 14 9.8 15.1 10.2 12.7 8.5 11.1 10.9 10.7 12 8.5" fill="#0A58CA" stroke="#0A58CA" stroke-width="0.8"/>
                        </svg>
                    </div>
                    <h3>Technical Excellence</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership & Key Advisors Section -->

    <!-- Advantage / Why Choose Us Section -->
    <section class="advantage-section" style="background: var(--white); padding: 90px 0;">
        <div class="container">
            <div class="section-header center reveal"
                style="text-align: center; max-width: 800px; margin: 0 auto 50px;">
                <div class="section-badge center">
                    <span class="line"></span> OUR ADVANTAGE
                </div>
                <h2 style="font-size: 32px; font-weight: 600; color: #081D33; margin-top: 0; margin-bottom: 8px;">Why
                    Choose Us</h2>
                <p style="font-size: 16px; line-height: 1.7; color: #64748b; margin-top: 0;">Delivering accredited
                    precision, cutting-edge infrastructure, and trusted technical expertise across testing disciplines.
                </p>
            </div>

            <div class="reveal-group"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px;">
                <!-- Card 1: Certified Industry Experts -->
                <div class="reveal-child"
                    style="background: linear-gradient(135deg, #0A58CA 0%, #081D33 100%); border-radius: 16px; padding: 32px 26px; color: #ffffff; box-shadow: 0 10px 25px rgba(8,29,51,0.12); display: flex; flex-direction: column; justify-content: space-between; min-height: 180px; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.1);"
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 35px rgba(10,88,202,0.3)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 25px rgba(8,29,51,0.12)';">
                    <div
                        style="width: 56px; height: 56px; border-radius: 12px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.65rem; margin-bottom: 22px; color: #ffffff; border: 1px solid rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <h3
                        style="font-size: 20px; font-weight: 600; margin: 0; color: #ffffff; line-height: 1.35;">
                        Certified Industry Experts</h3>
                </div>

                <!-- Card 2: Advanced Testing Methods -->
                <div class="reveal-child"
                    style="background: linear-gradient(135deg, #0A58CA 0%, #081D33 100%); border-radius: 16px; padding: 32px 26px; color: #ffffff; box-shadow: 0 10px 25px rgba(8,29,51,0.12); display: flex; flex-direction: column; justify-content: space-between; min-height: 180px; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.1);"
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 35px rgba(10,88,202,0.3)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 25px rgba(8,29,51,0.12)';">
                    <div
                        style="width: 56px; height: 56px; border-radius: 12px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.65rem; margin-bottom: 22px; color: #ffffff; border: 1px solid rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-flask-vial"></i>
                    </div>
                    <h3
                        style="font-size: 20px; font-weight: 600; margin: 0; color: #ffffff; line-height: 1.35;">
                        Advanced Testing Methods</h3>
                </div>

                <!-- Card 3: Fast Turnaround -->
                <div class="reveal-child"
                    style="background: linear-gradient(135deg, #0A58CA 0%, #081D33 100%); border-radius: 16px; padding: 32px 26px; color: #ffffff; box-shadow: 0 10px 25px rgba(8,29,51,0.12); display: flex; flex-direction: column; justify-content: space-between; min-height: 180px; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.1);"
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 35px rgba(10,88,202,0.3)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 25px rgba(8,29,51,0.12)';">
                    <div
                        style="width: 56px; height: 56px; border-radius: 12px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.65rem; margin-bottom: 22px; color: #ffffff; border: 1px solid rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-bolt-lightning"></i>
                    </div>
                    <h3
                        style="font-size: 20px; font-weight: 600; margin: 0; color: #ffffff; line-height: 1.35;">
                        Fast Turnaround</h3>
                </div>

                <!-- Card 4: End-to-End Support -->
                <div class="reveal-child"
                    style="background: linear-gradient(135deg, #0A58CA 0%, #081D33 100%); border-radius: 16px; padding: 32px 26px; color: #ffffff; box-shadow: 0 10px 25px rgba(8,29,51,0.12); display: flex; flex-direction: column; justify-content: space-between; min-height: 180px; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.1);"
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 35px rgba(10,88,202,0.3)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='0 10px 25px rgba(8,29,51,0.12)';">
                    <div
                        style="width: 56px; height: 56px; border-radius: 12px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.65rem; margin-bottom: 22px; color: #ffffff; border: 1px solid rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h3
                        style="font-size: 20px; font-weight: 600; margin: 0; color: #ffffff; line-height: 1.35;">
                        End-to-End Support</h3>
                </div>
            </div>
        </div>
    </section>
    <!-- What We Do Section -->
    <section class="what-we-do" style="background: var(--white);">
        <div class="container">
            <div class="section-header center reveal">
                <div class="section-badge center">
                    <span class="line"></span> OUR CAPABILITIES
                </div>
                <h2 style="font-size: 32px; font-weight: 600; color: #081D33; margin-top: 0; margin-bottom: 8px;">What
                    We Do</h2>
                <p style="font-size: 16px; line-height: 1.7;">Comprehensive testing and quality solutions across the
                    full industrial lifecycle.</p>
            </div>

            <div class="wwd-grid reveal-group">
                <div class="wwd-card reveal-child" style="background: var(--white);">
                    <div class="icon" style="background: rgba(10, 88, 202, 0.05); border-radius: 12px;"><i
                            class="fa-solid fa-vial"></i></div>
                    <h3>Testing Services</h3>
                    <p>Accredited chemical, physical, and mechanical testing for polymers, packaging materials,
                        textiles, rubber, and industrial products — with certified, audit-ready reports.</p>

                </div>
                <div class="wwd-card reveal-child" style="background: var(--white);">
                    <div class="icon" style="background: rgba(10, 88, 202, 0.05); border-radius: 12px;"><i
                            class="fa-solid fa-clipboard-check" style="color: #10B981;"></i></div>
                    <h3>Quality Assurance</h3>
                    <p>Systematic QA programmes covering incoming material inspection, in-process quality checks, and
                        final product compliance verification.</p>

                </div>
                <div class="wwd-card reveal-child" style="background: var(--white);">
                    <div class="icon" style="background: rgba(10, 88, 202, 0.05); border-radius: 12px;"><i
                            class="fa-solid fa-magnifying-glass-chart" style="color: var(--dark-blue);"></i></div>
                    <h3>Industrial Inspection</h3>
                    <p>On-site and in-lab inspection services for manufacturing facilities, raw material suppliers, and
                        production processes.</p>

                </div>
                <div class="wwd-card reveal-child" style="background: var(--white);">
                    <div class="icon" style="background: rgba(10, 88, 202, 0.05); border-radius: 12px;"><i
                            class="fa-solid fa-book-open" style="color: var(--accent-red);"></i></div>
                    <h3>Technical Training</h3>
                    <p>Specialised testing for electrical properties, thermal behaviour, optical characteristics, and
                        rheological performance of advanced materials.</p>

                </div>
                <div class="wwd-card reveal-child" style="background: var(--white);">
                    <div class="icon" style="background: rgba(10, 88, 202, 0.05); border-radius: 12px;"><i
                            class="fa-solid fa-wrench" style="color: #64748B;"></i></div>
                    <h3>Support Services</h3>
                    <p>Advisory support for regulatory compliance, product certification, import-export requirements,
                        and quality system development.</p>

                </div>
                <div class="wwd-card reveal-child" style="background: var(--white);">
                    <div class="icon" style="background: rgba(10, 88, 202, 0.05); border-radius: 12px;"><i
                            class="fa-solid fa-box-open" style="color: #D97706;"></i></div>
                    <h3>Packaging Validation</h3>
                    <p>End-to-end validation testing for food-grade, pharmaceutical, and industrial packaging — covering
                        barrier properties, migration, shelf-life, and seal integrity.</p>

                </div>
            </div>
        </div>
    </section>

    <!-- Industries We Serve Section -->
    <section class="industries-serve" style="background: var(--bg-light); padding: 100px 0;">
        <div class="container">
            <div class="section-header center reveal">
                <div class="section-badge center">
                    <span class="line"></span> DISCIPLINES WE CATER TO
                </div>
                <h2 style="font-size: 32px; font-weight: 600; color: #081D33; margin-top: 0; margin-bottom: 8px;">
                    Comprehensive Testing for Every Need</h2>
                <p style="font-size: 16px; line-height: 1.7; margin-top: 0;">Specialized testing expertise across four
                    core scientific and engineering disciplines.</p>
            </div>

            <div class="industries-grid reveal-group">
                <a href="dynamic-discipline.php?slug=chemical" class="industry-card reveal-child"
                    style="text-decoration: none; color: inherit; display: block; cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    <div class="ind-icon-wrap"><i class="fa-solid fa-flask" style="color: #10B981;"></i></div>
                    <h3 style="color: var(--dark-blue);">Chemical Testing</h3>
                    <p>Material composition analysis, corrosion testing, elemental analysis, polymer characterization,
                        and chemical compatibility evaluation.</p>
                    <div class="pills">
                        <span>Composition</span><span>Corrosion</span>
                        <span>Elemental</span><span>Polymer</span>
                    </div>
                </a>
                <a href="dynamic-discipline.php?slug=mechanical" class="industry-card reveal-child"
                    style="text-decoration: none; color: inherit; display: block; cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    <div class="ind-icon-wrap"><i class="fa-solid fa-gear" style="color: #94A3B8;"></i></div>
                    <h3 style="color: var(--dark-blue);">Mechanical Testing</h3>
                    <p>Tensile strength, hardness, fatigue, impact resistance, and structural integrity testing using
                        precision instruments and ASTM/ISO methods.</p>
                    <div class="pills">
                        <span>Tensile</span><span>Hardness</span>
                        <span>Fatigue</span><span>Impact</span>
                    </div>
                </a>
                <a href="dynamic-discipline.php?slug=biological" class="industry-card reveal-child"
                    style="text-decoration: none; color: inherit; display: block; cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    <div class="ind-icon-wrap"><i class="fa-solid fa-dna" style="color: #EC4899;"></i></div>
                    <h3 style="color: var(--dark-blue);">Biological Testing</h3>
                    <p>Biocompatibility, sterility, microbial limits, endotoxin testing, and biological safety
                        evaluation for medical and pharmaceutical industries.</p>
                    <div class="pills">
                        <span>Biocompatibility</span><span>Sterility</span>
                        <span>Microbial</span><span>Endotoxin</span>
                    </div>
                </a>
                <a href="dynamic-discipline.php?slug=electrical" class="industry-card reveal-child"
                    style="text-decoration: none; color: inherit; display: block; cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    <div class="ind-icon-wrap"><i class="fa-solid fa-bolt" style="color: #F59E0B;"></i></div>
                    <h3 style="color: var(--dark-blue);">Electrical Testing</h3>
                    <p>Dielectric strength, insulation resistance, EMI/EMC testing, component validation, and electrical
                        safety compliance across industries.</p>
                    <div class="pills">
                        <span>Dielectric</span><span>Insulation</span>
                        <span>EMI/EMC</span><span>Safety</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Our Testing Process Section -->
    <section class="testing-process" style="padding: 100px 0;">
        <div class="container">
            <div class="section-header center reveal">
                <div class="section-badge center" style="color: #ffffff;">
                    <span class="line" style="background-color: #94A3B8;"></span> HOW WE WORK
                </div>
                <h2 style="font-size: 32px; font-weight: 600; color: #ffffff; margin-top: 0; margin-bottom: 8px;">Our
                    Testing Process</h2>
                <p style="font-size: 16px; line-height: 1.7; color: rgba(255, 255, 255, 0.7); margin-top: 0;">From
                    enquiry to report — a transparent, structured workflow
                    designed<br>around your needs.</p>
            </div>

            <div class="process-timeline-grid reveal-group">
                <!-- Row 1 -->
                <div class="process-step reveal-child">
                    <div class="step-badge">1</div>
                    <h4>Fill the Enquiry Form</h4>
                    <p>Submit your testing requirements through our contact form — specifying materials, standards,
                        timelines, and any special conditions.</p>
                </div>
                <div class="timeline-center">
                    <div class="timeline-icon"><i class="fa-solid fa-microscope"></i></div>
                </div>
                <div class="process-step reveal-child">
                    <div class="step-badge">2</div>
                    <h4>Requirement Analysis</h4>
                    <p>Our team reviews your submission, clarifies scope, recommends applicable test standards, and
                        provides a detailed quote within 24 hours.</p>
                </div>

                <!-- Row 2 -->
                <div class="process-step reveal-child">
                    <div class="step-badge">3</div>
                    <h4>Testing & Validation</h4>
                    <p>Our certified engineers execute all testing protocols using calibrated, precision instruments
                        under strict quality-controlled conditions.</p>
                </div>
                <div class="timeline-center">
                    <div class="timeline-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                </div>
                <div class="process-step reveal-child">
                    <div class="step-badge">4</div>
                    <h4>Detailed Reporting</h4>
                    <p>Comprehensive test reports with raw data, analysis, pass/fail status, and actionable
                        recommendations delivered in your preferred format.</p>
                </div>

                <!-- Row 3 -->
                <div class="process-step reveal-child">
                    <div class="step-badge">5</div>
                    <h4>Quality Review</h4>
                    <p>Multi-level internal QA review ensures every data point, calculation, and conclusion meets the
                        highest standards of accuracy.</p>
                </div>
                <div class="timeline-center">
                    <div class="timeline-icon"><i class="fa-solid fa-circle-check"></i></div>
                </div>
                <div class="process-step reveal-child">
                    <div class="step-badge">6</div>
                    <h4>Client Delivery & Support</h4>
                    <p>Certified reports delivered on schedule, with full post-delivery consultation, archive access,
                        and ongoing technical support.</p>
                </div>

                <!-- The continuous line in the background -->
                <div class="timeline-line-continuous"></div>
            </div>
        </div>
    </section> <!-- Client Voices Section -->
    <section class="client-voices" style="background: var(--bg-light); padding: 100px 0;">
        <div class="container">
            <div class="voices-header reveal">
                <div>
                    <div class="section-badge">
                        <span class="line"></span> CLIENT VOICES
                    </div>
                    <h2 style="font-size: 32px; font-weight: 600; color: #081D33; margin-top: 0; margin-bottom: 8px;">
                        What Our Clients Say</h2>
                    <p style="font-size: 16px; line-height: 1.7; color: var(--text-muted); margin-top: 0;">Real feedback
                        from the industry leaders who trust AKC-PTARC to deliver<br>precision testing and quality
                        assurance that makes a difference.</p>
                </div>
                <div class="rating-box">
                    <div class="score">4.9 <div class="stars"><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    </div>
                    <div class="rating-text">Overall Client Rating<br>Based on 200+ client engagements across all
                        testing domains</div>
                </div>
            </div>

            <div class="testimonials-slider reveal-group">
                <div class="testimonial-card reveal-child">
                    <div class="quote-mark">"</div>
                    <p>AKC-PTARC has been our go-to testing partner for over 5 years. Their precision and turnaround
                        times are
                        unmatched. The quality of their reports has helped us achieve full regulatory compliance without
                        delays.</p>
                    <div class="client-info">
                        <div class="avatar">R</div>
                        <div>
                            <h4>Rajesh Kumar</h4>
                            <span>QA Director, AutoTech Industries</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card active reveal-child">
                    <div class="quote-mark">"</div>
                    <p>The technical expertise at AKC-PTARC is phenomenal. They handled our complex aerospace material
                        testing
                        with incredible accuracy and professionalism. An indispensable partner for critical quality
                        requirements.</p>
                    <div class="client-info">
                        <div class="avatar">S</div>
                        <div>
                            <h4>Sanjay Mehta</h4>
                            <span>Operations Head, AeroPrecision Ltd.</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card reveal-child">
                    <div class="quote-mark">"</div>
                    <p>From biocompatibility to electrical safety testing, AKC-PTARC delivers end-to-end quality
                        solutions
                        that integrate seamlessly with our production. Reliable, thorough, and always on time.</p>
                    <div class="client-info">
                        <div class="avatar">P</div>
                        <div>
                            <h4>Priya Sharma</h4>
                            <span>VP Quality, MedPack Solutions</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Accreditations & Certifications Section -->
    <section class="accreditations-section" style="background: var(--bg-light); padding: 100px 0;">
        <div class="container">
            <div class="section-header center reveal">
                <div class="section-badge center">
                    <span class="line"></span> STANDARDS WE UPHOLD
                </div>
                <h2 style="font-size: 32px; font-weight: 600; color: #081D33; margin-top: 0; margin-bottom: 8px;">
                    Recognised. Accredited. Trusted.</h2>
            </div>

            <div class="reveal-group"
                style="display: flex; flex-wrap: wrap; justify-content: center; gap: 18px 20px; max-width: 1050px; margin: 0 auto;">
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-award" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">NABL Accreditation – ISO/IEC
                        17025:2017</span>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-check-double" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">ISO 9001 Quality Management System</span>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-seedling" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">ISO 14001 Environmental Management System</span>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-shield-heart" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">ISO 45001 Occupational Health &amp; Safety</span>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-graduation-cap" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">ISO 21001 Educational Organizations Management</span>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-shield-halved" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">GMP Certified Laboratory Practices</span>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-leaf" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">OECD GLP Compliance</span>
                </div>
                <div class="reveal-child"
                    style="background: var(--white); padding: 18px 28px; border-radius: 50px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.25s ease, box-shadow 0.25s ease;">
                    <i class="fa-solid fa-globe" style="color: #CF3438; font-size: 1.4rem;"></i>
                    <span style="font-weight: 700; color: var(--dark-blue);">ILAC-MRA Member</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Read More Modal -->
    <div id="vmModal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div
            style="background: white; border-radius: 16px; width: 90%; max-width: 900px; padding: 40px; position: relative; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            <button onclick="closeModal()"
                style="position: absolute; top: 20px; right: 20px; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #666;"><i
                    class="fa-solid fa-xmark"></i></button>
            <h3 id="vmModalTitle"
                style="font-size: 24px; font-weight: 600; margin-bottom: 15px; color: var(--primary-blue);">Title</h3>
            <p id="vmModalDesc"
                style="color: var(--text-muted); line-height: 1.6; margin-bottom: 25px; font-size: 16px;">Desc</p>
            <div id="vmModalContent" style="display: block;">
            </div>
        </div>
    </div>

    <script>
        function openModal(cardId) {
            const card = document.getElementById(cardId);
            const title = card.querySelector('.card-title').innerHTML;
            const desc = card.querySelector('.card-desc').innerHTML;

            // Clone the list element itself so we don't put li's directly into a div, or block elements directly into a ul
            const listElement = card.querySelector('.vm-list').cloneNode(true);
            listElement.style.display = 'block'; // Ensure it's visible in the modal

            document.getElementById('vmModalTitle').innerHTML = title;

            // Adjust title color based on card theme
            if (cardId === 'card-mission') {
                document.getElementById('vmModalTitle').style.color = '#e11d48'; // Red theme
            } else if (cardId === 'card-quality') {
                document.getElementById('vmModalTitle').style.color = '#059669'; // Green theme
            } else {
                document.getElementById('vmModalTitle').style.color = 'var(--primary-blue)'; // Blue theme
            }

            document.getElementById('vmModalDesc').innerHTML = desc;

            const modalContent = document.getElementById('vmModalContent');
            modalContent.innerHTML = ''; // Clear previous content
            modalContent.appendChild(listElement);

            const modal = document.getElementById('vmModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeModal() {
            const modal = document.getElementById('vmModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Re-enable background scrolling
        }

        // Close modal when clicking outside the white box
        window.onclick = function (event) {
            const modal = document.getElementById('vmModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</main>

<?php include 'includes/footer.php'; ?>