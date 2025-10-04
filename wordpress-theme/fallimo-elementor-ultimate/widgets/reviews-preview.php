<?php
if (!defined('ABSPATH')) exit;

class Fallimo_Reviews_Preview extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_reviews_preview'; }
    public function get_title() { return 'Reviews Preview (Star Display + 2 Reviews)'; }
    public function get_icon() { return 'eicon-testimonial'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        $this->add_control('title', ['label' => 'Section Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Customer Reviews']);
        $this->add_control('subtitle', ['label' => 'Subtitle', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'See what our satisfied customers say about their luxury transportation experience.']);
        $this->add_control('rating', ['label' => 'Overall Rating', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '4.8']);
        
        $this->add_control('r1_name', ['label' => 'Review 1 Name', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Amy Finn-Szekula']);
        $this->add_control('r1_event', ['label' => 'Review 1 Event', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Wedding Transportation']);
        $this->add_control('r1_text', ['label' => 'Review 1 Text', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Amazing service! The limo was clean, and the driver was professional and punctual. Exceeded all our expectations for our wedding day.']);
        
        $this->add_control('r2_name', ['label' => 'Review 2 Name', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'JoAnne Staten']);
        $this->add_control('r2_event', ['label' => 'Review 2 Event', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Wedding Reception']);
        $this->add_control('r2_text', ['label' => 'Review 2 Text', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'We hired the Fallimo party bus for our son\'s wedding. We could not be happier. The bus was a hit!']);
        
        $this->add_control('button_text', ['label' => 'Button Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Read All Reviews']);
        $this->add_control('button_link', ['label' => 'Button Link', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '/reviews']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        $reviews = [
            ['name' => $s['r1_name'], 'event' => $s['r1_event'], 'text' => $s['r1_text']],
            ['name' => $s['r2_name'], 'event' => $s['r2_event'], 'text' => $s['r2_text']]
        ];
        ?>
        <section style="padding: 4rem 0; background: rgba(0,0,0,0.03);">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
                <div style="text-align: center; margin-bottom: 3rem;">
                    <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;"><?php echo esc_html($s['title']); ?></h2>
                    <p style="font-size: 1.125rem; color: #666; max-width: 700px; margin: 0 auto 1rem;"><?php echo esc_html($s['subtitle']); ?></p>
                    <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 1rem;">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <span style="color: #fbbf24; font-size: 1.5rem;">⭐</span>
                        <?php endfor; ?>
                        <span style="font-size: 1.125rem; font-weight: 600; margin-left: 0.5rem;"><?php echo esc_html($s['rating']); ?></span>
                        <span style="color: #666;">/ 5 stars</span>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <?php foreach ($reviews as $r): ?>
                        <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 1.5rem;">
                            <div style="color: rgba(79, 60, 154, 0.3); font-size: 2rem; margin-bottom: 1rem;">"</div>
                            <div style="display: flex; gap: 0.25rem; margin-bottom: 1rem;">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <span style="color: #fbbf24;">⭐</span>
                                <?php endfor; ?>
                            </div>
                            <p style="margin-bottom: 1rem; line-height: 1.6;"><?php echo esc_html($r['text']); ?></p>
                            <div style="border-top: 1px solid #e0e0e0; padding-top: 1rem;">
                                <div style="font-weight: 600;"><?php echo esc_html($r['name']); ?></div>
                                <div style="font-size: 0.875rem; color: #666;"><?php echo esc_html($r['event']); ?></div>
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
