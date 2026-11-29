<?php

use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

dataset('access-scenarios', [
    'guest' => [null],
    'read' => ['read'],
    'write' => ['write'],
]);

dataset('read-with-secondary-right-scenarios', [
    'read+write' => ['write'],
]);

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function actingAsRight(?string $right): ?User
{
    if ($right === null) {
        Auth::logout();

        return null;
    }

    $user = User::query()->create([
        'name' => 'Test '.$right,
        'email' => $right.'-'.Str::random(8).'@example.test',
        'rights' => [$right],
    ]);

    test()->actingAs($user);

    return $user;
}

function actingAsReadWithSecondaryRight(string $secondaryRight): User
{
    $user = User::query()->create([
        'name' => 'Test read+'.$secondaryRight,
        'email' => 'read-'.$secondaryRight.'-'.Str::random(8).'@example.test',
        'rights' => ['read', $secondaryRight],
    ]);

    test()->actingAs($user);

    return $user;
}

function createLocationFixture(array $attributes = []): Location
{
    return Location::query()->create(array_merge([
        'short' => Str::upper(Str::random(4)),
        'name' => 'Location-'.Str::random(6),
        'city' => 'Test City',
        'description' => 'Fixture location for feature tests',
    ], $attributes));
}
