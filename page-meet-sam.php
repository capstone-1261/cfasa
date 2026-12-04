<?php get_header(); ?>
<main id="cfasa-about">
    <?php get_template_part('parts/cfasa-about-heading', null, array('title'=>'Meet Sam!','subtitle'=>'A participant story','active'=>'our-stories','hero'=>'our-stories.jpg')); ?>
    <div class="cau-shell cau-space cau-story-detail-grid">
        <article class="cau-prose cau-story-article">
            <a class="cau-return-link" href="<?php echo esc_url(cfasa_about_url('our-stories')); ?>">← Back to Our Stories</a>
            <h2>Meet Sam!</h2>
            <p>This dapper young man began his journey with the Centre for Autism Services Alberta (CFASA) 13 years ago when he was five years old.</p>
            <p>Back then, summer camps were one big group. They were called Camp Ace and were for ages 5–12. This was where Sam and his family got to know the Centre. His mom stumbled upon a flyer for camp and the rest, as they say, is history. Sam and his family loved summer camp so much that he participated in four weeks of camp every summer! He continued attending camp through childhood and adolescence, including teen camp when it became available.</p>
            <p>As a little one, Sam took part in Kids Closet (an occupational therapy dressing program), Music Therapy, Saturday Speech Group, and art programs with the Nina Haggerty Centre for the Arts. Sam participated in Specialized Services from 2008 to 2010, coordinated services involving Speech-Language Pathologists, Occupational Therapists, Psychologists, and other professionals. His brother and sister often participated in family events and some of his programs too.</p>
            <p>As a teen, Sam branched out into Teen Social Night, Shop, Cook and Learn, and the Centre’s continuing art programs with the Nina Haggerty Centre for the Arts.</p>
            <p>Since Sam started at CFASA, his family has become more involved. Sam’s mother, Donna, began teaching in the Centre’s on-site pre-Kindergarten PUF class. Donna has spoken about the importance of providing supported early childhood settings and praised the Centre’s staff recruitment and training.</p>
            <p>Sam’s story shows the connections families can build through programs that grow alongside children and young adults.</p>
        </article>
        <aside class="cau-story-photos">
            <figure><img src="<?php echo esc_url(cfasa_about_asset('sam.jpg')); ?>" loading="lazy" alt="Sam dressed up at home"><figcaption>Sam and his service dog Reese</figcaption></figure>
            <figure><img src="<?php echo esc_url(cfasa_about_asset('sam3.jpg')); ?>" loading="lazy" alt="Sam viewing an aquarium exhibit"><figcaption>Sam at a family event at the Valley Zoo</figcaption></figure>
            <figure><img src="<?php echo esc_url(cfasa_about_asset('sam2.jpg')); ?>" loading="lazy" alt="Sam standing beside artwork"><figcaption>Sam the artist, with his work at the year-end show</figcaption></figure>
        </aside>
    </div>
    <div class="cau-shell cau-top"><a href="#cfasa-about">Back to top ↑</a></div>
</main>
<?php get_footer(); ?>
