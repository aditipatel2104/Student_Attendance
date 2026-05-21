<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

include "../backend/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Information - P.P. Savani University</title>
    <link rel="stylesheet" href="../assets/css/global-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .university-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .university-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border-radius: 8px;
            padding: 40px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,123,255,.3);
        }
        
        .university-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: white;
        }
        
        .university-header p {
            font-size: 1.2rem;
            margin: 0;
            color: rgba(255,255,255,0.9);
        }
        
        .nav-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            background: white;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .nav-tab {
            padding: 12px 20px;
            background: transparent;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #6c757d;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-tab.active {
            background: #007bff;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,123,255,.3);
        }
        
        .nav-tab:hover {
            color: #007bff;
            transform: translateY(-1px);
        }
        
        .tab-content {
            display: none;
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            animation: fadeIn 0.5s ease-in-out;
        }
        
        .tab-content.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 4px solid #007bff;
        }
        
        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
        }
        
        .info-card h3 {
            color: #212529;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
        }
        
        .info-card .icon {
            width: 35px;
            height: 35px;
            background: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .contact-item:hover {
            background: rgba(0,123,255, 0.1);
            transform: translateX(5px);
        }
        
        .contact-icon {
            width: 30px;
            height: 30px;
            background: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #007bff;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-left: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -35px;
            top: 20px;
            width: 12px;
            height: 12px;
            background: #007bff;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 3px #007bff;
        }
        
        .timeline-year {
            color: #007bff;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }
        
        .photo-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .photo-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .photo-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
        }
        
        .photo-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .photo-card-content {
            padding: 20px;
        }
        
        .photo-card h4 {
            color: #212529;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .photo-card p {
            color: #6c757d;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .category-filter {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 8px 16px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            color: #6c757d;
            transition: all 0.3s ease;
            font-size: 13px;
        }
        
        .filter-btn.active,
        .filter-btn:hover {
            background: #007bff;
            color: white;
            border-color: #007bff;
            transform: translateY(-1px);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #007bff;
            color: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,123,255,.3);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.1);
            transition: left 0.3s ease;
        }
        
        .stat-card:hover::before {
            left: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,123,255,.5);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .stat-card i {
            font-size: 1.2rem;
            margin-top: 10px;
            opacity: 0.8;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            animation: fadeIn 0.3s ease;
        }
        
        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            max-width: 800px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .modal-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 25px 30px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 1.8rem;
            color: white;
        }
        
        .close-modal {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            font-size: 1.5rem;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .close-modal:hover {
            background: rgba(255,255,255,0.3);
            transform: rotate(90deg);
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .detail-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        
        .detail-card h4 {
            color: #007bff;
            margin: 0 0 10px 0;
            font-size: 1.1rem;
        }
        
        .detail-card p {
            margin: 0;
            color: #6c757d;
            line-height: 1.6;
        }
        
        .detail-list {
            list-style: none;
            padding: 0;
        }
        
        .detail-list li {
            padding: 12px;
            background: #f8f9fa;
            margin-bottom: 10px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }
        
        .detail-list li:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .detail-list li i {
            color: #007bff;
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .university-header h1 {
                font-size: 2rem;
            }
            
            .nav-tabs {
                flex-direction: column;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .photo-gallery {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>P.P. Savani University</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="university_info.php" class="active">University Info</a>
        <a href="my_attendance.php">My Attendance</a>
        <a href="monthly_report.php">Monthly Report</a>
        <a href="print_attendance.php">Print Attendance</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="my_leaves.php">My Leaves</a>
        <a href="print_leaves.php">Print Leave Report</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="university-container">
            <div class="university-header">
                <h1><i class="fas fa-university"></i> P.P. Savani University</h1>
                <p>Empowering minds, shaping futures since 1985</p>
            </div>

            <div class="nav-tabs">
                <button class="nav-tab active" onclick="showTab('overview')">
                    <i class="fas fa-info-circle"></i> Overview
                </button>
                <button class="nav-tab" onclick="showTab('contact')">
                    <i class="fas fa-phone"></i> Contact
                </button>
                <button class="nav-tab" onclick="showTab('history')">
                    <i class="fas fa-history"></i> History
                </button>
                <button class="nav-tab" onclick="showTab('events')">
                    <i class="fas fa-calendar-alt"></i> Events
                </button>
                <button class="nav-tab" onclick="showTab('gallery')">
                    <i class="fas fa-images"></i> Gallery
                </button>
            </div>

            <!-- Overview Tab -->
            <div id="overview" class="tab-content active">
                <div class="stats-grid">
                    <div class="stat-card" onclick="openModal('students')">
                        <div class="stat-number">15,000+</div>
                        <div class="stat-label">Students</div>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="stat-card" onclick="openModal('faculty')">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Faculty</div>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="stat-card" onclick="openModal('programs')">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Programs</div>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="stat-card" onclick="openModal('countries')">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Countries</div>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-graduation-cap"></i></div> About Us</h3>
                        <p>P.P. Savani University is a premier institution of higher learning, dedicated to fostering academic excellence, innovation, and character development. We provide world-class education across diverse disciplines, preparing students for global leadership and success.</p>
                    </div>
                    
                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-bullseye"></i></div> Our Mission</h3>
                        <p>To provide transformative education that empowers students to become ethical leaders, critical thinkers, and innovative problem-solvers who contribute positively to society and the global community.</p>
                    </div>
                    
                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-eye"></i></div> Our Vision</h3>
                        <p>To be recognized as a leading university that shapes the future through excellence in teaching, research, and community engagement, fostering a culture of lifelong learning and social responsibility.</p>
                    </div>
                    
                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-award"></i></div> Accreditations</h3>
                        <p>• NAAC A+ Grade<br>• UGC Recognition<br>• NBA Accredited Programs<br>• ISO 9001:2015 Certified<br>• Member of AIU</p>
                    </div>
                </div>
            </div>

            <!-- Contact Tab -->
            <div id="contact" class="tab-content">
                <div class="info-grid">
                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-map-marker-alt"></i></div> Campus Address</h3>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-building"></i></div>
                            <div>
                                <strong>Main Campus</strong><br>
                                Surat-Dabhoi Road, Kosamba<br>
                                Surat, Gujarat - 394125<br>
                                India
                            </div>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-phone"></i></div> Contact Numbers</h3>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <strong>Main Office:</strong><br>
                                +91 261 2397000
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-headset"></i></div>
                            <div>
                                <strong>Student Helpline:</strong><br>
                                +91 261 2397001
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-user-tie"></i></div>
                            <div>
                                <strong>Admissions:</strong><br>
                                +91 261 2397002
                            </div>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-envelope"></i></div> Email Addresses</h3>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <strong>General Inquiries:</strong><br>
                                info@ppsavani.ac.in
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-user-graduate"></i></div>
                            <div>
                                <strong>Admissions:</strong><br>
                                admissions@ppsavani.ac.in
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-flask"></i></div>
                            <div>
                                <strong>Research:</strong><br>
                                research@ppsavani.ac.in
                            </div>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3><div class="icon"><i class="fas fa-clock"></i></div> Office Hours</h3>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-calendar-week"></i></div>
                            <div>
                                <strong>Monday - Friday:</strong><br>
                                9:00 AM - 6:00 PM
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-calendar-day"></i></div>
                            <div>
                                <strong>Saturday:</strong><br>
                                9:00 AM - 2:00 PM
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-times-circle"></i></div>
                            <div>
                                <strong>Sunday:</strong><br>
                                Closed
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Tab -->
            <div id="history" class="tab-content">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">1985</div>
                        <h4>Foundation</h4>
                        <p>P.P. Savani University was established with a vision to provide quality higher education. Started with 3 departments and 200 students.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">1990</div>
                        <h4>First Graduation</h4>
                        <p>The first batch of 150 students graduated with degrees in Engineering, Arts, and Commerce. Achieved 95% placement rate.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">1995</div>
                        <h4>Research Center Established</h4>
                        <p>Launched the Research and Development Center, focusing on technology innovation and scientific research.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">2000</div>
                        <h4>International Recognition</h4>
                        <p>Received international accreditation and established partnerships with universities in USA, UK, and Australia.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">2005</div>
                        <h4>Campus Expansion</h4>
                        <p>Expanded to a 100-acre campus with state-of-the-art facilities, libraries, and student accommodation.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">2010</div>
                        <h4>Digital Transformation</h4>
                        <p>Implemented comprehensive digital learning platforms and smart classroom technologies.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">2015</div>
                        <h4>NAAC A+ Grade</h4>
                        <p>Achieved NAAC A+ accreditation with a score of 3.8/4.0, recognizing excellence in education quality.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">2020</div>
                        <h4>Innovation Hub</h4>
                        <p>Launched the Innovation and Entrepreneurship Hub, supporting student startups and research commercialization.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <h4>Sustainability Initiative</h4>
                        <p>Became the first carbon-neutral university in the region with 100% renewable energy and green campus practices.</p>
                    </div>
                </div>
            </div>

            <!-- Events Tab -->
            <div id="events" class="tab-content">
                <h3 style="text-align: center; margin-bottom: 30px; color: #212529;">
                    <i class="fas fa-calendar-alt"></i> Recent Events & Activities
                </h3>
                
                <div class="photo-gallery">
                    <div class="photo-card">
                        <img src="../images/campus1.jpg" alt="Annual Day">
                        <div class="photo-card-content">
                            <h4>Annual Day Celebration 2024</h4>
                            <p><i class="fas fa-calendar"></i> March 15, 2024<br>
                            A grand celebration showcasing student talents, cultural performances, and academic achievements.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card">
                        <img src="../images/campus2.jpg" alt="Tech Fest">
                        <div class="photo-card-content">
                            <h4>TechnoVision 2024</h4>
                            <p><i class="fas fa-calendar"></i> February 20-22, 2024<br>
                            Three-day technical festival featuring competitions, workshops, and industry expert sessions.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card">
                        <img src="../images/campus3.jpg" alt="Sports Meet">
                        <div class="photo-card-content">
                            <h4>Inter-College Sports Meet</h4>
                            <p><i class="fas fa-calendar"></i> January 10-12, 2024<br>
                            Annual sports competition with participation from 50+ colleges across the state.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card">
                        <img src="../images/campus4.jpg" alt="Convocation">
                        <div class="photo-card-content">
                            <h4>Convocation Ceremony 2023</h4>
                            <p><i class="fas fa-calendar"></i> December 15, 2023<br>
                            Graduation ceremony for 2,500+ students with distinguished guests and award presentations.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card">
                        <img src="../images/campus5.jpg" alt="Cultural Fest">
                        <div class="photo-card-content">
                            <h4>Cultural Extravaganza</h4>
                            <p><i class="fas fa-calendar"></i> November 25-27, 2023<br>
                            Vibrant cultural festival celebrating diversity with music, dance, and art competitions.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card">
                        <img src="../images/campus1.jpg" alt="Workshop">
                        <div class="photo-card-content">
                            <h4>Industry Workshop Series</h4>
                            <p><i class="fas fa-calendar"></i> October 2023<br>
                            Monthly workshops by industry experts on emerging technologies and career guidance.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gallery Tab -->
            <div id="gallery" class="tab-content">
                <h3 style="text-align: center; margin-bottom: 20px; color: #212529;">
                    <i class="fas fa-images"></i> Photo Gallery
                </h3>
                
                <div class="category-filter">
                    <button class="filter-btn active" onclick="filterGallery('all')">All</button>
                    <button class="filter-btn" onclick="filterGallery('campus')">Campus</button>
                    <button class="filter-btn" onclick="filterGallery('events')">Events</button>
                    <button class="filter-btn" onclick="filterGallery('sports')">Sports</button>
                    <button class="filter-btn" onclick="filterGallery('cultural')">Cultural</button>
                    <button class="filter-btn" onclick="filterGallery('academic')">Academic</button>
                </div>
                
                <div class="photo-gallery" id="photoGallery">
                    <div class="photo-card" data-category="campus">
                        <img src="../images/campus1.jpg" alt="Main Building">
                        <div class="photo-card-content">
                            <h4>Main Administrative Building</h4>
                            <p>The iconic main building housing administrative offices and central facilities.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card" data-category="campus">
                        <img src="../images/campus2.jpg" alt="Library">
                        <div class="photo-card-content">
                            <h4>Central Library</h4>
                            <p>State-of-the-art library with over 100,000 books and digital resources.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card" data-category="events">
                        <img src="../images/campus3.jpg" alt="Seminar">
                        <div class="photo-card-content">
                            <h4>Guest Lecture Series</h4>
                            <p>Regular seminars by industry experts and renowned academicians.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card" data-category="sports">
                        <img src="../images/campus4.jpg" alt="Sports Complex">
                        <div class="photo-card-content">
                            <h4>Sports Complex</h4>
                            <p>Modern sports facilities including gymnasium, courts, and athletic tracks.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card" data-category="cultural">
                        <img src="../images/campus5.jpg" alt="Auditorium">
                        <div class="photo-card-content">
                            <h4>Main Auditorium</h4>
                            <p>1000-seater auditorium for cultural events and academic ceremonies.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card" data-category="academic">
                        <img src="../images/campus1.jpg" alt="Laboratory">
                        <div class="photo-card-content">
                            <h4>Research Laboratory</h4>
                            <p>Advanced research facilities equipped with cutting-edge technology.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card" data-category="campus">
                        <img src="../images/campus2.jpg" alt="Hostel">
                        <div class="photo-card-content">
                            <h4>Student Accommodation</h4>
                            <p>Comfortable hostel facilities with modern amenities for students.</p>
                        </div>
                    </div>
                    
                    <div class="photo-card" data-category="events">
                        <img src="../images/campus3.jpg" alt="Conference">
                        <div class="photo-card-content">
                            <h4>International Conference</h4>
                            <p>Annual international conference on emerging technologies and research.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Students Modal -->
    <div id="studentsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-graduate"></i> Student Demographics</h2>
                <button class="close-modal" onclick="closeModal('studentsModal')">×</button>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-card">
                        <h4>Total Students</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #007bff;">15,234</p>
                    </div>
                    <div class="detail-card">
                        <h4>Undergraduate</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #28a745;">10,500</p>
                    </div>
                    <div class="detail-card">
                        <h4>Postgraduate</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #17a2b8;">3,800</p>
                    </div>
                    <div class="detail-card">
                        <h4>Research Scholars</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #ffc107;">934</p>
                    </div>
                </div>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-chart-pie"></i> Distribution by Faculty</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-laptop-code"></i> <strong>Engineering & Technology:</strong> 5,200 students</li>
                    <li><i class="fas fa-flask"></i> <strong>Science:</strong> 3,100 students</li>
                    <li><i class="fas fa-briefcase"></i> <strong>Business & Management:</strong> 2,800 students</li>
                    <li><i class="fas fa-palette"></i> <strong>Arts & Humanities:</strong> 1,900 students</li>
                    <li><i class="fas fa-balance-scale"></i> <strong>Law:</strong> 1,200 students</li>
                    <li><i class="fas fa-heartbeat"></i> <strong>Medical Sciences:</strong> 1,034 students</li>
                </ul>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-venus-mars"></i> Gender Distribution</h3>
                <div class="detail-grid">
                    <div class="detail-card">
                        <h4>Male Students</h4>
                        <p style="font-size: 1.5rem; font-weight: 600; color: #007bff;">8,234 (54%)</p>
                    </div>
                    <div class="detail-card">
                        <h4>Female Students</h4>
                        <p style="font-size: 1.5rem; font-weight: 600; color: #e83e8c;">7,000 (46%)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Faculty Modal -->
    <div id="facultyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-chalkboard-teacher"></i> Faculty Information</h2>
                <button class="close-modal" onclick="closeModal('facultyModal')">×</button>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-card">
                        <h4>Total Faculty</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #007bff;">542</p>
                    </div>
                    <div class="detail-card">
                        <h4>Professors</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #28a745;">89</p>
                    </div>
                    <div class="detail-card">
                        <h4>Associate Professors</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #17a2b8;">156</p>
                    </div>
                    <div class="detail-card">
                        <h4>Assistant Professors</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #ffc107;">297</p>
                    </div>
                </div>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-graduation-cap"></i> Qualifications</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-certificate"></i> <strong>Ph.D. Holders:</strong> 387 faculty members (71%)</li>
                    <li><i class="fas fa-award"></i> <strong>Post-Doctoral Fellows:</strong> 45 faculty members</li>
                    <li><i class="fas fa-book"></i> <strong>Published Authors:</strong> 312 faculty members</li>
                    <li><i class="fas fa-trophy"></i> <strong>Award Recipients:</strong> 78 national/international awards</li>
                </ul>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-users"></i> Faculty by Department</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-laptop-code"></i> <strong>Engineering:</strong> 145 faculty members</li>
                    <li><i class="fas fa-flask"></i> <strong>Science:</strong> 98 faculty members</li>
                    <li><i class="fas fa-briefcase"></i> <strong>Business:</strong> 87 faculty members</li>
                    <li><i class="fas fa-palette"></i> <strong>Arts:</strong> 76 faculty members</li>
                    <li><i class="fas fa-balance-scale"></i> <strong>Law:</strong> 54 faculty members</li>
                    <li><i class="fas fa-heartbeat"></i> <strong>Medical:</strong> 82 faculty members</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Programs Modal -->
    <div id="programsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-book-open"></i> Academic Programs</h2>
                <button class="close-modal" onclick="closeModal('programsModal')">×</button>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-card">
                        <h4>Total Programs</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #007bff;">56</p>
                    </div>
                    <div class="detail-card">
                        <h4>Undergraduate</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #28a745;">28</p>
                    </div>
                    <div class="detail-card">
                        <h4>Postgraduate</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #17a2b8;">22</p>
                    </div>
                    <div class="detail-card">
                        <h4>Doctoral</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #ffc107;">6</p>
                    </div>
                </div>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-laptop-code"></i> Engineering & Technology</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-microchip"></i> Computer Science & Engineering</li>
                    <li><i class="fas fa-robot"></i> Artificial Intelligence & Machine Learning</li>
                    <li><i class="fas fa-network-wired"></i> Electronics & Communication</li>
                    <li><i class="fas fa-cogs"></i> Mechanical Engineering</li>
                    <li><i class="fas fa-bolt"></i> Electrical Engineering</li>
                    <li><i class="fas fa-building"></i> Civil Engineering</li>
                </ul>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-briefcase"></i> Business & Management</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-chart-line"></i> Master of Business Administration (MBA)</li>
                    <li><i class="fas fa-coins"></i> Bachelor of Business Administration (BBA)</li>
                    <li><i class="fas fa-calculator"></i> Commerce & Accounting</li>
                    <li><i class="fas fa-handshake"></i> Human Resource Management</li>
                    <li><i class="fas fa-bullhorn"></i> Marketing & Sales</li>
                </ul>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-flask"></i> Science Programs</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-atom"></i> Physics</li>
                    <li><i class="fas fa-vial"></i> Chemistry</li>
                    <li><i class="fas fa-dna"></i> Biotechnology</li>
                    <li><i class="fas fa-leaf"></i> Environmental Science</li>
                    <li><i class="fas fa-square-root-alt"></i> Mathematics</li>
                </ul>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-palette"></i> Arts & Humanities</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-language"></i> English Literature</li>
                    <li><i class="fas fa-globe"></i> History & Political Science</li>
                    <li><i class="fas fa-theater-masks"></i> Performing Arts</li>
                    <li><i class="fas fa-pen-fancy"></i> Journalism & Mass Communication</li>
                    <li><i class="fas fa-brain"></i> Psychology</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Countries Modal -->
    <div id="countriesModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-globe-americas"></i> International Presence</h2>
                <button class="close-modal" onclick="closeModal('countriesModal')">×</button>
            </div>
            <div class="modal-body">
                <div class="detail-grid">
                    <div class="detail-card">
                        <h4>Countries Represented</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #007bff;">108</p>
                    </div>
                    <div class="detail-card">
                        <h4>International Students</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #28a745;">2,340</p>
                    </div>
                    <div class="detail-card">
                        <h4>Partner Universities</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #17a2b8;">85</p>
                    </div>
                    <div class="detail-card">
                        <h4>Exchange Programs</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #ffc107;">42</p>
                    </div>
                </div>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-map-marked-alt"></i> Regional Distribution</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-flag"></i> <strong>Asia:</strong> 45 countries (India, China, Japan, Korea, Singapore, etc.)</li>
                    <li><i class="fas fa-flag-usa"></i> <strong>North America:</strong> 3 countries (USA, Canada, Mexico)</li>
                    <li><i class="fas fa-flag"></i> <strong>Europe:</strong> 32 countries (UK, Germany, France, Italy, Spain, etc.)</li>
                    <li><i class="fas fa-flag"></i> <strong>Africa:</strong> 18 countries (Nigeria, Kenya, South Africa, Egypt, etc.)</li>
                    <li><i class="fas fa-flag"></i> <strong>South America:</strong> 7 countries (Brazil, Argentina, Chile, etc.)</li>
                    <li><i class="fas fa-flag"></i> <strong>Oceania:</strong> 3 countries (Australia, New Zealand, Fiji)</li>
                </ul>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-university"></i> Partner Universities</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-handshake"></i> <strong>USA:</strong> MIT, Stanford, Harvard, UC Berkeley</li>
                    <li><i class="fas fa-handshake"></i> <strong>UK:</strong> Oxford, Cambridge, Imperial College, UCL</li>
                    <li><i class="fas fa-handshake"></i> <strong>Australia:</strong> Melbourne, Sydney, ANU, UNSW</li>
                    <li><i class="fas fa-handshake"></i> <strong>Canada:</strong> Toronto, UBC, McGill, Waterloo</li>
                    <li><i class="fas fa-handshake"></i> <strong>Europe:</strong> ETH Zurich, TU Munich, Sorbonne, KTH</li>
                    <li><i class="fas fa-handshake"></i> <strong>Asia:</strong> NUS, NTU, Tokyo, Tsinghua, KAIST</li>
                </ul>
                
                <h3 style="margin: 25px 0 15px 0; color: #212529;"><i class="fas fa-plane"></i> International Programs</h3>
                <ul class="detail-list">
                    <li><i class="fas fa-exchange-alt"></i> Student Exchange Programs (1-2 semesters abroad)</li>
                    <li><i class="fas fa-graduation-cap"></i> Dual Degree Programs with partner universities</li>
                    <li><i class="fas fa-briefcase"></i> International Internship Opportunities</li>
                    <li><i class="fas fa-users"></i> Summer/Winter Schools and Short Courses</li>
                    <li><i class="fas fa-flask"></i> Joint Research Collaborations</li>
                    <li><i class="fas fa-comments"></i> Virtual Exchange and Online Programs</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => tab.classList.remove('active'));
            
            // Remove active class from all nav tabs
            const navTabs = document.querySelectorAll('.nav-tab');
            navTabs.forEach(tab => tab.classList.remove('active'));
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked nav tab
            event.target.classList.add('active');
        }

        function filterGallery(category) {
            const photoCards = document.querySelectorAll('.photo-card');
            const filterBtns = document.querySelectorAll('.filter-btn');
            
            // Remove active class from all filter buttons
            filterBtns.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            event.target.classList.add('active');
            
            // Show/hide photo cards based on category
            photoCards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.5s ease-in-out';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        // Modal Functions
        function openModal(type) {
            const modalId = type + 'Modal';
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            }
        }
        
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto'; // Restore scrolling
            }
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const activeModal = document.querySelector('.modal.active');
                if (activeModal) {
                    activeModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            }
        });
    </script>
</body>
</html>