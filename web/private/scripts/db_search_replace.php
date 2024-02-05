<?php
echo "Running a search-replace for all multidev tables... \n";

if ( ! empty( $_ENV['PANTHEON_ENVIRONMENT'] ) ) {
	switch ( $_ENV['PANTHEON_ENVIRONMENT'] ) {
		case 'live':
			// TODO: Extra points for replacing Pantheon URL w/live domain.
			// passthru('wp search-replace "://test-example.pantheonsite.io" "://example.com" --all-tables ');
			break;
		default:
			// define the URLs for the original environment, and the multidev we are landing on.
			$multidev_url = $_ENV['PANTHEON_ENVIRONMENT'] . '-' . $_ENV['PANTHEON_SITE_NAME'] . '.pantheonsite.io';
			if ( isset( $_POST['from_environment'] ) ) :
				$from_environment = $_POST['from_environment'];
			else :
				$from_environment = 'dev';
			endif;
			$original_url = $from_environment . '-' . $_ENV['PANTHEON_SITE_NAME'] . '.pantheonsite.io';
			// perform search and replace.
			passthru( 'wp search-replace "' . $original_url . '" "' . $multidev_url . '" --network --url=' . $original_url );
			break;
	}
	echo 'Finished multisite URL replacements';
}

