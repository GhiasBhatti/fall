<?php
if (!defined('ABSPATH')) exit;

class Fallimo_Services_Preview extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_services_preview'; }
    public function get_title() { return 'Services Preview (3 Featured)'; }
    public function get_icon() { return 'eicon-info-box'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        $this->add_control('title', ['label' => 'Section Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Our Services']);
        $this->add_control('subtitle', ['label' => 'Subtitle', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Professional luxury transportation for all your special occasions and events.']);
        
        $this->add_control('s1_icon', ['label' => 'Service 1 Icon', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '❤️']);
        $this->add_control('s1_title', ['label' => 'Service 1 Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Weddings']);
        $this->add_control('s1_desc', ['label' => 'Service 1 Description', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Arrive in style on your special day with our luxurious wedding transportation.']);
        
        $this->add_control('s2_icon', ['label' => 'Service 2 Icon', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '🎉']);
        $this->add_control('s2_title', ['label' => 'Service 2 Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Bachelor & Bachelorette']);
        $this->add_control('s2_desc', ['label' => 'Service 2 Description', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Ultimate party experience with premium sound systems and professional service.']);
        
        $this->add_control('s3_icon', ['label' => 'Service 3 Icon', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '🏢']);
        $this->add_control('s3_title', ['label' => 'Service 3 Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Corporate Events']);
        $this->add_control('s3_desc', ['label' => 'Service 3 Description', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Professional transportation solutions for business meetings and conferences.']);
        
        $this->add_control('button_text', ['label' => 'Button Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'View All Services']);
        $this->add_control('button_link', ['label' => 'Button Link', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '/services']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        $services = [
            ['icon' => $s['s1_icon'], 'title' => $s['s1_title'], 'desc' => $s['s1_desc']],
            ['icon' => $s['s2_icon'], 'title' => $s['s2_title'], 'desc' => $s['s2_desc']],
            ['icon' => $s['s3_icon'], 'title' => $s['s3_title'], 'desc' => $s['s3_desc']]
        ];
        ?>
        <section style="padding: 4rem 0; background: #fff;">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
                <div style="text-align: center; margin-bottom: 3rem;">
                    <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;"><?php echo esc_html($s['title']); ?></h2>
                    <p style="font-size: 1.125rem; color: #666; max-width: 700px; margin: 0 auto;"><?php echo esc_html($s['subtitle']); ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 2rem;">
                    <?php foreach ($services as $srv): ?>
                        <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 2rem; text-align: center; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="width: 4rem; height: 4rem; background: rgba(79, 60, 154, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem;">
                                <?php echo esc_html($srv['icon']); ?>
                            </div>
                            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.75rem;"><?php echo esc_html($srv['title']); ?></h3>
                            <p style="color: #666;"><?php echo esc_html($srv['desc']); ?></p>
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
        <style>@media (max-width: 968px) { section > div > div:nth-child(2) { grid-template-columns: 1fr !important; } }</style>
        <?php
    }
}
