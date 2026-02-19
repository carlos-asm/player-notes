<?php

namespace Tests\Feature;

use App\Models\User;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PlayerRepositoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure users can be fetched by numeric role identifier.
     */
    public function test_get_all_by_role_id_returns_only_matching_users(): void
    {
        // seed the roles so we know the ids and names
        $this->seed(RoleSeeder::class);

        $admin   = Role::where('name', 'admin')->first();
        $support = Role::where('name', 'support')->first();
        $player = Role::where('name', 'player')->first();

        // create a handful of users and assign various roles
        $adminUser   = User::factory()->create();
        $adminUser->assignRole($admin);

        $supportUser = User::factory()->create();
        $supportUser->assignRole($support);

        $playerUser = User::factory()->create();
        $playerUser->assignRole($player);

        $repository = app(PlayerRepositoryInterface::class);

        // fetching by player id should only return the player user
        $result = $repository->getAllByRole(roleId: $player->id);

        $this->assertCount(1, $result);
        $this->assertTrue($result->first()->is($playerUser));

        // paginated variant still works and contains the same single model
        $paginated = $repository->getAllByRole(roleId: $player->id, paginate: true, perPage: 5);
        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $paginated);
        $this->assertCount(1, $paginated->items());
        $this->assertTrue($paginated->items()[0]->is($playerUser));
    }
}
