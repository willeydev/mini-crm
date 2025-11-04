<?php

return [
    'paths' => ['api/*', 'broadcasting/auth', '*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['http://localhost', 'http://127.0.0.1'],
    'allowed_headers' => ['*'],
    'supports_credentials' => true,
];
