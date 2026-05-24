<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    //
  protected $fillable = [

'title',
'slug',
'description',
'featured_image',
'category_id',
'user_id',
'writer_name',
'publish_date',
'short_description'

];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
