<?php

declare(strict_types=1);

namespace Asamaritan\Cookie;

class Cookie
{
    private string $name;
    private mixed $value = null;
    private int $expiry_date;
    private string $path = "/";
    private string $domain = "";
    private bool $secure = false;
    private bool $httponly = false;

    public function name(string $name)
    {
        $this->name = $name;
        return $this;
    }

    public function value(mixed $value)
    {
        $this->value = $value;
        return $this;
    }

    public function expires(int $seconds)
    {
        $this->expiry_date = time() + $seconds;
        return $this;
    }

    public function path(string $path)
    {
        $this->path = $path;
        return $this;
    }

    public function domain(string $domain)
    {
        $this->domain = $domain;
        return $this;
    }

    public function secure(bool $secure)
    {
        $this->secure = $secure;
        return $this;
    }

    public function httponly(bool $httponly)
    {
        $this->httponly = $httponly;
        return $this;
    }

    public function create(): bool
    {
        return setcookie(
            $this->name,
            $this->value,
            $this->expiry_date,
            $this->path,
            $this->domain,
            $this->secure,
            $this->httponly,
        );
    }

    public function get(string $name): mixed
    {
        return $_COOKIE[$name];
    }

    public function find(string $name): bool
    {
        return isset($_COOKIE[$name]);
    }

    public function remove(string $key): bool
    {
        $this->name = $key;
        $this->expiry_date = time() - 3600;

        unset($_COOKIE[$key]);

        return $this->create();
    }
}
