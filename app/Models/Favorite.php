<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo as RelationsBelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Favorite extends Model
{
        protected $guarded  = [];

        //  العلاقة مع المستخدم (User).
     
    public function user(): RelationsBelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * العلاقة مع الشقة (Apartment).
     */
    public function apartment(): RelationsBelongsTo
    {
        // تأكد من أن اسم المودل الخاص بالشقق هو Apartment
        return $this->belongsTo(Apartment::class);
    }
}
