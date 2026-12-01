<?php
// Exercise upgrade boundaries without network access.
define('ABSPATH', __DIR__);
$options = [];
function add_action(...$a) {}
function add_shortcode(...$a) {}
function get_option($key, $default = false) { global $options; return $options[$key] ?? $default; }
function add_option($key, $value) { global $options; if (array_key_exists($key, $options)) return false; $options[$key] = $value; return true; }
function delete_option($key) { global $options; unset($options[$key]); }
require __DIR__ . '/../statsskuld-currency.php';
function verify($condition) { if (!$condition) throw new Exception('Upgrade boundary failed'); }
statsskuld_currency_migrate_options();
verify($options === []); // Clean install must remain opted out.
foreach ([false, true] as $enabled) {
    foreach ([false, true] as $credit) {
        $options = ['ssc_options' => compact('enabled', 'credit')];
        statsskuld_currency_migrate_options();
        verify($options === ['statsskuld_currency_options' => compact('enabled', 'credit')]);
        statsskuld_currency_migrate_options();
        verify(count($options) === 1); // Idempotent.
    }
}
$options = ['ssc_options' => ['enabled' => true, 'credit' => true], 'statsskuld_currency_options' => ['enabled' => false, 'credit' => false]];
statsskuld_currency_migrate_options();
verify($options['statsskuld_currency_options'] === ['enabled' => false, 'credit' => false]); // Never overwrite current consent.
$options = ['ssc_options' => 'invalid'];
statsskuld_currency_migrate_options();
verify(!isset($options['statsskuld_currency_options']));
echo "PASS: clean-install opt-out, consent/credit preservation, idempotency, existing-setting precedence and malformed legacy data\n";
