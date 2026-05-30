<?php

namespace App\Providers;

use App\Adapters\InMemoryCardDefinitionProvider;
use App\Adapters\InMemoryMatchRepository;
use Illuminate\Support\ServiceProvider;
use OnePieceTCG\GameEngine\Application\Ports\MatchRepository;
use OnePieceTCG\GameEngine\Domain\Ports\CardDefinitionProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CardDefinitionProvider::class, InMemoryCardDefinitionProvider::class);
        $this->app->singleton(MatchRepository::class, InMemoryMatchRepository::class);
    }

    public function boot(): void {}
}
