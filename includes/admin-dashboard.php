<?php
/**
 * Framework admin shell: Dashboard, Campaigns, Contributions and Configuration.
 *
 * @package DevDiggers Crowdfunding for WooCommerce
 * @version 1.0.0
 */

namespace DDWCCrowdFunding\Includes;

use DDWCCrowdFunding\Includes\Admin\DDWCCF_Admin_Functions;
use DDWCCrowdFunding\Helper\DDWCCF_Event_Helper;
use DDWCCrowdFunding\Templates\Admin\Configuration\DDWCCF_Framework_Configuration_Template;
use DDWCCrowdFunding\Templates\Admin\Dashboard\DDWCCF_Dashboard_Template;
use DevDiggers\Framework\Includes\DDFW_Assets;
use DevDiggers\Framework\Includes\DDFW_Plugin_Dashboard;
use DevDiggers\Framework\Includes\DDFW_SVG;

defined( 'ABSPATH' ) || exit();

if ( ! class_exists( 'DDWCCF_Admin_Dashboard' ) ) {
	/**
	 * Admin dashboard class.
	 */
	class DDWCCF_Admin_Dashboard {
		/**
		 * Pro product page.
		 */
		const UPGRADE_URL = 'https://devdiggers.com/product/woocommerce-crowdfunding/';

		/**
		 * Dashboard renderer.
		 *
		 * @var DDFW_Plugin_Dashboard
		 */
		private $dashboard;

		/**
		 * List screens.
		 *
		 * @var DDWCCF_Admin_Functions
		 */
		private $admin;

		/**
		 * Register pages.
		 *
		 * @param array $configuration Configuration.
		 */
		public function __construct( $configuration ) {
			$this->admin = new DDWCCF_Admin_Functions( $configuration );
			$settings    = new DDWCCF_Framework_Configuration_Template();
			$tabs        = [
				'general'       => [ __( 'General', 'devdiggers-crowdfunding-for-woocommerce' ), DDFW_SVG::get_svg_icon( 'general', true, [ 'size' => 18 ] ) ],
				'campaigns'     => [ __( 'Campaigns', 'devdiggers-crowdfunding-for-woocommerce' ), $this->icon( '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>' ) ],
				'contributions' => [ __( 'Contributions', 'devdiggers-crowdfunding-for-woocommerce' ), $this->icon( '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>' ) ],
				'withdrawals'   => [ __( 'Payouts & Fees', 'devdiggers-crowdfunding-for-woocommerce' ), $this->icon( '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>' ) ],
				'display'       => [ __( 'Display', 'devdiggers-crowdfunding-for-woocommerce' ), $this->icon( '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>' ) ],
				'emails'        => [ __( 'Emails', 'devdiggers-crowdfunding-for-woocommerce' ), $this->icon( '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>' ) ],
				'shortcodes'    => [ __( 'Shortcodes', 'devdiggers-crowdfunding-for-woocommerce' ), $this->icon( '<path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/>' ) ],
			];

			$config_tabs = [];
			foreach ( $tabs as $key => $tab ) {
				$config_tabs[ $key ] = [
					'label'    => $tab[0],
					'icon'     => $tab[1],
					'callback' => [ $settings, $key ],
				];
			}

			$this->dashboard = new DDFW_Plugin_Dashboard(
				[
					'page_title'              => __( 'Crowdfunding', 'devdiggers-crowdfunding-for-woocommerce' ),
					'menu_title'              => __( 'Crowdfunding', 'devdiggers-crowdfunding-for-woocommerce' ),
					'plugin_name'             => DDWCCF_Event_Helper::get_brand_icon() . ' ' . esc_html__( 'Crowdfunding', 'devdiggers-crowdfunding-for-woocommerce' ),
					'slug'                    => DDWCCF_DASHBOARD_PAGE,
					'capability'              => DDWCCF_Admin_Functions::get_capability(),
					'upgrade_url'             => self::UPGRADE_URL,
					'screen_options_callback' => [ $this, 'add_screen_options' ],
					'search'                  => [
						'placeholder' => esc_html__( 'Search campaigns, contributions and settings', 'devdiggers-crowdfunding-for-woocommerce' ),
						'index'       => [ $this, 'ddwccf_search_index' ],
						'callback'    => [ $this, 'ddwccf_search_find' ],
					],
					'menus'                   => [
						'dashboard'     => [
							'label'    => __( 'Dashboard', 'devdiggers-crowdfunding-for-woocommerce' ),
							'layout'   => 'full-width',
							'callback' => [ $this, 'get_dashboard_template' ],
						],
						'events'        => [
							'label'    => __( 'Campaigns', 'devdiggers-crowdfunding-for-woocommerce' ),
							'layout'   => 'full-width',
							'callback' => [ $this->admin, 'ddwccf_get_events_list' ],
						],
						'orders'        => [
							'label'    => __( 'Contributions', 'devdiggers-crowdfunding-for-woocommerce' ),
							'layout'   => 'full-width',
							'callback' => [ $this->admin, 'ddwccf_get_orders_list' ],
						],
						'configuration' => [
							'label'  => __( 'Configuration', 'devdiggers-crowdfunding-for-woocommerce' ),
							'layout' => 'sidebar',
							'tabs'   => $config_tabs,
						],
					],
				]
			);

			add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
			add_filter( 'admin_footer_text', [ $this, 'set_admin_footer_text' ], 99 );
		}

		/**
		 * What the header search matches in the browser: campaigns by status, and the actions that start something.
		 *
		 * @return array Items for the framework search.
		 */
		public function ddwccf_search_index() {
			$list  = admin_url( 'admin.php?page=' . DDWCCF_DASHBOARD_PAGE . '&menu=events' );
			$items = [
				[
					'title'    => __( 'Add a campaign', 'devdiggers-crowdfunding-for-woocommerce' ),
					'url'      => add_query_arg( 'action', 'add', $list ),
					'group'    => __( 'Actions', 'devdiggers-crowdfunding-for-woocommerce' ),
					'keywords' => __( 'new create start crowdfunding campaign fundraiser project', 'devdiggers-crowdfunding-for-woocommerce' ),
				],
			];
			$views = [
				'publish' => [ __( 'Live', 'devdiggers-crowdfunding-for-woocommerce' ), __( 'active running published', 'devdiggers-crowdfunding-for-woocommerce' ) ],
				'draft'   => [ __( 'Disabled', 'devdiggers-crowdfunding-for-woocommerce' ), __( 'draft off hidden', 'devdiggers-crowdfunding-for-woocommerce' ) ],
			];

			foreach ( $views as $view => $words ) {
				$items[] = [
					'title'    => $words[0],
					'url'      => add_query_arg( 'event_status', $view, $list ),
					'group'    => __( 'Campaign statuses', 'devdiggers-crowdfunding-for-woocommerce' ),
					'meta'     => __( 'Campaigns', 'devdiggers-crowdfunding-for-woocommerce' ),
					'keywords' => $words[1],
				];
			}

			return $items;
		}

		/**
		 * Live header search results: campaigns by name or ID, and contributions by order number, backer name or
		 * email, or campaign.
		 *
		 * @param string $term What was typed.
		 * @return array Groups for the framework search.
		 */
		public function ddwccf_search_find( $term ) {
			if ( ! current_user_can( DDWCCF_Admin_Functions::get_capability() ) && ! current_user_can( 'manage_options' ) ) {
				return [];
			}

			$limit    = \DevDiggers\Framework\Includes\DDFW_Search::LIMIT;
			$number   = absint( ltrim( $term, '#' ) );
			$statuses = [ 'publish', 'draft', 'pending', 'private' ];
			$ids      = ( new \WP_Query(
				[
					'post_type'      => 'product',
					'post_status'    => $statuses,
					's'              => $term,
					'posts_per_page' => $limit,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'orderby'        => 'date',
					'order'          => 'DESC',
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Campaigns are identified by this meta key.
					'meta_key'       => DDWCCF_Event_Helper::META_KEY,
				]
			) )->posts;

			if ( $number && in_array( get_post_status( $number ), $statuses, true ) && DDWCCF_Event_Helper::is_event( $number ) ) {
				array_unshift( $ids, $number );
			}

			$campaigns = [];

			foreach ( array_slice( array_unique( array_map( 'absint', $ids ) ), 0, $limit ) as $id ) {
				$data   = DDWCCF_Event_Helper::get_event_data( $id );
				$raised = html_entity_decode( wp_strip_all_tags( wc_price( $data['collected_amount'] ) ), ENT_QUOTES, 'UTF-8' );

				$campaigns[] = [
					'title' => get_the_title( $id ),
					'url'   => admin_url( 'admin.php?page=' . DDWCCF_DASHBOARD_PAGE . '&menu=events&action=edit&id=' . $id ),
					'meta'  => implode(
						' · ',
						[
							DDWCCF_Event_Helper::get_label( DDWCCF_Event_Helper::get_state( $id, $data ) ),
							(float) $data['target_amount'] > 0
								/* translators: 1: amount raised, 2: percent of the goal */
								? sprintf( __( '%1$s raised (%2$s%%)', 'devdiggers-crowdfunding-for-woocommerce' ), $raised, number_format_i18n( DDWCCF_Event_Helper::get_progress( $data ) ) )
								/* translators: %s: amount raised */
								: sprintf( __( '%s raised', 'devdiggers-crowdfunding-for-woocommerce' ), $raised ),
						]
					),
				];
			}

			return [
				[
					'label' => __( 'Campaigns', 'devdiggers-crowdfunding-for-woocommerce' ),
					'items' => $campaigns,
				],
				[
					'label' => __( 'Contributions', 'devdiggers-crowdfunding-for-woocommerce' ),
					'items' => $this->ddwccf_search_contributions( $term, $number, $limit ),
				],
			];
		}

		/**
		 * Contribution orders, newest first: the order with that number, then what WooCommerce's order search
		 * matches (backer name, email, address or campaign).
		 *
		 * @param string $term   What was typed.
		 * @param int    $number Order number in the term, or 0.
		 * @param int    $limit  Most results.
		 * @return array Items.
		 */
		protected function ddwccf_search_contributions( $term, $number, $limit ) {
			$args   = [
				'limit'      => $limit,
				'type'       => 'shop_order',
				'orderby'    => 'date',
				'order'      => 'DESC',
				'meta_query' => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Contribution orders are tagged with this meta.
					[
						'key'   => '_ddwccf_event_order',
						'value' => 'yes',
					],
				],
			];
			$orders = $number ? wc_get_orders( $args + [ 'post__in' => [ $number ] ] ) : [];

			// Text needs three characters: shorter terms match too many orders to be useful.
			if ( mb_strlen( $term ) >= 3 ) {
				if ( \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled() ) {
					$orders = array_merge( $orders, wc_get_orders( $args + [ 's' => $term ] ) );
				} else {
					// The posts store has no search argument: its order search returns every match, narrowed here.
					$ids    = \WC_Data_Store::load( 'order' )->search_orders( $term );
					$orders = $ids ? array_merge( $orders, wc_get_orders( $args + [ 'post__in' => array_map( 'absint', $ids ) ] ) ) : $orders;
				}
			}

			$items = [];

			foreach ( $orders as $order ) {
				if ( isset( $items[ $order->get_id() ] ) ) {
					continue;
				}

				$name                      = trim( $order->get_formatted_billing_full_name() );
				$items[ $order->get_id() ] = [
					'title' => '#' . $order->get_order_number() . ' ' . ( $name ? $name : __( 'Guest', 'devdiggers-crowdfunding-for-woocommerce' ) ),
					'url'   => $order->get_edit_order_url(),
					'meta'  => implode(
						' · ',
						array_filter(
							[
								implode( ', ', array_map( fn( $item ) => $item->get_name(), DDWCCF_Event_Helper::get_event_items( $order ) ) ),
								wc_get_order_status_name( $order->get_status() ),
								html_entity_decode( wp_strip_all_tags( wc_price( $order->get_total(), [ 'currency' => $order->get_currency() ] ) ), ENT_QUOTES, 'UTF-8' ),
								$order->get_date_created() ? $order->get_date_created()->date_i18n( get_option( 'date_format' ) ) : '',
							]
						)
					),
				];
			}

			return array_slice( array_values( $items ), 0, $limit );
		}

		/**
		 * Stroke icon for configuration tabs.
		 *
		 * @param string $path SVG inner markup.
		 * @return string
		 */
		private function icon( $path ) {
			return '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
		}

		/**
		 * Screenshot behind a Pro upgrade card, or '' until one is added to assets/images/pro/.
		 *
		 * @param string $name File name without extension.
		 * @return string
		 */
		public static function get_pro_image( $name ) {
			$file = 'assets/images/pro/' . $name . '.webp';

			return file_exists( DDWCCF_PLUGIN_FILE . $file ) ? DDWCCF_PLUGIN_URL . $file : '';
		}

		/**
		 * Dashboard menu.
		 *
		 * @return void
		 */
		public function get_dashboard_template() {
			new DDWCCF_Dashboard_Template();
		}

		/**
		 * Screen options for list menus.
		 *
		 * @return void
		 */
		public function add_screen_options() {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin routing.
			$menu = isset( $_GET['menu'] ) ? sanitize_key( wp_unslash( $_GET['menu'] ) ) : 'dashboard';

			if ( 'orders' === $menu ) {
				$this->admin->ddwccf_add_screen_options_in_orders_list();
			} elseif ( 'events' === $menu ) {
				$this->admin->ddwccf_add_screen_options_in_events_list();
			}
		}

		/**
		 * Plugin page assets.
		 *
		 * @return void
		 */
		public function enqueue_assets() {
			if ( ! $this->dashboard->is_a_plugin_page() ) {
				return;
			}

			wp_enqueue_style( 'ddwccf-admin-style', DDWCCF_PLUGIN_URL . 'assets/css/admin.css', [ DDFW_Assets::$framework_css_handle ], filemtime( DDWCCF_PLUGIN_FILE . 'assets/css/admin.css' ) );
			wp_enqueue_script( 'ddwccf-admin-script', DDWCCF_PLUGIN_URL . 'assets/js/admin.js', [ DDFW_Assets::$framework_js_handle ], filemtime( DDWCCF_PLUGIN_FILE . 'assets/js/admin.js' ), true );
			wp_localize_script(
				'ddwccf-admin-script',
				'ddwccfAdminObject',
				[
					'i18n' => [
						'copied' => __( 'Copied', 'devdiggers-crowdfunding-for-woocommerce' ),
					],
				]
			);

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin routing.
			if ( isset( $_GET['action'] ) && in_array( $_GET['action'], [ 'add', 'edit' ], true ) ) {
				wp_enqueue_media();
				wp_enqueue_editor();
			}
		}

		/**
		 * Review request in the admin footer of plugin pages.
		 *
		 * @param string $footer_text Footer text.
		 * @return string
		 */
		public function set_admin_footer_text( $footer_text ) {
			if ( ! $this->dashboard->is_a_plugin_page() ) {
				return $footer_text;
			}

			return sprintf(
				/* translators: 1: plugin name, 2: five-star rating link. */
				esc_html__( 'Thank you for using %1$s. If you like it, please leave us a %2$s rating. It means a lot to us!', 'devdiggers-crowdfunding-for-woocommerce' ),
				'<strong>' . esc_html__( 'DevDiggers Crowdfunding for WooCommerce', 'devdiggers-crowdfunding-for-woocommerce' ) . '</strong>',
				'<a href="https://wordpress.org/support/plugin/devdiggers-crowdfunding-for-woocommerce/reviews/#new-post" target="_blank" rel="noopener" aria-label="' . esc_attr__( 'five star', 'devdiggers-crowdfunding-for-woocommerce' ) . '"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 32" height="10" aria-hidden="true"><path d="M16 26.534L6.111 32 8 20.422l-8-8.2 11.056-1.688L16 0l4.944 10.534L32 12.223l-8 8.2L25.889 32zm40 0L46.111 32 48 20.422l-8-8.2 11.056-1.688L56 0l4.944 10.534L72 12.223l-8 8.2L65.889 32zm40 0L86.111 32 88 20.422l-8-8.2 11.056-1.688L96 0l4.944 10.534L112 12.223l-8 8.2L105.889 32zm40 0L126.111 32 128 20.422l-8-8.2 11.056-1.688L136 0l4.944 10.534L152 12.223l-8 8.2L145.889 32zm40 0L166.111 32 168 20.422l-8-8.2 11.056-1.688L176 0l4.944 10.534L192 12.223l-8 8.2L185.889 32z" fill="#F5A623" fill-rule="evenodd"/></svg></a>'
			);
		}
	}
}
