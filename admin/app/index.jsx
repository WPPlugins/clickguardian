import { createRoot, StrictMode } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import App from './App';
import './styles.css';

const mount = document.getElementById( 'clickguardian-admin-root' );
if ( mount ) {
	createRoot( mount ).render(
		<StrictMode>
			<App />
		</StrictMode>
	);
}
