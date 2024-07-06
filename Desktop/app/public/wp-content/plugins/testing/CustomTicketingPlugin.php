<?php
/*
Plugin Name: Ticketing System with Contact Form
Description: Plugin to manage tickets and provide a contact form.
Version: 1.0
Author: Luan
*/

class TicketingSystemPlugin {

    public function __construct() {
        // Register custom post type for tickets
        add_action('init', array( $this, 'register_ticket_post_type' ) );

        // Create database table for ticket data on plugin activation
        register_activation_hook( __FILE__, array( $this, 'ticketing_system_create_table' ) );

        // Enqueue styles for both contact form and ticketing system
        add_action('admin_enqueue_scripts', array( $this, 'ticketing_system_load_assets' ) );

        // Shortcode to display ticket submission form
        add_shortcode( 'ticket_submission_form', array( $this, 'ticket_submission_form_shortcode' ) );

        // Handle form submission for ticketing system
        add_action( 'admin_post_submit_ticket', array( $this, 'handle_form_submission' ) );
        add_action( 'admin_post_nopriv_submit_ticket', array( $this, 'handle_form_submission' ) );

        // Shortcode to display contact form
        add_shortcode( 'contact_form', array( $this, 'contact_form_shortcode' ) );
    }

    // Register custom post type for tickets
    public function register_ticket_post_type() {
        $labels = array(
            'name'               => _x( 'Tickets', 'post type general name' ),
            'singular_name'      => _x( 'Ticket', 'post type singular name' ),
            'menu_name'          => _x( 'Tickets', 'admin menu' ),
            'name_admin_bar'     => _x( 'Ticket', 'add new on admin bar' ),
            'add_new'            => _x( 'Add New', 'ticket' ),
            'add_new_item'       => __( 'Add New Ticket' ),
            'new_item'           => __( 'New Ticket' ),
            'edit_item'          => __( 'Edit Ticket' ),
            'view_item'          => __( 'View Ticket' ),
            'all_items'          => __( 'All Tickets' ),
            'search_items'       => __( 'Search Tickets' ),
            'parent_item_colon'  => __( 'Parent Tickets:' ),
            'not_found'          => __( 'No tickets found.' ),
            'not_found_in_trash' => __( 'No tickets found in Trash.' )
        );

        $args = array(
            'public' => true,
            'has_archive' => true,
            'supports' => array('title'),
            'exclude_from_search' => true,
            'publicly_queryable' => false,
            'capability_type' => 'post',
            'labels' => $labels,
            'menu_icon' => 'dashicons-tickets-alt', // Example of a Dashicon
        );

        register_post_type('ticket', $args);
    }

    // Create database table for ticket data on plugin activation
    public function ticketing_system_create_table() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'tickets';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            enquiry text NOT NULL,
            priority varchar(20) NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }

    // Insert ticket into the database
    public function insert_ticket( $name, $email, $enquiry, $priority ) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'tickets';

        $wpdb->insert(
            $table_name,
            array(
                'name' => $name,
                'email' => $email,
                'enquiry' => $enquiry,
                'priority' => $priority,
            ),
            array(
                '%s',
                '%s',
                '%s',
                '%s',
            )
        );
    }

    // Enqueue styles for both contact form and ticketing system
    public function ticketing_system_load_assets() {
        wp_enqueue_style(
            'TicketingSystemStyles', // Handle name
            plugin_dir_url(__FILE__) . 'css/ticketing.css', // URL to the CSS file for ticketing system
            array(), // Dependencies (none in this case)
            '1.0', // Version number
            'all' // Media type
        );
    }

    // Shortcode to display ticket submission form
    public function ticket_submission_form_shortcode() {
        ob_start();
        ?>
        <div class="ticket-submission-form">
            <form method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
                <input type="hidden" name="action" value="submit_ticket">
                <label>Name:</label><br>
                <input type="text" name="name" required><br>
                <label>Email:</label><br>
                <input type="email" name="email" required><br>
                <label>Enquiry:</label><br>
                <textarea name="enquiry" required></textarea><br>
                <label>Priority:</label><br>
                <select name="priority">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select><br>
                <input type="submit" value="Submit Ticket">
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    // Handle form submission for ticketing system
    public function handle_form_submission() {
        if ( isset( $_POST['name'] ) && isset( $_POST['email'] ) && isset( $_POST['enquiry'] ) && isset( $_POST['priority'] ) ) {
            $name = sanitize_text_field( $_POST['name'] );
            $email = sanitize_email( $_POST['email'] );
            $enquiry = sanitize_textarea_field( $_POST['enquiry'] );
            $priority = sanitize_text_field( $_POST['priority'] );

            $this->insert_ticket( $name, $email, $enquiry, $priority );

            // Redirect or display success message
            wp_redirect( add_query_arg( 'ticket_submitted', 'true', $_POST['_wp_http_referer'] ) );
            exit;
        } else {
            // Handle error, redirect to form with error message
            wp_redirect( add_query_arg( 'ticket_submitted', 'false', $_POST['_wp_http_referer'] ) );
            exit;
        }
    }

    // Shortcode to display contact form
    public function contact_form_shortcode() {
        ob_start();
        ?>
        <div class="contact-form">
            <h2>Contact Us</h2>
            <form id="contact-form">
                <input type="text" placeholder="Name" class="form-control"><br>
                <input type="email" placeholder="Email" class="form-control"><br>
                <input type="tel" placeholder="Phone" class="form-control"><br>
                <textarea placeholder="Message" class="form-control"></textarea><br>
                <button class="btn btn-primary">Send Message</button>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

}

// Instantiate the plugin class
new TicketingSystemPlugin();
