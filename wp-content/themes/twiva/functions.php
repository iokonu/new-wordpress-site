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
        "name" => esc_html__( "Hero Banner", "Twiva" ),
        "singular_name" => esc_html__( "Hero Banner", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Hero Banner", "Twiva" ),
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

//Homepage Highlights
function cptui_register_my_cpts_homepage() {

    /**
     * Post Type: Highlights
     */

    $labels = [
        "name" => esc_html__( "HighLights", "Twiva" ),
        "singular_name" => esc_html__( "HighLight", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "HighLights", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add HighLights",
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
        "rewrite" => [ "slug" => "homepage", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-admin-home",
        "supports" => [ "title", "editor", "thumbnail", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "homepage_highlights", $args );
}
add_action( 'init', 'cptui_register_my_cpts_homepage' );
function register_homepage_taxonomy() {

    $labels = [
        "name"              => esc_html__( "Homepage Highlights Categories", "Twiva" ),
        "singular_name"     => esc_html__( "Homepage Highlights Category", "Twiva" ),
        "menu_name"         => esc_html__( "Categories", "Twiva" ),
    ];

    $args = [
        "labels"            => $labels,
        "public"            => true,
        "publicly_queryable"=> true,
        "hierarchical"      => true,
        "show_ui"           => true,
        "show_in_rest"      => true,
        "show_admin_column" => true,
        "rewrite"           => [ "slug" => "homepage-category" ],
        "show_in_quick_edit"=> true,
    ];

    register_taxonomy( "homepage_category", [ "homepage_highlights" ], $args );
}
add_action( 'init', 'register_homepage_taxonomy' );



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
        "name" => esc_html__( "Our Partners", "Twiva" ),
        "singular_name" => esc_html__( "Our Partners", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Our Partners", "Twiva" ),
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
        "supports" => [ "title", "thumbnail", ],
        "show_in_graphql" => false,
    ];

    register_post_type( "our_partners", $args );
}

add_action( 'init', 'cptui_register_my_cpts_partners' );



function register_partners_taxonomy() {

    $labels = [
        "name"              => esc_html__( "Partners Categories", "Twiva" ),
        "singular_name"     => esc_html__( "Partner Category", "Twiva" ),
        "menu_name"         => esc_html__( "Categories", "Twiva" ),
    ];

    $args = [
        "labels"            => $labels,
        "public"            => true,
        "publicly_queryable"=> true,
        "hierarchical"      => true,
        "show_ui"           => true,
        "show_in_rest"      => true,
        "show_admin_column" => true,
        "rewrite"           => [ "slug" => "partners-category" ],
        "show_in_quick_edit"=> true,
    ];

    register_taxonomy( "partners_category", [ "our_partners" ], $args );
}

add_action( 'init', 'register_partners_taxonomy' );

function cptui_register_my_cpts_mission() {

    /**
     * Post Type: Our Mission
     */

    $labels = [
        "name" => esc_html__( "Our Mission", "Twiva" ),
        "singular_name" => esc_html__( "Our Mission", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Our Mission", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add Mission & Vision",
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
        "supports" => [ "title", "editor", "thumbnail" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "our_mission", $args );
}

add_action( 'init', 'cptui_register_my_cpts_mission' );


function cptui_register_my_cpts_values() {

    /**
     * Post Type: Our Values
     */

    $labels = [
        "name" => esc_html__( "Our Values", "Twiva" ),
        "singular_name" => esc_html__( "Our Values", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Our Values", "Twiva" ),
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
        "supports" => [ "title", "editor", "thumbnail", "excerpt" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "our_values", $args );
}

add_action( 'init', 'cptui_register_my_cpts_values' );


function cptui_register_my_cpts_testimonials() {

    $labels = [
        "name" => esc_html__( "Testimonials", "Twiva" ),
        "singular_name" => esc_html__( "Testimonial", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Testimonials", "Twiva" ),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "hierarchical" => false,
        "rewrite" => [ "slug" => "testimonials" ],
        "menu_icon" => "dashicons-awards",
        "supports" => [ "title", "editor", "custom-fields" ],
    ];

    register_post_type( "testimonials", $args );
}
add_action( 'init', 'cptui_register_my_cpts_testimonials' );

function register_testimony_taxonomy() {

    $labels = [
        "name"              => esc_html__( "Testimony Categories", "Twiva" ),
        "singular_name"     => esc_html__( "Testimony Category", "Twiva" ),
        "menu_name"         => esc_html__( "Categories", "Twiva" ),
    ];

    $args = [
        "labels"            => $labels,
        "public"            => true,
        "publicly_queryable"=> true,
        "hierarchical"      => true,
        "show_ui"           => true,
        "show_in_rest"      => true,
        "show_admin_column" => true,
        "rewrite"           => [ "slug" => "testimony-category" ],
        "show_in_quick_edit"=> true,
    ];

    register_taxonomy( "testimony_category", [ "testimonials" ], $args );
}

add_action( 'init', 'register_testimony_taxonomy' );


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
        $to = 'info@twiva.co.ke';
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
        $to = 'businessdevelopment@twiva.com';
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


function cptui_register_my_cpts_faqs() {

    /**
     * Post Type: FAQs
     */

    $labels = [
        "name" => esc_html__( "FAQs", "Twiva" ),
        "singular_name" => esc_html__( "FAQs", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "FAQs", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add FAQs",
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
        "rewrite" => [ "slug" => "faqs", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-editor-help",
        "supports" => [ "title", "editor" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "faqs", $args );
}

add_action( 'init', 'cptui_register_my_cpts_faqs' );


function cptui_register_my_cpts_portfolio() {

    $labels = [
        "name" => esc_html__( "Portfolio", "Twiva" ),
        "singular_name" => esc_html__( "Portfolio", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Portfolio", "Twiva" ),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "show_ui" => true,
        "show_in_rest" => true,
        "has_archive" => false,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "hierarchical" => false,
        "rewrite" => [ "slug" => "portfolio" ],
        "menu_icon" => "dashicons-buddicons-groups",
        "supports" => [ "title", "editor", "custom-fields" ],
    ];

    register_post_type( "portfolio", $args );
}
add_action( 'init', 'cptui_register_my_cpts_portfolio' );

function register_portfolio_taxonomy() {

    $labels = [
        "name"              => esc_html__( "Portfolio Categories", "Twiva" ),
        "singular_name"     => esc_html__( "Portfolio Category", "Twiva" ),
        "menu_name"         => esc_html__( "Categories", "Twiva" ),
    ];

    $args = [
        "labels"            => $labels,
        "public"            => true,
        "publicly_queryable"=> true,
        "hierarchical"      => true,
        "show_ui"           => true,
        "show_in_rest"      => true,
        "show_admin_column" => true,
        "rewrite"           => [ "slug" => "portfolio-category" ],
        "show_in_quick_edit"=> true,
    ];

    register_taxonomy( "portfolio_category", [ "portfolio" ], $args );
}

add_action( 'init', 'register_portfolio_taxonomy' );


function cptui_register_my_cpts_story() {

    /**
     * Post Type: Our Story
     */

    $labels = [
        "name" => esc_html__( "Our Story", "Twiva" ),
        "singular_name" => esc_html__( "Our Story", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Our Story", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add Our Story",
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
        "query_var" => true,
        "menu_icon" => "dashicons-editor-paste-word",
        "supports" => [ "title", "editor", "thumbnail" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "our_story", $args );
}

add_action( 'init', 'cptui_register_my_cpts_story' );

function cptui_register_my_cpts_clients() {

    /**
     * Post Type: Our Clients
     */

    $labels = [
        "name" => esc_html__( "Our Clients", "Twiva" ),
        "singular_name" => esc_html__( "Our Clients", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Our Clients", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add Our Clients",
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
        "rewrite" => [ "slug" => "clients", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-groups",
        "supports" => [ "title", "thumbnail", ],
        "show_in_graphql" => false,
    ];

    register_post_type( "clients", $args );
}

add_action( 'init', 'cptui_register_my_cpts_clients' );

function register_clients_taxonomy() {

    $labels = [
        "name"              => esc_html__( "Client Categories", "Twiva" ),
        "singular_name"     => esc_html__( "Client Category", "Twiva" ),
        "menu_name"         => esc_html__( "Categories", "Twiva" ),
    ];

    $args = [
        "labels"            => $labels,
        "public"            => true,
        "publicly_queryable"=> true,
        "hierarchical"      => true,
        "show_ui"           => true,
        "show_in_rest"      => true,
        "show_admin_column" => true,
        "rewrite"           => [ "slug" => "clients-category" ],
        "show_in_quick_edit"=> true,
    ];

    register_taxonomy( "clients_category", [ "clients" ], $args );
}

add_action( 'init', 'register_clients_taxonomy' );

function my_remove_wp_seo_meta_box() {
    $post_types = array('our_partners', 'clients', 'our_values');

    foreach ($post_types as $pt) {
        remove_meta_box('wpseo_meta', $pt, 'normal');
    }
}
add_action('add_meta_boxes', 'my_remove_wp_seo_meta_box', 100);

//Callout Banner
function cptui_register_my_cpts_callout() {

    /**
     * Post Type: Callout Banners
     */

    $labels = [
        "name" => esc_html__( "Callout Banners", "Twiva" ),
        "singular_name" => esc_html__( "Callout Banner", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Callout Banners", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add Callout Banners",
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
        "rewrite" => [ "slug" => "callout", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-feedback",
        "supports" => [ "title", "editor", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "callout_banners", $args );
}
add_action( 'init', 'cptui_register_my_cpts_callout' );
function register_callout_taxonomy() {

    $labels = [
        "name"              => esc_html__( "Callout Banners Categories", "Twiva" ),
        "singular_name"     => esc_html__( "Callout Banners Category", "Twiva" ),
        "menu_name"         => esc_html__( "Categories", "Twiva" ),
    ];

    $args = [
        "labels"            => $labels,
        "public"            => true,
        "publicly_queryable"=> true,
        "hierarchical"      => true,
        "show_ui"           => true,
        "show_in_rest"      => true,
        "show_admin_column" => true,
        "rewrite"           => [ "slug" => "callout-category" ],
        "show_in_quick_edit"=> true,
    ];

    register_taxonomy( "callout_category", [ "callout_banners" ], $args );
}
add_action( 'init', 'register_callout_taxonomy' );

function cptui_register_my_cpts_commerce() {

    /**
     * Post Type: Commerce Steps
     */

    $labels = [
        "name" => esc_html__( "Commerce Steps", "Twiva" ),
        "singular_name" => esc_html__( "Commerce Steps", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Commerce Steps", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add Commerce Steps",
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
        "rewrite" => [ "slug" => "commerce", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-editor-ltr",
        "supports" => [ "title", "editor", "thumbnail", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "twiva_commerce_steps", $args );
}
add_action( 'init', 'cptui_register_my_cpts_commerce' );

function cptui_register_my_cpts_academy() {

    /**
     * Post Type: Academy Steps
     */

    $labels = [
        "name" => esc_html__( "Academy Steps", "Twiva" ),
        "singular_name" => esc_html__( "Academy Steps", "Twiva" ),
    ];

    $args = [
        "label" => esc_html__( "Academy Steps", "Twiva" ),
        "labels" => $labels,
        "description" => "Use this to add Academy Steps",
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
        "rewrite" => [ "slug" => "academy", "with_front" => true ],
        "query_var" => true,
        "menu_icon" => "dashicons-welcome-learn-more",
        "supports" => [ "title", "editor", "thumbnail", "custom-fields" ],
        "show_in_graphql" => false,
    ];

    register_post_type( "twiva_academy_steps", $args );
}
add_action( 'init', 'cptui_register_my_cpts_academy' );


