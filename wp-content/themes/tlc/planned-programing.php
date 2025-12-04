<?php /* Template Name: Planned Programing */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="planned-programing-page-section-desktop d-md-block d-none">
    <div class="container-fluid">
        <div class="row planned-programing-page-section-description">
            <div class="col-md-6 px-0 about-page-section-left">
                 <div class="about-page-section-left-description">
                    <?php $option = get_field('planned_programing_option_button');?>

                    <?php if ($option == "Image") { ?>
                    <div class="about-page-background-image"
                        style="background-image:url('<?php the_field('planned_programing_left_image'); ?>');">
                        <img src="<?php the_field('planned_programing_left_image'); ?>" style="visibility:hidden; width: 100%;" />
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("planned_programing_left_text");?></h1>
                        </div>
                        <div class="about-page-section-left-linear"></div>
                    </div>
                    <?php }
                if ($option == "Video") { ?>
                    <div class="about-page-background-image"
                        style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
                        <video autoplay muted loop playsinline preload="auto" id="myVideo"
                            poster="<?php the_field("planned_programing_left_video"); ?>">
                            <source src="<?php the_field("planned_programing_left_video"); ?>" type="video/mp4">
                        </video>

                        <div class="about-page-section-left-content">
                            <h1><?php the_field("planned_programing_left_text");?></h1>
                        </div>
                        <div class="about-page-section-left-linear"></div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-6 px-0 about-page-section-right">
                <div class="about-page-section-right-description planned-programing-page-section-descriptions">

                    <?php if (have_rows('planned_programing_repeater')) : ?>
                    <?php while (have_rows('planned_programing_repeater')) : the_row(); ?>
                    <div class="row about-page-section-right-content">
                        <div class="col-md-4 order-md-1 order-12 planned-programing-page-right-section-left">
                            <?php $alt_text = get_sub_field('planned_programing_repeater_image');
                            if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8 order-md-12 order-1 planned-programing-page-right-section-right">
                            <div class="planned-programing-page-right-section-right-title">
                                <?php the_sub_field("planned_programing_repeater_title");?>
                            </div>
                            <?php the_sub_field("planned_programing_repeater_content");?>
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




<div class="planned-programing-page-section-desktop d-md-none d-block">

   <div class="about-page-section-left-description">
        <?php $option = get_field('planned_programing_option_button');?>

        <?php if ($option == "Image") { ?>
        <div class="about-page-background-image"
            style="background-image:url('<?php the_field('planned_programing_left_image'); ?>');">
            <img src="<?php the_field('planned_programing_left_image'); ?>" style="visibility:hidden; width: 100%;" />
            <div class="container">
                <div class="row planned-programing-page-section-description">
                    <div class="col-md-12 about-page-section-left">
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("planned_programing_left_text");?></h1>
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
                poster="<?php the_field("planned_programing_left_video"); ?>">
                <source src="<?php the_field("planned_programing_left_video"); ?>" type="video/mp4">
            </video>

            <div class="container">
                <div class="row planned-programing-page-section-description">
                    <div class="col-md-12 about-page-section-left">
                        <div class="about-page-section-left-content">
                            <h1><?php the_field("planned_programing_left_text");?></h1>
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
            <div class="row">
                <div class="col-md-12 about-page-section-right">
                    <div class="about-page-section-right-description planned-programing-page-section-descriptions">

                        <?php if (have_rows('planned_programing_repeater')) : ?>
                        <?php while (have_rows('planned_programing_repeater')) : the_row(); ?>
                        <div class="row about-page-section-right-content">
                            <div class="col-md-4 order-md-1 order-12 planned-programing-page-right-section-left">
                                <?php $alt_text = get_sub_field('planned_programing_repeater_image');
                            if (!empty($alt_text)) : ?>
                                <img src="<?php echo esc_url($alt_text['url']); ?>"
                                    title="<?php echo esc_attr($alt_text['title']); ?>"
                                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8 order-md-12 order-1 planned-programing-page-right-section-right">
                                <div class="planned-programing-page-right-section-right-title">
                                    <?php the_sub_field("planned_programing_repeater_title");?>
                                </div>
                                <?php the_sub_field("planned_programing_repeater_content");?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="planned-programing-mobile-section-1-image">
            <img src="<?php the_field("mobile_background_image");?>" alt="">
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>