<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CalculatorGrovePost extends Model {
    protected $table='calculatorgrove_posts';
    protected $guarded=['id','slug'];
    protected function casts(): array {return ['published'=>'boolean','published_at'=>'datetime','reviewed_at'=>'datetime'];}
    public function publicUrl(): string {return rtrim(url('/blog/'.$this->slug),'/').'/';}
    public function calculator(){return $this->belongsTo(RapidCalcPage::class,'related_calculator_id');}
}
