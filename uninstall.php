<?php
// Remove only this plugin's settings and cached rates.
if (!defined('WP_UNINSTALL_PLUGIN')) { exit; }
delete_option('statsskuld_currency_options');
// Legacy keys are cleanup-only; no new data is stored under these names.
delete_option('ssc_options');
delete_transient('statsskuld_currency_rates');
delete_transient('statsskuld_currency_rates_v2');
delete_transient('statsskuld_currency_retry');

delete_transient('ssc_rates');
delete_transient('ssc_rates_v2');
delete_transient('ssc_retry');
