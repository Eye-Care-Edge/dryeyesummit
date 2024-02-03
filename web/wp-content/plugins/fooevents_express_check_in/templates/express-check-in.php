<?php
/**
 * Main template.
 *
 * @link https://www.fooevents.com
 * @package fooevents-express-check-in
 */

?>
<div id="fooevents-express-check-in-wrapper">
	<div class="fooevents-express-check-in-container ">
		<h1><?php echo esc_attr__( 'Express Check-in', 'fooevents-express-check-in' ); ?></h1>

		<form id="fooevents-express-check-in-search-form">
			<?php echo $multiday_options; ?>
			<input type="checkbox" id="fooevents-express-check-in-search" name="fooevents-express-check-in-search" class="fooevents-express-check-in-search fooevents-express-check-in-checkbox-option" value="auto-search" checked> <?php esc_attr_e( 'Auto Search', 'fooevents-express-check-in' ); ?> <input type="checkbox" id="fooevents-express-check-in-auto-check-in" name="fooevents-express-check-in-auto-check-in" class="fooevents-express-check-in-auto-check-in fooevents-express-check-in-checkbox-option" value="auto-check-in"> <?php esc_attr_e( 'Auto Check-in', 'fooevents-express-check-in' ); ?><br>
			<input type="text" id="fooevents-express-check-in-value" name="fooevents-express-check-in-value" class="" autocomplete="off" />
			<input type="submit" id="fooevents-express-check-submit" class="button button-primary button-hero" name="fooevents-express-check-submit" value="<?php echo esc_attr__( 'Search Attendees', 'fooevents-express-check-in' ); ?>" />
			<?php wp_nonce_field( 'fooevents-express-check-in-search', 'fooevents-express-check-in-search-nonce' ); ?>
		</form>
	</div>
	<div id="fooevents-express-check-in-message-wrapper" class=""></div>
	<div id="fooevents-express-check-in-output">

	</div>
</div>
