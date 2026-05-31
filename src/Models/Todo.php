<?php

declare(strict_types=1);

namespace Herkobi\Todo\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $title
 * @property bool $done
 */
final class Todo extends Model
{
    use HasUuids;

    protected $fillable = ['title', 'done'];

    protected function casts(): array
    {
        return [
            'done' => 'boolean',
        ];
    }
}
