<?php
namespace App\Support;
use Illuminate\Support\Facades\DB;
final class CalculatorGroveActivity {
    public static function record(string $action,string $type,?int $id=null): void {
        if(!auth()->id())return;
        $actor=(int)auth()->id();
        $switch=CalculatorGroveImpersonation::marker(request());
        if($switch && (int)($switch['target_id']??0)===$actor){
            // Attribute content edits to the real owner, retaining the switched staff ID.
            $action='as_team_'.$actor.'_'.$action;
            $actor=(int)$switch['owner_id'];
        }
        self::recordFor($actor,$action,$type,$id);
    }
    public static function recordFor(int $actor,string $action,string $type,?int $id=null): void {
        DB::table('calculatorgrove_activity')->insert(['actor_id'=>$actor,'action'=>$action,'subject_type'=>$type,'subject_id'=>$id,'created_at'=>now()]);
    }
}
