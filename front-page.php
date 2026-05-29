<?php
/**
 * The template for displaying the front page.
 */
get_header();
?>

<main id="primary" class="site-main">

    <!-- 1. HERO SECTION (Semantic tag with original layout classes) -->
    <section class="hero-section" aria-label="Welcome Presentation">
        <div class="container hero-inner">
            <div class="hero-media">
                <video autoplay loop muted playsinline class="hero-video" preload="auto" aria-hidden="true">
                    <source src="<?php echo get_template_directory_uri(); ?>/assets/images/Smile GLow up 16-9.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="hero-content text-center">
                <h1 class="hero-title">Same-Day Smile <span class="italic-serif text-gold">Glow Up</span></h1>
                <p class="hero-subtitle">Ready for a big event?<br>Get a same-day smile glow up and transform your look in just one visit.</p>
                <a href="#suitability" class="check-suitability-btn" role="button">
                    Check Your Suitability 
                    <span class="arrow">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 2. SUITABILITY OVERVIEW SECTION (Restored exact class structures for image_d79ec7.jpg) -->
    <section id="suitability" class="refresh-section" aria-labelledby="suitability-title">
        <div class="container">
            <div class="refresh-grid">
                
                <!-- Left Column Content Element Block -->
                <div class="refresh-content">
                    <h2 id="suitability-title" class="section-title">A Natural Refresh Before<br>Your <span class="italic-serif text-gold">Big Moment</span></h2>
                    <div class="refresh-image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Couple Photo with beautiful smile_.jpg" alt="Smiling couple at a wedding" class="rounded-image" loading="lazy">
                    </div>
                </div>

                <!-- Right Column Checklist Card Element Block -->
                <div class="refresh-checklist">
                    <p class="checklist-intro">This treatment may be suitable for people with:</p>
                    <ul class="custom-checklist">
                        <li>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gold-icon.svg" alt="" class="check-icon" aria-hidden="true">
                            Small chips/ Broken teeth
                        </li>
                        <li>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gold-icon.svg" alt="" class="check-icon" aria-hidden="true">
                            Stained fillings/Old composite bonding
                        </li>
                        <li>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gold-icon.svg" alt="" class="check-icon" aria-hidden="true">
                            Minor unevenness in front teeth
                        </li>
                        <li>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gold-icon.svg" alt="" class="check-icon" aria-hidden="true">
                            Yellow teeth
                        </li>
                        <li>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gold-icon.svg" alt="" class="check-icon" aria-hidden="true">
                            Missing teeth
                        </li>
                        <li>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gold-icon.svg" alt="" class="check-icon" aria-hidden="true">
                            Too small/too big teeth
                        </li>
                    </ul>
                </div>
                
            </div>
            
            <!-- Horizontal Notice Banner -->
            <div class="refresh-banner" role="note">
                <p>When appropriate, we can achieve a natural, refined result without committing to more complex treatment.</p>
            </div>

            <!-- Center Aligned Component Button Pillar -->
            <div class="refresh-action-wrapper">
                <a href="#assessment" class="btn btn-gold" role="button">
                    Check Your Suitability <span class="arrow">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 3. PATIENT STORIES SECTION -->
    <section id="patient-stories" class="stories-section" aria-labelledby="stories-title">
        <div class="container">
            <h2 id="stories-title" class="section-title text-center">Patient <span class="italic-serif text-gold">Stories</span></h2>
            
            <!-- Slider Container window frame wrapper -->
            <div class="stories-slider-container" tabindex="0" role="region" aria-label="Patient smile transformation gallery">
                <div class="stories-grid">
                    
                    <!-- Patient Card 1 -->
                    <article class="story-card">
                        <header class="card-brand-header">
                             <img src="<?php echo get_template_directory_uri(); ?>/assets/images/lifestyle-smiles-horizontal-gold.png" alt="Lifestyle Smiles" class="brand-icon" loading="lazy">
                        </header>
                        
                        <div class="story-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/before-after-01.webp" alt="Before and after smile transformation case 1" class="story-img" loading="lazy">
                        </div>
                        
                        <footer class="story-meta text-center">
                            <p class="story-note">After photo taken approximately 7 months after procedure.</p>
                            <div class="story-doctor">
                                <p class="treatment-by">Treatment done by:</p>
                                <p class="doctor-name">Dr. Rosana Prada</p>
                                <p class="doctor-reg">Reg no. DEN0002551420</p>
                            </div>
                        </footer>
                    </article>

                    <!-- Patient Card 2 -->
                    <article class="story-card">
                        <header class="card-brand-header">
                             <img src="<?php echo get_template_directory_uri(); ?>/assets/images/lifestyle-smiles-horizontal-gold.png" alt="Lifestyle Smiles" class="brand-icon" loading="lazy">
                        </header>
                        
                        <div class="story-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/before-after-02.webp" alt="Before and after smile transformation case 2" class="story-img" loading="lazy">
                        </div>
                        
                        <footer class="story-meta text-center">
                            <p class="story-note">After photo taken approximately 7 months after procedure.</p>
                            <div class="story-doctor">
                                <p class="treatment-by">Treatment done by:</p>
                                <p class="doctor-name">Dr. Rosana Prada</p>
                                <p class="doctor-reg">Reg no. DEN0002551420</p>
                            </div>
                        </footer>
                    </article>

                    <!-- Patient Card 3 (Overflowing Peek Card item) -->
                    <article class="story-card">
                        <header class="card-brand-header">
                             <img src="<?php echo get_template_directory_uri(); ?>/assets/images/lifestyle-smiles-horizontal-gold.png" alt="Lifestyle Smiles" class="brand-icon" loading="lazy">
                        </header>
                        
                        <div class="story-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/before-after-03.webp" alt="Before and after smile transformation case 3" class="story-img" loading="lazy">
                        </div>
                        
                        <footer class="story-meta text-center">
                            <p class="story-note">After photo taken approximately 7 months after procedure.</p>
                            <div class="story-doctor">
                                <p class="treatment-by">Treatment done by:</p>
                                <p class="doctor-name">Dr. Rosana Prada</p>
                                <p class="doctor-reg">Reg no. DEN0002551420</p>
                            </div>
                        </footer>
                    </article>

                </div>
            </div>

            <!-- Disclaimer Footer -->
            <div class="legal-disclaimer" role="note">
                <p>These photos show a real patient of Lifestyle Smiles with their written consent; images are genuine, and taken under consistent conditions without filters, have not been digitally altered with AI tools, or artificial lighting effects.</p>
            </div>
            
        </div>
    </section>

    <!-- 4. WHY LIFESTYLE SMILES SECTION -->
    <section class="why-us-section">
        <div class="container">
            
            <div class="why-us-header text-center">
                <h2 class="section-title text-white">Why <span class="italic-serif text-gold">Lifestyle Smiles?</span></h2>
                <p class="section-subtitle text-white-muted">Lifestyle Smiles provides comprehensive dental care with a focus on appropriate, evidence-based cosmetic treatment.</p>
            </div>

            <div class="why-us-grid">
                <div class="expertise-column">
                    <h3 class="column-heading">OUR TEAM OFFERS EXPERIENCE IN:</h3>
                    <ul class="expertise-list">
                        <li><span class="star-icon" aria-hidden="true">&#9733;</span> General and restorative dentistry</li>
                        <li><span class="star-icon" aria-hidden="true">&#9733;</span> Digital smile planning</li>
                        <li><span class="star-icon" aria-hidden="true">&#9733;</span> Composite bonding</li>
                        <li><span class="star-icon" aria-hidden="true">&#9733;</span> Porcelain veneers</li>
                        <li><span class="star-icon" aria-hidden="true">&#9733;</span> Invisalign</li>
                        <li><span class="star-icon" aria-hidden="true">&#9733;</span> Dental Implants</li>
                        <li><span class="star-icon" aria-hidden="true">&#9733;</span> All-on-4 Plus</li>
                    </ul>
                </div>

                <div class="approach-column">
                    <article class="approach-card">
                        <h3 class="card-heading">Our Approach to Care</h3>
                        <p class="card-text">Each patient is assessed individually to determine whether treatment is suitable, and to ensure options are explained clearly.</p>
                        
                        <div class="nested-treatment-box">
                            <h4 class="box-heading">FOR SAME-DAY TREATMENTS</h4>
                            <p class="box-text">We focus on conservative approaches, careful planning, and outcomes aligned with your dental health and goals.</p>
                        </div>
                    </article>
                </div>
            </div>

            <div class="why-us-cta text-center">
                <a href="#suitability" class="btn btn-gold" role="button">Check Your Suitability &rarr;</a>
            </div>

        </div>
    </section>

    <!-- 5. CLINICIAN PRESENTATION SECTION -->
    <section class="doctor-slider-section" aria-label="Clinical Staff Profile Portfolio">
        <div class="container">
            <div class="doctor-slider-grid">
                
                <!-- LEFT COLUMN: Image Slider Interface Element -->
                <div class="doctor-image-side">
                    <div class="slider-outer-wrapper">
                        <div class="doctor-image-wrapper" role="region" aria-live="polite" aria-label="Dr Julie Taing Portrait Slider">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dr-Julie-Taing-new.jpg" alt="Dr Julie Taing - Cosmetic Dentist" class="doctor-img active">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dr-Julie-Taing.jpg" alt="Dr Julie Taing - Alternate Profile View" class="doctor-img" loading="lazy">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dr-Julie-Taing-new.jpg" alt="Dr Julie Taing - Portrait View" class="doctor-img" loading="lazy">
                        </div>
                        
                        <!-- Navigation Arrow -->
                        <button type="button" class="slider-arrow-next" aria-label="Next Slide">
                            <svg width="14" height="24" viewBox="0 0 14 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M2 2L12 12L2 22" stroke="#C29B6F" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Slider Indicator Navigation Dots -->
                    <div class="slider-dots" role="tablist" aria-label="Slide Selector Controls">
                        <span class="dot active" data-index="0" role="tab" aria-selected="true"></span>
                        <span class="dot" data-index="1" role="tab" aria-selected="false"></span>
                        <span class="dot" data-index="2" role="tab" aria-selected="false"></span>
                        <span class="dot" data-index="3" role="tab" aria-selected="false"></span>
                        <span class="dot" data-index="4" role="tab" aria-selected="false"></span>
                    </div>

                    <!-- Title Block Beneath Image -->
                    <div class="doctor-identity-header">
                        <h3 class="doctor-name-title">Meet <span class="text-gold">Dr Julie Taing</span></h3>
                        <p class="doctor-subtitle-tag">COSMETIC DENTIST</p>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Bio and Information Stack -->
                <article class="doctor-info-side">
                    <p class="doctor-bio-intro">Dr Julie Taing is a general dentist at Lifestyle Smiles with an interest in cosmetic and restorative dentistry, including composite bonding, veneers and smile enhancement.</p>
                    <h4 class="doctor-focus-heading">She provides patient-centred care with a focus on:</h4>
                    
                    <ul class="doctor-focus-list" aria-label="Practice Focus Areas">
                        <li>
                            <span class="heart-icon" aria-hidden="true">
                                <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 13.5S1.5 9.5 1.5 4.5A3.5 3.5 0 017 1.5L8 3.5l1-2a3.5 3.5 0 015.5 3c0 5-6.5 9-6.5 9z" stroke="#C29B6F" stroke-width="1.5"/>
                                </svg>
                            </span> 
                            Clear communication
                        </li>
                        <li>
                            <span class="heart-icon" aria-hidden="true">
                                <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 13.5S1.5 9.5 1.5 4.5A3.5 3.5 0 017 1.5L8 3.5l1-2a3.5 3.5 0 015.5 3c0 5-6.5 9-6.5 9z" stroke="#C29B6F" stroke-width="1.5"/>
                                </svg>
                            </span> 
                            Minimally invasive treatment where appropriate
                        </li>
                        <li>
                            <span class="heart-icon" aria-hidden="true">
                                <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 13.5S1.5 9.5 1.5 4.5A3.5 3.5 0 017 1.5L8 3.5l1-2a3.5 3.5 0 015.5 3c0 5-6.5 9-6.5 9z" stroke="#C29B6F" stroke-width="1.5"/>
                                </svg>
                            </span> 
                            Maintaining natural tooth structure
                        </li>
                    </ul>

                    <blockquote class="doctor-quote">
                        <p>"Dr Julie works closely with patients to understand their concerns and to determine suitable treatment options based on their individual needs and oral health."</p>
                    </blockquote>

                    <div class="doctor-cta-wrapper">
                        <a href="#assessment" class="btn btn-gold-pill" role="button">Apply Now &rarr;</a>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- 6. ASSESSMENT SECTION (Restored original class nested setups for image_d79f03.jpg) -->
    <section id="assessment" class="assessment-section" aria-labelledby="assessment-heading">
        <div class="container">
            <div class="assessment-grid">
                
                <!-- LEFT COLUMN: Progress Track Steps Panel -->
                <div class="steps-progress-column">
                    <h2 id="assessment-heading" class="section-title">Check Your<br>Suitability <span class="italic-serif text-gold">Online</span></h2>
                    <p class="assessment-intro">If you are considering a <strong>same-day smile treatment</strong>, you can begin with an online assessment.</p>
                    
                    <div class="steps-indicator-list" role="navigation" aria-label="Assessment Roadmap Progress Steps">
                        <!-- Step 1 (Only this one starts active) -->
                        <div class="step-indicator active" data-step="1">
                            <div class="step-icon-box">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/qn-icon.svg" alt="" class="step-svg" aria-hidden="true">
                            </div>
                            <div class="step-text-box">
                                <span class="step-label">Step 1:</span>
                                <p class="step-desc">Complete a Short Questionnaire</p>
                                <span class="step-subtext">Share your details for a callback within 24 hours</span>
                            </div>
                        </div>
                        
                        <!-- Step 2 -->
                        <div class="step-indicator" data-step="2">
                            <div class="step-icon-box">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image-icon.svg" alt="" class="step-svg" aria-hidden="true">
                            </div>
                            <div class="step-text-box">
                                <span class="step-label">Step 2:</span>
                                <p class="step-desc">Upload Four Smile Photos</p>
                                <span class="step-subtext">Upload front, left side, right side, and tilted smile photos.</span>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="step-indicator" data-step="3">
                            <div class="step-icon-box">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/stethoscope.svg" alt="" class="step-svg" aria-hidden="true">
                            </div>
                            <div class="step-text-box">
                                <span class="step-label">Step 3:</span>
                                <p class="step-desc">Clinical Review</p>
                                <span class="step-subtext">Our team will review your information and advise whether this treatment may be suitable.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Elegant Form Panel Card -->
                <div class="form-wrapper-card" role="region" aria-live="polite" aria-label="Intake Application UI Card Form">
                <form id="suitabilityForm" method="POST" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" enctype="multipart/form-data">    
<input type="hidden" name="action" value="handle_smile_assessment">
                <!-- STEP PANEL 1: Questionnaire -->
                        <div class="form-step-panel active" id="step-panel-1">
                            <div class="form-panel-header text-center">
                                <div class="step-icon-box">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/qn-icon.svg" alt="" class="step-svg" aria-hidden="true">
                            </div>
                                <span class="panel-step-label">Step 1:</span>
                                <h3 class="panel-title-text">Complete a Short Questionnaire</h3>
                                <p class="panel-subtitle-text">Share your details for a callback within 24 hours</p>
                            </div>

                            <div class="form-group-row">
                                <label for="first_name">FIRST NAME*</label>
                                <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" autocomplete="given-name" required aria-required="true">
                            </div>

                            <div class="form-group-row">
                                <label for="last_name">LAST NAME*</label>
                                <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" autocomplete="family-name" required aria-required="true">
                            </div>

                            <div class="form-group-row form-group-date">
                                <label for="dob">DATE OF BIRTH*</label>
                                <input type="text" id="dob" name="dob" placeholder="DD/MM/YYYY" onfocus="(this.type='date')" autocomplete="bday" required aria-required="true">
                            </div>

                            <div class="form-group-row">
                                <fieldset class="radio-fieldset-wrapper" style="border:none; padding:0; margin:0;">
                                    <legend class="radio-group-legend" style="font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 500; color: #004037; letter-spacing: 0.28px; text-transform: uppercase; margin-bottom: 8px;">GENDER*</legend>
                                    <div class="radio-options-group">
                                        <label class="radio-label">
                                            <input type="radio" name="gender" value="Male" required aria-required="true"> 
                                            <span class="custom-radio" aria-hidden="true"></span> MALE
                                        </label>
                                        <label class="radio-label">
                                            <input type="radio" name="gender" value="Female"> 
                                            <span class="custom-radio" aria-hidden="true"></span> FEMALE
                                        </label>
                                        <label class="radio-label">
                                            <input type="radio" name="gender" value="Other"> 
                                            <span class="custom-radio" aria-hidden="true"></span> OTHER
                                        </label>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="form-group-row">
                                <label for="phone">PHONE NUMBER*</label>
                                <div class="phone-input-container">
                                    <select class="country-dropdown" id="country_code" name="country_code" aria-label="Country Region Telephony Code">
                                        <option value="+61" selected>+61</option>
                                    </select>
                                    <input type="tel" id="phone" name="phone" placeholder="Enter number" autocomplete="tel" required aria-required="true">
                                </div>
                            </div>

                            <div class="form-group-row">
                                <label for="email">EMAIL*</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email address" autocomplete="email" required aria-required="true">
                            </div>

                            <div class="form-actions-row">
                                <button type="button" class="btn btn-gold-next" onclick="goToStep(2)">Next &rarr;</button>
                            </div>
                            <p class="secure-info-note text-center">Your information is transmitted securely.</p>
                        </div>

                        <!-- STEP PANEL 2: Upload Framework -->
                        <!-- <div class="form-step-panel" id="step-panel-2">
                            <div class="form-panel-header text-center">
                                <div class="panel-icon-badge">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-camera-gold.svg" alt="" class="panel-header-svg" aria-hidden="true">
                                </div>
                                <span class="panel-step-label">Step 2:</span>
                                <h3 class="panel-title-text">Upload Four Smile Photos</h3>
                                <p class="panel-subtitle-text">Upload front, left side, right side, and tilted smile photos</p>
                            </div>
                            
                            <div class="placeholder-alert-text text-center" style="padding: 40px 0; color: #666;">
                                <p style="margin:0;">[Photo Upload Inputs Area]</p>
                            </div>
                            
                            <div class="form-actions-row dual-buttons" style="display: flex; gap: 15px; justify-content: center;">
                                <button type="button" class="btn btn-outline-back" style="background: #FFF; border: 1px solid #C29B6F; color: #C29B6F; border-radius: 50px; height: 48px; width: 120px; cursor: pointer;" onclick="goToStep(1)">&larr; Back</button>
                                <button type="button" class="btn btn-gold-next" onclick="goToStep(3)">Next &rarr;</button>
                            </div>
                        </div> -->

<!-- STEP PANEL 2: Upload Framework -->
<div class="form-step-panel" id="step-panel-2">
    <!-- Header -->
    <div class="form-panel-header text-center">
        <div class="step-icon-box">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image-icon.svg" alt="" class="step-svg" aria-hidden="true">
                            </div>
        <span class="step-body-text" style="font-size: 14px; color: #4A5565;">Step 2:</span>
        <h3 class="step-title">Upload Four Smile Photos</h3>
        <p class="step-body-text">Upload front, left side, right side, and tilted smile photos.</p>
    </div>
    
    <!-- Upload Area -->
    <label for="smile-upload" class="upload-container">
        <input type="file" id="smile-upload" name="smile_photos[]" accept="image/*" style="display: none;">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/upload-icon.svg" width="24" height="24">
        <p class="step-body-text" style="margin-top: 8px;">Front Smile</p>
    </label>

    <!-- Reference Text: Forced to one line -->
    <p class="reference-instruction">Make sure to upload photo as in the reference</p>
    
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/smile.webp" class="reference-image-box">

    <!-- Next Button -->
    <div class="form-actions-row" style="text-align: center; margin-top: 8px;">
        <button type="button" class="btn btn-gold-next" onclick="goToStep(3)">Next →</button>
    </div>
    
    <p class="step-body-text" style="font-size: 12px; color: #99A1AF; text-align: center; margin-top: 16px;">Your information is transmitted securely.</p>
</div>
                        <!-- STEP PANEL 3: Review Framework -->
                        <div class="form-step-panel" id="step-panel-3">
                            <div class="form-panel-header text-center">
                                <div class="panel-icon-badge">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-stethoscope-gold.svg" alt="" class="panel-header-svg" aria-hidden="true">
                                </div>
                                <span class="panel-step-label">Step 3:</span>
                                <h3 class="panel-title-text">Clinical Review</h3>
                                <p class="panel-subtitle-text">Ready to submit your profile for assessment</p>
                            </div>
                            
                            <div class="placeholder-alert-text text-center" style="padding: 40px 0; color: #666;">
                                <p style="margin:0;">Ready to submit your profile for assessment.</p>
                            </div>
                            
                            <div class="form-actions-row dual-buttons" style="display: flex; gap: 15px; justify-content: center;">
                                <button type="button" class="btn btn-outline-back" style="background: #FFF; border: 1px solid #C29B6F; color: #C29B6F; border-radius: 50px; height: 48px; width: 120px; cursor: pointer;" onclick="goToStep(2)">&larr; Back</button>
                                <button type="submit" class="btn btn-gold-next">Submit Assessment</button>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </section>

</main> 

<?php 
wp_footer(); 
get_footer(); 
?>