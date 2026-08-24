import { __, sprintf } from '@wordpress/i18n';

export default function Header( { variant, version } ) {
	const { assetsUrl } = window.clickguardianAdmin;
	return (
		<header className="cg-header">
			<img src={ `${ assetsUrl }logo-full.svg` } alt="ClickGuardian" className="cg-logo" />
			<div className="cg-header-meta">
				<span className="cg-pill">{ variant === 'self-hosted' ? __( 'Pro', 'clickguardian' ) : __( 'Free', 'clickguardian' ) }</span>
				<span className="cg-version">{ sprintf( __( 'v%s', 'clickguardian' ), version ) }</span>
			</div>
		</header>
	);
}
