<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['user_id', 'guest_name', 'guest_email', 'session_id', 'status', 'last_message_at'];

    protected $casts = ['last_message_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class)->orderBy('created_at');
    }

    public function latestMessage()
    {
        return $this->hasOne(ChatMessage::class)->latestOfMany();
    }

    public function unreadAdminCount()
    {
        return $this->messages()->where('sender', 'user')->where('is_read', false)->count();
    }

    public function getDisplayNameAttribute()
    {
        if ($this->user_id) {
            return $this->user->name ?? 'Khách';
        }
        return $this->guest_name ?: 'Khách vãng lai';
    }
}
