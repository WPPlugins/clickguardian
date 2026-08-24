import { Card, CardBody, CardHeader, Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

function statusLabel( settings, projectIdValid ) {
	if ( ! settings.enabled ) return { label: __( 'Paused', 'clickguardian' ), tone: 'warning' };
	if ( ! projectIdValid ) return { label: __( 'Misconfigured', 'clickguardian' ), tone: 'danger' };
	return { label: __( 'Active', 'clickguardian' ), tone: 'success' };
}

export default function StatusCard( { settings, env, projectIdValid } ) {
	const status = statusLabel( settings, projectIdValid );
	const dashboardUrl = projectIdValid
		? `${ env.dashboard_url }/projects/${ settings.project_id }`
		: env.dashboard_url;

	const lastTested = settings.last_tested_at
		? new Date( settings.last_tested_at * 1000 ).toLocaleString()
		: __( 'Never', 'clickguardian' );

	return (
		<Card className="cg-status-card">
			<CardHeader>
				<strong>{ __( 'Status', 'clickguardian' ) }</strong>
				<span className={ `cg-status-dot cg-tone-${ status.tone }` }>{ status.label }</span>
			</CardHeader>
			<CardBody>
				<dl className="cg-meta-list">
					<dt>{ __( 'Last tested', 'clickguardian' ) }</dt>
					<dd>{ lastTested } { settings.last_test_success ? '✓' : '' }</dd>
					<dt>{ __( 'Plugin', 'clickguardian' ) }</dt>
					<dd>{ env.plugin_version } ({ env.variant })</dd>
					<dt>{ __( 'WordPress', 'clickguardian' ) }</dt>
					<dd>{ env.wp_version }</dd>
					<dt>{ __( 'PHP', 'clickguardian' ) }</dt>
					<dd>{ env.php_version }</dd>
				</dl>
				<Button
					variant="primary"
					href={ dashboardUrl }
					target="_blank"
					rel="noopener noreferrer"
					className="cg-dashboard-btn"
				>
					{ __( 'View data in ClickGuardian →', 'clickguardian' ) }
				</Button>
			</CardBody>
		</Card>
	);
}
