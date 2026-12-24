<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RapidCalcGuide extends Model {
 protected $table='guides';protected $guarded=['id','slug'];
 protected function casts(): array {return ['published'=>'boolean','sections'=>'array','sources'=>'array','published_at'=>'datetime','reviewed_at'=>'datetime'];}
 public function publicUrl(): string {return rtrim(url('/guides/'.$this->slug),'/').'/';}
 public function calculator(){return $this->belongsTo(RapidCalcPage::class,'related_calculator_id');}
}
