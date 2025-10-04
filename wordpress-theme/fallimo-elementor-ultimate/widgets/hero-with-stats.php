<?php
if (!defined('ABSPATH')) exit;

class Fallimo_Hero_Stats extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_hero_stats'; }
    public function get_title() { return 'Hero with Stats'; }
    public function get_icon() { return 'eicon-header'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        
        $this->add_control('heading', ['label' => 'Main Heading', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Number #1 Party Bus and Limo Service', 'label_block' => true]);
        $this->add_control('subheading', ['label' => 'Subheading', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Choose the Best, Leave the Rest!']);
        $this->add_control('description', ['label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Make your Event Unforgettable with our Top-Rated Service. Luxury party bus and limousine rental service across NJ, NY, CT & Philadelphia area.']);
        $this->add_control('button_text', ['label' => 'Primary Button', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Get Free Quote']);
        $this->add_control('button_link', ['label' => 'Button Link', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '#quote']);
        $this->add_control('button2_text', ['label' => 'Secondary Button', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'View Fleet']);
        $this->add_control('button2_link', ['label' => 'Button 2 Link', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '/fleet']);
        $this->add_control('bg_image', ['label' => 'Background Image URL', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '']);
        
        $this->end_controls_section();
        
        $this->start_controls_section('stats_section', ['label' => 'Stats']);
        $this->add_control('stat1', ['label' => 'Stat 1 Value', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '4.8']);
        $this->add_control('stat1_label', ['label' => 'Stat 1 Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Star Rating']);
        $this->add_control('stat2', ['label' => 'Stat 2 Value', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '2-55']);
        $this->add_control('stat2_label', ['label' => 'Stat 2 Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Passengers']);
        $this->add_control('stat3', ['label' => 'Stat 3 Value', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '24/7']);
        $this->add_control('stat3_label', ['label' => 'Stat 3 Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Available']);
        $this->add_control('stat4', ['label' => 'Stat 4 Value', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '$100-300']);
        $this->add_control('stat4_label', ['label' => 'Stat 4 Label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Cashback']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        $bgStyle = !empty($s['bg_image']) ? "background-image: url('" . esc_url($s['bg_image']) . "'); background-size: cover; background-position: center;" : "background: #000;";
        ?>
        <div style="position: relative; min-height: 100vh; display: flex; align-items: center; <?php echo $bgStyle; ?>">
            <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.5);"></div>
            <div style="position: relative; max-width: 1200px; margin: 0 auto; padding: 4rem 2rem; z-index: 10;">
                <div style="max-width: 800px;">
                    <h1 style="font-size: 3rem; font-weight: 700; margin-bottom: 1.5rem; color: #4f3c9a; line-height: 1.2;">
                        <?php echo nl2br(esc_html($s['heading'])); ?>
                    </h1>
                    <div style="font-size: 1.8rem; font-weight: 600; margin-bottom: 1.5rem; color: #4f3c9a;">
                        <?php echo esc_html($s['subheading']); ?>
                    </div>
                    <p style="font-size: 1.25rem; color: rgba(255,255,255,0.9); margin-bottom: 2rem; line-height: 1.6;">
                        <?php echo esc_html($s['description']); ?>
                    </p>
                    
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #fcfa7e;">⭐</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #fff;"><?php echo esc_html($s['stat1']); ?></div>
                            <div style="font-size: 0.875rem; color: rgba(255,255,255,0.8);"><?php echo esc_html($s['stat1_label']); ?></div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #767bf5;">👥</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #fff;"><?php echo esc_html($s['stat2']); ?></div>
                            <div style="font-size: 0.875rem; color: rgba(255,255,255,0.8);"><?php echo esc_html($s['stat2_label']); ?></div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #77f073;">🕐</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #fff;"><?php echo esc_html($s['stat3']); ?></div>
                            <div style="font-size: 0.875rem; color: rgba(255,255,255,0.8);"><?php echo esc_html($s['stat3_label']); ?></div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #f77c7c;">🏆</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #fff;"><?php echo esc_html($s['stat4']); ?></div>
                            <div style="font-size: 0.875rem; color: rgba(255,255,255,0.8);"><?php echo esc_html($s['stat4_label']); ?></div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <a href="<?php echo esc_url($s['button_link']); ?>" style="background: #4f3c9a; color: #fff; padding: 1rem 2rem; border-radius: 6px; font-weight: 600; font-size: 1.125rem; text-decoration: none; display: inline-block;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                            <?php echo esc_html($s['button_text']); ?>
                        </a>
                        <a href="<?php echo esc_url($s['button2_link']); ?>" style="background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); padding: 1rem 2rem; border-radius: 6px; font-weight: 600; font-size: 1.125rem; text-decoration: none; display: inline-block;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                            <?php echo esc_html($s['button2_text']); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <style>@media (max-width: 768px) { .hero-stats { grid-template-columns: repeat(2, 1fr) !important; } }</style>
        <?php
    }
}
