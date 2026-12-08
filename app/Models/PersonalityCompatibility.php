<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalityCompatibility extends Model
{
    protected $table = 'personality_compatibility';

    protected $fillable = [
        'type_code',
        'partner_type_code',
        'compatibility_level',
        'compatibility_note',
    ];

    public function personalityType(): BelongsTo
    {
        return $this->belongsTo(PersonalityType::class, 'type_code', 'type_code');
    }

    public function partnerType(): BelongsTo
    {
        return $this->belongsTo(PersonalityType::class, 'partner_type_code', 'type_code');
    }
}
