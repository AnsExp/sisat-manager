<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property int $company_id
 * @property Company $company
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'company_id'])]
class Workspace extends Model
{
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Summary of positions
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Position, Workspace>
     */
    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
