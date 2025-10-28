<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
	protected	$fillable	=	['titre','state','user_id']; //pour proteger les colonnes de la base de donnée des attaques sql
    
    public function user(): HasMany
    {
        return $this->hasMany(User::class);
    }
    //
}
