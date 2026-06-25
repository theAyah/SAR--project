<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <df-messenger chat-title="SAR" agent-id="bcc2ec72-7fe6-41da-9084-ad05fd2c0ccb" language-code="en"
                  chat-icon="images/chat-icon.png"> </df-messenger>
    <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>

    <meta http-equiv="refresh" content="43200">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" 
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="CSS/style1.css">

    <style>

        .gallery-page-body {
            background-color: #fafafa;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
        }

     
        .scroll-section {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .scroll-section.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* (Hero Showcase) */
        .hero-section {
            display: flex;
            width: 100%;
            height: calc(100vh - 80px);
            margin-top: 80px;
            box-sizing: border-box;
            background-color: #ffffff;
        }

        .hero-info-side {
            flex: 0 0 40%;
            background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #000000;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 10;
        }

        .destination-track-badge {
            color: var(--primary, #379675);
            background: rgba(55, 150, 117, 0.15);
            border: 1px solid rgba(55, 150, 117, 0.3);
            padding: 6px 16px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 30px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 15px;
            line-height: 1;
            color: #313131;
            text-transform: uppercase;
        }

        .hero-desc {
            font-size: 0.95rem;
            color: #626262;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

       
        .immersive-action-btn {
            background: #379675;

    color: white;

    padding: 14px 24px;

    border-radius: 999px;

    transition: .4s;
        }

        .immersive-action-btn:hover {
            background-color: #1f5743 !important;
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(55, 150, 117, 0.6) !important;
        }

        .btn-explore {
            background: rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.2);
            color: #000000;
            padding: 14px 24px;
            border-radius: 999px;
            font-weight: 400;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;

            
        }

        .btn-explore:hover {
            background: rgba(0, 0, 0, 0.15);
        }

        .hero-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            padding-top: 20px;
        }

        .nav-arrows-group {
            display: flex;
            gap: 12px;
        }

        .arrow-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #000000;
            cursor: pointer;
            transition: 0.3s;
            display: grid;
            place-items: center;
        }

        .arrow-btn:hover {
            background: var(--primary, #379675);
            border-color: var(--primary, #379675);
        }

        .nav-counter {
            font-size: 1rem;
            font-weight: 600;
            color: #64748b;
        }

        #currIdx { color: #fff; }

        .hero-strips-side {
            flex: 1;
            display: flex;
            height: 100%;
        }

        .slide-strip {
            flex: 1;
            position: relative;
            background-image: var(--bg-url);
            background-size: cover;
            background-position: center;
            cursor: pointer;
            transition: all 0.7s cubic-bezier(0.25, 1, 0.5, 1);
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            padding: 40px 20px;
        }

        .strip-dark-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.4) 0%, rgba(65, 65, 66, 0.9) 100%);
            transition: 0.5s;
        }

        .slide-strip:hover .strip-dark-overlay {
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.1) 0%, rgba(2, 6, 23, 0.7) 100%);
        }

        .strip-text-label {
            position: relative;
            z-index: 5;
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 600;
            text-transform: uppercase;
            transform: rotate(-90deg) translate(20px, 0);
            transform-origin: left bottom;
            white-space: nowrap;
            transition: all 0.5s;
            opacity: 0.6;
            margin: 10px
        }

        .slide-strip.active {
            flex: 3;
            cursor: default;
        }

        .slide-strip.active .strip-dark-overlay { background: rgba(2, 6, 23, 0.25); }

        .slide-strip.active .strip-text-label {
            transform: rotate(0deg) translate(0, 0);
            opacity: 1;
            font-size: 1.8rem;
            font-weight: 800;
            border-left: 4px solid var(--primary, #379675);
            padding-left: 15px;
        }

        
        .station-experience-section {
            padding: 60px 0;
            background-color: #ffffff;
        }

        .station-block-card {
            padding: 40px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .experience-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .station-info-panel-layout {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }

        .station-info-panel-layout h3 {
            font-size: 2rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 5px;
        }

        .station-track-indicator {
            font-size: 0.85rem;
            color: var(--primary, #379675);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: block;
        }

        .station-meta-info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            margin-bottom: 25px;
            font-size: 0.95rem;
            color: #475569;
            line-height: 1.8;
        }

        .station-meta-info-box strong {
            color: #0f172a;
        }

       
        .services-icons-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .service-icon-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .service-icon-box i {
            font-size: 1.2rem;
            color: var(--primary, #379675);
            background: rgba(55, 150, 117, 0.08);
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 8px;
        }

        .service-icon-box span {
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
        }


        .gallery-scrollable-content {
            padding-top: 30px;
            background-color: #fafafa;
        }

        .section-title-accent {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 35px;
            position: relative;
        }

        .section-title-accent::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: var(--primary, #379675);
            margin: 10px auto 0 auto;
            border-radius: 2px;
        }

        .gallery-dynamic-layout {
            margin-top: 50px;
            padding: 0 20px;
        }

        .zigzag-row {
            display: flex;
            align-items: center;
            gap: 50px;
            margin-bottom: 80px;
        }

        .zigzag-row.reverse { flex-direction: row-reverse; }
        .zigzag-text, .zigzag-image { flex: 1; }

        .zigzag-badge {
            background: var(--primary-light, #dad9d9);
            color: var(--primary, #379675);
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 12px;
        }
        
        .zigzag-badge-right {
            background: var(--primary-light, #dad9d9);
            color: var(--primary, #379675);
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 12px;
            left: 100;
        }

        .zigzag-text h3 { font-size: 1.8rem; font-weight: 700; color: #1a1a1a; margin-bottom: 15px; }
        .zigzag-text p { font-size: 0.95rem; color: #908c8c; line-height: 1.7; margin-bottom: 20px; }

        .zigzag-link {
            color: var(--primary, #379675);
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: 0.3s ease;
        }
        .zigzag-link i { margin-left: 5px; transition: 0.3s; }
        .zigzag-link:hover i { transform: translateX(5px); }

        .gallery-rich-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
            border: 1px solid #e5e5e5;
        }

        .full-width-showcase {
            position: relative;
            width: 100%;
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 80px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.1);
        }

        .full-showcase-img { width: 100%; height: 100%; object-fit: cover; }

        .showcase-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, rgba(0,0,0,0.1) 40%, rgba(15, 23, 42, 0.85) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
            color: #fff;
        }

        .showcase-overlay h3 { font-size: 2rem; font-weight: 700; margin-bottom: 10px; }
        .showcase-overlay p { font-size: 1rem; color: #e2e8f0; max-width: 700px; line-height: 1.5; }

        .map-section-wrapper {
            display: flex;
            align-items: center;
            gap: 40px;
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            margin-bottom: 60px;
        }

   
        .gallery-video-section { margin-top: 20px; padding-bottom: 40px; }
        .video-cinematic-card {
            background: #111827;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .video-header-overlay { text-align: center; margin-bottom: 30px; }
        .video-badge {
            background: rgba(55, 150, 117, 0.2);
            color: var(--primary, #379675);
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 12px;
        }

        .video-header-overlay h2 { color: #ffffff; font-size: 1.8rem; font-weight: 700; margin-bottom: 8px; }
        .video-header-overlay p { color: #9ca3af; font-size: 0.95rem; }
        .video-container-frame {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            border: 4px solid rgba(255, 255, 255, 0.03);
            background: #000;
        }
        .video-container-frame video { width: 100%; display: block; aspect-ratio: 16 / 9; }

        
        @media (max-width: 992px) {
            .hero-section { flex-direction: column; height: auto; }
            .hero-info-side { flex: 1; padding: 30px; }
            .hero-title { font-size: 2.5rem; }
            .hero-strips-side { flex: 1.5; height: 400px; }
            .strip-text-label { font-size: 1rem; }
            .services-icons-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .zigzag-row, .zigzag-row.reverse, .map-section-wrapper {
                flex-direction: column; grid-template-columns: 1fr; gap: 25px;
            }
            .services-icons-grid { grid-template-columns: 1fr; }
            .gallery-rich-img { height: 250px; }
            .full-width-showcase { height: 280px; }
            .video-cinematic-card { padding: 20px; }
        }
    </style>
</head>

<body class="gallery-page-body">
   <nav class="navbar">
        <div class="container nav-container">
            <div class="logo">
                <img src="images/Logos/TheCollageLogo.png" alt="The Collage Logo">
                <img src="images/Logos/UniversityLogo.png" alt="University Logo">
            </div>

              <button class="hamburger-btn" id="mobileHamburger" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="main-menu" id="navbarMenu" >
                <ul>
                    <li><a href="Home.php">Home</a></li>
                    <li><a class="active" href="Gallery.php">Gallery</a></li>
                    
                    <?php if(isset($_SESSION['username'])): ?>
                        <li><a href="BookTicket.php"><i class="fa-solid fa-ticket"></i> Book Ticket</a></li>
                        <li><a href="profile.php"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></a></li>
                        <li><a href="logout.php" style="color: #ff4d4d;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                        <li><a href="CreateAccount.php">Create Account</a></li>
                        <li><a href="SignIn.php"><i class="fa-solid fa-user"></i> Sign In</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="nav-right">
                <div class="dropdown">
                    <button class="btn btn-dark">Contact Us</button>
                    <div class="dropdown-menu">
                        <a href="https://www.linkedin.com/company/sarsaudirailway"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="https://twitter.com/SARSaudiRailway"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="mailto:customercare@sar.com.sa"><i class="fa-solid fa-envelope"></i></a>
                        <span class="phone">8001262000</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-info-side">
            <div class="info-content-wrapper">
                <span class="destination-track-badge" id="trackBadge">Capital Hub</span>
                <h1 class="hero-title" id="destTitle">Riyadh</h1>
                <p class="hero-desc" id="destDesc">
                    The magnificent central hub where your journey begins. A grand architectural landmark bridging traditional desert heritage with high-tech logistics.
                </p>
                <div class="hero-buttons">
                    <a href="BookTicket.php" class="immersive-action-btn">Book This Track</a>
                    <a href="#station-Riyadh" class="btn-explore" id="exploreStationBtn"> Station Experience</a>
                </div>
            </div>

            <div class="hero-nav">
                <div class="nav-arrows-group">
                    <button class="arrow-btn" id="prevDest"><i class="fa-solid fa-arrow-left"></i></button>
                    <button class="arrow-btn" id="nextDest"><i class="fa-solid fa-arrow-right"></i></button>
                </div>
                <div class="nav-counter"><span id="currIdx">01</span> / <span id="totalIdx">04</span></div>
            </div>
        </div>

        <div class="hero-strips-side">
            <div class="slide-strip active" data-index="0" data-title="Riyadh" data-track="Capital Hub" data-desc="The magnificent central hub where your journey begins. A grand architectural landmark bridging traditional desert heritage with high-tech logistics." style="--bg-url: url('images/Riyadh.jpg');">
                <div class="strip-dark-overlay"></div>
                <div class="strip-text-label">Riyadh</div>
            </div>
            <div class="slide-strip" data-index="1" data-title="Dammam" data-track="East Network" data-desc="Experience the breath of the eastern coast. Connecting industries, gorgeous beaches, and vibrant city life seamlessly through high-speed networks." style="--bg-url: url('images/DammamEthraa.jpeg');">
                <div class="strip-dark-overlay"></div>
                <div class="strip-text-label">Dammam</div>
            </div>
            <div class="slide-strip" data-index="2" data-title="Al Qassim" data-track="North Network" data-desc="The golden heart of agriculture and heritage. Famous for ancient farms and traditional markets, served by a futuristic transit station." style="--bg-url: url('images/Alqassim2.jpeg');">
                <div class="strip-dark-overlay"></div>
                <div class="strip-text-label">Al Qassim</div>
            </div>
            <div class="slide-strip" data-index="3" data-title="Hail" data-track="North Network" data-desc="Nestled between Shammar mountains, Hail represents legendary hospitality and timeless history. Explore the north with absolute ease." style="--bg-url: url('images/Hail1.jpg');">
                <div class="strip-dark-overlay"></div>
                <div class="strip-text-label">Hail</div>
            </div>
        </div>
    </section> 

    <section class="station-experience-section">
        <div class="experience-container">
            <h2 class="section-title-accent">Station Experience & Services</h2>
            
            <div class="station-block-card scroll-section" id="station-Riyadh">
                <div class="station-info-panel-layout">
                    <h3>Riyadh Terminal</h3>
                    <span class="station-track-indicator">Capital Central Hub</span>
                    
                    <div class="station-meta-info-box">
                        <strong>Address:</strong> SAR Railway Station, 3612 King Khalid airport, Unit 1, Ar Riyadh 13422 – 7032, Kingdom of Saudi Arabia<br>
                        <strong>GPS Link:</strong> 24.855658, 46.764703<br>
                        <strong>Station Opening Times:</strong> Sun - Thu: 03:10 – 00:00* | Fri & Sat: 06:00 – 00:00* (*Next day)<br>
                        <strong>Ticket Office Opening Times:</strong> Sun – Wed: 03:10 – 19:30 | Thu: 03:10 – 21:00 | Fri & Sat: 06:00 – 19:30
                    </div>

                    <div class="services-icons-grid">
                        <div class="service-icon-box"><i class="fa-solid fa-wifi"></i><span>High-Speed Wi-Fi</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-couch"></i><span>Business Lounge</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-utensils"></i><span>Food Court & Cafes</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-mosque"></i><span>Prayer Rooms</span></div>
                    </div>
                </div>
            </div>

            <div class="station-block-card scroll-section" id="station-Dammam">
                <div class="station-info-panel-layout">
                    <h3>Dammam Terminal</h3>
                    <span class="station-track-indicator">East Network Terminal</span>
                    
                    <div class="station-meta-info-box">
                        <strong>Address:</strong> SAR Dammam Railway Station, Eastern Province, Kingdom of Saudi Arabia<br>
                        <strong>GPS Link:</strong> 26.399201, 49.985231<br>
                        <strong>Station Opening Times:</strong> Open Daily: 05:00 AM – 23:00 PM<br>
                        <strong>Ticket Office Opening Times:</strong>Open Daily: 05:00 AM – 23:00 PM
                    </div>

                    <div class="services-icons-grid">
                        <div class="service-icon-box"><i class="fa-solid fa-wifi"></i><span>Free Station Wi-Fi</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-couch"></i><span>Executive Lounge</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-utensils"></i><span>Snack Corner</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-mosque"></i><span>Mosque Area</span></div>
                    </div>
                </div>
            </div>

            <div class="station-block-card scroll-section" id="station-AlQassim">
                <div class="station-info-panel-layout">
                    <h3>Al Qassim Terminal</h3>
                    <span class="station-track-indicator">North Network Hub</span>
                    
                    <div class="station-meta-info-box">
                        <strong>Address:</strong> SAR Al Qassim Railway Station, 52249, Kingdom of Saudi Arabia<br>
                        <strong>GPS Link:</strong> 26.492228, 44.091504<br>
                        <strong>Station Opening Times:</strong> Sun: 03:00 – 05:30; 07:00 – 21:30 | Mon, Tue & Wed: 07:00 - 21:30 | Thu: 07:00 – 00:15* | Fri & Sat: 09:15 – 21:30 (*Next day)<br>
                        <strong>Ticket Office Opening Times:</strong> Sun: 03:00 – 05:30; 07:00 – 21:30 | Mon, Tue & Wed: 07:00 - 21:30 | Thu: 07:00 – 00:15* | Fri & Sat: 09:15 – 21:30 (*Next day)
                    </div>

                    <div class="services-icons-grid">
                        <div class="service-icon-box"><i class="fa-solid fa-wifi"></i><span>High-Speed Wi-Fi</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-couch"></i><span>Private Cabins Lounge</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-utensils"></i><span>Traditional Cafes</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-mosque"></i><span>Prayer Halls</span></div>
                    </div>
                </div>
            </div>

            <div class="station-block-card scroll-section" id="station-Hail">
                <div class="station-info-panel-layout">
                    <h3>Hail Terminal</h3>
                    <span class="station-track-indicator">North Network Boundary</span>
                    
                    <div class="station-meta-info-box">
                        <strong>Address:</strong> SAR Hail Railway Station, 8889 Kingdom of Saudi Arabia<br>
                        <strong>GPS Link:</strong> 27.684562, 41.755740<br>
                        <strong>Station Opening Times:</strong> Sun & Fri: 00:00 – 03:00; 10:00 – 16:00 | Mon, Tue, Wed, Thu & Sat: 10:00 – 16:00<br>
                        <strong>Ticket Office Opening Times:</strong> Sun & Fri: 00:00 – 03:00; 10:00 – 16:00 | Mon, Tue, Wed, Thu & Sat: 10:00 – 16:00
                    </div>

                    <div class="services-icons-grid">
                        <div class="service-icon-box"><i class="fa-solid fa-wifi"></i><span>Free Wi-Fi Connection</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-couch"></i><span>VIP Lounge Area</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-utensils"></i><span>Local Coffee Shop</span></div>
                        <div class="service-icon-box"><i class="fa-solid fa-mosque"></i><span>Mosque Facilities</span></div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="gallery-scrollable-content">

        <div class="container gallery-dynamic-layout scroll-section">
            <h2 class="section-title-accent">Journey Insights</h2>

            <div class="zigzag-row">
                <div class="zigzag-text">
                    <span class="zigzag-badge">Comfort</span>
                    <h3>Premium Hospitality</h3>
                    <p>Enjoy a luxurious travel experience onboard our business cabins. With spacious seating, tailored meals, and quiet zones, your journey between cities becomes a time to relax or stay productive.</p>
                </div>
                <div class="zigzag-image">
                    <img src="images/firstClass.jpeg" alt="SAR Business Cabin" class="gallery-rich-img">
                </div>
            </div>

            <div class="zigzag-row reverse scroll-section">
                <div class="zigzag-image">
                    <img src="images/sarTrainOld.jpeg" alt="SAR Train in Desert" class="gallery-rich-img">
                </div>
                <div class="zigzag-text">
                    <span class="zigzag-badge-right">Engineering</span>
                    <h3>Through The Golden Sands</h3>
                    <p>Our trains cut through the heart of the Saudi desert, connecting central regions to the north with unmatched stability and aerodynamic speed, engineered to withstand extreme environmental conditions.</p>
                </div>
            </div>

            <div class="full-width-showcase scroll-section">
                <div class="showcase-overlay">
                    <h3>The Gateway to Your Next Destination</h3>
                    <p>Every station is designed as an architectural masterpiece representing the heritage of its region combined with modern global logistics.</p>
                </div>
                <img src="images/sarTrain.jpeg" alt="Main Station Architecture" class="full-showcase-img">
            </div>
                
            </div>
        </div>

        <div class="container gallery-video-section scroll-section">
            <div class="video-cinematic-card">
                <div class="video-header-overlay">
                    <span class="video-badge"><i class="fa-solid fa-play"></i> Promotional Video</span>
                </div>
                <div class="video-container-frame">
                    <video controls>
                        <source src="Video.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>

    </section>

    <section class="footer">
        <p>© 2025-2026 IMSIU / CCIS</p>
        <div class="footer-links" style="margin-top: 10px; text-align: center;">
            <a href="AboutUs.php" style="color: var(--primary, #379675); text-decoration: none; font-size: 0.9rem; font-weight: 500;">About Our Developers</a>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            
          
            const strips = document.querySelectorAll(".slide-strip");
            const destTitle = document.getElementById("destTitle");
            const destTrack = document.getElementById("trackBadge");
            const destDesc = document.getElementById("destDesc");
            const currIdxSpan = document.getElementById("currIdx");
            const exploreStationBtn = document.getElementById("exploreStationBtn");
            
            const prevBtn = document.getElementById("prevDest");
            const nextBtn = document.getElementById("nextDest");
            
            let currentActiveIndex = 0;

            function updateShowcase(index) {
                const activeStrip = strips[index];
                
                strips.forEach(s => s.classList.remove("active"));
                activeStrip.classList.add("active");

                const title = activeStrip.getAttribute("data-title");
                const track = activeStrip.getAttribute("data-track");
                const desc = activeStrip.getAttribute("data-desc");

                [destTitle, destTrack, destDesc].forEach(el => {
                    el.style.opacity = "0";
                    el.style.transform = "translateY(10px)";
                    el.style.transition = "all 0.3s ease";
                });

                setTimeout(() => {
                    destTitle.innerText = title;
                    destTrack.innerText = track;
                    destDesc.innerText = desc;
                    currIdxSpan.innerText = String(index + 1).padStart(2, '0');

                    
                    let targetAnchorId = title === "Al Qassim" ? "station-AlQassim" : `station-${title}`;
                    exploreStationBtn.setAttribute("href", `#${targetAnchorId}`);

                    [destTitle, destTrack, destDesc].forEach(el => {
                        el.style.opacity = "1";
                        el.style.transform = "translateY(0)";
                    });
                }, 300);

                currentActiveIndex = index;
            }

            strips.forEach((strip, idx) => {
                strip.addEventListener("click", () => {
                    if (idx !== currentActiveIndex) updateShowcase(idx);
                });
            });

            if (nextBtn && prevBtn) {
                nextBtn.addEventListener("click", () => {
                    let nextIndex = (currentActiveIndex + 1) % strips.length;
                    updateShowcase(nextIndex);
                });
                prevBtn.addEventListener("click", () => {
                    let prevIndex = (currentActiveIndex - 1 + strips.length) % strips.length;
                    updateShowcase(prevIndex);
                });
            }
            if(exploreStationBtn) {
                exploreStationBtn.addEventListener("click", function(e) {
                    e.preventDefault();
                    const targetSection = document.querySelector(this.getAttribute("href"));
                    if(targetSection) {
                        targetSection.scrollIntoView({ behavior: "smooth" });
                    }
                });
            }

            
            const scrollSections = document.querySelectorAll(".scroll-section");
            const scrollObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                    }
                });
            }, { threshold: 0.12 });

            scrollSections.forEach(section => {
                scrollObserver.observe(section);
            });
        });
        document.addEventListener("DOMContentLoaded", () => {
    const hamburgerBtn = document.getElementById("mobileHamburger");
    const navbarMenu = document.querySelector(".main-menu"); 

    if (hamburgerBtn && navbarMenu) {
        
        hamburgerBtn.addEventListener("pointerdown", (e) => {
            e.preventDefault();
            e.stopPropagation();
            hamburgerBtn.classList.toggle("open");
            navbarMenu.classList.toggle("mobile-open");
        });
        document.addEventListener("pointerdown", (e) => {
            if (!navbarMenu.contains(e.target) && !hamburgerBtn.contains(e.target)) {
                hamburgerBtn.classList.remove("open");
                navbarMenu.classList.remove("mobile-open");
            }
        });
    }
});
    </script>
</body>
</html>