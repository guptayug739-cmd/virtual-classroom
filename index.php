<?php include('allhead.php'); ?>

<style>
    :root {
        --primary: #2c3e50;
        --secondary: #3498db;
        --accent: #e74c3c;
        --light: #ecf0f1;
        --dark: #2c3e50;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .hero-section {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        padding: 120px 0;
        color: white;
        text-align: center;
    }
    
    .hero-section h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .hero-section p {
        font-size: 1.5rem;
        margin-bottom: 30px;
        opacity: 0.95;
    }
    
    .btn-hero {
        padding: 15px 40px;
        font-size: 1.2rem;
        border-radius: 50px;
        background: #fff;
        color: #667eea;
        border: none;
        font-weight: 600;
        transition: all 0.3s;
        margin: 10px;
    }
    
    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        color: #667eea;
    }
    
    .btn-hero-outline {
        background: transparent;
        border: 2px solid #fff;
        color: #fff;
    }
    
    .btn-hero-outline:hover {
        background: #fff;
        color: #667eea;
    }
    
    .feature-box {
        background: #fff;
        border-radius: 15px;
        padding: 40px 30px;
        margin: 20px 0;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        transition: all 0.3s;
        text-align: center;
    }
    
    .feature-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 50px rgba(0,0,0,0.15);
    }
    
    .feature-box i {
        font-size: 3rem;
        color: #667eea;
        margin-bottom: 20px;
    }
    
    .feature-box h3 {
        color: #2c3e50;
        margin-bottom: 15px;
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 60px;
    }
    
    .section-title h2 {
        font-size: 2.5rem;
        color: #2c3e50;
        margin-bottom: 15px;
    }
    
    .section-title .line {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        margin: 0 auto;
    }
    
    .stats-section {
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        padding: 60px 0;
        color: white;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-item h2 {
        font-size: 3rem;
        font-weight: 700;
    }
    
    .stat-item p {
        font-size: 1.2rem;
        opacity: 0.9;
    }
    
    .testimonial-section {
        background: #f8f9fa;
        padding: 80px 0;
    }
    
    .testimonial-card {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin: 20px 0;
    }
    
    .cta-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 80px 0;
        color: white;
        text-align: center;
    }
    
    .cta-section h2 {
        margin-bottom: 30px;
    }
    
    .login-cards {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    
    .login-card {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        min-width: 200px;
        transition: all 0.3s;
    }
    
    .login-card:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-5px);
    }
    
    .login-card h4 {
        color: #fff;
        margin-bottom: 15px;
    }
    
    .login-card a {
        color: #fff;
        text-decoration: none;
        font-weight: 600;
    }
    
    .login-card a:hover {
        text-decoration: underline;
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1>Virtual Classroom</h1>
        <p>Learn Anywhere, Anytime - Your Gateway to Online Education</p>
        <div>
            <a href="registrationform" class="btn btn-hero">Get Started</a>
            <a href="#features" class="btn btn-hero btn-hero-outline">Learn More</a>
        </div>
        <div class="login-cards">
            <div class="login-card">
                <h4><i class="fa fa-user-shield"></i> Admin Login</h4>
                <a href="adminlogin">Click Here</a>
            </div>
            <div class="login-card">
                <h4><i class="fa fa-chalkboard-teacher"></i> Faculty Login</h4>
                <a href="facultylogin">Click Here</a>
            </div>
            <div class="login-card">
                <h4><i class="fa fa-user-graduate"></i> Student Login</h4>
                <a href="studentlogin">Click Here</a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features-section" style="padding: 80px 0; background: #fff;">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Virtual Classroom?</h2>
            <div class="line"></div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fa fa-video"></i>
                    <h3>Video Lectures</h3>
                    <p>Access high-quality video tutorials anytime, anywhere. Learn at your own pace with our comprehensive video library.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fa fa-clipboard-check"></i>
                    <h3>Online Assessments</h3>
                    <p>Take quizzes and tests online. Get instant results and track your performance over time.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fa fa-chart-line"></i>
                    <h3>Track Progress</h3>
                    <p>Monitor your learning progress with detailed results and performance analytics.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fa fa-comments"></i>
                    <h3>Ask Queries</h3>
                    <p>Get your doubts cleared by connecting directly with faculty members through our query system.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fa fa-laptop"></i>
                    <h3>Live Classes</h3>
                    <p>Join live interactive sessions with teachers. Experience real-time learning from anywhere.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="fa fa-mobile-alt"></i>
                    <h3>24/7 Access</h3>
                    <p>Access study materials round the clock. Learn on your schedule, anywhere in the world.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-item">
                    <h2>1000+</h2>
                    <p>Students</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-item">
                    <h2>50+</h2>
                    <p>Faculty Members</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-item">
                    <h2>200+</h2>
                    <p>Video Lectures</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-item">
                    <h2>500+</h2>
                    <p>Assessments</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section style="padding: 80px 0;">
    <div class="container">
        <div class="section-title">
            <h2>About Our Platform</h2>
            <div class="line"></div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 40px; color: white; height: 100%;">
                    <h3 style="margin-bottom: 20px;">What is Virtual Classroom?</h3>
                    <p style="font-size: 1.1rem; line-height: 1.8;">The Virtual Classroom is a comprehensive web-based e-learning platform designed to bridge the gap between teachers and students. It provides a seamless online learning experience with video lectures, assessments, and interactive features.</p>
                    <p style="font-size: 1.1rem; line-height: 1.8;">Whether you're a student looking to learn new skills or a teacher wanting to reach more students, our platform offers the perfect solution for modern education.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background: #f8f9fa; border-radius: 15px; padding: 40px; height: 100%;">
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">Our Objectives</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px; font-size: 1.1rem;"><i class="fa fa-check-circle" style="color: #667eea; margin-right: 10px;"></i> Provide 24/7 access to quality education</li>
                        <li style="margin-bottom: 15px; font-size: 1.1rem;"><i class="fa fa-check-circle" style="color: #667eea; margin-right: 10px;"></i> Enable paperless learning environment</li>
                        <li style="margin-bottom: 15px; font-size: 1.1rem;"><i class="fa fa-check-circle" style="color: #667eea; margin-right: 10px;"></i> Track student performance effectively</li>
                        <li style="margin-bottom: 15px; font-size: 1.1rem;"><i class="fa fa-check-circle" style="color: #667eea; margin-right: 10px;"></i> Facilitate teacher-student interaction</li>
                        <li style="margin-bottom: 15px; font-size: 1.1rem;"><i class="fa fa-check-circle" style="color: #667eea; margin-right: 10px;"></i> Reduce manual workload</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology Section -->
<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2>Technologies Used</h2>
            <div class="line"></div>
        </div>
        <div class="row text-center">
            <div class="col-md-3 col-sm-6">
                <div style="background: #fff; border-radius: 10px; padding: 30px; margin: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <i class="fa fa-html5" style="font-size: 3rem; color: #e34c26;"></i>
                    <h4 style="margin-top: 15px;">HTML5</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div style="background: #fff; border-radius: 10px; padding: 30px; margin: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <i class="fa fa-css3" style="font-size: 3rem; color: #264de4;"></i>
                    <h4 style="margin-top: 15px;">CSS3</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div style="background: #fff; border-radius: 10px; padding: 30px; margin: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <i class="fa fa-code" style="font-size: 3rem; color: #f7df1e;"></i>
                    <h4 style="margin-top: 15px;">JavaScript</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div style="background: #fff; border-radius: 10px; padding: 30px; margin: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <i class="fab fa-php" style="font-size: 3rem; color: #777bb4;"></i>
                    <h4 style="margin-top: 15px;">PHP</h4>
                </div>
            </div>
        </div>
        <div class="row text-center" style="margin-top: 20px;">
            <div class="col-md-6">
                <div style="background: #fff; border-radius: 10px; padding: 30px; margin: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <i class="fa fa-database" style="font-size: 3rem; color: #00758f;"></i>
                    <h4 style="margin-top: 15px;">MySQL</h4>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background: #fff; border-radius: 10px; padding: 30px; margin: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <i class="fa fa-server" style="font-size: 3rem; color: #ff6f00;"></i>
                    <h4 style="margin-top: 15px;">XAMPP</h4>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Start Learning?</h2>
        <p style="font-size: 1.3rem; margin-bottom: 30px;">Join thousands of students already learning on our platform</p>
        <a href="registrationform" class="btn btn-hero">Register Now</a>
    </div>
</section>

<?php include('allfoot.php'); ?>
