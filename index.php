<?php
/*
Plugin Name: MF Base
Plugin URI: https://github.com/frostkom/mf_base
Description: Add base functionality and security improvements
Version: 1.2.13.27
Licence: GPLv2 or later
Author: Martin Fors
Author URI: https://martinfors.se
Text Domain: lang_base
Domain Path: /lang

Requires Plugins: meta-box
*/

if(!defined('DISALLOW_FILE_EDIT'))
{
	define('DISALLOW_FILE_EDIT', true);
}

include_once("include/classes.php");
include_once("include/functions.php");

$obj_base = new mf_base();

add_action('enqueue_block_editor_assets', array($obj_base, 'enqueue_block_editor_assets'));
add_action('init', array($obj_base, 'init'), 0);
add_filter('cron_schedules', array($obj_base, 'cron_schedules'));
add_action('cron_base', 'activate_base', mt_rand(1, 10));
add_action('cron_base', array($obj_base, 'run_cron_start'), 0);
add_action('cron_base', array($obj_base, 'cron_base'), mt_rand(1, 10));
add_action('cron_base', array($obj_base, 'run_cron_end'), 11);

add_action('wp_before_admin_bar_render', array($obj_base, 'wp_before_admin_bar_render'));

if(is_admin())
{
	new settings_page();

	register_activation_hook(__FILE__, 'activate_base');
	register_deactivation_hook(__FILE__, 'deactivate_base');
	register_uninstall_hook(__FILE__, 'uninstall_base');

	add_action('admin_init', array($obj_base, 'settings_base'), 0);
	add_action('admin_init', array($obj_base, 'admin_init'), 0);
	add_action('admin_menu', array($obj_base, 'admin_menu'));

	add_filter('pre_set_site_transient_update_plugins', array($obj_base, 'pre_set_site_transient_update_plugins'), 10, 1);
	add_action('upgrader_process_complete', array($obj_base, 'upgrader_process_complete'), 10, 2);

	add_filter('plugin_action_links', array($obj_base, 'plugin_action_links'), 10, 2);
	add_filter('network_admin_plugin_action_links', array($obj_base, 'plugin_action_links'), 10, 2);

	add_filter('disable_months_dropdown', array($obj_base, 'disable_months_dropdown'), 10, 2);

	add_action('restrict_manage_posts', array($obj_base, 'restrict_manage_posts'));
	add_action('pre_get_posts', array($obj_base, 'pre_get_posts'));

	add_action('rwmb_meta_boxes', array($obj_base, 'rwmb_meta_boxes'));
	add_action('rwmb_enqueue_scripts', array($obj_base, 'rwmb_enqueue_scripts'));

	add_action('admin_footer', array($obj_base, 'admin_footer'));

	if(wp_doing_ajax())
	{
		add_action('wp_ajax_api_base_notifications', array($obj_base, 'api_base_notifications'));
		add_action('wp_ajax_api_base_info', array($obj_base, 'api_base_info'));
		add_action('wp_ajax_api_base_cron', array($obj_base, 'api_base_cron'));
		add_action('wp_ajax_api_base_optimize', array($obj_base, 'api_base_optimize'));
	}
}

else
{
	add_filter('wp_sitemaps_add_provider', array($obj_base, 'wp_sitemaps_add_provider'), 10, 2);
	add_filter('template_redirect', array($obj_base, 'template_redirect'), 1, 0);

	add_filter('wp_sitemaps_posts_query_args', array($obj_base, 'wp_sitemaps_posts_query_args'), 10, 2);
	add_filter('wp_sitemaps_taxonomies', array($obj_base, 'wp_sitemaps_taxonomies'));

	add_action('robots_txt', array($obj_base, 'robots_txt'));

	add_action('login_init', array($obj_base, 'login_init'), 0);
	add_action('wp_head', array($obj_base, 'wp_head'), 0);
	add_filter('the_content', array($obj_base, 'the_content'), 9);
	add_action('wp_footer', array($obj_base, 'wp_footer'));
	add_action('login_footer', array($obj_base, 'wp_footer'));

	add_filter('is_login_page', array($obj_base, 'is_login_page'), 10, 2);

	add_filter('block_title', array($obj_base, 'block_title'));

	add_filter('xmlrpc_enabled', '__return_false');
	add_filter('rest_authentication_errors', array($obj_base, 'rest_authentication_errors'));
	remove_action('wp_head', 'wp_generator');
}

add_filter('get_current_visitor_ip', array($obj_base, 'get_current_visitor_ip'), 10);
add_filter('get_visitor_fingerprint', array($obj_base, 'get_visitor_fingerprint'), 10);
add_filter('does_table_exist', array($obj_base, 'does_table_exist'), 10, 2);
add_filter('has_comments', array($obj_base, 'has_comments'), 10, 2);
add_filter('filter_meta_input', array($obj_base, 'filter_meta_input'), 10, 2);
add_filter('filter_is_indexed', array($obj_base, 'filter_is_indexed'), 10, 2);

add_action('load_font_awesome', array($obj_base, 'load_font_awesome'));
add_action('load_script_required', array($obj_base, 'load_script_required'));
add_action('load_script_confirm', array($obj_base, 'load_script_confirm'));
add_action('load_script_tables', array($obj_base, 'load_script_tables'));
add_action('load_lightbox', array($obj_base, 'load_lightbox'));
add_action('load_notification', array($obj_base, 'load_notification'));
add_action('load_tabs', array($obj_base, 'load_tabs'));
add_action('load_grid_columns', array($obj_base, 'load_grid_columns'));
add_action('load_grid_columns_scrollable', array($obj_base, 'load_grid_columns_scrollable'));
add_action('load_flex_flow', array($obj_base, 'load_flex_flow'));
add_filter('get_flex_flow', array($obj_base, 'get_flex_flow'), 10, 2);
add_filter('get_css_icon', array($obj_base, 'get_css_icon'), 10, 2);
add_action('load_form_attr', array($obj_base, 'load_form_attr'));
add_filter('get_form_attr', array($obj_base, 'get_form_attr'), 10, 2);
add_filter('get_form_radio_multiple', array($obj_base, 'get_form_radio_multiple'), 10, 2);
add_action('load_table_attr', array($obj_base, 'load_table_attr'));
add_filter('get_table_attr', array($obj_base, 'get_table_attr'), 10, 2);
add_filter('get_loading_animation', array($obj_base, 'get_loading_animation'), 10, 2);
add_filter('load_image_fallback', array($obj_base, 'load_image_fallback'));
add_filter('get_image_fallback', array($obj_base, 'get_image_fallback'), 10, 2);
add_action('get_toggler_includes', array($obj_base, 'get_toggler_includes'));

add_filter('get_page_from_block_code', array($obj_base, 'get_page_from_block_code'), 10, 2);
add_filter('get_styles_content', array($obj_base, 'get_styles_content'), 10, 2);
add_filter('get_layout_breakpoints', array($obj_base, 'get_layout_breakpoints'), 10);

add_action('phpmailer_init', array($obj_base, 'phpmailer_init'));

add_filter('site_status_test_result', array($obj_base, 'site_status_test_result'));
add_filter('recommend_config', array($obj_base, 'recommend_config'));
add_filter('recommend_config_uploads', array($obj_base, 'recommend_config_uploads'));

add_filter('get_block_search', array($obj_base, 'get_block_search'), 10, 3);

function activate_base()
{
	global $obj_base;

	if(!isset($obj_base))
	{
		$obj_base = new mf_base();
	}

	if(is_admin())
	{
		set_cron('cron_base', 'setting_base_cron');
	}
}

function deactivate_base()
{
	global $wpdb;

	unset_cron('cron_base');

	$wpdb->query($wpdb->prepare("DELETE FROM ".$wpdb->usermeta." WHERE meta_key LIKE %s", "%meta_table_filter_%"));
}

function uninstall_base()
{
	include_once("include/classes.php");

	$obj_base = new mf_base();

	mf_uninstall_plugin(array(
		'uploads' => $obj_base->post_type,
		'options' => array('setting_base_info', 'setting_base_cron', 'setting_base_update_htaccess', 'setting_theme_enable_wp_api', 'setting_base_enable_wp_api', 'setting_base_automatic_updates', 'setting_base_template_site', 'setting_base_recommend', 'option_cron_started', 'option_cron_progress', 'option_cron_ended', 'option_base_ftp_size', 'option_base_ftp_size_folders', 'option_base_db_size', 'option_base_large_tables', 'setting_base_optimize', 'option_base_optimized', 'setting_base_image_zoom', 'setting_base_desktop_columns', 'setting_base_tablet_columns', 'setting_base_mobile_columns'),
		'post_meta' => array($obj_base->meta_prefix.'page_index'),
	));
}