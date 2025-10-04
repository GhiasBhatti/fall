<?php
/**
 * Plugin Name: Fallimo Elementor Ultimate
 * Description: Complete Elementor solution with Custom Post Types - Add unlimited fleet, services, testimonials
 * Version: 4.0.0
 * Author: Fallimo
 */

if (!defined('ABSPATH')) exit;

define('FALLIMO_ULTIMATE_VERSION', '4.0.0');
define('FALLIMO_ULTIMATE_DIR', plugin_dir_path(__FILE__));
define('FALLIMO_ULTIMATE_URL', plugin_dir_url(__FILE__));

class Fallimo_Elementor_Ultimate {
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('init', array($this, 'register_post_types'));
        add_action('plugins_loaded', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
    }
    
    public function register_post_types() {
        // FLEET POST TYPE
        register_post_type('fleet', array(
            'labels' => array(
                'name' => 'Fleet',
                'singular_name' => 'Vehicle',
                'add_new' => 'Add New Vehicle',
                'add_new_item' => 'Add New Vehicle',
                'edit_item' => 'Edit Vehicle',
                'all_items' => 'All Vehicles'
            ),
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-car',
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' => true
        ));
        
        // SERVICES POST TYPE
        register_post_type('service', array(
            'labels' => array(
                'name' => 'Services',
                'singular_name' => 'Service',
                'add_new' => 'Add New Service',
                'add_new_item' => 'Add New Service',
                'edit_item' => 'Edit Service',
                'all_items' => 'All Services'
            ),
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-businessman',
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' => true
        ));
        
        // TESTIMONIALS POST TYPE
        register_post_type('testimonial', array(
            'labels' => array(
                'name' => 'Testimonials',
                'singular_name' => 'Testimonial',
                'add_new' => 'Add New Testimonial',
                'add_new_item' => 'Add New Testimonial',
                'edit_item' => 'Edit Testimonial',
                'all_items' => 'All Testimonials'
            ),
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-star-filled',
            'supports' => array('title', 'editor'),
            'show_in_rest' => true
        ));
    }
    
    public function init() {
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', array($this, 'admin_notice_missing_elementor'));
            return;
        }
        
        add_action('elementor/widgets/register', array($this, 'register_widgets'));
        add_action('elementor/elements/categories_registered', array($this, 'register_categories'));
    }
    
    public function admin_notice_missing_elementor() {
        echo '<div class="notice notice-warning is-dismissible">';
        echo '<p><strong>Fallimo Elementor Ultimate</strong> requires Elementor to be installed and activated.</p>';
        echo '</div>';
    }
    
    public function register_categories($elements_manager) {
        $elements_manager->add_category('fallimo', array(
            'title' => 'Fallimo Widgets',
            'icon' => 'fa fa-star'
        ));
    }
    
    public function register_widgets($widgets_manager) {
        // Dynamic widgets (pull from database)
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/fleet-grid.php';
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/services-grid.php';
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/testimonials-grid.php';
        
        // Static/Manual widgets
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/hero-section.php';
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/stats-grid.php';
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/video-gallery.php';
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/faq-accordion.php';
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/feature-grid.php';
        require_once FALLIMO_ULTIMATE_DIR . 'widgets/quote-form.php';
        
        $widgets_manager->register(new \Fallimo_Fleet_Grid());
        $widgets_manager->register(new \Fallimo_Services_Grid());
        $widgets_manager->register(new \Fallimo_Testimonials_Grid());
        $widgets_manager->register(new \Fallimo_Hero_Section());
        $widgets_manager->register(new \Fallimo_Stats_Grid());
        $widgets_manager->register(new \Fallimo_Video_Gallery());
        $widgets_manager->register(new \Fallimo_FAQ_Accordion());
        $widgets_manager->register(new \Fallimo_Feature_Grid());
        $widgets_manager->register(new \Fallimo_Quote_Form());
    }
    
    public function activate() {
        $this->register_post_types();
        flush_rewrite_rules();
        
        if (!get_option('fallimo_ultimate_data_imported')) {
            $this->import_all_data();
            update_option('fallimo_ultimate_data_imported', true);
        }
        
        if (!get_option('fallimo_ultimate_pages_created')) {
            $this->create_pages();
            update_option('fallimo_ultimate_pages_created', true);
        }
    }
    
    private function import_all_data() {
        $this->import_fleet();
        $this->import_services();
        $this->import_testimonials();
    }
    
    private function import_fleet() {
        $fleet = array(
            array('name' => 'Rolls-Royce Austin Princess', 'capacity' => '2', 'category' => 'Vintage & Exotic', 'description' => 'For those with a taste for classic luxury, our Rolls-Royce Austin Princess provides a timeless experience. Perfect for weddings, historic tours, and VIP events, this vintage vehicle exudes sophistication.', 'amenities' => 'Handcrafted interiors, Iconic design, Timeless experience, Perfect for weddings, Historic tours, VIP events', 'video' => ''),
            array('name' => 'Chrysler 300 Limousine', 'capacity' => '10-12', 'category' => 'Limousines', 'description' => 'Ideal for intimate gatherings such as weddings, corporate functions, and nights out, this limo features a sleek design, luxurious leather interiors, and an advanced sound system.', 'amenities' => 'Sleek design, Luxurious leather interiors, Advanced sound system, Intimate gatherings, Corporate functions, Stylish travel', 'video' => ''),
            array('name' => 'Escalade Jet Door Limo', 'capacity' => '16', 'category' => 'Limousines', 'description' => 'The ultimate statement of luxury and style, this limo is perfect for making a dramatic entrance at proms, weddings, and upscale events. Enjoy luxurious seating, ambient lighting, and a top-tier entertainment system.', 'amenities' => 'Ultimate luxury statement, Dramatic entrance, Luxurious seating, Ambient lighting, Top-tier entertainment, Upscale events', 'video' => ''),
            array('name' => 'Lincoln Limo', 'capacity' => '18', 'category' => 'Limousines', 'description' => 'This classic limo offers a luxurious travel experience, ideal for corporate events, anniversaries, and special celebrations, featuring plush leather seating, mood lighting, and an advanced sound system.', 'amenities' => 'Classic luxury, Plush leather seating, Mood lighting, Advanced sound system, Corporate events, Special celebrations', 'video' => ''),
            array('name' => '12 Passengers Mercedes Party Bus', 'capacity' => '12', 'category' => 'Party Buses - Compact', 'description' => 'See inside our 12-passenger Mercedes party bus featuring comfortable seating, LED lighting, and premium entertainment systems perfect for smaller groups and intimate celebrations.', 'amenities' => 'Comfortable seating, Vibrant LED lighting, State-of-the-art entertainment, Lively atmosphere, Birthday parties, City tours', 'video' => 'qe5vPK1lUXc'),
            array('name' => '15 Passengers Mercedes Party Bus', 'capacity' => '15', 'category' => 'Party Buses - Compact', 'description' => 'Tour our 15-passenger Mercedes Sprinter party bus with spacious interiors, wet bar, roof features, and elegant lighting systems for your special events.', 'amenities' => 'Chic interior, Premium sound, Mood lighting, Ample mingling space, Wine tours, Group celebrations', 'video' => 'Gq18oFTIpaQ'),
            array('name' => '24 Passenger Party Bus with Pole and Bathroom', 'capacity' => '24', 'category' => 'Party Buses - Medium', 'description' => 'Experience our 24-passenger party bus featuring a dancing pole, on-board bathroom, premium sound systems, and vibrant party lighting for ultimate celebrations.', 'amenities' => 'Dance pole, On-board bathroom, Spacious interiors, Ultimate party experience, Bachelor/bachelorette parties, Lively group events', 'video' => 'gu5Kqvp_TgQ'),
            array('name' => '28 Passengers Party Bus with 2 Poles', 'capacity' => '28', 'category' => 'Party Buses - Medium', 'description' => 'Experience our 28-passenger party bus featuring two dancing poles, mood changing lights, premium audio system, and vibrant party atmosphere perfect for larger celebrations.', 'amenities' => 'Two dance poles, Premium audio system, Vibrant atmosphere, Larger parties, Memorable night out, Fun celebration', 'video' => '_1o7EeH7tmc'),
            array('name' => '30 Passengers Executive Party Bus', 'capacity' => '30', 'category' => 'Party Buses - Executive', 'description' => 'Tour our 30-passenger executive party bus with elegant interiors, leather seating, and high-end entertainment system providing a refined environment for professional gatherings.', 'amenities' => 'Elegant interiors, Leather seating, High-end entertainment, Business events, Corporate travel, Professional gatherings', 'video' => '_55KCIIuPNw'),
            array('name' => 'Party Bus with Dancing Pole and Bathroom', 'capacity' => '30', 'category' => 'Party Buses - Executive', 'description' => 'This party bus combines entertainment and comfort with a dancing pole, on-board bathroom, and luxurious interiors, perfect for larger groups wanting to party in style.', 'amenities' => 'Dance pole, On-board bathroom, Luxurious interiors, Larger groups, Party in style, Fun and comfortable ride', 'video' => ''),
            array('name' => 'Executive Party Bus with Bathroom', 'capacity' => '37', 'category' => 'Party Buses - Executive', 'description' => 'Features an on-board bathroom, reclining seats, and premium entertainment, making it ideal for long trips and large group events where comfort and convenience matter.', 'amenities' => 'On-board bathroom, Reclining seats, Premium entertainment, Long trips, Large group events, Comfort and convenience', 'video' => ''),
            array('name' => 'Trolley Party Bus with Bathroom', 'capacity' => '40-43', 'category' => 'Large Capacity Vehicles', 'description' => 'Featuring a charming trolley design with spacious seating and an on-board bathroom, this unique vehicle is perfect for city tours and themed events.', 'amenities' => 'Charming trolley design, Spacious seating, Unique design, On-board bathroom, City tours, Themed events', 'video' => ''),
            array('name' => 'Party Bus with Bathroom', 'capacity' => '45', 'category' => 'Large Capacity Vehicles', 'description' => 'High-capacity party bus with on-board bathroom and advanced audio-visual systems, providing ample space for large groups with stylish transport.', 'amenities' => 'High-capacity, On-board bathroom, Advanced audio-visual systems, Large groups, Ample space, Stylish transport', 'video' => ''),
            array('name' => 'Party Bus with Dancing Pole and Bathroom', 'capacity' => '50', 'category' => 'Large Capacity Vehicles', 'description' => 'The ultimate choice for large-scale celebrations, featuring a dancing pole, on-board bathroom, and vibrant party atmosphere for a memorable experience.', 'amenities' => 'Dance pole, On-board bathroom, Vibrant party atmosphere, Large-scale celebrations, Ultimate choice, Memorable experience', 'video' => ''),
            array('name' => 'Setra Motorcoach', 'capacity' => '55', 'category' => 'Large Capacity Vehicles', 'description' => 'Luxury for large groups with reclining seats, on-board Wi-Fi, and bathroom, perfect for long-distance travel and corporate retreats.', 'amenities' => 'Reclining seats, On-board Wi-Fi, Bathroom, Luxury for large groups, Long-distance travel, Corporate retreats', 'video' => '')
        );
        
        foreach ($fleet as $vehicle) {
            $post_id = wp_insert_post(array(
                'post_type' => 'fleet',
                'post_title' => $vehicle['name'],
                'post_content' => $vehicle['description'],
                'post_status' => 'publish'
            ));
            
            if ($post_id) {
                update_post_meta($post_id, 'capacity', $vehicle['capacity']);
                update_post_meta($post_id, 'category', $vehicle['category']);
                update_post_meta($post_id, 'amenities', $vehicle['amenities']);
                update_post_meta($post_id, 'video_id', $vehicle['video']);
            }
        }
    }
    
    private function import_services() {
        $services = array(
            array('name' => 'Wedding Transportation', 'icon' => '❤️', 'description' => 'Make your special day even more memorable with our elegant wedding transportation services.', 'features' => 'Bridal party transportation, Decorated vehicles, Red carpet service, Professional chauffeurs, Flexible timing, Multiple pickup locations'),
            array('name' => 'Corporate Events', 'icon' => '💼', 'description' => 'Professional transportation solutions for business meetings, conferences, and corporate gatherings.', 'features' => 'Executive vehicles, WiFi availability, Professional drivers, On-time guarantee, Group coordination, Expense reporting'),
            array('name' => 'Party & Celebrations', 'icon' => '🎉', 'description' => 'Turn any celebration into an unforgettable experience with our party transportation services.', 'features' => 'Party buses with entertainment, Bachelor/bachelorette parties, Birthday celebrations, Night out transportation, Safe designated driving, Multiple stops'),
            array('name' => 'Prom & School Events', 'icon' => '🎓', 'description' => 'Safe and stylish transportation for prom nights, homecoming, and other school celebrations.', 'features' => 'Teen-safe environment, Parent communication, Group packages, Photo opportunities, Supervised service, Affordable rates'),
            array('name' => 'Airport Transportation', 'icon' => '✈️', 'description' => 'Reliable and comfortable airport transfers with flight monitoring and meet & greet service.', 'features' => 'Flight tracking, Meet & greet service, Luggage assistance, All major airports, On-time guarantee, 24/7 availability'),
            array('name' => 'Group Transportation', 'icon' => '👥', 'description' => 'Coordinate transportation for large groups with our fleet of buses and multi-vehicle solutions.', 'features' => 'Large group coordination, Multiple vehicles, Event planning assistance, Custom routes, Group discounts, Professional coordination')
        );
        
        foreach ($services as $service) {
            $post_id = wp_insert_post(array(
                'post_type' => 'service',
                'post_title' => $service['name'],
                'post_content' => $service['description'],
                'post_status' => 'publish'
            ));
            
            if ($post_id) {
                update_post_meta($post_id, 'icon', $service['icon']);
                update_post_meta($post_id, 'features', $service['features']);
            }
        }
    }
    
    private function import_testimonials() {
        $testimonials = array(
            array('name' => 'Amy Finn-Szekula', 'event' => 'Wedding Transportation', 'rating' => 5, 'text' => 'Amazing service! The limo was clean, and the driver was professional and punctual. Exceeded all our expectations for our wedding day.'),
            array('name' => 'Aliza Rojas', 'event' => 'Birthday Party', 'rating' => 5, 'text' => 'Wonderful customer service, from my initial contact. Bus was very clean. Driver very friendly. Definitely will contact you for another event. THANK YOU!!'),
            array('name' => 'JoAnne Staten', 'event' => 'Wedding Reception', 'rating' => 5, 'text' => 'We hired the Fallimo 50 passenger party bus for our son\'s wedding. We could not be happier. The bus was a hit! Plus the driver was so professional and was in constant contact to make sure he was where we needed him.'),
            array('name' => 'Elysha Bembury', 'event' => 'Graduation Party', 'rating' => 5, 'text' => 'Definitely would recommend this company to all! The 50-person party bus was perfect for our graduation party. Professional service from start to finish.'),
            array('name' => 'Jeff Henderson', 'event' => 'Corporate Event', 'rating' => 5, 'text' => 'Fantastic experience. Will definitely use Fallimo again. The vehicle was immaculate and the driver went above and beyond.'),
            array('name' => 'Ilyssa Maisano', 'event' => 'Night Out', 'rating' => 5, 'text' => 'Great service, so easy to book, driver was great and safe, bus was perfect! Made our night out absolutely memorable.')
        );
        
        foreach ($testimonials as $testimonial) {
            $post_id = wp_insert_post(array(
                'post_type' => 'testimonial',
                'post_title' => $testimonial['name'],
                'post_content' => $testimonial['text'],
                'post_status' => 'publish'
            ));
            
            if ($post_id) {
                update_post_meta($post_id, 'event_type', $testimonial['event']);
                update_post_meta($post_id, 'rating', $testimonial['rating']);
            }
        }
    }
    
    private function create_pages() {
        $pages = array('Home' => 'home', 'Fleet' => 'fleet', 'Services' => 'services', 'Reviews' => 'reviews');
        
        foreach ($pages as $title => $slug) {
            if (!get_page_by_path($slug)) {
                $page_id = wp_insert_post(array(
                    'post_type' => 'page',
                    'post_title' => $title,
                    'post_name' => $slug,
                    'post_status' => 'publish',
                    'post_content' => ''
                ));
                
                if ($page_id && !is_wp_error($page_id)) {
                    update_post_meta($page_id, '_elementor_edit_mode', 'builder');
                    update_post_meta($page_id, '_wp_page_template', 'elementor_header_footer');
                    
                    if ($slug === 'home') {
                        update_option('page_on_front', $page_id);
                        update_option('show_on_front', 'page');
                    }
                }
            }
        }
    }
}

Fallimo_Elementor_Ultimate::get_instance();

// Handle quote form submission
add_action('admin_post_fallimo_quote', 'fallimo_handle_quote_submission');
add_action('admin_post_nopriv_fallimo_quote', 'fallimo_handle_quote_submission');

function fallimo_handle_quote_submission() {
    if (!isset($_POST['fallimo_nonce']) || !wp_verify_nonce($_POST['fallimo_nonce'], 'fallimo_quote')) {
        wp_die('Security check failed');
    }
    
    $data = array(
        'name' => sanitize_text_field($_POST['name']),
        'email' => sanitize_email($_POST['email']),
        'phone' => sanitize_text_field($_POST['phone']),
        'date' => sanitize_text_field($_POST['event_date']),
        'type' => sanitize_text_field($_POST['event_type']),
        'passengers' => sanitize_text_field($_POST['passengers']),
        'message' => sanitize_textarea_field($_POST['message'])
    );
    
    $to = get_option('admin_email');
    $subject = 'New Quote Request from ' . $data['name'];
    $body = "Name: {$data['name']}\nEmail: {$data['email']}\nPhone: {$data['phone']}\nDate: {$data['date']}\nType: {$data['type']}\nPassengers: {$data['passengers']}\nMessage: {$data['message']}";
    
    wp_mail($to, $subject, $body);
    wp_redirect(add_query_arg('quote_sent', '1', wp_get_referer()));
    exit;
}
