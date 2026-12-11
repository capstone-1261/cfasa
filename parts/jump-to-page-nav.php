<div class="sub-navigation-container">
  <h2 class="parent-page-title"><?php echo get_the_title(); ?></h2>
  <div class="sub-navigation-wrapper">
    <div class="sub-navigation-label">
      <span class="tiny-hint">Jump to Page</span>
      <button class="sub-navigation-toggle" type="button" aria-expanded="false" aria-controls="sub-navigation-menu" aria-label="Toggle page navigation">
        <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <rect x="0.5" y="0.5" width="43" height="43" rx="21.5" stroke="var(--wp--preset--color--yellow-cfasa)"/>
        <path d="M30.6018 17.5529L21.9999 26.4473L13.3979 17.5529" stroke-linecap="round" stroke-linejoin="round" stroke="var(--wp--preset--color--yellow-cfasa)"/>
        </svg>
      </button>
      
    </div>
    <nav class="sub-navigation is-collapsible" id="sub-navigation-menu" aria-label="Page navigation">
      <!-- 
       About Us Page uses about-nav menu,
       Programs & Services Page uses programs-nav menu,
       Get Involved Page uses involved-nav menu -->
      <?php
        $get_involved_page = get_page_by_path('get-involved');
        $is_get_involved_page = is_page('get-involved') || (
          $get_involved_page &&
          in_array(
            (int) $get_involved_page->ID,
            get_post_ancestors(get_queried_object_id()),
            true
          )
        );

        if (is_page('about')) {
          wp_nav_menu(array(
            'theme_location' => 'about-nav',
            'container' => true,
            'menu_class' => 'sub-nav-menu',
            'fallback_cb' => false
          ));
        } elseif (is_page('programs-and-services')) {
          wp_nav_menu(array(
            'theme_location' => 'programs-nav',
            'container' => true,
            'menu_class' => 'sub-nav-menu',
            'fallback_cb' => false
          ));
        } elseif ($is_get_involved_page) {
          wp_nav_menu(array(
            'theme_location' => 'involved-nav',
            'container' => true,
            'menu_class' => 'sub-nav-menu',
            'fallback_cb' => false
          ));
        }
      ?>
    </nav>
  </div>

</div>