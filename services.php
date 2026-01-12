<?php
require_once 'config.php';
$settings = getSettings($conn);

include 'header.php';
?>

<div class="container-custom">
    <!-- Hero Section -->
    <section class="py-8">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <span class="badge fs-6 px-4 py-2 mb-4 rounded-pill" style="background: rgba(26, 54, 93, 0.1); color: var(--royal-gold); border: 1px solid rgba(26, 54, 93, 0.2);">
                    <i class="fas fa-crown me-2"></i> Premium Services
                </span>
                <h1 class="display-3 fw-bold mb-4" style="color: var(--royal-text);">Comprehensive Academic & Immigration Support</h1>
                <p class="lead mb-5" style="color: var(--royal-text-dark);">We provide end-to-end guidance for your educational journey, from study preparation to visa processing and beyond.</p>
                
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="#main-services" class="btn-royal" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease;">
                        <i class="fas fa-list me-2"></i> Explore Services
                    </a>
                    <a href="contact.php" class="btn-outline-gold" style="color: var(--royal-gold); border: 2px solid var(--royal-gold); background: transparent; padding: 12px 30px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease;">
                        <i class="fas fa-calendar-check me-2"></i> Free Consultation
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="main-services" class="py-6">
        <div class="text-center mb-6">
            <h2 class="display-5 fw-bold mb-3" style="color: var(--royal-text);">Our Premium Services</h2>
            <p class="lead" style="color: var(--royal-text-dark);">Comprehensive support for every step of your academic journey</p>
        </div>

        <div class="row g-5">
            <!-- Service 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card p-5 h-100" style="background: white; border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden;">
                    <div class="service-icon mb-4">
                        <div class="icon-circle-lg" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1);">
                            <i class="fas fa-passport fs-2" style="color: var(--royal-gold);"></i>
                        </div>
                    </div>
                    <h3 class="h3 fw-bold mb-3" style="color: var(--royal-text);">WES/ECA Assistance</h3>
                    <p class="mb-4" style="color: var(--royal-text-dark);">
                        Complete Educational Credential Assessment guidance for Canada immigration.
                        Professional document preparation, submission, and follow-up services.
                    </p>
                    <div class="service-features mb-4" style="border-top: 1px solid rgba(26, 54, 93, 0.1); padding-top: 1rem;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Document Verification</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Application Submission</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Follow-up Support</span>
                        </div>
                    </div>
                    <a href="contact.php" class="btn-service w-100" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fas fa-rocket me-2"></i> Get Started
                    </a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card p-5 h-100" style="background: white; border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden;">
                    <div class="service-icon mb-4">
                        <div class="icon-circle-lg" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1);">
                            <i class="fas fa-file-alt fs-2" style="color: var(--royal-gold);"></i>
                        </div>
                    </div>
                    <h3 class="h3 fw-bold mb-3" style="color: var(--royal-text);">SOP & LOR Writing</h3>
                    <p class="mb-4" style="color: var(--royal-text-dark);">
                        Professional Statement of Purpose and Letter of Recommendation writing.
                        Customized, impactful documents for university and visa applications.
                    </p>
                    <div class="service-features mb-4" style="border-top: 1px solid rgba(26, 54, 93, 0.1); padding-top: 1rem;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Custom Content Writing</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Multiple Revisions</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Expert Review</span>
                        </div>
                    </div>
                    <a href="contact.php" class="btn-service w-100" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fas fa-rocket me-2"></i> Get Started
                    </a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card p-5 h-100" style="background: white; border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden;">
                    <div class="service-icon mb-4">
                        <div class="icon-circle-lg" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1);">
                            <i class="fas fa-graduation-cap fs-2" style="color: var(--royal-gold);"></i>
                        </div>
                    </div>
                    <h3 class="h3 fw-bold mb-3" style="color: var(--royal-text);">Assignment & Dissertation</h3>
                    <p class="mb-4" style="color: var(--royal-text-dark);">
                        Expert academic writing assistance for assignments, thesis, and dissertations.
                        Research, writing, editing, and proofreading services.
                    </p>
                    <div class="service-features mb-4" style="border-top: 1px solid rgba(26, 54, 93, 0.1); padding-top: 1rem;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Research Assistance</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Plagiarism-Free Content</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Timely Delivery</span>
                        </div>
                    </div>
                    <a href="contact.php" class="btn-service w-100" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fas fa-rocket me-2"></i> Get Started
                    </a>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card p-5 h-100" style="background: white; border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden;">
                    <div class="service-icon mb-4">
                        <div class="icon-circle-lg" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1);">
                            <i class="fas fa-pen-fancy fs-2" style="color: var(--royal-gold);"></i>
                        </div>
                    </div>
                    <h3 class="h3 fw-bold mb-3" style="color: var(--royal-text);">Content Writing</h3>
                    <p class="mb-4" style="color: var(--royal-text-dark);">
                        High-quality content writing for websites, blogs, articles, and marketing materials.
                        SEO optimized, engaging, and professional content creation.
                    </p>
                    <div class="service-features mb-4" style="border-top: 1px solid rgba(26, 54, 93, 0.1); padding-top: 1rem;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">SEO Optimization</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Keyword Research</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Content Strategy</span>
                        </div>
                    </div>
                    <a href="contact.php" class="btn-service w-100" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fas fa-rocket me-2"></i> Get Started
                    </a>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card p-5 h-100" style="background: white; border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden;">
                    <div class="service-icon mb-4">
                        <div class="icon-circle-lg" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1);">
                            <i class="fas fa-hands-helping fs-2" style="color: var(--royal-gold);"></i>
                        </div>
                    </div>
                    <h3 class="h3 fw-bold mb-3" style="color: var(--royal-text);">Academic Support</h3>
                    <p class="mb-4" style="color: var(--royal-text-dark);">
                        One-on-one tutoring, homework help, and academic support across various subjects.
                        Personalized learning plans and progress tracking.
                    </p>
                    <div class="service-features mb-4" style="border-top: 1px solid rgba(26, 54, 93, 0.1); padding-top: 1rem;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Personalized Tutoring</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Homework Assistance</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Progress Reports</span>
                        </div>
                    </div>
                    <a href="contact.php" class="btn-service w-100" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fas fa-rocket me-2"></i> Get Started
                    </a>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card p-5 h-100" style="background: white; border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden;">
                    <div class="service-icon mb-4">
                        <div class="icon-circle-lg" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1);">
                            <i class="fas fa-headset fs-2" style="color: var(--royal-gold);"></i>
                        </div>
                    </div>
                    <h3 class="h3 fw-bold mb-3" style="color: var(--royal-text);">Career Counseling</h3>
                    <p class="mb-4" style="color: var(--royal-text-dark);">
                        Professional career guidance, resume building, interview preparation, and career path planning.
                        Get expert advice for your professional growth.
                    </p>
                    <div class="service-features mb-4" style="border-top: 1px solid rgba(26, 54, 93, 0.1); padding-top: 1rem;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Resume Building</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Interview Preparation</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle fs-6" style="color: #10B981;"></i>
                            <span style="color: var(--royal-text-dark);">Career Planning</span>
                        </div>
                    </div>
                    <a href="contact.php" class="btn-service w-100" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                        <i class="fas fa-rocket me-2"></i> Get Started
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Study Abroad Section -->
    <section class="py-8" style="background: linear-gradient(135deg, rgba(26, 54, 93, 0.03), rgba(26, 54, 93, 0.01));">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="text-center mb-6">
                    <span class="badge fs-6 px-4 py-2 mb-4 rounded-pill" style="background: rgba(26, 54, 93, 0.1); color: var(--royal-gold); border: 1px solid rgba(26, 54, 93, 0.2);">
                        <i class="fas fa-globe-americas me-2"></i> Study Abroad
                    </span>
                    <h2 class="display-4 fw-bold mb-4" style="color: var(--royal-text);">Complete Study Abroad Guidance</h2>
                    <p class="lead" style="color: var(--royal-text-dark);">Expert guidance for international education opportunities in top destinations</p>
                </div>

                <div class="row g-5">
                    <!-- Canada -->
                    <div class="col-md-4">
                        <div class="country-card bg-white rounded-4 p-5 h-100 text-center" style="border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.3s ease;">
                            <div class="country-flag mb-4">
                                <div class="flag-circle" style="width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1); border: 2px solid rgba(26, 54, 93, 0.2); position: relative; overflow: hidden;">
                                    <img src="img/canada.png" alt="canada flag" style="width: 100%; height: 100%; object-fit: cover; padding: 8px;">
                                </div>
                            </div>
                            <h4 class="h4 fw-bold mb-3" style="color: var(--royal-text);">Canada Immigration</h4>
                            <p class="mb-4" style="color: var(--royal-text-dark);">
                                Comprehensive support for study permits, PR applications, work permits, and complete immigration process assistance.
                            </p>
                            <div class="d-grid">
                                <a href="contact.php" class="btn-outline-gold" style="color: var(--royal-gold); border: 2px solid var(--royal-gold); background: transparent; padding: 12px 30px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                                    <i class="fas fa-plane-departure me-2"></i> Explore Canada
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- UK -->
                    <div class="col-md-4">
                        <div class="country-card bg-white rounded-4 p-5 h-100 text-center" style="border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.3s ease;">
                            <div class="country-flag mb-4">
                                <div class="flag-circle" style="width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1); border: 2px solid rgba(26, 54, 93, 0.2); position: relative; overflow: hidden;">
                                    <img src="img/uk.png" alt="UK Flag" style="width: 100%; height: 100%; object-fit: cover; padding: 8px;">
                                </div>
                            </div>
                            <h4 class="h4 fw-bold mb-3" style="color: var(--royal-text);">UK Study Guidance</h4>
                            <p class="mb-4" style="color: var(--royal-text-dark);">
                                Complete student visa applications, university selection, scholarship guidance, and accommodation support for UK.
                            </p>
                            <div class="d-grid">
                                <a href="contact.php" class="btn-outline-gold" style="color: var(--royal-gold); border: 2px solid var(--royal-gold); background: transparent; padding: 12px 30px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                                    <i class="fas fa-plane-departure me-2"></i> Explore UK
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Australia -->
                    <div class="col-md-4">
                        <div class="country-card bg-white rounded-4 p-5 h-100 text-center" style="border: 1px solid rgba(26, 54, 93, 0.2); border-radius: 16px; transition: all 0.3s ease;">
                            <div class="country-flag mb-4">
                                <div class="flag-circle" style="width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; background: rgba(26, 54, 93, 0.1); border: 2px solid rgba(26, 54, 93, 0.2); position: relative; overflow: hidden;">
                                    <img src="img/australia.png" alt="Australia Flag" style="width: 100%; height: 100%; object-fit: cover; padding: 8px;">
                                </div>
                            </div>
                            <h4 class="h4 fw-bold mb-3" style="color: var(--royal-text);">Australia Study</h4>
                            <p class="mb-4" style="color: var(--royal-text-dark);">
                                Australian student visa process, course selection, living arrangements, and post-study work opportunities guidance.
                            </p>
                            <div class="d-grid">
                                <a href="contact.php" class="btn-outline-gold" style="color: var(--royal-gold); border: 2px solid var(--royal-gold); background: transparent; padding: 12px 30px; border-radius: 8px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                                    <i class="fas fa-plane-departure me-2"></i> Explore Australia
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-6">
                    <div class="cta-box bg-white rounded-4 p-5" style="border: 2px solid rgba(26, 54, 93, 0.2); background: white; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); max-width: 800px; margin: 0 auto;">
                        <h3 class="h3 fw-bold mb-3" style="color: var(--royal-text);">Ready to Start Your Journey?</h3>
                        <p class="mb-4" style="color: var(--royal-text-dark);">Book a free consultation with our experts to discuss your specific needs and requirements.</p>
                        <div class="d-flex flex-wrap gap-3 justify-content-center">
                            <a href="contact.php" class="btn-royal" style="background: var(--gold-gradient); color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease;">
                                <i class="fas fa-calendar-check me-2"></i> Book Free Consultation
                            </a>
                            <?php if(!empty($settings['whatsapp_number'])): ?>
                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number']); ?>?text=I'm%20interested%20in%20your%20services" 
                               class="btn-whatsapp-royal" target="_blank" style="background: #25D366; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease;">
                                <i class="fab fa-whatsapp me-2"></i> WhatsApp Us
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* Services Page Specific Styles */
    .py-6 {
        padding-top: 4rem !important;
        padding-bottom: 4rem !important;
    }
    
    .py-8 {
        padding-top: 6rem !important;
        padding-bottom: 6rem !important;
    }

    .service-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gold-gradient);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .service-card:hover::before {
        transform: scaleX(1);
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(26, 54, 93, 0.15) !important;
        border-color: var(--royal-gold) !important;
    }

    .country-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        border-color: var(--royal-gold) !important;
    }

    .btn-royal:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(26, 54, 93, 0.2);
        color: white;
    }

    .btn-outline-gold:hover {
        background: var(--gold-gradient);
        color: white;
        border-color: transparent;
        transform: translateY(-3px);
    }

    .btn-service:hover {
        background: linear-gradient(135deg, var(--royal-gold-dark), var(--royal-gold));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(26, 54, 93, 0.2);
    }

    .btn-whatsapp-royal:hover {
        background: #128C7E;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(37, 211, 102, 0.3);
    }

    /* Flag image container styles */
    .flag-circle img {
        width: 100%;
        height: 100%;
        object-fit: contain; /* Changed to contain to show full flag without cropping */
        transition: transform 0.3s ease;
    }

    .country-card:hover .flag-circle img {
        transform: scale(1.1);
    }

    /* Ensure images fit nicely in round containers */
    .icon-circle-lg i {
        font-size: 32px;
    }

    @media (max-width: 768px) {
        .display-3 {
            font-size: 2.5rem;
        }
        
        .display-4 {
            font-size: 2rem;
        }
        
        .display-5 {
            font-size: 1.8rem;
        }
        
        .py-6 {
            padding-top: 2.5rem !important;
            padding-bottom: 2.5rem !important;
        }
        
        .py-8 {
            padding-top: 3rem !important;
            padding-bottom: 3rem !important;
        }
        
        .service-card,
        .country-card {
            padding: 2rem !important;
        }
        
        .flag-circle {
            width: 80px;
            height: 80px;
        }
    }

    @media (max-width: 576px) {
        .display-3 {
            font-size: 2rem;
        }
        
        .display-4 {
            font-size: 1.75rem;
        }
        
        .service-card,
        .country-card {
            padding: 1.5rem !important;
        }
        
        .flag-circle {
            width: 70px;
            height: 70px;
        }
    }
</style>

<script>
    // Smooth scroll for anchor links
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                if(this.getAttribute('href') === '#') return;
                
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    window.scrollTo({
                        top: target.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>

<?php include 'footer.php'; ?>