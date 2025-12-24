<?php 



if(!defined('ABSPATH')){
     exit;
}

class Design_Crud_DB{
     public static function create_table(){
          global $wpdb;
          $table_name = $wpdb->prefix . 'design_crud';
          $charset_collate = $wpdb->get_charset_collate();

          $sql = "CREATE TABLE $table_name (
               id INT NOT NULL AUTO_INCREMENT,
               name varchar(200) NOT NULL,
               email varchar(200) NOT NULL,
               address varchar(255) NOT NULL,
               PRIMARY KEY (id)
          )$charset_collate;";

          require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
     }
      
}

?>