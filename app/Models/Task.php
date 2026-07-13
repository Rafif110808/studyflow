<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
        'deadline',
        'status',
    ];

    protected $appends = ['deadline_warning'];

    public function getDeadlineWarningAttribute()
    {
        if (!$this->deadline) return null;

        $deadline = Carbon::parse($this->deadline)->startOfDay();
        $now = Carbon::now()->startOfDay();
        $days = $now->diffInDays($deadline, false);

        if ($days < 0) {
            return ['text' => 'Terlambat ' . abs($days) . ' hari', 'type' => 'overdue'];
        } elseif ($days == 0) {
            return ['text' => 'Hari ini', 'type' => 'today'];
        } elseif ($days <= 3) {
            return ['text' => $days . ' hari lagi', 'type' => 'soon'];
        } else {
            return ['text' => $days . ' hari lagi', 'type' => 'safe'];
        }
    }
}
