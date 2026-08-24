import { Card, CardBody, ToggleControl, Button, Notice } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

const PLUGINS = [
	{ key: 'gravityforms', label: 'Gravity Forms' },
	{ key: 'wpforms', label: 'WPForms' },
	{ key: 'cf7', label: 'Contact Form 7' },
];

export default function FormsTab( { settings, env, save, saving } ) {
	const [ local, setLocal ] = useState( { ...settings.forms } );

	const activeCount = Object.values( env.form_plugins ).filter( Boolean ).length;

	return (
		<div className="cg-tab">
			<Card>
				<CardBody>
					<h2>{ __( 'Form plugin integrations', 'clickguardian' ) }</h2>
					<p className="cg-muted">
						{ __( 'When enabled, ClickGuardian tags submissions from these plugins as lead events so your dashboard can score lead quality.', 'clickguardian' ) }
					</p>

					{ activeCount === 0 && (
						<Notice status="info" isDismissible={ false }>
							{ __( 'No supported form plugins detected. Install Gravity Forms, WPForms, or Contact Form 7 to enable these hooks.', 'clickguardian' ) }
						</Notice>
					) }

					<div className="cg-form-list">
						{ PLUGINS.map( ( p ) => {
							const active = !! env.form_plugins[ p.key ];
							return (
								<div key={ p.key } className="cg-form-row">
									<div>
										<strong>{ p.label }</strong>
										<div className="cg-muted cg-small">
											{ active
												? __( 'Detected on this site.', 'clickguardian' )
												: __( 'Not installed.', 'clickguardian' ) }
										</div>
									</div>
									<ToggleControl
										disabled={ ! active }
										checked={ !! local[ p.key ] }
										onChange={ ( v ) =>
											setLocal( ( prev ) => ( { ...prev, [ p.key ]: v } ) )
										}
									/>
								</div>
							);
						} ) }
					</div>

					<div className="cg-actions">
						<Button variant="primary" onClick={ () => save( { forms: local } ) } disabled={ saving }>
							{ saving ? __( 'Saving…', 'clickguardian' ) : __( 'Save', 'clickguardian' ) }
						</Button>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}
