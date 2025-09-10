<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'no_hp',
        'angkatan',
        'status',
        'pekerjaan',
        'foto'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeBekerja($query)
    {
        return $query->where('status', 'sudah bekerja');
    }

    public function scopeBelumBekerja($query)
    {
        return $query->where('status', 'belum bekerja');
    }

    public function scopeByAngkatan($query, $angkatan)
    {
        return $query->where('angkatan', $angkatan);
    }

    // Accessors
    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(public_path('images/alumni/' . $this->foto))) {
            return asset('images/alumni/' . $this->foto);
        }
        
        return asset('images/avatar/default.jpg');
    }
}
