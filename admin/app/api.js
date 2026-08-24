const { restUrl, nonce } = window.clickguardianAdmin;

async function request( path, { method = 'GET', body } = {} ) {
	const res = await fetch( `${ restUrl }${ path }`, {
		method,
		headers: {
			'Content-Type': 'application/json',
			'X-WP-Nonce': nonce,
		},
		body: body ? JSON.stringify( body ) : undefined,
	} );
	const data = await res.json().catch( () => ( {} ) );
	if ( ! res.ok ) {
		throw new Error( data.message || `HTTP ${ res.status }` );
	}
	return data;
}

export const api = {
	getSettings: () => request( '/settings' ),
	saveSettings: ( patch ) => request( '/settings', { method: 'POST', body: patch } ),
	testProjectId: ( projectId ) =>
		request( '/test', { method: 'POST', body: { project_id: projectId } } ),
	getEnvironment: () => request( '/environment' ),
};
