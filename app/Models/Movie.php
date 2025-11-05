<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Showtime;


class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'poster',
        'genre',
        'language',
        'duration',
        'trailer_link',
        'synopsis',
        'release_date',
        'rating_average',
        'status',
    ];

    protected $casts = [ //casts là một phương thức trong Laravel để chuyển đổi kiểu dữ liệu của các cột trong database
        'release_date' => 'date',
        'rating_average' => 'decimal:2',
    ];
    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}