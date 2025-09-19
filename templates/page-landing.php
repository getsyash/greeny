<?php
/**
 * Template Name: Greeny Landing Page
 *
 * @package greeny
 * @since 1.0.0
 */

get_header( 'landing' );

$greeny_queried_object = get_queried_object();
$greeny_postid         = ( is_object( $greeny_queried_object ) && property_exists( $greeny_queried_object, 'ID' ) ) ? $greeny_queried_object->ID : 0;

// Hero Section.
$greeny_hero_section = greeny_get_field( 'hero_section', $greeny_postid, array() );
if ( ! empty( $greeny_hero_section ) ) {
	do_action( 'greeny_hero_section', $greeny_hero_section );
}

// Second Section.
$greeny_second_section = greeny_get_field( 'second_section', $greeny_postid, array() );
if ( ! empty( $greeny_second_section ) ) {
	do_action( 'greeny_second_section', $greeny_second_section );
}

// Third Section.
$greeny_third_section = greeny_get_field( 'third_section', $greeny_postid, array() );
if ( ! empty( $greeny_third_section ) ) {
	do_action( 'greeny_third_section', $greeny_third_section );
}

get_footer( 'landing' );
