<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
	protected	$fillable	=	['titre','state','user_id']; //pour proteger les colonnes de la base de donnée des attaques sql
    
    // Une tâche appartient à un utilisateur via la clé étrangère 'user_id'
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    //
}
