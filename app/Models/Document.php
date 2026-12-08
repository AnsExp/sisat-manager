<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $documentable_type
 * @property int $documentable_id
 * @property string $key
 * @property string $filename
 * @property string $filepath
 * @property string $sha256
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['key', 'filename', 'filepath', 'sha256'])]
class Document extends Model
{
    public function documentable()
    {
        return $this->morphTo();
    }
}
