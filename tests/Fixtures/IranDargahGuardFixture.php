<?php
/**
 * Minimal WordPress/WooCommerce boundary for isolated guard tests.
 * Loaded only inside the separate PHPUnit process, never by plugin runtime.
 *
 * @package ParsiGate
 */

namespace ParsiGate {
	class WooCommerce {
		public static function get_gateway_option( $id ) {
			return 'irandargah' === $id ? $GLOBALS['pg_guard_effective'] : [];
		}
	}

	function maybe_unserialize( $value ) {
		$result = @unserialize( $value, [ 'allowed_classes' => false ] );
		return false === $result ? $value : $result;
	}

	function clean_post_cache( $id ) {
		$GLOBALS['pg_guard_cleaned'][] = $id;
	}
}

namespace ParsiGate\compatibility {
	function add_action( ...$args ) {
		// The integration registers a hook when its file is loaded.
	}

	function register_shutdown_function( ...$args ) {
		// Explicit tearDown releases the synthetic lock before restoring globals.
	}
}

namespace {
	class WC_Payment_Gateway {}

	/** Simulate independent authoritative DB and cached option values. */
	final class ParsiGateGuardDatabase {
		public $options = 'fixture_options';
		public $prefix = 'fixture_';
		public $last_error = '';
		public $raw;
		public $error = false;
		public $held = false;
		public $queries = [];

		public function prepare( $query, ...$args ) {
			return [ $query, $args ];
		}

		public function get_var( $prepared ) {
			$this->queries[] = $prepared;
			[ $query, $args ] = $prepared;
			$this->last_error = '';
			switch ( $query ) {
				case 'SELECT option_value FROM fixture_options WHERE option_name = %s':
					if ( [ 'woocommerce_irandargah_settings' ] !== $args ) {
						throw new \LogicException( 'Unexpected option query.' );
					}
					$this->last_error = $this->error ? 'fixture failure' : '';
					return $this->error ? null : $this->raw;
				case 'SELECT GET_LOCK(%s, %d)':
					$this->held = true;
					return '1';
				case 'SELECT IS_USED_LOCK(%s) = CONNECTION_ID()':
					return $this->held ? '1' : '0';
				case 'SELECT RELEASE_LOCK(%s)':
					$this->held = false;
					return '1';
			}
			throw new \LogicException( 'Unexpected query.' );
		}
	}

	/** Read a separate stored snapshot when a new order is constructed. */
	class WC_Order {
		public $state;
		private $id;

		public function __construct( $id ) {
			$this->id = $id;
			$this->state = $GLOBALS['pg_guard_order'];
		}
		public function get_id() { return $this->id; }
		public function read_meta_data( $force = false ) {}
		public function get_status( $context = 'view' ) { return $this->state['status']; }
		public function get_total( $context = 'view' ) { return $this->state['total']; }
		public function get_currency( $context = 'view' ) { return $this->state['currency']; }
		public function get_payment_method( $context = 'view' ) { return $this->state['method']; }
		public function get_customer_id( $context = 'view' ) { return $this->state['customer']; }
		public function get_order_key( $context = 'view' ) { return $this->state['key']; }
		public function get_transaction_id( $context = 'view' ) { return $this->state['transaction']; }
		public function get_date_paid( $context = 'view' ) { return $this->state['paid']; }
		public function get_meta( $key, $single = true, $context = 'view' ) { return $this->state['meta'][ $key ] ?? ''; }
		public function needs_payment() { return 'pending' === $this->state['status']; }
		public function is_paid() { return 'processing' === $this->state['status']; }
	}
}
