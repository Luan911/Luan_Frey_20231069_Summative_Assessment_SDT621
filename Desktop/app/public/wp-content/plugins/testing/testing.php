<?php
/**
 * Plugin Name: Testing
 * Description: Tests custom post type registration with styling
 * Version: 1.0
 * Author: Luan
 * Text Domain: testing
 */

if (!defined('ABSPATH')) {
    echo 'What are you doing?';
    exit;
}

class ContactForm {

    public function __construct() {
        // Create custom post type
        add_action('init', array($this, 'register_contact_form'));

        // Enqueue styles
        add_action('admin_enqueue_scripts', array($this, 'load_assets'));

        //short code
        add_shortcode('contact_form', array($this, 'LoadShortCode'));
    }

    public function register_contact_form() {
        $args = array(
            'public' => true,
            'has_archive' => true,
            'supports' => array('title'),
            'exclude_from_search' => true,
            'publicly_queryable' => false,
            'capability_type' => 'post', // Changed from 'manage_options'
            'labels' => array(
                'name' => 'Contact Forms',
                'singular_name' => 'Contact Form Entry',
            ),
            'menu_icon' => 'dashicons-feedback', // Example of a Dashicon
        );
        register_post_type('simple_contact_form', $args);
    }

    public function load_assets() {
        wp_enqueue_style(
            'ContactFormStyles', // Handle name
            plugin_dir_url(__FILE__) . 'css/testing.css', // URL to the CSS file
            array(), // Dependencies (none in this case)
            '1.0', // Version number
            'all' // Media type
        );
    }

    public function LoadShortCode()
    {?>

    <div class="SimpleContactForm">
    
        <h1> Send email</h1>
        <p> Fill in form</p>

        <form id=""SimpleContactForm__form>
            
        <input type="text" placeholder="Name" class="for-control">

        <input type="email" placeholder="Email"class="for-control">

        <input type="tel" placeholder="Phone"class="for-control">

        <textarea placeholder="Type message"class="for-control"></textarea>

        <button class"btn btn-success btn-block">Send Message</button>

     </form>

    </div>

    <?php }

}

new ContactForm();
?>
