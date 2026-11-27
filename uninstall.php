<?php
// Remove only this plugin's settings and cached rates.
if (!defined('WP_UNINSTALL_PLUGIN')) { exit; }
delete_option('ssc_options');
delete_transient('ssc_rates');
delete_transient('ssc_rates_v2');
delete_transient('ssc_retry');
