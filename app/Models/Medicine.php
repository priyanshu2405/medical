<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'brand',
        'generic',
        'manufacturer',
        'pack',
        'mrp',
        'ptr',
        'ptc',
        'available',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'mrp' => 'float',
            'ptr' => 'float',
            'ptc' => 'float',
            'available' => 'boolean',
        ];
    }

    /**
     * Format as the tuple expected by resources/views/store.blade.php.
     */
    public function toStoreRow(): array
    {
        return [
            $this->brand,
            $this->generic,
            $this->manufacturer,
            $this->pack,
            (float) $this->mrp,
            (float) $this->ptr,
            (float) $this->ptc,
            (bool) $this->available,
            $this->category ?: 'General',
        ];
    }
}
