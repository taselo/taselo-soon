<?php
/** Chat: the page as a conversation, the visitor's question and the shop's answers. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Chat', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A chat: the question of who visits, and your answers in bubbles', 'taselo-soon' ),
	'looks'  => array( 'lime', 'ocean', 'sea' ), // its quick styles (Plugin::looks)
);
