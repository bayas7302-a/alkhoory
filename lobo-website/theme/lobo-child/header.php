<?php
/**
 * Global header: utility bar, split navigation around the logo, Services mega menu,
 * and the full-screen menu used on tablets and phones.
 */
defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'parts/header-main' ); ?>
<div id="content"></div>
