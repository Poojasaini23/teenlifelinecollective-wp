<?php /* Template Name: About Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="about-page-section-desktop d-md-block d-none">
    <div class="container-fluid">
        <div class="row about-page-section-description">
            <div class="col-md-6 px-0 about-page-section-left">

                <div class="about-page-section-left-description">
                    <?php $option = get_field('about_option_button');?>

                    <?php if ($option == "Image") { ?>
                    <div class="about-page-background-image"
                        style="background-image:url('<?php the_field('about_header_image'); ?>');">
                        <img src="<?php the_field('about_header_image'); ?>" style="visibility:hidden; width: 100%;" />
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("about_header_title");?></h1>
                        </div>
                        <div class="about-page-section-left-linear"></div>
                    </div>
                    <?php }
                if ($option == "Video") { ?>
                    <div class="about-page-background-image"
                        style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
                        <video autoplay muted loop playsinline preload="auto" id="myVideo"
                            poster="<?php the_field("about_header_video"); ?>">
                            <source src="<?php the_field("about_header_video"); ?>" type="video/mp4">
                        </video>

                        <div class="about-page-section-left-content">
                            <h1><?php the_field("about_header_title");?></h1>
                        </div>
                        <div class="about-page-section-left-linear"></div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-6 px-0 about-page-section-right">
                <div class="about-page-section-right-description">
                    <div class="about-page-section-right-content">
                        <?php the_content();?>
                    </div>

                    <div class="about-our-value-section">
                        <?php $title = get_field('about_core_value_title'); if (!empty($title)) : ?>
                        <div class="about-page-section-right-title">
                            <?php echo $title;?>
                        </div>
                        <?php endif; ?>

                        <?php the_field("about_core_value_content");?>
                    </div>


                    <?php if (have_rows('about_right_repeater')) : ?>
                    <?php while (have_rows('about_right_repeater')) : the_row(); ?>
                    <div class="about-page-section-right-content">
                        <div class="planned-programing-page-right-section-right">
                            <div class="planned-programing-page-right-section-right-title">
                                <?php the_sub_field("about_right_repeater_title");?>
                            </div>
                            <?php the_sub_field("about_right_repeater_content");?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="about-page-section-right-linear"></div>
            </div>
        </div>
    </div>
</div>










<div class="about-page-section d-md-none d-block">


    <div class="about-page-section-left-description">
        <?php $option = get_field('about_option_button');?>

        <?php if ($option == "Image") { ?>
        <div class="about-page-background-image"
            style="background-image:url('<?php the_field('about_header_image'); ?>');">
            <img src="<?php the_field('about_header_image'); ?>" style="visibility:hidden; width: 100%;" />
            <div class="container">
                <div class="row planned-programing-page-section-description">
                    <div class="col-md-12 about-page-section-left">
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("about_header_title");?></h1>
                        </div>
                    </div>
                </div>
                <div class="about-page-section-left-linear"></div>
            </div>
        </div>
        <?php }
                if ($option == "Video") { ?>
        <div class="about-page-background-image"
            style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
            <video autoplay muted loop playsinline preload="auto" id="myVideo"
                poster="<?php the_field("about_header_video"); ?>">
                <source src="<?php the_field("about_header_video"); ?>" type="video/mp4">
            </video>

            <div class="container">
                <div class="row planned-programing-page-section-description">
                    <div class="col-md-12 about-page-section-left">
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("about_header_title");?></h1>
                        </div>
                    </div>
                </div>
                <div class="about-page-section-left-linear"></div>
            </div>
        </div>
        <?php } ?>
    </div>

    <div class="index-mobile-section-1">
        <div class="container">
            <div class="row about-page-section-description">
                <div class="col-md-12 about-page-section-right">
                    <div class="about-page-section-right-description">
                        <div class="about-page-section-right-content">
                            <?php the_content();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="about-our-value-section">
            <div class="container">
                <div class="row about-page-section-description">
                    <div class="col-md-12 about-page-section-right">
                        <?php $title = get_field('about_core_value_title'); if (!empty($title)) : ?>
                        <div class="about-page-section-right-title">
                            <?php echo $title;?>
                        </div>
                        <?php endif; ?>

                        <?php the_field("about_core_value_content");?>
                    </div>
                </div>
            </div>
        </div>

        <div class="about-bottom-mobile-section">
            <div class="container">
                <div class="row about-page-section-description">
                    <div class="col-md-12 about-page-section-right">
                        <?php if (have_rows('about_right_repeater')) : ?>
                        <?php while (have_rows('about_right_repeater')) : the_row(); ?>
                        <div class="about-page-section-right-content">
                            <div class="planned-programing-page-right-section-right">
                                <div class="planned-programing-page-right-section-right-title">
                                    <?php the_sub_field("about_right_repeater_title");?>
                                </div>
                                <?php the_sub_field("about_right_repeater_content");?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>


                        <div class="index-right-button-section">
                            <?php
                                                        $link = get_field('learn_facts_button');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                            <div class="index-right-button">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php
                                                        $link = get_field('support_collective_button');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                            <div class="index-right-button">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>

            <div class="about-page-mobile-bottom-linear"></div>
        </div>

        <div class="planned-programing-mobile-section-1-image">
            <img src="<?php the_field("mobile_background_image");?>" alt="">
        </div>
    </div>
</div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>