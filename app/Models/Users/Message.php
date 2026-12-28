<?php

namespace App\Models\Users;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    protected $fillable=['value','is_read','read_date','user_id','role','subject'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $dispatchesEvents = [
        'created' => \App\Events\MessageCreate::class,
    ];
    protected function fireCustomModelEvent($event, $method)
    {
        if (! isset($this->dispatchesEvents[$event])) {
            return;
        }
        $result = static::$dispatcher->$method(new $this->dispatchesEvents[$event]($this));
        if (! is_null($result)) {
            return $result;
        }
    }
}
