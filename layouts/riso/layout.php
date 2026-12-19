<?php
/** Your picture printed in one ink like a risograph poster, with grain and a slipped second colour. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Riso print', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your picture printed in your colour, like a grainy two-ink poster', 'taselo-soon' ),
	'looks'  => array( 'blush', 'paper', 'lime' ), // its quick styles (Plugin::looks)
);
