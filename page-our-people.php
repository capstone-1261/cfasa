<?php get_header(); ?>
<main id="cfasa-about">
    <?php get_template_part('parts/cfasa-about-heading', null, array('title'=>'Our People','subtitle'=>'Meet our Executive Team members!','active'=>'our-people','hero'=>'our-people-banner.jpg')); ?>
    <div class="cau-shell cau-space">
        <div class="cau-prose cau-people-intro">
            <p>We know that having neurodivergent voices in internal positions and leadership makes our organization stronger. We are committed to building diverse representation across all levels of our organization. The staff featured here support key departments and uphold our commitments and values.</p>
            <p>We also recognize that this listing does not yet fully reflect the diversity of lived experiences—especially those of Autistic and neurodivergent individuals and people from underrepresented communities. Our decision-making is guided by our internal Neurodiversity Advisory Councils and Board of Directors, which include members with first-hand and second-hand lived experiences.</p>
            <p>Our leadership team works in partnership with Autistic and neurodivergent communities, who play a central role in shaping our programs and ensuring they reflect the voices and priorities of those we serve.</p>
        </div>
        <div class="cau-people-grid">
            <?php
            $people = new WP_Query(array('post_type'=>'our-people','post_status'=>'publish','posts_per_page'=>100,'orderby'=>'menu_order title','order'=>'ASC'));
            if ($people->have_posts()): while($people->have_posts()): $people->the_post();
                $name = function_exists('get_field') ? (get_field('name') ?: get_the_title()) : get_the_title();
                $position = function_exists('get_field') ? get_field('position') : '';
                $education = function_exists('get_field') ? get_field('education') : '';
                $bio = function_exists('get_field') ? get_field('biography') : '';
                $image = cfasa_about_field_image_url('picture', get_the_ID());
            ?>
                <article class="cau-person-card">
                    <div class="cau-person-photo <?php echo !$image ? 'is-decorative' : ''; ?>">
                        <?php if ($image): ?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy"><?php else: ?><span aria-hidden="true">●</span><?php endif; ?>
                    </div>
                    <h2><?php echo esc_html($name); ?></h2>
                    <?php if ($education): ?><p class="cau-person-education"><?php echo esc_html($education); ?></p><?php endif; ?>
                    <?php if ($position): ?><p class="cau-person-role"><?php echo esc_html($position); ?></p><?php endif; ?>
                    <div class="cau-person-bio"><?php echo $bio ? wp_kses_post(wp_trim_words(wp_strip_all_tags($bio), 40)) : 'Learn more about our team.'; ?></div>
                    <a class="cau-person-more" href="<?php the_permalink(); ?>">Read more <span aria-hidden="true">›</span></a>
                </article>
            <?php endwhile; wp_reset_postdata(); else:
                // Fallback cards use only names and roles visible in the supplied About Us design.
                $team = array(
                    array('Jonathan Robb','CEO','MBA, BSc (Psych)'),
                    array('Mark Donovan','Director of Professional and Community Services — North Region','M.A., R. Psych, BCBA'),
                    array('Kerry Campbell','Director of Professional and Community Services — South Region','M.A., R. SLP, CCC-SLP'),
                    array('Dr. Sharon Randhawa','Director, Quality Assurance and Early Childhood Services','DSc, BCBA'),
                    array('Marty Lohr','Director of Operations','B.Comm, CPA'),
                    array('Susan Gynane','Director of Human Services','CHRP, B.Ed.'),
                    array('Anne Beattie','Manager, Professional and Community Services','MScOT(c)'),
                    array('Catherine Desmond','Manager, Professional and Community Services','M.S., R.Psych, BCBA'),
                    array('Ewa Bochinski','Director of Adult Professional & Community Services',''),
                    array('Katrina Wong','Manager, Early Childhood Services','MOT, Reg. OT (AB)')
                );
                foreach ($team as $member): ?>
                    <article class="cau-person-card">
                        <div class="cau-person-photo is-decorative"><span aria-hidden="true">●</span></div>
                        <h2><?php echo esc_html($member[0]); ?></h2>
                        <p class="cau-person-education"><?php echo esc_html($member[2]); ?></p>
                        <p class="cau-person-role"><?php echo esc_html($member[1]); ?></p>
                        <p class="cau-person-bio">Team profile details can be added through WordPress → Our People.</p>
                        <div class="cau-person-more is-static">Executive team</div>
                    </article>
                <?php endforeach;
            endif; ?>
        </div>
  
</main>
<?php get_footer(); ?>
