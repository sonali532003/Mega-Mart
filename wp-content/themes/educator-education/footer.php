<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Educator Education
 */
?>

<footer role="contentinfo">
  <?php if (get_theme_mod('educator_education_show_hide_footer', true)){ ?>
    <?php //Set widget areas classes based on user choice
      $educator_education_widget_areas = get_theme_mod('educator_education_footer_widget_areas', '4');
      if ($educator_education_widget_areas == '3') {
        $educator_education_cols = 'col-lg-4 col-md-4';
      } elseif ($educator_education_widget_areas == '4') {
        $educator_education_cols = 'col-lg-3 col-md-3';
      } elseif ($educator_education_widget_areas == '2') {
        $educator_education_cols = 'col-lg-6 col-md-6';
      } else {
        $educator_education_cols = 'col-lg-12 col-md-12';
      }
    ?>
    <div id="footer" class="copyright-wrapper">
      <div class="container">
        <div class="row">
          <!-- Footer Column 1 -->
          <div class="sidebar-column <?php echo esc_attr($educator_education_cols); ?>">
            <?php if (is_active_sidebar('footer-1')) : ?>
              <?php dynamic_sidebar('footer-1'); ?>
            <?php else : ?>
              <aside id="calendar" role="complementary" aria-label="firstsidebar" class="widget">
                <h3 class="widget-title"><?php esc_html_e('Calendar', 'educator-education'); ?></h3>
                <?php get_calendar(); ?>
              </aside>
            <?php endif; ?>
          </div>
          <!-- Footer Column 2 -->
          <div class="sidebar-column <?php echo esc_attr($educator_education_cols); ?>">
            <?php if (is_active_sidebar('footer-2')) : ?>
              <?php dynamic_sidebar('footer-2'); ?>
            <?php else : ?>
              <aside id="categories" role="complementary" aria-label="secondsidebar" class="widget">
                <h3 class="widget-title"><?php esc_html_e('Categories', 'educator-education'); ?></h3>
                <ul>
                  <?php wp_list_categories(array('title_li' => '')); ?>
                </ul>
              </aside>
            <?php endif; ?>
          </div>
          <!-- Footer Column 3 -->
          <div class="sidebar-column <?php echo esc_attr($educator_education_cols); ?>">
            <?php if (is_active_sidebar('footer-3')) : ?>
              <?php dynamic_sidebar('footer-3'); ?>
            <?php else : ?>
              <aside id="search" role="complementary" aria-label="thirdsidebar" class="widget">
                <h3 class="widget-title"><?php esc_html_e('Search', 'educator-education'); ?></h3>
                <?php get_search_form(); ?>
              </aside>
            <?php endif; ?>
          </div>
          <!-- Footer Column 4 -->
          <div class="sidebar-column <?php echo esc_attr($educator_education_cols); ?>">
            <?php if (is_active_sidebar('footer-4')) : ?>
              <?php dynamic_sidebar('footer-4'); ?>
            <?php else : ?>
              <aside id="meta" role="complementary" aria-label="fourthsidebar" class="widget">
                <h3 class="widget-title"><?php esc_html_e('Meta', 'educator-education'); ?></h3>
                <ul>
                  <?php wp_register(); ?>
                  <li><?php wp_loginout(); ?></li>
                </ul>
              </aside>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php }?>
  <?php if (get_theme_mod('educator_education_show_hide_copyright', true)) {?>
  <div class="copyright text-center p-3">
    <div class="container">
      <p class="mb-0"><?php educator_education_credit();?> <?php echo esc_html(get_theme_mod('educator_education_footer_copy', __('By Themeshopy', 'educator-education')));?></p>
    </div>
  </div>
  <?php }?>
  <?php if (get_theme_mod('educator_education_show_hide_footer_social_icon', false)) {?>
    <div class="footer-social-icon">
      <div class="container">
        <?php if(get_theme_mod('educator_education_footer_instagram_url') != ''){?>
          <a target="_blank" href="<?php echo esc_url(get_theme_mod('educator_education_footer_instagram_url')); ?>"><i class="fab fa-instagram"></i><span class="screen-reader-text"><?php echo esc_html('Instagram', 'educator-education'); ?></span></a>
        <?php }?>
        <?php if(get_theme_mod('educator_education_footer_twitter_url') != ''){?>
          <a target="_blank" href="<?php echo esc_url(get_theme_mod('educator_education_footer_twitter_url')); ?>"><i class="fab fa-twitter"></i><span class="screen-reader-text"><?php echo esc_html('Twitter', 'educator-education'); ?></span></a>
        <?php }?>
        <?php if(get_theme_mod('educator_education_footer_tumblr_url') != ''){?>
          <a target="_blank" href="<?php echo esc_url(get_theme_mod('educator_education_footer_tumblr_url')); ?>"><i class="fab fa-tumblr"></i><span class="screen-reader-text"><?php echo esc_html('Tumblr', 'educator-education'); ?></span></a>
        <?php }?>
        <?php if(get_theme_mod('educator_education_footer_facebook_url') != ''){?>
          <a target="_blank" href="<?php echo esc_url(get_theme_mod('educator_education_footer_facebook_url')); ?>"><i class="fab fa-facebook-f"></i><span class="screen-reader-text"><?php echo esc_html('Facebook', 'educator-education'); ?></span></a>
        <?php }?>
      </div>
    </div>
  <?php }?>
</footer>
<?php if( get_theme_mod( 'educator_education_enable_disable_scroll',true) != '' || get_theme_mod( 'educator_education_responsive_scroll',true) != '') { ?>
  <?php $educator_education_theme_lay = get_theme_mod( 'educator_education_scroll_setting','Right');
    if($educator_education_theme_lay == 'Left'){ ?>
      <button id="scroll-top" class="left-align" title="<?php esc_attr_e('Scroll to Top','educator-education'); ?>"><span class="fas fa-chevron-up" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e('Scroll to Top', 'educator-education'); ?></span></button>
    <?php }else if($educator_education_theme_lay == 'Center'){ ?>
      <button id="scroll-top" class="center-align" title="<?php esc_attr_e('Scroll to Top','educator-education'); ?>"><span class="fas fa-chevron-up" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e('Scroll to Top', 'educator-education'); ?></span></button>
    <?php }else{ ?>
      <button id="scroll-top" title="<?php esc_attr_e('Scroll to Top','educator-education'); ?>"><span class="fas fa-chevron-up" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e('Scroll to Top', 'educator-education'); ?></span></button>
  <?php }?>
<?php }?>

<?php wp_footer();?>
</body>
</html>