function myLoadHeader() {
	$(document).ready(function () {
		$('#myHeader').load("header.php");

		const data = new FormData();
		data.append('guest_id', document.body.dataset.guestId);
		data.append('screen_resolution', `${screen.width}x${screen.height}`);
		data.append('window_resolution', `${window.innerWidth}x${window.innerHeight}`);
		data.append('color_depth', screen.colorDepth);
		data.append('cookies_enabled', navigator.cookieEnabled ? 1 : 0);
		data.append('language', navigator.language);

		const javaEnabled =
			typeof navigator.javaEnabled === 'function'
				? Number(navigator.javaEnabled())
				: '';
		data.append('java_enabled', javaEnabled);

		// $('#list').DataTable();

		// const table = $('#list').DataTable({
		// 	order: [[0, 'desc']]
		// });

		fetch(window.location.href, {
			method: 'POST',
			body: data
		})
			// .then(response => response.json())
			// .then(res => {
			// 	if (res.status === 'OK' && table) {
			// 		table.row.add(res.data).draw(false);
			// 	}
			// });
		const urlParams = new URLSearchParams(window.location.search);
		if (urlParams.has('uploaded')) {
			setTimeout(function () {
				$('video, audio').each(function () {
					const media = this;
					const source = $(media).find('source');
					
					// Sprawdza, czy medium NIE jest załadowane (brak danych lub błąd)
					if (source.length && (media.readyState === 0 || media.error !== null)) {
						const cleanUrl = source.attr('src').split('?')[0];
						source.attr('src', cleanUrl + '?v=' + Date.now());
						media.load(); // Ponowne załadowanie odtwarzacza
					}
				});
			}, 1000); // Odświeża odtwarzacze po 1 s

			urlParams.delete('uploaded');
			const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
			window.history.replaceState({}, '', newUrl);
		}
	});
}

function setupCreateDirectoryDialog() {
    const modalElement = document.getElementById('createDialog');
    const openButton = document.getElementById('openCreateDialog');
    const nameInput = document.getElementById('directoryName');

    if (!modalElement || !openButton || !nameInput || !window.bootstrap) return;

    const modal = new bootstrap.Modal(modalElement);

    openButton.addEventListener('click', () => {
        modal.show();
    });

    modalElement.addEventListener('shown.bs.modal', () => {
        nameInput.focus();
    });
}

document.addEventListener('DOMContentLoaded', setupCreateDirectoryDialog);

function startUpload(form) {
	document.getElementById('uploadOverlay').classList.remove('d-none');
    form.submit();
}