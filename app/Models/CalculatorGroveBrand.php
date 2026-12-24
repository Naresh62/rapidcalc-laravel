<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class CalculatorGroveBrand extends Model {
    protected $table='calculatorgrove_brands';
    protected $guarded=['id','revision'];
    protected function casts(): array{return ['enabled'=>'boolean'];}
    public function campaigns(){return $this->hasMany(CalculatorGroveCampaign::class,'brand_id');}
}
