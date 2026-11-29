<?php
// Merge these into config/cors.php (already published in fresh Laravel installs)
return [
    "paths" => ["api/*", "login", "logout", "sanctum/csrf-cookie"],
    "allowed_methods" => ["*"],
    "allowed_origins" => [env("FRONTEND_URL", "http://localhost:5173")],
    "allowed_origins_patterns" => [],
    "allowed_headers" => ["*"],
    "exposed_headers" => [],
    "max_age" => 0,
    "supports_credentials" => true,
];
