





<?php

/**
 * Plugin Name: Enable Disable Plugin
 * Description: A simple plugin to enable or disable features.
 * Version: 1.0
 * Author: Muslim khan
 */

 if( ! defined( 'ABSPATH' )) {
     exit; // Exit if accessed directly
 }

 class Enable_Disable_Plugin {

     private $option_name = 'ed_plugin_options';

     /**
      * Constructor
      */
     public function __construct() {
          add_action( 'admin_menu', array( $this, 'ed_add_admin_menu' ) );
          add_action( 'admin_init', array( $this, 'save_settings' ) );
          add_shortcode( 'sct_message', array( $this, 'sct_message_shortcode' ) );
     }

     /**
      * ed_add_admin_menu
      */
     public function ed_add_admin_menu() {
          add_menu_page(
               'Enable Disable Plugin',
               'Enable Disable',
               'manage_options',
               'enable-disable-plugin',
               array( $this, 'ed_admin_page' ),
               'dashicons-admin-generic',
               100
          );
     }

     /**
      * ed_admin_page
      */
     public function ed_admin_page() {
          $status = get_option( $this->option_name, 'disabled' );
          ?>

               <div class="wrap">
                    <h1> Shortcode Enable / Disable </h1>
                    <form action="" method="post">
                         <?php wp_nonce_field('sct_save_setting', 'sct_nonce') ?>

                              <label>
                                   <input type="radio" name="sct_show_content" value="enable" <?php checked( $status, 'enable' ); ?>>
                                    ✅ Enable
                              </label> <br> <br>

                              <label>
                                   <input type="radio" name="sct_show_content" value="disable" <?php checked( $status, 'disable' ); ?>>
                                    ✅ Disable
                              </label>

                              <br><br>
                              <input type="submit" name="sct_save" value="Save Settings" class="button button-primary">
                    </form>

                    <p> Use this shortcode : <code> [sct_message] </code> </p>
               </div>

          <?php 
     }

     /**
      * save_settings
      */
     public function save_settings() {
          if ( isset( $_POST['sct_save'] ) && check_admin_referer('sct_save_setting', 'sct_nonce') ) {
               $status = sanitize_text_field( $_POST['sct_show_content'] ?? 'disabled' );
               update_option( $this->option_name, $status );
          }
     }

     /**
      * sct_message_shortcode
     */
    public function sct_message_shortcode() {
          $status = get_option( $this->option_name, 'disable');

          if($status === 'enable') {
               return "<div style='padding: 10px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px;'> Shortcode is Enabled! </div>";
          } else {
               return "<div style='padding: 10px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px;'> Shortcode is Disabled! </div>";
          }
    }
 }


 new Enable_Disable_Plugin();
?>