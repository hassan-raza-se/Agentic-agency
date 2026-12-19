<?php
// Used only during ./setup.sh: lets the importer fetch media from the local ./media folder.
add_filter( 'http_request_host_is_external', '__return_true' );
add_filter( 'http_request_args', function ( $a ) { $a['reject_unsafe_urls'] = false; $a['timeout'] = 60; return $a; } );
