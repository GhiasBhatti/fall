<?php
if (!defined('ABSPATH')) exit;

class Fallimo_FAQ_Section extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_faq_section'; }
    public function get_title() { return 'FAQ Section'; }
    public function get_icon() { return 'eicon-accordion'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        $this->add_control('title', ['label' => 'Section Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Frequently Asked Questions']);
        
        $this->add_control('faqs', ['label' => 'FAQs', 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => [
            ['name' => 'question', 'label' => 'Question', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'What areas do you serve?', 'label_block' => true],
            ['name' => 'answer', 'label' => 'Answer', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'We provide luxury transportation services across NY, NJ, CT, and PA.']
        ], 'default' => [
            ['question' => 'What areas do you serve?', 'answer' => 'We provide luxury transportation services across New York, New Jersey, Connecticut, and Pennsylvania. Our service area covers major cities and surrounding areas in these states.'],
            ['question' => 'How far in advance should I book?', 'answer' => 'We recommend booking at least 2-3 weeks in advance for optimal vehicle selection. However, we can often accommodate last-minute requests based on availability.'],
            ['question' => 'What\'s included in your service?', 'answer' => 'Our service includes professional chauffeurs, fuel, insurance, and standard amenities. Pricing varies based on vehicle type, duration, and distance.'],
            ['question' => 'Do you offer airport transportation?', 'answer' => 'Yes! We provide reliable airport transfers with flight monitoring, meet & greet service, and luggage assistance to all major airports in our service area.'],
            ['question' => 'Are your vehicles inspected and insured?', 'answer' => 'Absolutely. All our vehicles undergo regular safety inspections and are fully insured. Our professional chauffeurs are licensed and background-checked.']
        ], 'title_field' => '{{{ question }}}']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section style="padding: 4rem 0; background: linear-gradient(to bottom, rgba(79, 60, 154, 0.2), #000);">
            <div style="max-width: 900px; margin: 0 auto; padding: 0 2rem;">
                <?php if (!empty($s['title'])): ?>
                    <h2 style="text-align: center; color: #fff; font-size: 2.5rem; margin-bottom: 3rem; font-weight: 700;"><?php echo esc_html($s['title']); ?></h2>
                <?php endif; ?>
                
                <?php foreach ($s['faqs'] as $index => $faq): 
                    $id = 'faq_' . uniqid();
                    ?>
                    <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; overflow: hidden; margin-bottom: 1rem;">
                        <button onclick="document.getElementById('<?php echo $id; ?>').classList.toggle('active'); this.querySelector('.faq-icon').style.transform = document.getElementById('<?php echo $id; ?>').classList.contains('active') ? 'rotate(45deg)' : 'rotate(0)'" style="width: 100%; padding: 1.25rem; background: transparent; border: none; color: #fff; text-align: left; cursor: pointer; display: flex; justify-content: space-between; align-items: center; font-size: 1rem; font-weight: 500;" onmouseover="this.style.background='rgba(255,255,255,0.08)'" onmouseout="this.style.background='transparent'">
                            <span><?php echo esc_html($faq['question']); ?></span>
                            <span class="faq-icon" style="font-size: 1.5rem; color: #4f3c9a; transition: transform 0.3s; font-weight: 300;">+</span>
                        </button>
                        <div id="<?php echo $id; ?>" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease;">
                            <p style="padding: 0 1.25rem 1.25rem 1.25rem; color: rgba(255,255,255,0.8); line-height: 1.6; margin: 0;"><?php echo esc_html($faq['answer']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <style>.active { max-height: 500px !important; }</style>
        <?php
    }
}
