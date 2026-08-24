import { Card, CardBody, ToggleControl, CheckboxControl, TextareaControl, Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

export default function ExclusionsTab( { settings, env, save, saving } ) {
	const [ local, setLocal ] = useState( {
		exclude_admins: settings.exclude_admins,
		excluded_roles: [ ...settings.excluded_roles ],
		excluded_paths: settings.excluded_paths.join( '\n' ),
	} );

	const toggleRole = ( slug, checked ) =>
		setLocal( ( p ) => ( {
			...p,
			excluded_roles: checked
				? [ ...new Set( [ ...p.excluded_roles, slug ] ) ]
				: p.excluded_roles.filter( ( r ) => r !== slug ),
		} ) );

	const submit = () =>
		save( {
			exclude_admins: local.exclude_admins,
			excluded_roles: local.excluded_roles,
			excluded_paths: local.excluded_paths
				.split( '\n' )
				.map( ( s ) => s.trim() )
				.filter( Boolean ),
		} );

	return (
		<div className="cg-tab">
			<Card>
				<CardBody>
					<h2>{ __( 'Exclusions', 'clickguardian' ) }</h2>

					<ToggleControl
						label={ __( 'Don’t track logged-in administrators', 'clickguardian' ) }
						help={ __( 'Recommended. Keeps your own traffic out of fraud analysis.', 'clickguardian' ) }
						checked={ local.exclude_admins }
						onChange={ ( v ) => setLocal( ( p ) => ( { ...p, exclude_admins: v } ) ) }
					/>

					<h3>{ __( 'Exclude other user roles', 'clickguardian' ) }</h3>
					<div className="cg-role-grid">
						{ env.roles
							.filter( ( r ) => r.slug !== 'administrator' )
							.map( ( r ) => (
								<CheckboxControl
									key={ r.slug }
									label={ r.name }
									checked={ local.excluded_roles.includes( r.slug ) }
									onChange={ ( v ) => toggleRole( r.slug, v ) }
								/>
							) ) }
					</div>

					<TextareaControl
						label={ __( 'Exclude URL paths', 'clickguardian' ) }
						value={ local.excluded_paths }
						onChange={ ( v ) => setLocal( ( p ) => ( { ...p, excluded_paths: v } ) ) }
						rows={ 4 }
						help={ __( 'One path per line. Use * as a wildcard. Example: /thank-you, /checkout/*', 'clickguardian' ) }
					/>

					<div className="cg-actions">
						<Button variant="primary" onClick={ submit } disabled={ saving }>
							{ saving ? __( 'Saving…', 'clickguardian' ) : __( 'Save', 'clickguardian' ) }
						</Button>
					</div>
				</CardBody>
			</Card>
		</div>
	);
}
