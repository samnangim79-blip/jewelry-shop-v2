<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Restricts queries to the currently-authenticated user's company.
 * Super admins (no company_id) skip the scope entirely.
 */
class CompanyScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();
        if (! $user) {
            return;
        }
        if ($user->user_type === 'super_admin' && empty($user->company_id)) {
            return;
        }
        if ($user->company_id) {
            $table = $model->getTable();
            $builder->where(function (Builder $w) use ($table, $user) {
                $w->where($table . '.company_id', $user->company_id)
                  ->orWhereNull($table . '.company_id');
            });
        }
    }
}
