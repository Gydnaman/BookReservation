<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string $author
 * @property string $publisher
 * @property string $isbn
 * @property string|float $price
 * @property string $language
 * @property int $pages
 * @property string $edition
 * @property string $binding
 * @property string $description
 * @property string $product_url
 * @property string $image_url
 * @property string $notes
 * @property bool|int $is_recommended
 * @property float|string $rating
 * @property int $rating_count
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Book extends Model
{
    /**
     * Get the reviews for the book.
     */
    public function reviews()
    {
        return $this->hasMany(BookReview::class);
    }
}
