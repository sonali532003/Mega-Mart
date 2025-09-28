<?php
/**
 * The template part for displaying post 
 *
 * @package Educator Education
 * @subpackage educator-education
 * @since educator-education 1.0
 */
?>  
<?php 
  $archive_year  = get_the_time('Y'); 
  $archive_month = get_the_time('m'); 
  $archive_day   = get_the_time('d'); 
?>

<article class="row page-box p-4 mb-4">
  <?php if(has_post_thumbnail() && get_theme_mod( 'educator_education_show_featured_image_post',true) != '') { ?>
    <div class="box-img post-thumb col-lg-5 col-md-5">
      <?php the_post_thumbnail(); ?>
    </div>
  <?php } ?>
  <div class="new-text <?php if(has_post_thumbnail() && get_theme_mod( 'educator_education_show_featured_image_post',true) != '') { ?>col-lg-7 col-md-7<?php } else { ?>col-lg-12 col-md-12 <?php } ?>">
    <?php if( get_theme_mod( 'educator_education_show_post_category',true) != '') { ?>
      <?php the_category(); ?>
    <?php } ?>
    <?php if( get_theme_mod( 'educator_education_date_hide',true) != '' || get_theme_mod( 'educator_education_author_hide',true) != '' || get_theme_mod( 'educator_education_comment_hide',true) != '' || get_theme_mod( 'educator_education_time_hide',true) != '') { ?>
      <div class="metabox">
        <?php if( get_theme_mod( 'educator_education_date_hide',true) != '') { ?>
          <span class="entry-date me-2"><i class="fa fa-calendar me-2"></i><a href="<?php echo esc_url( get_day_link( $archive_year, $archive_month, $archive_day)); ?>"><?php echo esc_html( get_the_date() ); ?><span class="screen-reader-text"><?php echo esc_html( get_the_date() ); ?></span></a></span><span><?php echo esc_html( get_theme_mod('educator_education_metabox_separator_blog_post','|') ); ?></span>
        <?php } ?>
        <?php if( get_theme_mod( 'educator_education_author_hide',true) != '') { ?>
          <span class="entry-author mx-2"><i class="fa fa-user me-2"></i><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' )) ); ?>"><?php the_author(); ?><span class="screen-reader-text"><?php the_author(); ?></span></a></span><span><?php echo esc_html( get_theme_mod('educator_education_metabox_separator_blog_post','|') ); ?></span>
        <?php } ?>
        <?php if( get_theme_mod( 'educator_education_comment_hide',true) != '') { ?>
          <span class="entry-comments mx-2"><i class="fas fa-comments me-2"></i><?php comments_number( __('0 Comments','educator-education'), __('0 Comments','educator-education'), __('% Comments','educator-education') ); ?></span><span><?php echo esc_html( get_theme_mod('educator_education_metabox_separator_blog_post','|') ); ?></span>
        <?php } ?>
        <?php if( get_theme_mod( 'educator_education_time_hide',true) != '') { ?>
          <span class="entry-time mx-2"><i class="fas fa-clock me-1"></i><?php echo esc_html( get_the_time() ); ?></span>
        <?php }?>
      </div>
    <?php }?>
    <h2 class="text-uppercase"><a href="<?php echo esc_url( get_permalink() ); ?>" title="<?php echo the_title_attribute(); ?>"><?php the_title();?><span class="screen-reader-text"><?php the_title(); ?></span></a></h2>
    <?php if(get_theme_mod('educator_education_blog_post_description_option') == 'Full Content'){ ?>
      <div class="entry-content"><?php the_content();?></div>
    <?php }
    if(get_theme_mod('educator_education_blog_post_description_option', 'Excerpt Content') == 'Excerpt Content'){ ?>
      <?php if(get_the_excerpt()) { ?>
        <div class="entry-content"><p class="my-2"><?php $educator_education_excerpt = get_the_excerpt(); echo esc_html( educator_education_string_limit_words( $educator_education_excerpt, esc_attr(get_theme_mod('educator_education_excerpt_number','20')))); ?> <?php echo esc_html( get_theme_mod('educator_education_post_suffix_option','...') ); ?></p></div>
      <?php }?>
    <?php }?>
    <?php if( get_theme_mod('educator_education_button_text','Read More') != ''){ ?>
      <div class="read-more-btn mt-3">
        <a href="<?php the_permalink(); ?>" class="py-2 px-4"><?php echo esc_html(get_theme_mod('educator_education_button_text','Read More'));?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('educator_education_button_text','Read More'));?></span></a>
      </div>
    <?php } ?>
  </div>
  <div class="clearfix"></div>
</article>
