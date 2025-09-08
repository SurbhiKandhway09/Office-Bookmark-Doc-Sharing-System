<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'name' ,'url','language','team','is_private','document','description'
    ];

    /**
     * Created one-to-many relationship.
     *
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
