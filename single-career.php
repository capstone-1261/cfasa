<?php get_header(); ?>

<?php
$employment_type = get_field('employment_type');
$position_duration = get_field('position_duration');
$job_section_title = get_field('job_section_title');
$job_description = get_field('job_description');
$career_city = get_field('career_city');
?>

<main class="single-career-content">

    <section class="single-career">

        <section class="careers-intro">
            <div class="careers-head-text">
                <h2><?php the_title(); ?></h2>
                <div class="single-career-special">
                    <p>Make a Real Difference Every Day</p>
                </div>
                <p><?php echo esc_html($career_city); ?>, AB</p>
                <p>Centre for Autism Services Alberta (CFASA)</p>
            </div>
            <div class="careers-head-image">
                <img src="<?php echo get_template_directory_uri(); ?>/img/single-career-cover.png" alt="An adult doing an activity with a child, representing a their career.">
            </div>  
        </section>

        <div class="single-career-description">
            <div class="single-career-description-title">
                <h2><span>Job Description</span></h2>
            </div>

            <div class="single-career-description-text">
                <h3><?php the_title(); ?> | <?php echo esc_html(get_field('employment_type')); ?></h3>
                
                <p>At CFASA, you’ll support autistic adults to build independence, learn essential life skills, and fully participate in their communities. This is meaningful, hands-on work where you see progress, celebrate wins, and help people thrive.</p>
            </div>

            <div class="job-description">
                <?php echo $job_description; ?>
            </div>

        </div>

        <section class="single-career-cta">
            <div class="decorative-circles">
    
            </div>
            <div class="council-cta-text-info">
                <div class="council-cta-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" width="75" height="75" viewBox="0 0 75 75" fill="none">
                    <rect width="75" height="75" rx="37.5" fill="#62C6C6"/>
                    <path d="M21 32.505V45.375C21 46.5685 21.4967 47.7131 22.3808 48.557C23.2649 49.4009 24.464 49.875 25.7143 49.875H49.2857C50.536 49.875 51.7351 49.4009 52.6192 48.557C53.5033 47.7131 54 46.5685 54 45.375V32.505L39.9703 40.7445C39.2274 41.1808 38.3722 41.4118 37.5 41.4118C36.6278 41.4118 35.7726 41.1808 35.0297 40.7445L21 32.505Z" fill="#FCFDFE"/>
                    <path d="M54 29.862V29.625C54 28.4315 53.5033 27.2869 52.6192 26.443C51.7351 25.5991 50.536 25.125 49.2857 25.125H25.7143C24.464 25.125 23.2649 25.5991 22.3808 26.443C21.4967 27.2869 21 28.4315 21 29.625V29.862L36.2649 38.829C36.6363 39.0471 37.0639 39.1626 37.5 39.1626C37.9361 39.1626 38.3637 39.0471 38.7351 38.829L54 29.862Z" fill="#FCFDFE"/>
                    </svg>
        
                <div class="council-cta-contact">
                    <h2>Apply By Email</h2>
                    <div class="council-cta-contact-spec">
                    <p>Send your resume and cover letter to: <span>sburgess@centreforautismab.ca</span></p>
                    </div>
                </div>
                </div>
                <button href="#">Email Us</button>
            </div>
        </section>


        <div class="application-contact">
            <div class="application-contact-title">
                <h2>Apply Online</h2>
            </div>

            <div class="application-contact-form">
                <div class="application-contact-form-text">
                    <h3>Applying For:</h3>
                    <h4><?php the_title(); ?></h4>
                </div>
                <div class="application-form">
                    <?php echo do_shortcode( '[forminator_form id="187"]' ); ?>
                </div>
            </div>
        </div>
    </section>


</main>

<?php get_footer(); ?>