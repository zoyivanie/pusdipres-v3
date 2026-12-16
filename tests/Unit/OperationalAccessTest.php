<?php

namespace Tests\Unit;

use App\Support\OperationalAccess;
use PHPUnit\Framework\TestCase;

class OperationalAccessTest extends TestCase
{
    public function test_role_boundaries_and_explicit_permissions(): void
    {
        $actor = new class {
            public $role;
            public $granted;
            public function hasRole($role, $guard) { return $guard === 'web' && $role === $this->role; }
            public function can($name) { return $this->granted; }
        };
        $study = 'layanan-publik.permintaan-studi.update-status';
        $rights = 'role-management.access-rights.update';
        $technical = 'role-management.list-menu.index';
        foreach ([
            ['Superadmin', $study, true, true],
            ['Superadmin', $study, false, false],
            ['Superadmin', $rights, true, true],
            ['Superadmin', $technical, true, false],
            ['Developer', $technical, false, false],
            ['Developer', $technical, true, true],
            ['Developer', $rights, true, false],
            ['Developer', $study, true, false],
            ['Admin', $rights, true, false],
            ['Admin', 'master.list-users.update', true, false],
            ['Operator', $study, true, true],
            ['Operator', $study, false, false],
        ] as [$role, $name, $granted, $expected]) {
            $actor->role = $role;
            $actor->granted = $granted;
            self::assertSame($expected, OperationalAccess::permits($actor, $name), $role.' '.$name);
        }
    }

    public function test_revision_detects_changes_but_ignores_order(): void
    {
        $old = OperationalAccess::revision([2, 1], [75, 19]);
        self::assertSame($old, OperationalAccess::revision([1, 2], [19, 75]));
        self::assertNotSame($old, OperationalAccess::revision([1], [19, 75]));
        self::assertNotSame($old, OperationalAccess::revision([1, 2], [19]));
    }
}
