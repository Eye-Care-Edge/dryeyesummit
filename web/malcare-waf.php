<?php
// Please validate auto_prepend_file setting before removing this file

if (file_exists('./wp-content/plugins/malcare-security/protect/prepend/ignitor.php')) {
	define("MCDATAPATH", './wp-content/mc_data/');
	define("MCCONFKEY", '4fd924e0e47a3828216d7fccb0925118');
	include_once('./wp-content/plugins/malcare-security/protect/prepend/ignitor.php');
}
