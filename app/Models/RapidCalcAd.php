<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RapidCalcAd extends Model {protected $table='rapidcalc_ads';protected $guarded=['id'];protected function casts(): array{return ['enabled'=>'boolean'];}}
