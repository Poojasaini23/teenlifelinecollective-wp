<?php /* Template Name: Get Involved */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="involved-page-section-desktop d-md-block d-none">
    <div class="container-fluid">
        <div class="row involved-page-section-description">
            <div class="col-md-6 px-0 about-page-section-left">
                <div class="about-page-section-left-description">
                    <?php $option = get_field('get_involved_option_button');?>

                    <?php if ($option == "Image") { ?>
                    <div class="about-page-background-image"
                        style="background-image:url('<?php the_field('get_involved_left_image'); ?>');">
                        <img src="<?php the_field('get_involved_left_image'); ?>" style="visibility:hidden; width: 100%;" />
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("get_involved_left_title");?></h1>
                        </div>
                        <div class="about-page-section-left-linear"></div>
                    </div>
                    <?php }
                if ($option == "Video") { ?>
                    <div class="about-page-background-image"
                        style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
                        <video autoplay muted loop playsinline preload="auto" id="myVideo"
                            poster="<?php the_field("get_involved_left_video"); ?>">
                            <source src="<?php the_field("get_involved_left_video"); ?>" type="video/mp4">
                        </video>

                        <div class="about-page-section-left-content">
                            <h1><?php the_field("get_involved_left_title");?></h1>
                        </div>
                        <div class="about-page-section-left-linear"></div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-6 px-0 about-page-section-right">
                <div class="about-page-section-right-description involved-page-description">

                    <div class="involved-page-section-title">
                        <?php the_field("get_involved_right_title");?>
                    </div>

                    <?php the_field("get_involved_right_content");?>

                    <div class="involved-page-form">
                        <?php the_content();?>
                    </div>

                    <?php
                                            $link = get_field('get_involved_right_support_collective_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                    <div class="home-buttons involved-page-section-right-button1">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?>
                        </a>
                    </div>
                    <?php endif; ?>


                </div>
            </div>
        </div>
    </div>
</div>


<div class="involved-page-section-desktop d-md-none d-block">
    <div class="about-page-section-left-description">
        <?php $option = get_field('get_involved_option_button');?>

        <?php if ($option == "Image") { ?>
        <div class="about-page-background-image"
            style="background-image:url('<?php the_field('get_involved_left_image'); ?>');">
            <img src="<?php the_field('get_involved_left_image'); ?>" style="visibility:hidden; width: 100%;" />
            <div class="container">
                <div class="row planned-programing-page-section-description">
                    <div class="col-md-12 about-page-section-left">
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("get_involved_left_title");?></h1>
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
                poster="<?php the_field("get_involved_left_video"); ?>">
                <source src="<?php the_field("get_involved_left_video"); ?>" type="video/mp4">
            </video>

            <div class="container">
                <div class="row planned-programing-page-section-description">
                    <div class="col-md-12 about-page-section-left">
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("get_involved_left_title");?></h1>
                        </div>
                    </div>
                </div>
                <div class="about-page-section-left-linear"></div>
            </div>
        </div>
        <?php } ?>
    </div>

    <div class="about-page-section-right-description involved-page-description">
        <div class="container">
            <div class="row">
                <div class="col-md-12 about-page-section-right">

                    <div class="involved-page-section-title">
                        <?php the_field("get_involved_right_title");?>
                    </div>

                    <?php the_field("get_involved_right_content");?>

                    <div class="involved-page-form">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="involved-mobile-bottom-image">
        <img src="<?php the_field("get_involved_bottom_image");?>" alt="">

        <div class="involved-mobile-bottom-image-button">

            <?php
                                            $link = get_field('get_involved_right_support_collective_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
            <div class="home-buttons involved-page-section-right-button1">
                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                    <?php echo esc_html($link_title); ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>