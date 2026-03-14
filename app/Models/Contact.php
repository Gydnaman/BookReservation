<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $store_name
 * @property string $store_address
 * @property string $tel_no
 * @property string|null $email
 */
class Contact extends Model
{
    protected $table = 'contact';
}
