<?php 



if(!defined('ABSPATH')){
     exit;
}

class Design_Crud{

     public function __construct() {

          add_action('admin_menu', array($this, 'admin_menu'));
          add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
     }


     /**
      * admin_enqueue_scripts
     */
    public function admin_enqueue_scripts(){
          wp_enqueue_style(
          'design-crud',
             DESIGN_CRUD_URI . 'assets/css/style.css',
          array(),
          '1.0.0',
          'all'
          );

       wp_enqueue_script('design-crud-js', 
       DESIGN_CRUD_URI . 'assets/js/design-crud.js', 
       array('jquery'), 
       '1.0', 
       true
      );

          
    }


     /**
      *admin_menu 
     */
    public function admin_menu() {
     add_menu_page(
     'Design Crud',
     'Design Crud',
     'manage_options',
     'design_crud',
     [$this, 'admin_menu_callback_list'],
     'dashicons-database'
     );

     add_submenu_page(
          'design_crud',                // parent slug (same as main)
          'Add Data',
          '',
          'manage_options',
          'design_crud_add',
          [$this, 'admin_menu_callback_add']
     );

      add_submenu_page(
          'design_crud',                // parent slug (same as main)
          'Add Data',
          '',
          'manage_options',
          'design_crud_edit',
          [$this, 'admin_menu_callback_edit']
     );

    }

    /**
     * admin_menu_callback_edit
     */
    public function admin_menu_callback_edit() {
          require_once DESIGN_CRUD_PATH . '/pages/edit.php';
    }

    /**
     * admin_menu_callback_add
     */
    public function admin_menu_callback_add() {
          require_once DESIGN_CRUD_PATH . '/pages/add.php';
    }

    /**
     * admin_menu_callback
     */
    public function admin_menu_callback_list() {
          require_once DESIGN_CRUD_PATH . '/pages/menu-callback.php';
    }
}

?>