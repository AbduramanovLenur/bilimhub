<?php
/**
 * Template Name: About Page
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/sections/about-hero' );
get_template_part( 'template-parts/sections/about-features' );
get_template_part( 'template-parts/sections/about-guide' );
get_template_part( 'template-parts/sections/about-contact' );

get_footer();
