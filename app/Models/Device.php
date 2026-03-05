<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
     protected $fillable = [
        'student_id',
        'device_token',
        'last_used_at',
        'revoked_at',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
    
}
