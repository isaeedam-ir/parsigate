<?php
/**
 * Focused regression tests for IranDargah's order and terminal guards.
 *
 * @package ParsiGate
 */

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use ParsiGate\compatibility\IranDargahIntegration as Integration;
use ParsiGate\WC_Gateway;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState( false )]
final class IranDargahGuardTest extends TestCase {
	protected function setUp(): void {
		require_once __DIR__ . '/../Fixtures/IranDargahGuardFixture.php';
		require_once __DIR__ . '/../../inc/gateways/IranDargah.php';
		require_once __DIR__ . '/../../inc/compatibility/IranDargahIntegration.php';
		require_once __DIR__ . '/../../inc/WC_Gateway.php';
		if ( ! defined( 'DB_NAME' ) ) {
			define( 'DB_NAME', 'pg_guard_fixture' );
		}
		$GLOBALS['wpdb'] = new ParsiGateGuardDatabase();
		$GLOBALS['pg_guard_effective'] = [
			'sandbox_token'      => 'idg_test_fixture',
			'sandbox_secret_key' => 'fixture-secret',
			'api_token'          => 'idg_live_fixture',
			'signature_version'  => '2',
			'sandbox'            => 'yes',
		];
		$GLOBALS['wpdb']->raw = serialize( $GLOBALS['pg_guard_effective'] );
		$GLOBALS['pg_guard_cleaned'] = [];
		$GLOBALS['pg_guard_order'] = [
			'status'      => 'pending',
			'total'       => '100000',
			'currency'    => 'IRR',
			'method'      => 'irandargah',
			'customer'    => 7,
			'key'         => 'wc_order_guard_fixture',
			'transaction' => '',
			'paid'        => null,
			'meta'        => [ Integration::META => [ 'idempotency_key' => 'fixture-key-original' ] ],
		];
	}

	protected function tearDown(): void {
		Integration::unlock( 42 );
		unset( $GLOBALS['wpdb'], $GLOBALS['pg_guard_effective'], $GLOBALS['pg_guard_order'], $GLOBALS['pg_guard_cleaned'] );
	}

	private function gateway(): WC_Gateway {
		$gateway = new WC_Gateway();
		$gateway->id = 'irandargah';
		return $gateway;
	}

	private function params(): array {
		return Integration::credentials( $GLOBALS['pg_guard_effective'], 'sandbox' ) + [ 'amount' => 100000 ];
	}

	public static function credentialCases(): iterable {
		yield 'same' => [ 'same', true ];
		yield 'persisted-token' => [ 'sandbox_token', false ];
		yield 'persisted-secret' => [ 'sandbox_secret_key', false ];
		yield 'persisted-signature' => [ 'signature_version', false ];
		yield 'inactive-token' => [ 'api_token', true ];
		yield 'toggle' => [ 'sandbox', true ];
		yield 'effective-override' => [ 'effective', false ];
		yield 'request-override' => [ 'request', false ];
		yield 'deleted' => [ 'deleted', false ];
		yield 'malformed' => [ 'malformed', false ];
		yield 'db-error' => [ 'error', false ];
	}

	/** Directly exercise the actual private guard with separate option values. */
	#[DataProvider( 'credentialCases' )]
	public function test_terminal_freshness( string $change, bool $expected ): void {
		$db = $GLOBALS['wpdb'];
		$params = $this->params();
		$persisted = $GLOBALS['pg_guard_effective'];
		if ( isset( $persisted[ $change ] ) ) {
			$persisted[ $change ] = 'changed';
			$db->raw = serialize( $persisted );
		} elseif ( 'effective' === $change ) {
			$GLOBALS['pg_guard_effective']['sandbox_token'] = 'idg_test_override';
		} elseif ( 'request' === $change ) {
			$params['token'] = 'idg_test_override';
		} elseif ( 'deleted' === $change ) {
			$db->raw = null;
		} elseif ( 'malformed' === $change ) {
			$db->raw = 'not-an-array';
		} elseif ( 'error' === $change ) {
			$db->error = true;
		}
		$method = new ReflectionMethod( WC_Gateway::class, 'irandargah_credentials_match' );
		$this->assertSame( $expected, $method->invoke( $this->gateway(), $params ) );
		$this->assertSame( [ [ 'SELECT option_value FROM fixture_options WHERE option_name = %s', [ 'woocommerce_irandargah_settings' ] ] ], $db->queries );
	}

	public static function orderCases(): iterable {
		yield 'same' => [ 'same', true ];
		yield 'amount' => [ 'total', false ];
		yield 'method' => [ 'method', false ];
		yield 'status' => [ 'status', false ];
		yield 'attempt' => [ 'attempt', false ];
		yield 'object-only' => [ 'object', false ];
		yield 'lost-lock' => [ 'lock', false ];
	}

	/** A stored replacement attempt or changed order must not pass revalidation. */
	#[DataProvider( 'orderCases' )]
	public function test_create_state_guard( string $change, bool $expected ): void {
		$this->assertTrue( Integration::lock( 42 ) );
		$order = new WC_Order( 42 );
		$gateway = $this->gateway();
		$snapshot = new ReflectionMethod( WC_Gateway::class, 'irandargah_order_state' );
		$match = new ReflectionMethod( WC_Gateway::class, 'irandargah_create_state_matches' );
		$state = $snapshot->invoke( $gateway, $order );
		if ( 'attempt' === $change ) {
			$GLOBALS['pg_guard_order']['meta'][ Integration::META ]['idempotency_key'] = 'fixture-key-replacement';
		} elseif ( 'object' === $change ) {
			$order->state['total'] = '120000';
		} elseif ( 'lock' === $change ) {
			$GLOBALS['wpdb']->held = false;
		} elseif ( 'same' !== $change ) {
			$GLOBALS['pg_guard_order'][ $change ] = 'changed';
		}
		$this->assertSame( $expected, $match->invoke( $gateway, $order, $state, $this->params() ) );
		$this->assertSame( 'lock' === $change ? [] : [ 42 ], $GLOBALS['pg_guard_cleaned'] );
	}

	/** Direct completion without its verified context must not load an order. */
	public function test_missing_verify_context(): void {
		$method = new ReflectionMethod( WC_Gateway::class, 'irandargah_fresh_verified_order' );
		$this->assertNull( $method->invoke( $this->gateway(), new WC_Order( 42 ) ) );
		$this->assertSame( [], $GLOBALS['pg_guard_cleaned'] );
	}
}
