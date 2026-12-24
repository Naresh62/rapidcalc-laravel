<?php
namespace App\Http\Controllers;

use App\Models\CalculatorGroveBrand as Brand;
use App\Models\CalculatorGroveCampaign as Campaign;
use App\Models\CalculatorGrovePost;
use App\Models\RapidCalcAdSetting;
use App\Models\RapidCalcGuide;
use App\Models\RapidCalcPage;
use App\Support\CalculatorGroveAccess;
use App\Support\CalculatorGroveActivity;
use App\Support\CalculatorGroveImpersonation;
use App\Support\CalculatorGroveSponsorImages as Images;
use App\Support\CalculatorGroveSponsorships as Sponsorships;
use App\Support\RapidCalcDemoAds190;
use App\Support\RapidCalcSilos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class CalculatorGrovePartnershipController extends Controller {
    private function guard(Request $request): void {
        abort_unless(CalculatorGroveAccess::role($request->user())==='owner',403);
        abort_if(class_exists(CalculatorGroveImpersonation::class)&&CalculatorGroveImpersonation::active($request),403);
        abort_unless(Schema::hasTable('calculatorgrove_brands')&&Schema::hasTable('calculatorgrove_campaigns')&&Schema::hasColumn('ad_settings','sponsorships_enabled'),503,'Partnership migration required.');
    }
    private function conflict(): never {
        throw ValidationException::withMessages(['conflict'=>'This record changed elsewhere. Reload before saving again.']);
    }
    private function back(string $message){
        return redirect()->route('rapidcalc.admin.ads.partnerships.index')->with('status',$message);
    }
    public function index(Request $request){
        $this->guard($request);
        return view('rapidcalc-admin.partnerships.index',[
            'brands'=>Brand::withCount('campaigns')->orderBy('name')->get(),
            'campaigns'=>Campaign::with('brand')->orderByDesc('id')->paginate(25),
            'settings'=>RapidCalcAdSetting::findOrFail(1),
            'demo'=>RapidCalcDemoAds190::enabled(),
        ]);
    }
    public function settings(Request $request){
        $this->guard($request);
        $data=$request->validate(['enabled'=>'sometimes|boolean','updated_at'=>'required|string|max:64']);
        DB::transaction(function()use($request,$data){
            $settings=RapidCalcAdSetting::whereKey(1)->lockForUpdate()->firstOrFail();
            if((string)$settings->getRawOriginal('updated_at')!==$data['updated_at'])$this->conflict();
            $settings->sponsorships_enabled=$request->boolean('enabled');
            $settings->updated_at=now()->max($settings->updated_at->copy()->addSecond());
            $settings->save();
            CalculatorGroveActivity::record('sponsorship_settings_updated','ad_settings',1);
        });
        return $this->back('Sponsorship delivery settings saved. The all-ads master switch and demo mode still apply.');
    }
    public function newBrand(Request $request){
        $this->guard($request);
        return view('rapidcalc-admin.partnerships.brand',['brand'=>new Brand]);
    }
    public function editBrand(Request $request,Brand $brand){
        $this->guard($request);
        return view('rapidcalc-admin.partnerships.brand',compact('brand'));
    }
    private function brandData(Request $request,?Brand $brand): array{
        $data=$request->validate([
            'name'=>'required|string|max:120','website'=>'nullable|url:https|max:2048',
            'contact_email'=>'nullable|email:rfc|max:254','enabled'=>'sometimes|boolean',
            'revision'=>$brand?'required|integer|min:1':'nullable|integer|min:1',
        ]);
        if(($data['website']??null)&&!Sponsorships::httpsUrl($data['website']))throw ValidationException::withMessages(['website'=>'Use an HTTPS URL without credentials.']);
        unset($data['revision']);
        return [...$data,'enabled'=>$request->boolean('enabled')];
    }
    public function storeBrand(Request $request){
        $this->guard($request);
        $data=$this->brandData($request,null);
        DB::transaction(function()use($data){
            $brand=Brand::create($data);
            CalculatorGroveActivity::record('brand_created','calculatorgrove_brand',$brand->id);
        });
        return $this->back('Brand saved.');
    }
    public function updateBrand(Request $request,Brand $brand){
        $this->guard($request);
        $data=$this->brandData($request,$brand);
        DB::transaction(function()use($request,$brand,$data){
            $current=Brand::whereKey($brand->id)->lockForUpdate()->firstOrFail();
            if((int)$current->revision!==(int)$request->input('revision'))$this->conflict();
            $current->fill($data);$current->revision++;$current->save();
            CalculatorGroveActivity::record('brand_updated','calculatorgrove_brand',$current->id);
        });
        return $this->back('Brand updated.');
    }
    public function newCampaign(Request $request){
        $this->guard($request);
        return view('rapidcalc-admin.partnerships.campaign',['campaign'=>new Campaign,'brands'=>Brand::orderBy('name')->get()]);
    }
    public function editCampaign(Request $request,Campaign $campaign){
        $this->guard($request);
        return view('rapidcalc-admin.partnerships.campaign',['campaign'=>$campaign,'brands'=>Brand::orderBy('name')->get()]);
    }
    private function campaignData(Request $request,?Campaign $campaign): array {
        $data=$request->validate([
            'brand_id'=>['required','integer',Rule::exists('calculatorgrove_brands','id')],
            'name'=>'required|string|max:120','headline'=>'required|string|max:160','description'=>'nullable|string|max:300',
            'cta'=>'required|string|max:48','target_url'=>'required|url:https|max:2048',
            'creative_type'=>['required',Rule::in(['card','image'])],
            'image_alt'=>'nullable|required_if:creative_type,image|string|max:200',
            'desktop_upload'=>'nullable|file|max:3072','mobile_upload'=>'nullable|file|max:3072','remove_mobile'=>'sometimes|boolean',
            'placements'=>'required|array|min:1|max:'.count(Sponsorships::PLACEMENTS),'placements.*'=>['required','distinct',Rule::in(array_keys(Sponsorships::PLACEMENTS))],
            'scope_type'=>['required',Rule::in(['all','category','calculator','blog','guide'])],
            'scope_value'=>'nullable|string|max:180',
            'devices'=>['required',Rule::in(['both','desktop','mobile'])],
            'starts_on'=>'required|date_format:Y-m-d','ends_on'=>'required|date_format:Y-m-d|after_or_equal:starts_on',
            'priority'=>'required|integer|min:0|max:100',
            'enabled'=>'sometimes|boolean','revision'=>$campaign?'required|integer|min:1':'nullable|integer|min:1',
        ]);
        if(!Sponsorships::httpsUrl($data['target_url']))throw ValidationException::withMessages(['target_url'=>'Use an HTTPS URL without credentials.']);
        $scope=$data['scope_type'];$value=$data['scope_value']??null;
        if($scope==='all')$data['scope_value']=null;
        else{
            $valid=match($scope){
                'category'=>isset(RapidCalcSilos::CATEGORIES[$value??'']),
                'calculator'=>RapidCalcPage::where('published',true)->where('slug',$value)->exists(),
                'blog'=>CalculatorGrovePost::where('published',true)->where('slug',$value)->exists(),
                'guide'=>RapidCalcGuide::where('published',true)->where('slug',$value)->exists(),
                default=>false,
            };
            if(!$valid)throw ValidationException::withMessages(['scope_value'=>'Enter a valid category key or published page slug.']);
            $allowed=match($scope){
                'category'=>['category_content','calculator_after','calculator_content'],
                'calculator'=>['calculator_after','calculator_content'],
                'blog'=>['blog_content'],
                'guide'=>['guide_content'],
                default=>[],
            };
            if(array_diff($data['placements'],$allowed))throw ValidationException::withMessages(['placements'=>'Selected placement is not compatible with the target scope.']);
        }
        unset($data['desktop_upload'],$data['mobile_upload'],$data['remove_mobile'],$data['revision']);
        $data['placements']=array_values($data['placements']);
        return [...$data,'enabled'=>$request->boolean('enabled')];
    }
    private function creative(Request $request,Campaign $campaign,array $data): array{
        if($data['creative_type']==='card')return [...$data,'image_alt'=>null,'desktop_image'=>null,'desktop_width'=>null,'desktop_height'=>null,'mobile_image'=>null,'mobile_width'=>null,'mobile_height'=>null];
        if(!$request->hasFile('desktop_upload')&&!Images::validPath($campaign->desktop_image))throw ValidationException::withMessages(['desktop_upload'=>'Upload a desktop banner for an image campaign.']);
        if($request->boolean('remove_mobile'))$data=[...$data,'mobile_image'=>null,'mobile_width'=>null,'mobile_height'=>null];
        foreach(['desktop','mobile'] as $device){
            $field=$device.'_upload';
            if($request->hasFile($field)){
                $image=Images::save($request->file($field),$field);
                $data[$device.'_image']=$image['path'];
                $data[$device.'_width']=$image['width'];
                $data[$device.'_height']=$image['height'];
            }
        }
        return $data;
    }
    public function storeCampaign(Request $request){
        $this->guard($request);$data=$this->campaignData($request,null);
        DB::transaction(function()use($request,$data){
            $campaign=Campaign::create($this->creative($request,new Campaign,$data));
            CalculatorGroveActivity::record('campaign_created','calculatorgrove_campaign',$campaign->id);
        });
        return $this->back('Campaign saved. Public delivery still requires an enabled brand, schedule and both master switches.');
    }
    public function updateCampaign(Request $request,Campaign $campaign){
        $this->guard($request);$data=$this->campaignData($request,$campaign);
        DB::transaction(function()use($request,$campaign,$data){
            $current=Campaign::whereKey($campaign->id)->lockForUpdate()->firstOrFail();
            if((int)$current->revision!==(int)$request->input('revision'))$this->conflict();
            $current->fill($this->creative($request,$current,$data));$current->revision++;$current->save();
            CalculatorGroveActivity::record('campaign_updated','calculatorgrove_campaign',$current->id);
        });
        return $this->back('Campaign updated.');
    }
}
