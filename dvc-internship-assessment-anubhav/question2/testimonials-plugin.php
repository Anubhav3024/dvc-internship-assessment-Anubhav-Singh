<?php
/**
 * Plugin Name: Testimonials Management System
 * Description: A complete system for managing and displaying testimonials via the [testimonials] shortcode.
 * Version: 1.0.0
 * Author: Anubhav
 * Text Domain: testimonials-system
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registry: Testimonials Custom Post Type
 */
function tm_register_testimonial_cpt() {
    $labels = array(
        'name'               => _x('Testimonials', 'post type general name', 'testimonials-system'),
        'singular_name'      => _x('Testimonial', 'post type singular name', 'testimonials-system'),
        'menu_name'          => _x('Testimonials', 'admin menu', 'testimonials-system'),
        'name_admin_bar'     => _x('Testimonial', 'add new on admin bar', 'testimonials-system'),
        'add_new'            => _x('Add New', 'testimonial', 'testimonials-system'),
        'add_new_item'       => __('Add New Testimonial', 'testimonials-system'),
        'new_item'           => __('New Testimonial', 'testimonials-system'),
        'edit_item'          => __('Edit Testimonial', 'testimonials-system'),
        'view_item'          => __('View Testimonial', 'testimonials-system'),
        'all_items'          => __('All Testimonials', 'testimonials-system'),
        'search_items'       => __('Search Testimonials', 'testimonials-system'),
        'not_found'          => __('No testimonials found.', 'testimonials-system'),
        'not_found_in_trash' => __('No testimonials found in Trash.', 'testimonials-system')
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'testimonial'),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-testimonial',
        'supports'           => array('title', 'editor', 'thumbnail'),
        'show_in_rest'       => true,
    );

    register_post_type('testimonials', $args);
}
add_action('init', 'tm_register_testimonial_cpt');

/**
 * Redirect single testimonial views to home page
 */
function tm_redirect_single_testimonial() {
    if (is_singular('testimonials')) {
        wp_redirect(home_url(), 301);
        exit;
    }
}
add_action('template_redirect', 'tm_redirect_single_testimonial');

/**
 * Meta Box: Client Details
 */
function tm_add_testimonial_meta_boxes() {
    add_meta_box(
        'tm_client_details',
        '👤 ' . __('Client Details', 'testimonials-system'),
        'tm_render_client_details_meta_box',
        'testimonials',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'tm_add_testimonial_meta_boxes');

function tm_render_client_details_meta_box($post) {
    wp_nonce_field('tm_save_testimonial_action', 'tm_testimonial_nonce');

    $client_name     = get_post_meta($post->ID, '_tm_client_name', true);
    $client_position = get_post_meta($post->ID, '_tm_client_position', true);
    $company_name    = get_post_meta($post->ID, '_tm_company_name', true);
    $rating          = get_post_meta($post->ID, '_tm_rating', true);

    ?>
    <style>
        .tm-meta-row { margin-bottom: 20px; }
        .tm-meta-row label { display: block; font-weight: 600; margin-bottom: 8px; color: #1d2327; }
        .tm-meta-row input, .tm-meta-row select { width: 100%; max-width: 450px; padding: 10px; border-radius: 6px; border: 1px solid #c3c4c7; }
        .tm-help-text { font-size: 12px; color: #646970; font-style: italic; margin-top: 5px; }
    </style>
    <div class="tm-meta-wrapper">
        <div class="tm-meta-row">
            <label for="tm_client_name"><?php _e('Client Name (Required)', 'testimonials-system'); ?></label>
            <input type="text" id="tm_client_name" name="tm_client_name" value="<?php echo esc_attr($client_name); ?>" placeholder="e.g. Anubhav" required>
        </div>
        <div class="tm-meta-row">
            <label for="tm_client_position"><?php _e('Position / Role', 'testimonials-system'); ?></label>
            <input type="text" id="tm_client_position" name="tm_client_position" value="<?php echo esc_attr($client_position); ?>" placeholder="e.g. Lead Developer">
        </div>
        <div class="tm-meta-row">
            <label for="tm_company_name"><?php _e('Company Name', 'testimonials-system'); ?></label>
            <input type="text" id="tm_company_name" name="tm_company_name" value="<?php echo esc_attr($company_name); ?>" placeholder="e.g. TechFlow Solutions">
        </div>
        <div class="tm-meta-row">
            <label for="tm_rating"><?php _e('Rating', 'testimonials-system'); ?></label>
            <select id="tm_rating" name="tm_rating">
                <option value="5" <?php selected($rating, 5); ?>>⭐⭐⭐⭐⭐ (Excellent)</option>
                <option value="4" <?php selected($rating, 4); ?>>⭐⭐⭐⭐ (Good)</option>
                <option value="3" <?php selected($rating, 3); ?>>⭐⭐⭐ (Average)</option>
                <option value="2" <?php selected($rating, 2); ?>>⭐⭐ (Fair)</option>
                <option value="1" <?php selected($rating, 1); ?>>⭐ (Poor)</option>
            </select>
        </div>
    </div>
    <?php
}

function tm_save_testimonial_meta_data($post_id) {
    if (!isset($_POST['tm_testimonial_nonce']) || !wp_verify_nonce($_POST['tm_testimonial_nonce'], 'tm_save_testimonial_action')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['tm_client_name'])) update_post_meta($post_id, '_tm_client_name', sanitize_text_field($_POST['tm_client_name']));
    if (isset($_POST['tm_client_position'])) update_post_meta($post_id, '_tm_client_position', sanitize_text_field($_POST['tm_client_position']));
    if (isset($_POST['tm_company_name'])) update_post_meta($post_id, '_tm_company_name', sanitize_text_field($_POST['tm_company_name']));
    if (isset($_POST['tm_rating'])) update_post_meta($post_id, '_tm_rating', absint($_POST['tm_rating']));
}
add_action('save_post', 'tm_save_testimonial_meta_data');

/**
 * Admin Columns: Customizing Testimonials Table
 */
function tm_set_testimonial_columns($columns) {
    return array(
        'cb'            => $columns['cb'],
        'title'         => __('Post Title', 'testimonials-system'),
        'client_name'   => __('Client Name', 'testimonials-system'),
        'rating'        => __('Rating', 'testimonials-system'),
        'date'          => $columns['date'],
    );
}
add_filter('manage_testimonials_posts_columns', 'tm_set_testimonial_columns');

function tm_testimonial_custom_column_content($column, $post_id) {
    switch ($column) {
        case 'client_name':
            $name = get_post_meta($post_id, '_tm_client_name', true);
            echo '<strong>' . esc_html($name ?: '—') . '</strong>';
            break;
        case 'rating':
            $rating = get_post_meta($post_id, '_tm_rating', true);
            echo $rating ? str_repeat('⭐', $rating) : '—';
            break;
    }
}
add_action('manage_testimonials_posts_custom_column', 'tm_testimonial_custom_column_content', 10, 2);

/**
 * Frontend: Shortcode [testimonials]
 */
function tm_enqueue_shortcode_assets() {
    wp_register_style('tm-slider-css', false);
    wp_enqueue_style('tm-slider-css');
    wp_add_inline_style('tm-slider-css', "
        .tm-slider-container { width: 100%; max-width: 850px; margin: 60px auto; position: relative; font-family: 'Inter', system-ui, sans-serif; }
        .tm-slider-viewport { background: #fff; border-radius: 24px; box-shadow: 0 30px 60px rgba(0,0,0,0.12); padding: 80px 40px; text-align: center; border: 1px solid rgba(0,0,0,0.03); }
        .tm-testimonial-card { display: none; opacity: 0; transform: scale(0.98); transition: all 0.8s cubic-bezier(0.19, 1, 0.22, 1); }
        .tm-testimonial-card.active { display: block; opacity: 1; transform: scale(1); }
        .tm-client-img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; margin: 0 auto 30px; border: 5px solid #fff; box-shadow: 0 12px 25px rgba(0,0,0,0.15); transition: transform 0.5s; }
        .tm-client-img:hover { transform: translateY(-5px); }
        .tm-stars { color: #ffbc00; font-size: 26px; margin-bottom: 25px; letter-spacing: 4px; }
        .tm-content { font-size: 21px; line-height: 1.8; color: #34495e; font-style: italic; margin-bottom: 35px; position: relative; font-weight: 300; }
        .tm-content::before { content: '“'; font-size: 120px; color: rgba(26, 188, 156, 0.08); position: absolute; top: -50px; left: 50%; transform: translateX(-50%); z-index: -1; font-family: serif; }
        .tm-client-name { font-weight: 800; font-size: 20px; color: #2c3e50; margin: 0; }
        .tm-client-title { color: #95a5a6; font-size: 15px; margin-top: 8px; text-transform: uppercase; letter-spacing: 2px; font-weight: 500; }
        .tm-controls { position: absolute; top: 50%; width: 100%; display: flex; justify-content: space-between; transform: translateY(-50%); z-index: 10; pointer-events: none; }
        .tm-nav { width: 56px; height: 56px; background: #fff; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; pointer-events: auto; transition: all 0.4s; box-shadow: 0 10px 20px rgba(0,0,0,0.08); color: #2c3e50; font-size: 22px; }
        .tm-nav:hover { background: #1abc9c; color: #fff; transform: scale(1.1); box-shadow: 0 15px 30px rgba(26, 188, 156, 0.3); }
        .tm-prev { margin-left: -28px; }
        .tm-next { margin-right: -28px; }
        @media (max-width: 600px) { .tm-slider-viewport { padding: 50px 25px; } .tm-content { font-size: 18px; } .tm-controls { position: relative; top: auto; transform: none; margin-top: 40px; justify-content: center; gap: 40px; } .tm-prev, .tm-next { margin: 0; } }
    ");

    wp_register_script('tm-slider-js', false);
    wp_enqueue_script('tm-slider-js');
    wp_add_inline_script('tm-slider-js', "
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.tm-slider-container').forEach(slider => {
                let current = 0;
                const slides = slider.querySelectorAll('.tm-testimonial-card');
                if (slides.length <= 1) return;
                const show = (idx) => { slides.forEach(s => s.classList.remove('active')); slides[idx].classList.add('active'); };
                slider.querySelector('.tm-next').onclick = () => { current = (current + 1) % slides.length; show(current); };
                slider.querySelector('.tm-prev').onclick = () => { current = (current - 1 + slides.length) % slides.length; show(current); };
                setInterval(() => { current = (current + 1) % slides.length; show(current); }, 6000);
            });
        });
    ");
}
add_action('wp_enqueue_scripts', 'tm_enqueue_shortcode_assets');

function tm_testimonials_shortcode($atts) {
    $args = shortcode_atts(array('count' => -1, 'orderby' => 'date', 'order' => 'DESC'), $atts, 'testimonials');
    $query = new WP_Query(array('post_type' => 'testimonials', 'posts_per_page' => $args['count'], 'orderby' => $args['orderby'], 'order' => $args['order'], 'post_status' => 'publish'));

    if (!$query->have_posts()) return '';

    ob_start(); ?>
    <div class="tm-slider-container">
        <div class="tm-slider-viewport">
            <?php $i = 0; while ($query->have_posts()) : $query->the_post(); 
                $active = ($i === 0) ? 'active' : '';
                $name   = get_post_meta(get_the_ID(), '_tm_client_name', true);
                $title  = get_post_meta(get_the_ID(), '_tm_client_position', true);
                $comp   = get_post_meta(get_the_ID(), '_tm_company_name', true);
                $rating = (int)get_post_meta(get_the_ID(), '_tm_rating', true);
                $img    = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail') ?: 'https://via.placeholder.cc/150';
            ?>
                <div class="tm-testimonial-card <?php echo $active; ?>">
                    <img src="<?php echo esc_url($img); ?>" class="tm-client-img" alt="<?php echo esc_attr($name); ?>">
                    <div class="tm-stars"><?php echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating); ?></div>
                    <div class="tm-content"><?php the_content(); ?></div>
                    <div class="tm-client-details">
                        <p class="tm-client-name"><?php echo esc_html($name); ?></p>
                        <p class="tm-client-title"><?php echo esc_html($title); ?><?php if ($title && $comp) echo ' | '; ?><?php echo esc_html($comp); ?></p>
                    </div>
                </div>
            <?php $i++; endwhile; wp_reset_postdata(); ?>
        </div>
        <div class="tm-controls">
            <div class="tm-nav tm-prev" role="button" aria-label="Previous Slide">←</div>
            <div class="tm-nav tm-next" role="button" aria-label="Next Slide">→</div>
        </div>
    </div>
    <?php return ob_get_clean();
}
add_shortcode('testimonials', 'tm_testimonials_shortcode');

/**
 * Admin Customization & Activation Logic
 */
function tm_plugin_activate() {
    // Ensure the uploads directory exists for client photos
    wp_mkdir_p(wp_upload_dir()['basedir'] . '/2026/02');
}
register_activation_hook(__FILE__, 'tm_plugin_activate');
