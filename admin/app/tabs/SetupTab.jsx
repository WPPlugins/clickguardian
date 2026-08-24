import { useState } from '@wordpress/element';
import {
	Card, CardBody, TextControl, SelectControl, Button, Notice, Flex, FlexItem, Tooltip,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { api } from '../api';

const PROJECT_ID_REGEX = /^proj_[a-zA-Z0-9]{8,16}$/;

export default function SetupTab( { settings, save, saving } ) {
	const [ projectId, setProjectId ] = useState( settings.project_id );
	const [ region, setRegion ] = useState( settings.region );
	const [ testing, setTesting ] = useState( false );
	const [ testResult, setTestResult ] = useState( null );

	const valid = projectId === '' || PROJECT_ID_REGEX.test( projectId );
	const dirty = projectId !== settings.project_id || region !== settings.region;

	const runTest = async () => {
		setTesting( true );
		setTestResult( null );
		try {
			const res = await api.testProjectId( projectId );
			setTestResult( res.ok
				? { status: 'success', message: __( 'Connection confirmed. Tracker will report to this project.', 'clickguardian' ) }
				: { status: 'error', message: __( 'Ingest accepted the request but the project ID was not recognised. Check your dashboard.', 'clickguardian' ) }
			);
		} catch ( err ) {
			setTestResult( { status: 'error', message: err.message } );
		} finally {
			setTesting( false );
		}
	};

	return (
		<div className="cg-tab">
			<Card>
				<CardBody>
					<h2>{ __( 'Connect your project', 'clickguardian' ) }</h2>
					<p className="cg-muted">
						{ __( 'Paste the Project ID from your ClickGuardian dashboard. It looks like ', 'clickguardian' ) }
						<code>proj_abc123xyz789</code>.
					</p>
					<TextControl
						label={ __( 'Project ID', 'clickguardian' ) }
						value={ projectId }
						onChange={ setProjectId }
						placeholder="proj_..."
						help={ ! valid ? __( 'Expected format: proj_ followed by 8–16 alphanumeric characters.', 'clickguardian' ) : '' }
						className={ ! valid ? 'cg-input-invalid' : '' }
					/>

					<SelectControl
						label={ __( 'Ingest region', 'clickguardian' ) }
						value={ region }
						onChange={ setRegion }
						options={ [
							{ label: __( 'Auto (recommended)', 'clickguardian' ), value: 'auto' },
							{ label: 'EU', value: 'eu' },
							{ label: 'US', value: 'us' },
							{ label: __( 'Global', 'clickguardian' ), value: 'global' },
						] }
						help={ __( 'Choose the closest region for lowest tracking latency.', 'clickguardian' ) }
					/>

					<Flex className="cg-actions" justify="flex-start" gap={ 3 }>
						<FlexItem>
							<Button
								variant="primary"
								disabled={ ! dirty || ! valid || saving }
								onClick={ () => save( { project_id: projectId, region } ) }
							>
								{ saving ? __( 'Saving…', 'clickguardian' ) : __( 'Save', 'clickguardian' ) }
							</Button>
						</FlexItem>
						<FlexItem>
							<Button
								variant="secondary"
								disabled={ ! PROJECT_ID_REGEX.test( projectId ) || testing }
								onClick={ runTest }
							>
								{ testing ? __( 'Testing…', 'clickguardian' ) : __( 'Test connection', 'clickguardian' ) }
							</Button>
						</FlexItem>
						<FlexItem>
							<Tooltip text={ __( 'Coming soon: connect your ClickGuardian account and pick a project from a dropdown.', 'clickguardian' ) }>
								<span className="cg-tooltip-wrap">
									<Button variant="tertiary" disabled>
										{ __( 'Connect with ClickGuardian', 'clickguardian' ) }
									</Button>
									<span className="cg-pill cg-pill-muted">{ __( 'Coming soon', 'clickguardian' ) }</span>
								</span>
							</Tooltip>
						</FlexItem>
					</Flex>

					{ testResult && (
						<div className="cg-test-result">
							<Notice status={ testResult.status } isDismissible={ false }>
								{ testResult.message }
							</Notice>
						</div>
					) }
				</CardBody>
			</Card>
		</div>
	);
}
