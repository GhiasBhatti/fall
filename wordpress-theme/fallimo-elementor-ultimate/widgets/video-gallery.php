<?php
if (!defined('ABSPATH')) exit;

class Fallimo_Video_Gallery extends \Elementor\Widget_Base {
    
    public function get_name() { return 'fallimo_video_gallery'; }
    public function get_title() { return 'Video Gallery (5 Virtual Tours)'; }
    public function get_icon() { return 'eicon-youtube'; }
    public function get_categories() { return ['fallimo']; }
    
    protected function register_controls() {
        $this->start_controls_section('content_section', ['label' => 'Content']);
        $this->add_control('title', ['label' => 'Section Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Virtual Fleet Tours']);
        $this->add_control('subtitle', ['label' => 'Subtitle', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'See inside our luxury vehicles before you book - watch our exclusive virtual tours.']);
        
        $this->add_control('videos', ['label' => 'Videos', 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => [
            ['name' => 'title', 'label' => 'Video Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '12 Passenger Mercedes Party Bus'],
            ['name' => 'youtube_id', 'label' => 'YouTube ID', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'qe5vPK1lUXc']
        ], 'default' => [
            ['title' => '12 Passenger Mercedes Party Bus', 'youtube_id' => 'qe5vPK1lUXc'],
            ['title' => '15 Passenger Mercedes Party Bus', 'youtube_id' => 'Gq18oFTIpaQ'],
            ['title' => '24 Passenger Party Bus with Pole', 'youtube_id' => 'gu5Kqvp_TgQ'],
            ['title' => '28 Passenger Party Bus with 2 Poles', 'youtube_id' => '_1o7EeH7tmc'],
            ['title' => '30 Passenger Executive Party Bus', 'youtube_id' => '_55KCIIuPNw']
        ], 'title_field' => '{{{ title }}}']);
        $this->end_controls_section();
    }
    
    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section style="padding: 4rem 0; background: #fff;">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
                <div style="text-align: center; margin-bottom: 3rem;">
                    <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;"><?php echo esc_html($s['title']); ?></h2>
                    <p style="font-size: 1.125rem; color: #666; max-width: 700px; margin: 0 auto;"><?php echo esc_html($s['subtitle']); ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
                    <?php foreach ($s['videos'] as $v): ?>
                        <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
                                <iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" src="https://www.youtube.com/embed/<?php echo esc_attr($v['youtube_id']); ?>" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h3 style="padding: 1rem; font-size: 0.95rem; margin: 0; text-align: center; font-weight: 600;"><?php echo esc_html($v['title']); ?></h3>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
