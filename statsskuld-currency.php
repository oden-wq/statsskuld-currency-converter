<?php
/**
 * Plugin Name: Statsskuld Currency
 * Plugin URI: https://github.com/oden-wq/statsskuld-currency-converter
 * Author: Statsskuld.se
 * Author URI: https://statsskuld.se
 * Description: A customizable, dated currency converter powered by Statsskuld.
 * Version: 1.0.1
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 * Text Domain: statsskuld-currency
 */
if (!defined('ABSPATH')) exit;
// Preserve existing administrator consent during the prefix upgrade. Never enable by default.
function statsskuld_currency_migrate_options() {
    if (get_option('statsskuld_currency_options', false) !== false) return;
    $legacy = get_option('ssc_options', false);
    if (!is_array($legacy)) return;
    if (add_option('statsskuld_currency_options', ['enabled' => !empty($legacy['enabled']), 'credit' => !empty($legacy['credit'])])) {
        delete_option('ssc_options');
    }
}
add_action('plugins_loaded', 'statsskuld_currency_migrate_options');

add_action('admin_init', function () {
 register_setting('statsskuld_currency', 'statsskuld_currency_options', ['sanitize_callback'=>function($v){return ['enabled'=>!empty($v['enabled']), 'credit'=>!empty($v['credit'])];}]);
});
add_action('admin_menu', function(){add_options_page('Statsskuld Currency','Statsskuld Currency','manage_options','statsskuld_currency',function(){
 if(!current_user_can('manage_options'))return;
 $o=get_option('statsskuld_currency_options',[]);
 echo '<div class="wrap"><h1>Statsskuld Currency</h1><form method="post" action="options.php">';settings_fields('statsskuld_currency');
 foreach(['enabled'=>'Enable Statsskuld exchange-rate service. Your server IP is sent; visitor amounts are not.','credit'=>'Show optional Statsskuld source link beneath converters.'] as $key=>$label){echo '<p><label><input type="checkbox" name="statsskuld_currency_options['.esc_attr($key).']" value="1" '.checked(!empty($o[$key]),true,false).'> '.esc_html($label).'</label></p>';}
 echo '<p>Use <code>[statsskuld_currency language="sv" from="EUR" to="SEK" accent="#166534"]</code>. Supports language (sv/en), from, to, accent, theme (light/dark), radius (0–40) and amount attributes.</p>';submit_button();echo '</form></div>';
});});
function statsskuld_currency_snapshot(){
 if(empty(get_option('statsskuld_currency_options',[])['enabled']))return null;
 $cached=get_transient('statsskuld_currency_rates_v2'); if(is_array($cached))return $cached;
 if(get_transient('statsskuld_currency_retry'))return null;
 set_transient('statsskuld_currency_retry',1,60);
 $r=wp_remote_get('https://statsskuld.se/currency-rates',['timeout'=>8,'redirection'=>0,'limit_response_size'=>262144,'cookies'=>[]]);
 if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200)return null;
 $d=json_decode(wp_remote_retrieve_body($r),true);if(!is_array($d))return null;
 $codes=['AUD','BRL','CAD','CHF','CNY','CZK','DKK','EUR','GBP','HKD','HUF','IDR','ILS','INR','ISK','JPY','KRW','MXN','MYR','NOK','NZD','PHP','PLN','RON','SGD','THB','TRY','USD','ZAR'];$dates=[];foreach($codes as $c){if(is_array($d[$c]??null))$dates=array_merge($dates,array_keys($d[$c]));}$dates=array_unique($dates);rsort($dates);$today=gmdate('Y-m-d');
 foreach($dates as $date){
 if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||$date>$today||strtotime($today)-strtotime($date)>7*86400)continue;
 $rates=['SEK'=>1.0];foreach($codes as $c){$v=$d[$c][$date]??null;if(!is_numeric($v)||!is_finite((float)$v)||(float)$v<=0)continue;$rates[$c]=(float)$v;}
 if(count($rates)<2)continue;
 $s=['date'=>$date,'rates'=>$rates];set_transient('statsskuld_currency_rates_v2',$s,HOUR_IN_SECONDS);return $s;
 }return null;
}
add_shortcode('statsskuld_currency',function($attributes){
 $a=shortcode_atts(['language'=>'en','from'=>'EUR','to'=>'SEK','accent'=>'#166534','theme'=>'light','radius'=>'24','amount'=>'100'],$attributes);$sv=$a['language']==='sv';$s=statsskuld_currency_snapshot();$id=wp_unique_id('statsskuld_currency-');
 wp_enqueue_style('statsskuld_currency',plugins_url('assets/converter.css',__FILE__),[],'1.0.1');wp_enqueue_script('statsskuld_currency',plugins_url('assets/converter.js',__FILE__),[],'1.0.1',true);
 $accent=sanitize_hex_color($a['accent'])?:'#166534';
 $theme=in_array($a['theme'],['light','dark'],true)?$a['theme']:'light';
 $radius=max(0,min(40,(int)$a['radius']));
 $amount=is_numeric($a['amount'])?max(0,min(1e12,(float)$a['amount'])):100;
 $hex=ltrim($accent,'#');if(strlen($hex)===3){$hex=$hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];}
 $rgb=array_map(function($offset)use($hex){$c=hexdec(substr($hex,$offset,2))/255;return $c<=0.04045?$c/12.92:pow(($c+0.055)/1.055,2.4);},[0,2,4]);
 $foreground=(0.2126*$rgb[0]+0.7152*$rgb[1]+0.0722*$rgb[2])>0.179?'#111111':'#ffffff';
 ob_start();?><section class="statsskuld_currency" data-theme="<?php echo esc_attr($theme);?>" style="--statsskuld_currency-radius:<?php echo (int)$radius;?>px;--statsskuld_currency-foreground:<?php echo esc_attr($foreground);?>;--statsskuld_currency-accent:<?php echo esc_attr($accent);?>" data-snapshot="<?php echo esc_attr(wp_json_encode($s));?>" data-language="<?php echo $sv?'sv':'en';?>"><div class="statsskuld_currency-eyebrow"><?php echo $sv?'VÄRLDENS VALUTOR':'CURRENCY EXPLORER';?></div><h2><?php echo $sv?'Ett belopp. Nya möjligheter.':'One amount. New possibilities.';?></h2><p><?php echo $sv?'Se vad dina pengar motsvarar.':'See what your money is worth.';?></p><?php if(!$s):?><p role="status"><?php echo $sv?'Valutakurser är inte tillgängliga just nu.':'Exchange rates are currently unavailable.';?></p><?php else:?><label for="<?php echo esc_attr($id);?>amount"><?php echo $sv?'Belopp':'Amount';?></label><input id="<?php echo esc_attr($id);?>amount" class="statsskuld_currency-amount" type="number" min="0" max="1000000000000" step="any" value="<?php echo esc_attr($amount);?>"><div class="statsskuld_currency-pair"><?php foreach(['from'=>$sv?'Från':'From','to'=>$sv?'Till':'To'] as $key=>$label):?><label><?php echo esc_html($label);?><select class="statsskuld_currency-<?php echo esc_attr($key);?>"><?php foreach(array_keys($s['rates']) as $code):?><option <?php selected($a[$key],$code);?>><?php echo esc_html($code);?></option><?php endforeach;?></select></label><?php endforeach;?></div><output aria-live="polite"></output><small><?php echo esc_html(($sv?'Kursdatum: ':'Rate date: ').$s['date']);?> · <?php echo $sv?'Bankavgifter och valutapåslag ingår inte.':'Bank fees and exchange spreads are excluded.';?></small><?php endif;?><?php if(!empty(get_option('statsskuld_currency_options',[])['credit'])):?><a class="statsskuld_currency-credit" href="https://statsskuld.se/valutakurser">Statsskuld.se</a><?php endif;?></section><?php return ob_get_clean();
});
