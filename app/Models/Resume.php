<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'template',
        'is_public',
        'content'
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'content' => 'array' 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper method to get header data
    public function getHeaderAttribute()
    {
        return $this->content['header'] ?? [];
    }

    // Helper method to get full name
    public function getFullNameAttribute()
    {
        return $this->content['header']['fullname'] ?? 'Untitled Resume';
    }

    // Helper method to get role
    public function getRoleAttribute()
    {
        return $this->content['header']['role'] ?? null;
    }
      
    /**
     * Get resume content as array
     */
    public function getContentArray(): array
    {
        $content = $this->content;
        
        if (is_string($content)) {
            $decoded = json_decode($content, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return is_array($content) ? $content : [];
    }
    
    /**
     * Get resume title/name
     */
    public function getResumeName(): string
    {
        $content = $this->getContentArray();
        return $content['header']['fullname'] ?? 'Untitled Resume';
    }
}