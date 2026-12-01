<?php
define('ABSPATH', __DIR__);
define('HOUR_IN_SECONDS',3600);
function add_action(...$a){}
function add_shortcode(...$a){}
function get_option(...$a){return ['enabled'=>true];}
function get_transient($k){return false;}
function set_transient(...$a){}
function wp_remote_get(...$a){return [];}
function is_wp_error($r){return false;}
function wp_remote_retrieve_response_code($r){return 200;}
function wp_remote_retrieve_body($r){global $feed;return json_encode($feed);}
require __DIR__.'/../statsskuld-currency.php';
$today=gmdate('Y-m-d');
$feed=['JPY'=>[$today=>15.5],'AUD'=>[$today=>0.15],'USD'=>[$today=>0],'BTC'=>[$today=>1]];
$s=statsskuld_currency_snapshot();
if($s['rates']!==['SEK'=>1.0,'AUD'=>0.15,'JPY'=>15.5])throw new Exception('Scope or partial-rate validation failed');
$feed=['EUR'=>['2000-01-01'=>0.1]];
if(statsskuld_currency_snapshot()!==null)throw new Exception('Stale feed accepted');
echo "Snapshot scope, missing/invalid rates and stale-date checks passed.\n";
