<?php
if (!defined('ABSPATH')) exit;

class Fallimo_Fleet_Preview extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_fleet_preview'; }
    public function get_title() { return 'Fleet Preview (2 Featured)'; }
    public function get_icon() { return 'eicon-posts-grid'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        $this->add_control('title', ['label' => 'Section Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Our Luxury Fleet']);
        $this->add_control('subtitle', ['label' => 'Subtitle', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Discover our premium collection of party buses and limousines, each equipped with top-tier amenities.']);
        
        $this->add_control('v1_name', ['label' => 'Vehicle 1 Name', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Elite Party Bus']);
        $this->add_control('v1_capacity', ['label' => 'Vehicle 1 Capacity', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '30-35']);
        $this->add_control('v1_type', ['label' => 'Vehicle 1 Type', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Party Bus']);
        $this->add_control('v1_image', ['label' => 'Vehicle 1 Image URL', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '']);
        
        $this->add_control('v2_name', ['label' => 'Vehicle 2 Name', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Luxury Limousine']);
        $this->add_control('v2_capacity', ['label' => 'Vehicle 2 Capacity', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '8-10']);
        $this->add_control('v2_type', ['label' => 'Vehicle 2 Type', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Limousine']);
        $this->add_control('v2_image', ['label' => 'Vehicle 2 Image URL', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '']);
        
        $this->add_control('button_text', ['label' => 'Button Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'View Full Fleet']);
        $this->add_control('button_link', ['label' => 'Button Link', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '/fleet']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section style="padding: 4rem 0; background: rgba(0,0,0,0.03);">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
                <div style="text-align: center; margin-bottom: 3rem;">
                    <h2 style="font-size: 2.5rem; font-weight: 700; color: #000; margin-bottom: 1rem;"><?php echo esc_html($s['title']); ?></h2>
                    <p style="font-size: 1.125rem; color: #666; max-width: 700px; margin: 0 auto;"><?php echo esc_html($s['subtitle']); ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <?php 
                    $vehicles = [
                        ['name' => $s['v1_name'], 'capacity' => $s['v1_capacity'], 'type' => $s['v1_type'], 'image' => $s['v1_image']],
                        ['name' => $s['v2_name'], 'capacity' => $s['v2_capacity'], 'type' => $s['v2_type'], 'image' => $s['v2_image']]
                    ];
                    foreach ($vehicles as $v): ?>
                        <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <?php if (!empty($v['image'])): ?>
                                <div style="position: relative; height: 200px;">
                                    <img src="<?php echo esc_url($v['image']); ?>" alt="<?php echo esc_attr($v['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);"></div>
                                    <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(255,255,255,0.9); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                        👥 <?php echo esc_html($v['capacity']); ?> Passengers
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div style="padding: 1.5rem;">
                                <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;"><?php echo esc_html($v['name']); ?></h3>
                                <div style="display: inline-block; border: 1px solid #ddd; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; margin-bottom: 0.75rem;">
                                    <?php echo esc_html($v['type']); ?>
                                </div>
                                <p style="color: #666; font-size: 0.875rem;">Premium amenities, professional service, and luxury comfort for your special events.</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center;">
                    <a href="<?php echo esc_url($s['button_link']); ?>" style="display: inline-block; background: #4f3c9a; color: #fff; padding: 0.75rem 2rem; border-radius: 6px; font-weight: 600; text-decoration: none;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                        <?php echo esc_html($s['button_text']); ?> →
                    </a>
                </div>
            </div>
        </section>
        <style>@media (max-width: 768px) { section > div > div:nth-child(2) { grid-template-columns: 1fr !important; } }</style>
        <?php
    }
}
