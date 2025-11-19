<?php

namespace App\Models;

use App\Enums\IntegrationType;
use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    protected $fillable = ["token", "type", "user_id"];
    public function getType(): IntegrationType
    {
        return IntegrationType::from($this->type);
    }
}
