<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ProductSamgri extends Model
{
    use HasFactory;
    protected $table = 'product_samgri';
    protected $fillable = [
        'name',
        'created_by',
        'updated_by',
        'status',
    ];
    protected $casts = [
        'status' => 'string',
    ];
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}