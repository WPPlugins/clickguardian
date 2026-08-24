<?php
/**
 * Hooks into popular WP form plugins to fire lead events through CGTracker.
 *
 * @package ClickGuardian
 */

defined( 'ABSPATH' ) || exit;

class Clickguardian_Forms {

	public function boot(): void {
		$settings = Clickguardian_Settings::get();
		if ( ! $settings['enabled'] || ! $settings['lead_detection'] ) {
			return;
		}

		if ( ! empty( $settings['forms']['gravityforms'] ) ) {
			add_action( 'gform_after_submission', [ $this, 'gravity_forms_submit' ], 10, 2 );
		}
		if ( ! empty( $settings['forms']['wpforms'] ) ) {
			add_action( 'wpforms_process_complete', [ $this, 'wpforms_submit' ], 10, 4 );
		}
		if ( ! empty( $settings['forms']['cf7'] ) ) {
			add_action( 'wpcf7_mail_sent', [ $this, 'cf7_submit' ] );
		}
	}

	public function gravity_forms_submit( $entry, $form ): void {
		$this->emit_lead( [
			'source'  => 'gravityforms',
			'form_id' => isset( $form['id'] ) ? (string) $form['id'] : '',
			'entry_id'=> isset( $entry['id'] ) ? (string) $entry['id'] : '',
		] );
	}

	public function wpforms_submit( $fields, $entry, $form_data, $entry_id ): void {
		$this->emit_lead( [
			'source'  => 'wpforms',
			'form_id' => isset( $form_data['id'] ) ? (string) $form_data['id'] : '',
			'entry_id'=> (string) $entry_id,
		] );
	}

	public function cf7_submit( $contact_form ): void {
		$this->emit_lead( [
			'source'  => 'cf7',
			'form_id' => method_exists( $contact_form, 'id' ) ? (string) $contact_form->id() : '',
			'entry_id'=> '',
		] );
	}

	private function emit_lead( array $payload ): void {
		$payload = wp_json_encode( $payload );
		if ( ! $payload ) {
			return;
		}
		// Attached to the tracker handle so it only prints when tracking is
		// active on this request. Runs at window load: track.js is async and
		// only creates the window.cgTracker instance on DOMContentLoaded, but
		// async scripts in the initial HTML always execute before load fires.
		$js = sprintf(
			'window.addEventListener("load",function(){var t=window.cgTracker;if(t&&typeof t.trackLead==="function"){try{t.trackLead(%s);}catch(e){}}});',
			$payload
		);
		wp_add_inline_script( Clickguardian_Tracker::HANDLE, $js, 'after' );
	}
}
