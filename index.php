<?php

declare(strict_types=1);

require __DIR__ . "/vendor/autoload.php";

use Asamaritan\Cookie\Cookie;

$cookie = new Cookie();

$cookie
    ->name("user")
    ->value("token-string")
    ->expires(3600)
    ->path("/")
    ->domain("")
    ->secure(false)
    ->httponly(true)
    ->create();

$user_session = $cookie->find("user-session");

if ($user_session) {
    echo "true";
    $remove = $cookie->remove("user-session");
    if ($remove) {
        echo "True but removed now";
    }
} else {
    echo "Removed";
}
