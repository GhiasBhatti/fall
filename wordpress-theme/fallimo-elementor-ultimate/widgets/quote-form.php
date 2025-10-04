<?php
if (!defined('ABSPATH')) exit;

class Fallimo_Quote_Form extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_quote_form'; }
    public function get_title() { return 'Quote Form'; }
    public function get_icon() { return 'eicon-form-horizontal'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        $this->add_control('title', ['label' => 'Form Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Get Your Free Quote']);
        $this->add_control('subtitle', ['label' => 'Subtitle', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Fill out the form below and we\'ll get back to you with a personalized quote for your event.']);
        $this->add_control('button_text', ['label' => 'Button Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Get Free Quote']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section id="quote" style="padding: 4rem 0; background: #fff;">
            <div style="max-width: 600px; margin: 0 auto; padding: 0 2rem;">
                <?php if (!empty($s['title'])): ?>
                    <h2 style="text-align: center; font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;"><?php echo esc_html($s['title']); ?></h2>
                <?php endif; ?>
                <?php if (!empty($s['subtitle'])): ?>
                    <p style="text-align: center; color: #666; margin-bottom: 2rem;"><?php echo esc_html($s['subtitle']); ?></p>
                <?php endif; ?>
                
                <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" style="background: rgba(0,0,0,0.02); padding: 2rem; border-radius: 8px;">
                    <input type="hidden" name="action" value="fallimo_quote">
                    <?php wp_nonce_field('fallimo_quote', 'fallimo_nonce'); ?>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <input type="text" name="name" placeholder="Your Name" required style="width: 100%; padding: 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                        <input type="email" name="email" placeholder="Email" required style="width: 100%; padding: 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <input type="tel" name="phone" placeholder="Phone" required style="width: 100%; padding: 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                        <input type="date" name="event_date" required style="width: 100%; padding: 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <select name="event_type" required style="width: 100%; padding: 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                            <option value="">Event Type</option>
                            <option>Wedding</option>
                            <option>Prom</option>
                            <option>Corporate</option>
                            <option>Airport</option>
                            <option>Night Out</option>
                            <option>Other</option>
                        </select>
                        <select name="passengers" required style="width: 100%; padding: 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                            <option value="">Passengers</option>
                            <option>2-6</option>
                            <option>7-14</option>
                            <option>15-24</option>
                            <option>25+</option>
                        </select>
                    </div>
                    
                    <textarea name="message" rows="4" placeholder="Additional Details" required style="width: 100%; padding: 12px; background: #fff; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 1rem; font-size: 14px; font-family: inherit;"></textarea>
                    
                    <button type="submit" style="width: 100%; padding: 14px; background: #4f3c9a; color: #fff; border: none; border-radius: 4px; font-size: 16px; font-weight: 600; cursor: pointer;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                        <?php echo esc_html($s['button_text']); ?>
                    </button>
                </form>
            </div>
        </section>
        <style>@media (max-width: 640px) { form > div { grid-template-columns: 1fr !important; } }</style>
        <?php
    }
}
