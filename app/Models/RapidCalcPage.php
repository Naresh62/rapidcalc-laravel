<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RapidCalcPage extends Model {
 protected $table = 'rapidcalc_pages';
 protected $guarded = ['id', 'slug', 'engine', 'category'];
 protected function casts(): array { return ['sections'=>'array','published'=>'boolean']; }
}
