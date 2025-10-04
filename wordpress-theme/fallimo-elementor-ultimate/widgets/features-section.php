<?php
if (!defined('ABSPATH')) exit;

class Fallimo_Features_Section extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_features'; }
    public function get_title() { return 'Features Section (6 Cards + Image)'; }
    public function get_icon() { return 'eicon-featured-image'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        $this->add_control('title', ['label' => 'Section Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Why Choose Fallimo?']);
        $this->add_control('subtitle', ['label' => 'Subtitle', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Choose the Best, Leave the Rest! Experience the difference with our exclusive features and premium service.']);
        $this->add_control('pro_image', ['label' => 'Professional Driver Image URL', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '']);
        
        $this->add_control('features', ['label' => 'Features', 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => [
            ['name' => 'icon', 'label' => 'Icon', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '🕐'],
            ['name' => 'title', 'label' => 'Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '24/7 Availability'],
            ['name' => 'desc', 'label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Available 24/7 to take your calls and book your rental.']
        ], 'default' => [
            ['icon' => '🕐', 'title' => '24/7 Availability', 'desc' => 'At Fallimo, we\'re available 24/7 to take your calls and book your party bus rental.'],
            ['icon' => '💳', 'title' => 'Flexible Payment Plans', 'desc' => 'Enjoy competitive, transparent prices with flexible payment plans to fit your budget.'],
            ['icon' => '📹', 'title' => 'See Before You Book', 'desc' => 'Schedule your free video tour or personal garage visit and SEE BEFORE YOU BOOK!'],
            ['icon' => '💰', 'title' => '$100-$300 Cashback', 'desc' => 'Only party bus and limo company with exclusive cashback offers ranging from $100 to $300.'],
            ['icon' => '👥', 'title' => 'Special Discounts', 'desc' => 'Special discounts available for veterans, medical staff, and teachers.'],
            ['icon' => '🛡️', 'title' => 'Professional Service', 'desc' => 'Professional chauffeurs with years of experience. Safe, reliable, and courteous service.']
        ], 'title_field' => '{{{ title }}}']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section style="padding: 4rem 0; background: rgba(0,0,0,0.03);">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
                <div style="text-align: center; margin-bottom: 3rem;">
                    <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;"><?php echo esc_html($s['title']); ?></h2>
                    <p style="font-size: 1.125rem; color: #666; max-width: 700px; margin: 0 auto;"><?php echo esc_html($s['subtitle']); ?></p>
                </div>
                
                <?php if (!empty($s['pro_image'])): ?>
                    <div style="text-align: center; margin-bottom: 3rem;">
                        <div style="position: relative; display: inline-block;">
                            <img src="<?php echo esc_url($s['pro_image']); ?>" alt="Professional Chauffeur" style="width: 320px; height: 240px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.5), transparent); border-radius: 8px;"></div>
                            <div style="position: absolute; bottom: 1rem; left: 1rem; color: #fff;">
                                <div style="font-size: 1.125rem; font-weight: 600;">Professional Chauffeurs</div>
                                <div style="font-size: 0.875rem; opacity: 0.9;">Experienced • Courteous • Reliable</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
                    <?php foreach ($s['features'] as $f): ?>
                        <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 1.5rem; text-align: center;">
                            <div style="width: 4rem; height: 4rem; background: rgba(79, 60, 154, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem;">
                                <?php echo esc_html($f['icon']); ?>
                            </div>
                            <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.75rem;"><?php echo esc_html($f['title']); ?></h3>
                            <p style="color: #666; font-size: 0.9rem; line-height: 1.6;"><?php echo esc_html($f['desc']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <style>@media (max-width: 968px) { section > div > div:last-child { grid-template-columns: 1fr !important; } }</style>
        <?php
    }
}
