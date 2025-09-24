<?php
function app_rest_headers_allowed_cors_headers( $allow_headers ) {
    return array(
        'Origin',
        'Content-Type',
        'X-Auth-Token',
        'Accept',
        'Authorization',
        'X-Request-With',
        'Access-Control-Request-Method',
        'Access-Control-Request-Headers',
    );
}
add_filter( 'rest_allowed_cors_headers', 'app_rest_headers_allowed_cors_headers' );

function app_rest_headers_pre_serve_request( $value ) {
    header( 'Access-Control-Allow-Origin: *', true );
 
    return $value;
}
add_filter( 'rest_pre_serve_request', 'app_rest_headers_pre_serve_request', 11 );
