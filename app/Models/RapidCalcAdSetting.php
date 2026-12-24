<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RapidCalcAdSetting extends Model {protected $table='ad_settings';protected $guarded=['id'];protected function casts(): array{return ['enabled'=>'boolean','sponsorships_enabled'=>'boolean'];}}
