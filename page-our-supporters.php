<?php

get_header();

$logo_base = get_stylesheet_directory_uri() . '/img/about-logos-hd/';
$funders = array(
    array("Co-op", "co-op.png"),
    array("Co-operators Community Funds", "co-operators.png"),
    array("Canadian Tire Jumpstart", "jumpstart.png"),
    array("Edmonton Community Foundation", "edmonton-community-foundation.png"),
    array("Government of Alberta", "alberta.png"),
    array("Government of Canada", "canada.png"),
    array("Community Services Recovery Fund", "canada-community-services-recovery.png"),
    array("Knifewear", "knifewear.png"),
    array("Matthew Wong Foundation", "matthew-wong-foundation.png"),
    array("Safeway", "safeway.png"),
    array("Sinneave Family Foundation", "sinneave-family-foundation.png"),
    array("Stollery Children’s Hospital Foundation", "stollery-foundation.png"),
    array("TD", "td.png"),
);
$partners = array(
    array("City of Edmonton", "city-of-edmonton.png"),
    array("Edmonton Riverhawks", "edmonton-riverhawks.png"),
    array("Goodwill Industries of Alberta", "goodwill-alberta.png"),
    array("Nina Haggerty Centre for the Arts", "nina-haggerty.png"),
    array("Sport Central", "sport-central.png"),
);
?>
<main id="cfasa-about">
<?php get_template_part('parts/cfasa-about-heading', null, array(
    'title' => 'Our Supporters',
    'subtitle' => 'Thank you to our funders and community partners!',
    'active' => 'our-supporters',
    'hero' => 'supporters_banner.jpg'
)); ?>
<div class="cau-shell cau-space">
    <section class="cau-support-section">
        <h2>Our Funders</h2>
        <div class="cau-logo-grid">
        <?php foreach ($funders as $item): ?>
            <div class="cau-logo-tile">
                <img src="<?php echo esc_url($logo_base . $item[1]); ?>" alt="<?php echo esc_attr($item[0]); ?>" loading="lazy" decoding="async">
            </div>
        <?php endforeach; ?>
        </div>
        <div class="cau-funder-note">
            <p>Our athletic programs are made possible in part by the Government of Canada through the Community Sport for All Initiative.</p>
            <p>Nos programmes athlétiques ont été rendus possibles en partie grâce au gouvernement du Canada par l'entremise de l'initiative Le sport communautaire pour tous.</p>
        </div>
    </section>
    <section class="cau-support-section cau-support-section-yellow">
        <h2>Community Partners</h2>
        <div class="cau-logo-grid">
        <?php foreach ($partners as $item): ?>
            <div class="cau-logo-tile">
                <img src="<?php echo esc_url($logo_base . $item[1]); ?>" alt="<?php echo esc_attr($item[0]); ?>" loading="lazy" decoding="async">
            </div>
        <?php endforeach; ?>
        </div>
    </section>

</main>
<?php get_footer(); ?>
