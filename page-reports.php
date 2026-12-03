<?php get_header(); ?>
<main id="cfasa-about">
<?php get_template_part('parts/cfasa-about-heading', null, array('title'=>'Reports','subtitle'=>'Strategic Plans, Annual Reports and Financial Statements','active'=>'reports','hero'=>'strategic-plan.png')); ?>
<div class="cau-shell cau-space">
    <section class="cau-report-section cau-report-gold">
        <h2 class="cau-section-heading">Strategic Plans</h2>
        <p>Explore CFASA’s long-term priorities, commitments and milestones.</p>
        <div class="cau-plan-list">
        <?php
        $plans = get_posts(array('post_type'=>'cfasa-report','post_status'=>'publish','posts_per_page'=>100,'meta_key'=>'cfasa_report_year','orderby'=>'meta_value_num','order'=>'DESC','meta_query'=>array(array('key'=>'cfasa_report_kind','value'=>'strategic'))));
        if ($plans): foreach($plans as $plan):
            $url = cfasa_report_document_url($plan->ID); ?>
            <article class="cau-plan-row"><span class="cau-doc-icon" aria-hidden="true">▤</span><div><strong><?php echo esc_html($plan->post_title); ?></strong><span>Strategic Plan</span></div>
              <?php if($url): ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?php echo esc_attr($plan->post_title); ?> (PDF)">View PDF ↗</a><?php else: ?><span class="cau-pdf-pending">PDF not uploaded</span><?php endif; ?>
            </article>
        <?php endforeach; else: ?><p class="cau-muted">There are no published strategic plans yet. Add them under CFASA Reports.</p><?php endif; ?>
        </div>
    </section>
    <section class="cau-report-section cau-report-teal">
        <h2 class="cau-section-heading">Annual Reports &amp; Financial Statements</h2>
        <p>Review outcomes, priorities, community impact, revenue and spending by reporting year.</p>
        <?php
        $docs = get_posts(array('post_type'=>'cfasa-report','post_status'=>'publish','posts_per_page'=>300,'meta_key'=>'cfasa_report_year','orderby'=>array('meta_value_num'=>'DESC','title'=>'ASC')));
        $grouped = array();
        foreach($docs as $doc) {
            $kind = get_post_meta($doc->ID, 'cfasa_report_kind', true);
            if ($kind === 'strategic') continue;
            $year = (int)get_post_meta($doc->ID, 'cfasa_report_year', true);
            if (!$year) continue;
            $grouped[$year][] = $doc;
        }
        krsort($grouped, SORT_NUMERIC);
        ?>
        <div class="cau-report-grid">
        <?php if($grouped): foreach($grouped as $year=>$documents): ?>
            <article class="cau-report-card"><h3><?php echo esc_html($year); ?></h3>
            <?php foreach($documents as $doc):
                $url = cfasa_report_document_url($doc->ID); ?>
                <div class="cau-document"><span class="cau-doc-icon" aria-hidden="true">▤</span><strong><?php echo esc_html($doc->post_title); ?></strong>
                <?php if($url): ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?php echo esc_attr($doc->post_title); ?> (PDF)">View ↗</a><?php else: ?><span class="cau-pdf-pending">PDF pending</span><?php endif; ?></div>
            <?php endforeach; ?></article>
        <?php endforeach; else: ?><p>No reports have been published yet. Use CFASA Reports to upload or link documents.</p><?php endif; ?>
        </div>
    </section>
</div>

</main>
<?php get_footer(); ?>
