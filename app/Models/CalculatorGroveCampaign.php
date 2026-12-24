<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
final class CalculatorGroveCampaign extends Model {
    protected $table='calculatorgrove_campaigns';
    protected $guarded=['id','revision'];
    protected function casts(): array{return ['enabled'=>'boolean','placements'=>'array'];}
    public function brand(){return $this->belongsTo(CalculatorGroveBrand::class,'brand_id');}
}
