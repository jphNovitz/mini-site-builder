<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ReservedSlugsTest extends TestCase
{
    // Every first route segment (Route::getRoutes()) and every public/ directory must be
    // listed in config('cards.reserved'), otherwise a card could shadow them.
    public function test_every_route_and_public_directory_is_reserved(): void
    {
        $reserved = config('cards.reserved', []);

        // First segment of each route URI: "admin/carte/{businessCard}" → "admin".
        // The home route ("/") and fully dynamic routes ("{slug}") have no fixed segment.
        $routeSegments = collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => explode('/', trim($route->uri(), '/'))[0])
            ->reject(fn ($segment) => $segment === '' || str_starts_with($segment, '{'));

        // Only directories: files have an extension (favicon.ico) and a slug never contains a dot.
        $publicDirectories = collect(File::directories(public_path()))
            ->map(fn ($path) => basename($path));

        $missing = $routeSegments->merge($publicDirectories)
            ->unique()
            ->reject(fn ($segment) => in_array($segment, $reserved, true))
            ->values()
            ->all();

        $this->assertSame([], $missing, 'Add these to config/cards.php "reserved": '.implode(', ', $missing));
    }
}
