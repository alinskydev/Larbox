<?php

namespace Modules\User\Tests\Helpers\Role;

use App\Testing\Unit\TestCase;
use Modules\User\Helpers\RoleHelper;
use Modules\User\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;

class RoleHelperTest extends TestCase
{
    public static function accessCases(): array
    {
        return [
            'admin, admin route' => [1, ['admin.a'], [], 'admin.a', true],
            'admin, excluded company route' => [1, ['admin.a'], [], 'company.user.role.available-routes', false],
            'admin, route without area' => [1, ['admin.a'], [], 'common.system', false],
            'director, company route' => [3, ['company.a'], [], 'company.a', true],
            'director, admin route' => [3, ['admin.a'], [], 'admin.a', false],
            'director, excluded company route' => [3, ['company.a'], [], 'company.user.role.available-routes', true],
            'director, route not in role' => [3, ['company.a'], [], 'company.b', false],
            'employee, route of employee and director' => [5, ['company.a'], ['company.a'], 'company.a', true],
            'employee, director has no route' => [5, ['company.a'], ['company.b'], 'company.a', false],
            'employee, employee has no route' => [5, ['company.b'], ['company.a'], 'company.a', false],
        ];
    }

    #[DataProvider('accessCases')]
    public function test_can_access_route(
        int $userId,
        array $userRoutes,
        array $directorRoutes,
        string $route,
        bool $expected,
    ): void {
        $user = User::query()->findOrFail($userId);
        $user->allRoleRoutes = $userRoutes;

        if ($directorRoutes) {
            $user->company->director->allRoleRoutes = $directorRoutes;
        }

        $result = RoleHelper::canAccessRoute($user, $route);

        $this->assertSame($expected, $result);
    }
}
