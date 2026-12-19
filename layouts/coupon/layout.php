<?php
/** Coupon: a coupon to cut out, for an offer in exchange for the email. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Coupon', 'taselo-soon' ),
	'family' => __( 'Openings and parties', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A coupon with a dashed edge, for an offer to who leaves the email', 'taselo-soon' ),
	'looks'  => array( 'paper', 'lime', 'gold' ), // its quick styles (Plugin::looks)
);
