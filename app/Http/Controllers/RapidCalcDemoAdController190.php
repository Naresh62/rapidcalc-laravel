<?php
namespace App\Http\Controllers;
use App\Support\RapidCalcDemoAds190;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
final class RapidCalcDemoAdController190 extends Controller
{
    public function update(Request $request)
    {
        abort_unless(auth()->check() && (bool)auth()->user()->getRawOriginal('is_rapidcalc_admin'),403);
        $data=$request->validate(['enabled'=>['required','boolean'],'version'=>['required','string','regex:/\A[a-f0-9]{64}\z/']]);
        try{RapidCalcDemoAds190::setEnabled($request->boolean('enabled'),$data['version']);}
        catch(\UnexpectedValueException $error){throw ValidationException::withMessages(['demo'=>'Demo mode changed elsewhere. Reload this page before saving again.']);}
        catch(\RuntimeException $error){report($error);throw ValidationException::withMessages(['demo'=>'Demo mode could not be saved. Check the server storage permissions.']);}
        return redirect()->route('rapidcalc.admin.ads.index')->with('status',$request->boolean('enabled')?'Demo ads enabled on public pages.':'Demo ads disabled. Your saved ad settings apply again.');
    }
}
