<?php

if (!defined('ABSPATH')) {
    exit;
}

final class Malak_Core_Fleet_Dashboard {

    public static function boot() {
        add_action('admin_menu', array(__CLASS__, 'register_page'));
    }

    public static function register_page() {
        add_submenu_page(
            'malak-core',
            'Enterprise Fleet Dashboard',
            'Fleet Dashboard',
            'manage_options',
            'malak-core-fleet-dashboard',
            array(__CLASS__, 'render')
        );
    }

    private static function count_vehicles_by_status($status = '') {
        $args = array(
            'post_type'      => 'vehicle',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'fields'         => 'ids'
        );

        if ($status !== '') {
            $args['meta_query'] = array(
                array(
                    'key'     => 'vehicle_status',
                    'value'   => $status,
                    'compare' => '='
                )
            );
        }

        $query = new WP_Query($args);

        return (int) $query->found_posts;
    }

    private static function count_expiring($meta_key, $days = 30) {
        $today = current_time('Y-m-d');
        $limit = wp_date(
            'Y-m-d',
            strtotime('+' . absint($days) . ' days', current_time('timestamp'))
        );

        $query = new WP_Query(array(
            'post_type'      => 'vehicle',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'fields'         => 'ids',
            'meta_query'     => array(
                array(
                    'key'     => $meta_key,
                    'value'   => array($today, $limit),
                    'compare' => 'BETWEEN',
                    'type'    => 'DATE'
                )
            )
        ));

        return (int) $query->found_posts;
    }

    private static function sum_meta($post_type, $meta_key) {
        $query = new WP_Query(array(
            'post_type'      => $post_type,
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'fields'         => 'ids'
        ));

        $total = 0;

        foreach ($query->posts as $post_id) {
            $value = get_post_meta($post_id, $meta_key, true);
            $value = (float) preg_replace('/[^0-9.]/', '', (string) $value);
            $total += $value;
        }

        return $total;
    }

    public static function render() {
        if (!current_user_can('manage_options')) {
            wp_die(
                esc_html__(
                    'You do not have permission to access this page.',
                    'malak-core'
                )
            );
        }

        $total_vehicles      = self::count_vehicles_by_status();
        $available_vehicles  = self::count_vehicles_by_status('Available');
        $rented_vehicles     = self::count_vehicles_by_status('Rented Out');
        $maintenance         = self::count_vehicles_by_status('Maintenance');
        $reserved            = self::count_vehicles_by_status('Reserved');

        $insurance_expiring  = self::count_expiring('insurance_expiry_date', 30);
        $licence_expiring    = self::count_expiring('licence_expiry_date', 30);
        $roadworthy_expiring = self::count_expiring('roadworthy_expiry_date', 30);
        $service_due         = self::count_expiring('next_service_date', 30);

        $fuel_cost           = self::sum_meta('fuel_log', 'fuel_cost');
        $maintenance_cost    = self::sum_meta('maintenance', 'maintenance_cost');

        $utilization = $total_vehicles > 0
            ? round((($rented_vehicles + $reserved) / $total_vehicles) * 100)
            : 0;
        ?>

        <div class="wrap malak-enterprise-fleet-dashboard">

            <div class="malak-enterprise-header">
                <div>
                    <p class="malak-enterprise-eyebrow">
                        Malak Enterprise RMS
                    </p>

                    <h1>Enterprise Fleet Dashboard</h1>

                    <p>
                        Fleet readiness, compliance, utilization and operating costs.
                    </p>
                </div>

                <div class="malak-enterprise-actions">
                    <a
                        href="<?php echo esc_url(
                            admin_url('post-new.php?post_type=vehicle')
                        ); ?>"
                        class="button button-primary"
                    >
                        + Add Vehicle
                    </a>

                    <a
                        href="<?php echo esc_url(
                            admin_url('post-new.php?post_type=fuel_log')
                        ); ?>"
                        class="button"
                    >
                        + Log Fuel
                    </a>

                    <a
                        href="<?php echo esc_url(
                            admin_url('post-new.php?post_type=maintenance')
                        ); ?>"
                        class="button"
                    >
                        + Record Maintenance
                    </a>
                </div>
            </div>

            <div class="malak-enterprise-grid">

                <div class="malak-enterprise-card dark">
                    <span>Total Vehicles</span>
                    <strong><?php echo esc_html($total_vehicles); ?></strong>
                    <p>All fleet records</p>
                </div>

                <div class="malak-enterprise-card success">
                    <span>Available</span>
                    <strong><?php echo esc_html($available_vehicles); ?></strong>
                    <p>Ready for rental</p>
                </div>

                <div class="malak-enterprise-card blue">
                    <span>Rented Out</span>
                    <strong><?php echo esc_html($rented_vehicles); ?></strong>
                    <p>Currently on rent</p>
                </div>

                <div class="malak-enterprise-card warning">
                    <span>Reserved</span>
                    <strong><?php echo esc_html($reserved); ?></strong>
                    <p>Reserved vehicles</p>
                </div>

                <div class="malak-enterprise-card danger">
                    <span>Maintenance</span>
                    <strong><?php echo esc_html($maintenance); ?></strong>
                    <p>Unavailable vehicles</p>
                </div>

                <div class="malak-enterprise-card gold">
                    <span>Fleet Utilization</span>
                    <strong><?php echo esc_html($utilization); ?>%</strong>
                    <p>Rented plus reserved</p>
                </div>

                <div class="malak-enterprise-card warning">
                    <span>Service Due</span>
                    <strong><?php echo esc_html($service_due); ?></strong>
                    <p>Within 30 days</p>
                </div>

                <div class="malak-enterprise-card warning">
                    <span>Insurance Expiring</span>
                    <strong><?php echo esc_html($insurance_expiring); ?></strong>
                    <p>Within 30 days</p>
                </div>

                <div class="malak-enterprise-card warning">
                    <span>Licence Expiring</span>
                    <strong><?php echo esc_html($licence_expiring); ?></strong>
                    <p>Within 30 days</p>
                </div>

                <div class="malak-enterprise-card warning">
                    <span>Roadworthy Expiring</span>
                    <strong><?php echo esc_html($roadworthy_expiring); ?></strong>
                    <p>Within 30 days</p>
                </div>

                <div class="malak-enterprise-card gold">
                    <span>Fuel Cost</span>
                    <strong>
                        N$<?php echo esc_html(number_format($fuel_cost, 2)); ?>
                    </strong>
                    <p>Total recorded fuel spend</p>
                </div>

                <div class="malak-enterprise-card gold">
                    <span>Maintenance Cost</span>
                    <strong>
                        N$<?php echo esc_html(number_format($maintenance_cost, 2)); ?>
                    </strong>
                    <p>Total recorded maintenance</p>
                </div>

            </div>

        </div>

        <style>
            .malak-enterprise-fleet-dashboard{
                padding-bottom:40px;
            }

            .malak-enterprise-header{
                background:linear-gradient(135deg,#082B63,#061b3f);
                color:#fff;
                padding:34px;
                border-radius:22px;
                display:flex;
                justify-content:space-between;
                align-items:center;
                gap:24px;
                box-shadow:0 18px 40px rgba(0,0,0,.16);
                margin-bottom:30px;
            }

            .malak-enterprise-header h1{
                color:#fff;
                margin:4px 0 10px;
                font-size:34px;
                font-weight:900;
            }

            .malak-enterprise-header p{
                color:#dbe7ff;
                margin:0;
            }

            .malak-enterprise-eyebrow{
                color:#D4AF37 !important;
                text-transform:uppercase;
                font-size:12px;
                font-weight:900;
                letter-spacing:.09em;
            }

            .malak-enterprise-actions{
                display:flex;
                flex-wrap:wrap;
                gap:10px;
            }

            .malak-enterprise-grid{
                display:grid;
                grid-template-columns:repeat(auto-fit,minmax(210px,1fr));
                gap:20px;
            }

            .malak-enterprise-card{
                background:#fff;
                padding:25px;
                border-radius:18px;
                border-top:5px solid #D4AF37;
                box-shadow:0 10px 25px rgba(0,0,0,.08);
            }

            .malak-enterprise-card span{
                display:block;
                color:#667085;
                font-size:12px;
                font-weight:900;
                text-transform:uppercase;
                letter-spacing:.07em;
            }

            .malak-enterprise-card strong{
                display:block;
                margin:12px 0 6px;
                color:#082B63;
                font-size:34px;
                font-weight:900;
            }

            .malak-enterprise-card p{
                margin:0;
                color:#667085;
                font-weight:600;
            }

            .malak-enterprise-card.dark{
                border-top-color:#082B63;
            }

            .malak-enterprise-card.success{
                border-top-color:#087a35;
            }

            .malak-enterprise-card.blue{
                border-top-color:#0d6efd;
            }

            .malak-enterprise-card.warning,
            .malak-enterprise-card.gold{
                border-top-color:#D4AF37;
            }

            .malak-enterprise-card.danger{
                border-top-color:#b42318;
            }

            @media(max-width:900px){
                .malak-enterprise-header{
                    flex-direction:column;
                    align-items:flex-start;
                }
            }
        </style>

        <?php
    }
}