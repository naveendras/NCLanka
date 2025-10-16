<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AttributeValue;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'address',
        'email',
        'mobile',
        'mobile_2',
        'nic',
        'gender',
        'hometown',
        'photo',
        'remark',
    ];
    public function hometownValue()
    {
        return $this->belongsTo(AttributeValue::class, 'hometown', 'id');
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
