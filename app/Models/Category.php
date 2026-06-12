<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use HasFactory;

    public function parent_category()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id')
            ->withDefault([
                'name' => 'Not Found'
            ]);
    }

    public function child_category()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    public function getImagePathAttribute()
    {
        if ($this->image) {
            if ($this->image === 'https://images.unsplash.com/photo-1472851294608-062f824d29cc?w=800') {
                switch (strtolower($this->name)) {
                    case 'electronics':
                        return 'https://images.unsplash.com/photo-1468495244123-6c6c332eeece?w=800';
                    case 'fashion':
                        return 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800';
                    case 'home & kitchen':
                        return 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800';
                    case 'beauty':
                        return 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800';
                    case 'sports':
                        return 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800';
                }
            }
            if (strpos($this->image, 'http') === 0) {
                return $this->image;
            }
            return Storage::url($this->image);
        }

        return asset('Admin/assets/media/svg/files/blank-image.svg');

    }
}
