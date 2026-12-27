import { Card, CardBody, ToggleControl, Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

export default function TrackingTab( { settings, save, saving } ) {
	const [ local, setLocal ] = useState( {
		enabled: settings.enabled,
		lead_detection: settings.lead_detection,
		debug: settings.debug,
		features: { ...settings.features },
	} );

	const set = ( key, value ) => setLocal( ( p ) => ( { ...p, [ key ]: value } ) );
	const setFeature = ( key, value ) =>
		setLocal( ( p ) => ( { ...p, features: { ...p.features, [ key ]: value } } ) );

	return (
		<div className="cg-tab">
			<Card>
				<CardBody>
					<h2>{ __( 'Tracking', 'clickguardian' ) }</h2>
					<ToggleControl
						label={ __( 'Enable tracking', 'clickguardian' ) }
						help={ __( 'Master switch. When off, no tracker is injected into your site.', 'clickguardian' ) }
						checked={ local.enabled }
						onChange={ ( v ) => set( 'enabled', v ) }
					/>
					<ToggleControl
						label={ __( 'Lead / form signal detection (beta)', 'clickguardian' ) }
						help={ __( 'Beta feature, off by default. Looks at how forms are filled in to spot bot patterns (paste-only fills, honeypots). What visitors type is not collected, and card, bank and password fields are ignored. To use it, ask ClickGuardian support to turn it on for your site as well.', 'clickguardian' ) }
						checked={ local.lead_detection }
						onChange={ ( v ) => set( 'lead_detection', v ) }
					/>
					<ToggleControl
						label={ __( 'Debug mode', 'clickguardian' ) }
						help={ __( 'Logs tracker activity to the browser console. Leave off in production.', 'clickguardian' ) }
						checked={ local.debug }
						onChange={ ( v ) => set( 'debug', v ) }
					/>

					<h3>{ __( 'Signal categories', 'clickguardian' ) }</h3>
					<p className="cg-muted">
						{ __( 'Disable individual signal categories only if you have a specific reason. All enabled is the recommended default for fraud detection accuracy.', 'clickguardian' ) }
					</p>
					<ToggleControl
						label={ __( 'Mouse / click signals', 'clickguardian' ) }
						checked={ !! local.features.mouse }
						onChange={ ( v ) => setFeature( 'mouse', v ) }
					/>
					<ToggleControl
						label={ __( 'Keyboard signals', 'clickguardian' ) }
						checked={ !! local.features.keyboard }
						onChange={ ( v ) => setFeature( 'keyboard', v ) }
					/>
					<ToggleControl
						label={ __( 'Form interaction signals', 'clickguardian' ) }
						checked={ !! local.features.forms }
						onChange={ ( v ) => setFeature( 'forms', v ) }
					/>
					<ToggleControl
						label={ __( 'Technical / device signals', 'clickguardian' ) }
						checked={ !! local.features.technical }
						onChange={ ( v ) => setFeature( 'technical', v ) }
					/>

					<div className="cg-actions">
						<Button variant="primary" onClick={ () => save( local ) } disabled={ saving }>
							{ saving ? __( 'Saving…', 'clickguardian' ) : __( 'Save', 'clickguardian' ) }
						</Button>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}
