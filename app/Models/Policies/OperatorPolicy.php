<?php

declare(strict_types=1);

namespace Modules\Waste\Models\Policies;

use Modules\User\Models\Policies\UserBasePolicy;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Policies\Concerns\DeniesRestoreAndForceDelete;
use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredFilamentAbilities;
use Modules\Xot\Models\Policies\Concerns\RequiresOperationalPermissions;

class OperatorPolicy extends UserBasePolicy
{
    use DeniesRestoreAndForceDelete;
    use DeniesUndeclaredFilamentAbilities;
    use RequiresOperationalPermissions;

    public function viewAny(UserContract $user): bool
    {
        return $user->hasPermissionTo('operator.viewAny');
    }

    public function view(UserContract $user): bool
    {
        return $user->hasPermissionTo('operator.view');
    }

    public function create(UserContract $user): bool
    {
        return $user->hasPermissionTo('operator.create');
    }

    public function update(UserContract $user): bool
    {
        return $user->hasPermissionTo('operator.update');
    }

    public function delete(UserContract $user): bool
    {
        return $user->hasPermissionTo('operator.delete');
    }
}
