<?php

namespace App\Models\Traits;

use App\Services\CurrentOrganization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToOrganization
{
    protected static function bootBelongsToOrganization()
    {
        static::addGlobalScope('organization', function (Builder $builder) {
            $currentOrg = app(CurrentOrganization::class)->get();

            if ($currentOrg) {
                $builder->where('organization_id', $currentOrg->id);
            }
        });

        static::creating(function (Model $model) {
            if (empty($model->organization_id)) {
                $currentOrg = app(CurrentOrganization::class)->get();

                if ($currentOrg) {
                    $model->organization_id = $currentOrg->id;
                }
            }
        });
    }
}
