<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RapidCalcAdSetting extends Model {protected $table='rapidcalc_ad_settings';protected $guarded=['id'];protected function casts(): array{return ['enabled'=>'boolean'];}}
