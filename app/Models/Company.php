<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $ciiu_id
 * @property CIIU $ciiu
 * @property string $name
 * @property string $slug
 * @property string $ruc
 * @property string $address
 * @property string $email
 * @property Workspace[] $workspace
 * @property Employee[] $employees
 * @property SisatResult[] $sisatResults
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'slug', 'ciiu_id', 'ruc', 'address', 'email'])]
class Company extends Model
{
    /**
     * Summary of workspaces
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Workspace, Company>
     */
    public function workspaces()
    {
        return $this->hasMany(Workspace::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function ciiu()
    {
        return $this->belongsTo(CIIU::class);
    }

    public function sisatResults()
    {
        return $this->hasMany(SisatResult::class);
    }
}
