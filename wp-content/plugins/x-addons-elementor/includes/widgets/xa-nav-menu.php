<?php
/**
 * Widget Class.
 *
 * @since 1.0.0
 */
class xaddons_nav_menu_widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'xa-nav-menu';
    }

    public function get_title() {
        return __( 'XA: Navigation Menu', 'x-addons-elementor' );
    }

    public function get_icon() {
        return 'eicon-menu-bar';
    }

    public function get_keywords() {
        return [ 'xaddons', 'menu', 'navigation' ];
    }

    public function get_categories() {
        return [ 'x-addons-elementor' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'xaddons_menu_section',
            [
                'label' => __( 'Navigation Menu', 'x-addons-elementor' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Get menu options
        $menu_options = $this->get_menu_options();
        
        $this->add_control(
            'menu_id',
            [
                'label' => __( 'Select Menu', 'x-addons-elementor' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $menu_options,
                'default' => '',
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
    }

    public function get_menu_options() {
        $menus = wp_get_nav_menus();
        $menu_options = [ '' => __( 'Select a Menu', 'x-addons-elementor' ) ];

        foreach ( $menus as $menu ) {
            $menu_options[$menu->term_id] = $menu->name;
        }

        return $menu_options;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $menu_id = $settings['menu_id'];

        if ( $menu_id ) {
            wp_nav_menu([
                'menu' => $menu_id,
                'container' => 'div',
                'container_class' => 'xa-navigation-menu',
                'menu_class' => 'nav pw-menu-item-widget ', // Added menu class
            ]);
        } else {
            echo '<p>' . esc_html__( 'Please select a navigation menu.', 'x-addons-elementor' ) . '</p>';
        }
    }
}
