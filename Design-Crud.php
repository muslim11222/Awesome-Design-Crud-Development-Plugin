<?php
/**
 * Plugin Name: Design Crud
 * Description: this is simple design crud
 * Version: 1.0.0
 * Author: Muslim khab
 */

if(!defined('ABSPATH')){
     exit;
}

define('DESIGN_CRUD_PATH', plugin_dir_path(__FILE__));
define('DESIGN_CRUD_URI', plugin_dir_url(__FILE__));

require_once DESIGN_CRUD_PATH . '/includes/admin-menu.php';
require_once DESIGN_CRUD_PATH . '/includes/database.php';

new Design_Crud();

register_activation_hook(__FILE__, array('Design_Crud_DB', 'create_table'));
?>