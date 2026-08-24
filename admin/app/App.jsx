import { useEffect, useState } from '@wordpress/element';
import { TabPanel, Notice, Spinner } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { api } from './api';
import SetupTab from './tabs/SetupTab';
import TrackingTab from './tabs/TrackingTab';
import ExclusionsTab from './tabs/ExclusionsTab';
import FormsTab from './tabs/FormsTab';
import StatusCard from './components/StatusCard';
import Header from './components/Header';

const PROJECT_ID_REGEX = /^proj_[a-zA-Z0-9]{8,16}$/;

export default function App() {
	const [ settings, setSettings ] = useState( null );
	const [ env, setEnv ] = useState( null );
	const [ notice, setNotice ] = useState( null );
	const [ saving, setSaving ] = useState( false );

	useEffect( () => {
		Promise.all( [ api.getSettings(), api.getEnvironment() ] )
			.then( ( [ s, e ] ) => {
				setSettings( s );
				setEnv( e );
			} )
			.catch( ( err ) => setNotice( { status: 'error', message: err.message } ) );
	}, [] );

	const save = async ( patch ) => {
		setSaving( true );
		setNotice( null );
		try {
			const next = await api.saveSettings( patch );
			setSettings( next );
			setNotice( { status: 'success', message: __( 'Settings saved.', 'clickguardian' ) } );
		} catch ( err ) {
			setNotice( { status: 'error', message: err.message } );
		} finally {
			setSaving( false );
		}
	};

	if ( ! settings || ! env ) {
		return (
			<div className="cg-loading">
				<Spinner />
			</div>
		);
	}

	const projectIdValid = PROJECT_ID_REGEX.test( settings.project_id );

	const tabs = [
		{ name: 'setup', title: __( 'Setup', 'clickguardian' ), component: SetupTab },
		{ name: 'tracking', title: __( 'Tracking', 'clickguardian' ), component: TrackingTab },
		{ name: 'exclusions', title: __( 'Exclusions', 'clickguardian' ), component: ExclusionsTab },
		{ name: 'forms', title: __( 'Forms', 'clickguardian' ), component: FormsTab },
	];

	return (
		<div className="cg-app">
			<Header variant={ env.variant } version={ env.plugin_version } />
			{ notice && (
				<Notice status={ notice.status } onRemove={ () => setNotice( null ) }>
					{ notice.message }
				</Notice>
			) }
			<div className="cg-layout">
				<div className="cg-main">
					<TabPanel
						className="cg-tabs"
						activeClass="is-active"
						tabs={ tabs }
					>
						{ ( tab ) => {
							const Tab = tab.component;
							return (
								<Tab
									settings={ settings }
									env={ env }
									save={ save }
									saving={ saving }
								/>
							);
						} }
					</TabPanel>
				</div>
				<aside className="cg-sidebar">
					<StatusCard
						settings={ settings }
						env={ env }
						projectIdValid={ projectIdValid }
					/>
				</aside>
			</div>
		</div>
	);
}
