<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="index-desktop-page d-md-block d-none">
    <?php $option = get_field('index_option_button');?>

    <?php if ($option == "Image") { ?>
    <div class="header-banner" style="background-image:url('<?php the_field('index_header_banner'); ?>');">
        <img src="<?php the_field('index_header_banner'); ?>" style="visibility:hidden; width: 100%;" />
        <div class="header-banner-description">
            <div class="header-section">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-7 col-md-6 index-banner-left">
                            <h1><?php the_field("header_left_heading"); ?></h1>
                            <div class="index-banner-left-second-heading"><?php the_field("header_left_title"); ?></div>
                            <?php
                                            $link = get_field('header_left_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                            <div class="home-buttons">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-5 col-md-6 index-banner-right">
                            <div class="index-banner-right-top-section">
                                <div class="index-banner-right-description">
                                    <div class="index-banner-right-title"><?php the_field("header_right_title"); ?>
                                    </div>
                                    <?php the_field("header_right_content"); ?>
                                    <div class="index-right-button-section">
                                        <?php
                                                        $link = get_field('header_right_button1');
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
                                                        $link = get_field('header_right_button2');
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
                                <hr>
                                <div class="index-right-bottom-section">
                                    <div class="index-right-bottom-section-text">
                                        <?php
                                                        $link = get_field('who_we_are_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                        <div class="index-right-bottom-section-texts">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>

                                        <div class="index-right-bottom-section-img">
                                            <img src="<?php the_field("who_we_are_text_icon"); ?>" alt="" />
                                        </div>
                                    </div>
                                    <div class="index-right-bottom-section-text2">

                                        <?php
                                                        $link = get_field('support_the_collective_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                        <div class="index-right-bottom-section-texts">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>

                                        <div class="index-right-bottom-section-img">
                                            <img src="<?php the_field("support_the_collective_text_icon"); ?>" alt="" />
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-banner-bg-color"></div>
    </div>
    <?php }
                if ($option == "Video") { ?>
    <div class="header-banner-video" style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
        <video autoplay muted loop playsinline preload="auto" id="myVideo"
            poster="<?php the_field("index_header_mp4"); ?>">
            <source src="<?php the_field("index_header_mp4"); ?>" type="video/mp4">
        </video>
        <div class="header-banner-description">
            <div class="header-section">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 index-banner-left">
                            <h1><?php the_field("header_left_heading"); ?></h1>
                            <div class="index-banner-left-second-heading"><?php the_field("header_left_title"); ?></div>
                            <?php
                                            $link = get_field('header_left_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                            <div class="home-buttons">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 index-banner-right">
                            <div class="index-banner-right-top-section">
                                <div class="index-banner-right-description">
                                    <div class="index-banner-right-title"><?php the_field("header_right_title"); ?>
                                    </div>
                                    <?php the_field("header_right_content"); ?>
                                    <div class="index-right-button-section">
                                        <?php
                                                        $link = get_field('header_right_button1');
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
                                                        $link = get_field('header_right_button2');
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
                                <hr>
                                <div class="index-right-bottom-section">
                                    <div class="index-right-bottom-section-text">
                                        <?php
                                                        $link = get_field('who_we_are_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                        <div class="index-right-bottom-section-texts">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>

                                        <div class="index-right-bottom-section-img">
                                            <img src="<?php the_field("who_we_are_text_icon"); ?>" alt="" />
                                        </div>
                                    </div>
                                    <div class="index-right-bottom-section-text2">

                                        <?php
                                                        $link = get_field('support_the_collective_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                        <div class="index-right-bottom-section-texts">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>

                                        <div class="index-right-bottom-section-img">
                                            <img src="<?php the_field("support_the_collective_text_icon"); ?>" alt="" />
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-banner-bg-color"></div>
    </div>
    <?php }
                if ($option == "Slider") { ?>
    <div class="header-slider">
        <?php if (have_rows('index_header_slider')) : ?>
        <?php while (have_rows('index_header_slider')) : the_row(); ?>
        <div class="header-slider-image">
            <img src="<?php the_sub_field("index_header_slider_image"); ?>" alt="">
            <div class="header-banner-description">
                <div class="header-section">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-7 index-banner-left">
                                <h1><?php the_field("header_left_heading"); ?></h1>
                                <div class="index-banner-left-second-heading"><?php the_field("header_left_title"); ?>
                                </div>
                                <?php
                                            $link = get_field('header_left_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                <div class="home-buttons">
                                    <a href="<?php echo esc_url($link_url); ?>"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-5 index-banner-right">
                                <div class="index-banner-right-top-section">
                                    <div class="index-banner-right-description">
                                        <div class="index-banner-right-title"><?php the_field("header_right_title"); ?>
                                        </div>
                                        <?php the_field("header_right_content"); ?>
                                        <div class="index-right-button-section">
                                            <?php
                                                        $link = get_field('header_right_button1');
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
                                                        $link = get_field('header_right_button2');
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
                                    <hr>
                                    <div class="index-right-bottom-section">
                                        <div class="index-right-bottom-section-text">
                                            <?php
                                                        $link = get_field('who_we_are_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                            <div class="index-right-bottom-section-texts">
                                                <a href="<?php echo esc_url($link_url); ?>"
                                                    target="<?php echo esc_attr($link_target); ?>">
                                                    <?php echo esc_html($link_title); ?>
                                                </a>
                                            </div>
                                            <?php endif; ?>

                                            <div class="index-right-bottom-section-img">
                                                <img src="<?php the_field("who_we_are_text_icon"); ?>" alt="" />
                                            </div>
                                        </div>
                                        <div class="index-right-bottom-section-text2">

                                            <?php
                                                        $link = get_field('support_the_collective_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                            <div class="index-right-bottom-section-texts">
                                                <a href="<?php echo esc_url($link_url); ?>"
                                                    target="<?php echo esc_attr($link_target); ?>">
                                                    <?php echo esc_html($link_title); ?>
                                                </a>
                                            </div>
                                            <?php endif; ?>

                                            <div class="index-right-bottom-section-img">
                                                <img src="<?php the_field("support_the_collective_text_icon"); ?>"
                                                    alt="" />
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-banner-bg-color"></div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
    <?php } ?>
</div>


<div class="index-desktop-page d-md-none d-block">
    <?php $option = get_field('index_option_button');?>

    <?php if ($option == "Image") { ?>
    <div class="header-banner" style="background-image:url('<?php the_field('index_header_banner'); ?>');">
        <img src="<?php the_field('index_header_banner'); ?>" style="visibility:hidden; width: 100%;" />
        <div class="header-banner-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 index-banner-left">
                        <h1><?php the_field("header_left_heading"); ?></h1>
                        <div class="index-banner-left-second-heading"><?php the_field("header_left_title"); ?></div>
                        <?php
                                            $link = get_field('header_left_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                        <div class="home-buttons">
                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="index-mobile-banner-bottom-section">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="index-right-bottom-section">
                                <div class="index-right-bottom-section-text">
                                    <?php
                                                        $link = get_field('who_we_are_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                    <div class="index-right-bottom-section-texts">
                                        <a href="<?php echo esc_url($link_url); ?>"
                                            target="<?php echo esc_attr($link_target); ?>">
                                            <?php echo esc_html($link_title); ?>
                                        </a>
                                    </div>
                                    <?php endif; ?>

                                    <div class="index-right-bottom-section-img">
                                        <img src="<?php the_field("who_we_are_text_icon"); ?>" alt="" />
                                    </div>
                                </div>
                                <div class="index-right-bottom-section-text2">

                                    <?php
                                                        $link = get_field('support_the_collective_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                    <div class="index-right-bottom-section-texts">
                                        <a href="<?php echo esc_url($link_url); ?>"
                                            target="<?php echo esc_attr($link_target); ?>">
                                            <?php echo esc_html($link_title); ?>
                                        </a>
                                    </div>
                                    <?php endif; ?>

                                    <div class="index-right-bottom-section-img">
                                        <img src="<?php the_field("support_the_collective_text_icon"); ?>" alt="" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="header-banner-bg-color"></div>
    </div>
    <?php }
                if ($option == "Video") { ?>
    <div class="header-banner-video" style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
        <video autoplay muted loop playsinline preload="auto" id="myVideo"
            poster="<?php the_field("index_header_mp4"); ?>">
            <source src="<?php the_field("index_header_mp4"); ?>" type="video/mp4">
        </video>
        <div class="header-banner-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 index-banner-left">
                        <h1><?php the_field("header_left_heading"); ?></h1>
                        <div class="index-banner-left-second-heading"><?php the_field("header_left_title"); ?></div>
                        <?php
                                            $link = get_field('header_left_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                        <div class="home-buttons">
                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="index-mobile-banner-bottom-section">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="index-right-bottom-section">
                                <div class="index-right-bottom-section-text">
                                    <?php
                                                        $link = get_field('who_we_are_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                    <div class="index-right-bottom-section-texts">
                                        <a href="<?php echo esc_url($link_url); ?>"
                                            target="<?php echo esc_attr($link_target); ?>">
                                            <?php echo esc_html($link_title); ?>
                                        </a>
                                    </div>
                                    <?php endif; ?>

                                    <div class="index-right-bottom-section-img">
                                        <img src="<?php the_field("who_we_are_text_icon"); ?>" alt="" />
                                    </div>
                                </div>
                                <div class="index-right-bottom-section-text2">

                                    <?php
                                                        $link = get_field('support_the_collective_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                    <div class="index-right-bottom-section-texts">
                                        <a href="<?php echo esc_url($link_url); ?>"
                                            target="<?php echo esc_attr($link_target); ?>">
                                            <?php echo esc_html($link_title); ?>
                                        </a>
                                    </div>
                                    <?php endif; ?>

                                    <div class="index-right-bottom-section-img">
                                        <img src="<?php the_field("support_the_collective_text_icon"); ?>" alt="" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="header-banner-bg-color"></div>
    </div>
    <?php }
                if ($option == "Slider") { ?>
    <div class="header-slider">
        <?php if (have_rows('index_header_slider')) : ?>
        <?php while (have_rows('index_header_slider')) : the_row(); ?>
        <div class="header-slider-image">
            <img src="<?php the_sub_field("index_header_slider_image"); ?>" alt="">
            <div class="header-banner-description">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 index-banner-left">
                            <h1><?php the_field("header_left_heading"); ?></h1>
                            <div class="index-banner-left-second-heading"><?php the_field("header_left_title"); ?>
                            </div>
                            <?php
                                            $link = get_field('header_left_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                            <div class="home-buttons">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="index-mobile-banner-bottom-section">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="index-right-bottom-section">
                                    <div class="index-right-bottom-section-text">
                                        <?php
                                                        $link = get_field('who_we_are_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                        <div class="index-right-bottom-section-texts">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>

                                        <div class="index-right-bottom-section-img">
                                            <img src="<?php the_field("who_we_are_text_icon"); ?>" alt="" />
                                        </div>
                                    </div>
                                    <div class="index-right-bottom-section-text2">

                                        <?php
                                                        $link = get_field('support_the_collective_text');
                                                        if ($link) :
                                                            $link_url = $link['url'];
                                                            $link_title = $link['title'];
                                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                                        ?>
                                        <div class="index-right-bottom-section-texts">
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                        <?php endif; ?>

                                        <div class="index-right-bottom-section-img">
                                            <img src="<?php the_field("support_the_collective_text_icon"); ?>" alt="" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="header-banner-bg-color"></div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
    <?php } ?>


    <div class="index-mobile-section-1">
        <div class="container">
            <div class="row">
                <div class="col-12 index-banner-right">
                    <div class="index-banner-right-top-section">
                        <div class="index-banner-right-description">
                            <div class="index-banner-right-title"><?php the_field("header_right_title"); ?>
                            </div>
                            <?php the_field("header_right_content"); ?>
                            <div class="index-right-button-section">
                                <?php
                                                        $link = get_field('header_right_button1');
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
                                                        $link = get_field('header_right_button2');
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
            </div>
        </div>

        <div class="index-mobile-section-1-image">
            <img src="<?php the_field("index_mobile_background_image");?>" alt="">
        </div>
    </div>



</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>