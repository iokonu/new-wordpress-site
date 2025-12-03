<?php
# add theme support for menus
add_theme_support('menus');

function mytheme_register_menus() {
    register_nav_menus( array(
        'primary'    => __( 'Primary Menu', 'mytheme' ),
        'footer'     => __( 'Footer Menu', 'mytheme' ),
        'other_menu' => __( 'Other Menu', 'mytheme' ),
    ) );
}
add_action( 'init', 'mytheme_register_menus' );

//add_action( 'after_setup_theme', 'mytheme_register_menus' );

/* Disable WordPress Admin Bar for all users */
add_filter( 'show_admin_bar', '__return_false' );

add_action( 'wp_enqueue_scripts', function() {
    wp_deregister_style( 'js_composer_front' );
}, 100 );

function add_page_slug_body_class( $classes ) {
    if ( is_page() ) {
        global $post;
        $classes[] = 'page-' . $post->post_name;
    }
    return $classes;
}
add_filter( 'body_class', 'add_page_slug_body_class' );

// Adding excerpt for page
add_post_type_support( 'page', 'excerpt' );

//allow featured images
add_theme_support( 'post-thumbnails' );

function cptui_register_my_cpts() {

    /**
     * Post Type: Hero Banner.
     */

    $labels = [
        "name" => esc_html__( "Hero Banner", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Hero Banner", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Hero Banner", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "home_banner", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-admin-multisite",
        "supports" => [ "title", "editor", "thumbnail", "excerpt", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "home_banner", $args );

}

add_action( 'init', 'cptui_register_my_cpts' );




function add_file_types_to_uploads($file_types){
    $new_filetypes = array();
    $new_filetypes['svg'] = 'image/svg+xml';
    $file_types = array_merge($file_types, $new_filetypes );
    return $file_types;
}
add_filter('upload_mimes', 'add_file_types_to_uploads');


function cptui_register_my_cpts_partners() {

    /**
     * Post Type: Our Partners
     */

    $labels = [
        "name" => esc_html__( "Our Partners", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Our Partners", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Our Partners", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "Use this to add Our Partners",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "partners", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-groups",
        "supports" => [ "title", "editor", "thumbnail", "excerpt" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "our_partners", $args );
}

add_action( 'init', 'cptui_register_my_cpts_partners' );

function cptui_register_my_cpts_team() {

    /**
     * Post Type: Our Team
     */

    $labels = [
        "name" => esc_html__( "Our Team", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Our Team", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Our Team", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "Use this to add Our Team",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "team", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-admin-users",
        "supports" => [ "title", "editor", "thumbnail", "excerpt" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "our_team", $args );
}

add_action( 'init', 'cptui_register_my_cpts_team' );


function cptui_register_my_cpts_values() {

    /**
     * Post Type: Our Values
     */

    $labels = [
        "name" => esc_html__( "Our Values", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Our Values", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Our Values", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "our_values", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-admin-multisite",
        "supports" => [ "title", "editor", "thumbnail" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "our_values", $args );
}

add_action( 'init', 'cptui_register_my_cpts_values' );



function cptui_register_my_cpts_cta() {

    /**
     * Post Type: Callout Banner
     */

    $labels = [
        "name" => esc_html__( "Callout Banner", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Callout Banner", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Callout Banner", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "callout_banner", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-editor-paste-word",
        "supports" => [ "title", "editor", "thumbnail" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "callout_banner", $args );
}

add_action( 'init', 'cptui_register_my_cpts_cta' );


function cptui_register_my_cpts_impact() {

    /**
     * Post Type: Callout Banner
     */

    $labels = [
        "name" => esc_html__( "Our Impact", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Our Impact", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Impact Numbers", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "impact", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-chart-bar",
        "supports" => [ "title", "editor", "thumbnail", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "impact", $args );
}

add_action( 'init', 'cptui_register_my_cpts_impact' );


function cptui_register_my_cpts_testimonials() {

    /**
     * Post Type: Testimonials
     */

    $labels = [
        "name" => esc_html__( "Testimonials", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Testimonials", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Testimonials", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "testimonials", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-awards",
        "supports" => [ "title", "editor", "thumbnail", "excerpt", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "testimonials", $args );
}

add_action( 'init', 'cptui_register_my_cpts_testimonials' );


function cptui_register_my_cpts_site_config() {

    /**
     * Post Type: Testimonials
     */

    $labels = [
        "name" => esc_html__( "Site Config", "PsychosocialIntervention" ),
        "singular_name" => esc_html__( "Site Config", "PsychosocialIntervention" ),
    ];

    $args = [
        "label" => esc_html__( "Site Config", "PsychosocialIntervention" ),
        "labels" => $labels,
        "description" => "",
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "rest_base" => "",
        "rest_controller_class" => "WP_REST_Posts_Controller",
        "rest_namespace" => "wp/v2",
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "delete_with_user" => false,
        "exclude_from_search" => false,
        "capability_type" => "post",
        "map_meta_cap" => true,
        "hierarchical" => false,
        "can_export" => false,
        "rewrite" => [ "slug" => "site_config", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-admin-comments",
        "supports" => [ "title", "editor", "thumbnail", "excerpt", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "site_config", $args );
}

add_action( 'init', 'cptui_register_my_cpts_site_config' );

//Contact Us Lead Form
function contact_form(){
    // Check if POST data exists
    if (!isset($_POST['name']) || !isset($_POST['email'])) {
        wp_redirect(add_query_arg('error', '1', wp_get_referer()));
        exit;
    }

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone_number']);
    $message = sanitize_textarea_field($_POST['message']);

    //create the post
    $my_post = array(
        'post_title' => $name,
        'post_status' => 'publish',
        'post_type' => 'leads',
    );
    $post_id = wp_insert_post($my_post);

    if($post_id && !is_wp_error($post_id)) {
        //update with lead values
        add_post_meta($post_id, 'name', $name);
        add_post_meta($post_id, 'email', $email);
        add_post_meta($post_id, 'phone_number', $phone);
        add_post_meta($post_id, 'message', $message);

        // Send email notification
        $to = 'leisonkennedy@gmail.com';
        $subject = 'New Contact Form Submission from ' . $name;

        // Email body
        $body = "You have received a new contact form submission:\n\n";
        $body .= "Name: " . $name . "\n";
        $body .= "Email: " . $email . "\n";
        $body .= "Phone: " . $phone . "\n";
        $body .= "Message:\n" . $message . "\n\n";
        $body .= "Lead ID: " . $post_id . "\n";
        $body .= "View in admin: " . admin_url('post.php?post=' . $post_id . '&action=edit');

        // Email headers
        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <noreply@' . parse_url(site_url(), PHP_URL_HOST) . '>',
            'Reply-To: ' . $name . ' <' . $email . '>'
        );

        // Send the email
        wp_mail($to, $subject, $body, $headers);

        //redirect
        $redirect_url = add_query_arg('success', '1', wp_get_referer());
        wp_redirect($redirect_url);
        exit;
    } else {
        $redirect_url = add_query_arg('error', '1', wp_get_referer());
        wp_redirect($redirect_url);
        exit;
    }
}
add_action('admin_post_nopriv_contact_form', 'contact_form');
add_action('admin_post_contact_form', 'contact_form');

class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {
    // Track children on the element itself
    function display_element( $element, &$children_elements, $max_depth, $depth = 0, $args, &$output ) {
        $id_field = $this->db_fields['id'];
        $element->has_children = ! empty( $children_elements[ $element->$id_field ] );
        return parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }

    function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $id_attr = apply_filters( 'nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args );
        $id_attr = $id_attr ? ' id="' . esc_attr( $id_attr ) . '"' : '';

        $output .= $indent . '<li' . $id_attr . $class_names .'>';

        $atts = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target )     ? $item->target     : '';
        $atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';

        // Use the flag set in display_element()
        $has_children = ! empty( $item->has_children );

        if ( $has_children ) {
            // Use '#' so esc_url() doesn't strip it.
            $atts['href'] = '#';
            // Accessibility & JS hooks:
            $atts['role'] = 'button';
            $atts['aria-haspopup'] = 'true';
            $atts['aria-expanded'] = 'false';
            $atts['data-has-children'] = '1';
        } else {
            $atts['href'] = ! empty( $item->url ) ? $item->url : '';
        }

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( '' === $value || is_null( $value ) ) {
                continue;
            }
            // esc_url() is OK now because we used '#' for parents
            if ( 'href' === $attr ) {
                $value = esc_url( $value );
            } else {
                $value = esc_attr( $value );
            }
            $attributes .= ' ' . $attr . '="' . $value . '"';
        }

        $item_output = $args->before;
        $item_output .= '<a'. $attributes .'>';
        $item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }
}

//Book a Demo Lead Form
function book_demo_form(){
    // Check if POST data exists
    if (!isset($_POST['first_name']) || !isset($_POST['email'])) {
        wp_redirect(add_query_arg('error', '1', wp_get_referer()));
        exit;
    }

    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone_number']);

    // Combine first and last name for post title
    $full_name = trim($first_name . ' ' . $last_name);

    //create the post
    $my_post = array(
        'post_title' => $full_name,
        'post_status' => 'publish',
        'post_type' => 'demo_leads',
    );
    $post_id = wp_insert_post($my_post);

    if($post_id && !is_wp_error($post_id)) {
        //update with lead values
        add_post_meta($post_id, 'first_name', $first_name);
        add_post_meta($post_id, 'last_name', $last_name);
        add_post_meta($post_id, 'email', $email);
        add_post_meta($post_id, 'phone_number', $phone);
        add_post_meta($post_id, 'lead_type', 'Book a Demo');

        // Send email notification
        $to = 'leisonkennedy@gmail.com';
        $subject = 'New Demo Request from ' . $full_name;

        // Email body
        $body = "You have received a new demo booking request:\n\n";
        $body .= "First Name: " . $first_name . "\n";
        $body .= "Last Name: " . $last_name . "\n";
        $body .= "Email: " . $email . "\n";
        $body .= "Phone: " . $phone . "\n\n";
        $body .= "Lead ID: " . $post_id . "\n";
        $body .= "View in admin: " . admin_url('post.php?post=' . $post_id . '&action=edit');

        // Email headers
        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <noreply@' . parse_url(site_url(), PHP_URL_HOST) . '>',
            'Reply-To: ' . $full_name . ' <' . $email . '>'
        );

        // Send the email
        wp_mail($to, $subject, $body, $headers);

        // Redirect to current page with success parameter
        $redirect_url = add_query_arg('book-success', '1', wp_get_referer());
        wp_redirect($redirect_url);
        exit;
    } else {
        // Redirect to current page with error parameter
        $redirect_url = add_query_arg('error', '1', wp_get_referer());
        wp_redirect($redirect_url);
        exit;
    }
}
add_action('admin_post_nopriv_book_demo_form', 'book_demo_form');
add_action('admin_post_book_demo_form', 'book_demo_form');

