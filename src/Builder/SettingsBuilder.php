<?php

declare(strict_types=1);

namespace LesDatabase\Builder;

use NoDiscard;
use SensitiveParameter;

final class SettingsBuilder
{
    /** @var array<string, mixed> */
    private array $settings = [];

    #[NoDiscard]
    public function withDriver(string $driver): self
    {
        return $this->withOption('driver', $driver);
    }

    #[NoDiscard]
    public function withHost(#[SensitiveParameter] string $host): self
    {
        return $this->withOption('host', $host);
    }

    #[NoDiscard]
    public function withUser(#[SensitiveParameter] string $user): self
    {
        return $this->withOption('user', $user);
    }

    #[NoDiscard]
    public function withPassword(#[SensitiveParameter] string $password): self
    {
        return $this->withOption('password', $password);
    }

    #[NoDiscard]
    public function withCharset(string $charset): self
    {
        return $this->withOption('charset', $charset);
    }

    #[NoDiscard]
    public function withOption(string $key, #[SensitiveParameter] mixed $value): self
    {
        $clone = clone $this;
        $clone->settings[$key] = $value;

        return $clone;
    }

    /**
     * @return array<string, mixed>
     */
    #[NoDiscard]
    public function build(): array
    {
        return $this->settings;
    }
}
