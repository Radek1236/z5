<?php
    $link = mysqli_connect('x', 'x', 'x', 'x');
	
    if (!$link) {
		error_log('Błąd połączenia z bazą: ' . mysqli_connect_error());
		exit('Nie udało się połączyć z bazą.');
	}
?>