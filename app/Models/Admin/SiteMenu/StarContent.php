<?php

namespace App\Models\Admin\SiteMenu;

use Illuminate\Database\Eloquent\Model;

class StarContent extends Model
{
    protected $table = 'star_contents';
    
    protected $fillable = [
        'name',
        'youtube_link',
        'status',
        'order',
        'delete_reason'
    ];

    public function getThumbnailAttribute()
    {
        $link = $this->youtube_link;
        $video_id = '';

        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';

        if (preg_match($pattern, $link, $match)) {
            $video_id = $match[1];
        }

        if ($video_id) {
            return "https://img.youtube.com/vi/{$video_id}/hqdefault.jpg";
        }

        return 'https://via.placeholder.com/400x300?text=No+Thumbnail';
    }
}