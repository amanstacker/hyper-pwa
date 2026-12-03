<?php

if (!defined('ABSPATH')) exit;

class HYPWA_Compatibility_Settings {

    public static function render() {

        HYPWA_Settings::render('checkbox', [
            'id'            => 'hypwa_comp_one_signal_text_field',
            'name'          => 'hypwa_options[comp_one_signal]',
            'value'         => HYPWA_Options::get('comp_one_signal', '0'),            
            'label'         => esc_html__('OneSignal', 'hyper-pwa'),
            'desc'          => sprintf(
                esc_html__('Integrates Hyper PWA with OneSignal push notifications for reliable message delivery. %s', 'hyper-pwa'),
                '<a href="https://hyperpwa.com/knowledge-base/how-to-configure-onesignal-compatibility-in-hyper-pwa/" target="_blank" rel="noopener noreferrer" class="hypwa-doc-link">' . esc_html__('Learn more', 'hyper-pwa') . ' <span class="dashicons dashicons-external"></span></a>'
            ),
        ]);

        HYPWA_Settings::render('checkbox', [
            'id'            => 'hypwa_comp_webpushr_text_field',
            'name'          => 'hypwa_options[comp_webpushr]',
            'value'         => HYPWA_Options::get('comp_webpushr', '0'),            
            'label'         => esc_html__('Webpushr', 'hyper-pwa'),
            'desc'          => esc_html__('Connects Hyper PWA with Webpushr to support instant web push notifications.', 'hyper-pwa'),
        ]);

        HYPWA_Settings::render('checkbox', [
            'id'            => 'hypwa_comp_gravitec_text_field',
            'name'          => 'hypwa_options[comp_gravitec]',
            'value'         => HYPWA_Options::get('comp_gravitec', '0'),            
            'label'         => esc_html__('Gravitec', 'hyper-pwa'),
            'desc'          => esc_html__('Provides integration with Gravitec push service for automated and personalized notifications.', 'hyper-pwa'),
        ]); 

        if ( defined( 'HYPWAP_VERSION' ) ) {
            /**
             * Render Premium compatibility toggles registered by Hyper PWA Premium.
             */
            do_action( 'hypwa_compatibility_settings_premium' );
        } else {
            $pro_compat_plugins = (array) apply_filters( 'hypwa_compatibility_pro_card_plugins', [
                esc_html__('Better Messages', 'hyper-pwa'),
                esc_html__('BuddyPress', 'hyper-pwa'),
                esc_html__('Airlift', 'hyper-pwa'),
                esc_html__('WP Rocket', 'hyper-pwa'),
                esc_html__('LiteSpeed Cache', 'hyper-pwa'),
                esc_html__('Autoptimize', 'hyper-pwa'),
                esc_html__('WP Fastest Cache', 'hyper-pwa'),
                esc_html__('W3 Total Cache', 'hyper-pwa'),
                esc_html__('WP Super Cache', 'hyper-pwa'),
            ] );
            ?>
            <div class="hypwa-comp-pro-card">
                <div class="hypwa-comp-pro-header">
                    <div class="hypwa-comp-pro-title-wrap">
                        <span class="dashicons dashicons-admin-plugins hypwa-comp-pro-icon"></span>
                        <div>
                            <div class="hypwa-comp-pro-title">
                                <strong><?php esc_html_e('Premium Plugin Compatibilities', 'hyper-pwa'); ?></strong>
                                <span class="hypwa-premium-badge"><?php esc_html_e('Premium', 'hyper-pwa'); ?></span>
                            </div>
                            <p class="hypwa-comp-pro-desc">
                                <?php esc_html_e('Automatically detect and keep your caching, optimization, and community plugins working smoothly alongside your PWA:', 'hyper-pwa'); ?>
                            </p>
                        </div>
                    </div>
                    <a href="https://hyperpwa.com/premium/" target="_blank" rel="noopener noreferrer" class="hypwa-comp-pro-btn">
                        <span class="dashicons dashicons-star-filled"></span>
                        <?php esc_html_e('Upgrade to Premium', 'hyper-pwa'); ?>
                    </a>
                </div>
                <div class="hypwa-comp-pro-pills">
                    <?php foreach ( $pro_compat_plugins as $plugin_label ) : ?>
                        <span class="hypwa-comp-pro-pill">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php echo esc_html( $plugin_label ); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                <p class="hypwa-comp-pro-note">
                    <?php esc_html_e('Once Premium is active, only plugins installed and active on your site are shown here automatically.', 'hyper-pwa'); ?>
                </p>
            </div>
            <?php
        }

    }

}