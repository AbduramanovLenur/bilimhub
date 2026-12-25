<?php
/**
 * Template Name: Home Page
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/sections/hero' );
get_template_part( 'template-parts/sections/advantages' );
get_template_part( 'template-parts/sections/subjects-tests' );
get_template_part( 'template-parts/sections/subjects-collections' );
get_template_part( 'template-parts/sections/about-contact', null, array( 'soft' => false ) );

get_footer();
