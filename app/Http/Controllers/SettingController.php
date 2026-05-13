<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SmtpSetting;
use App\Models\Settings;
use App\Models\WebsiteDetail;
use App\Traits\SettingTrait;
use App\Traits\ApiResponseTrait;
use App\Services\StripeConfig;

class SettingController extends Controller
{
    use SettingTrait,ApiResponseTrait;
  
    public function index()
    {
        $smtp = SmtpSetting::first(); // only one record
        return view('admin.smtp', compact('smtp'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hostname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255',
            'port' => 'required|numeric',
            'security' => 'nullable|string|max:50',
        ]);

        $smtp = SmtpSetting::first();

        if ($smtp) {
            // update existing
            $smtp->update($request->all());
        } else {
            // create new
            SmtpSetting::create($request->all());
        }

        return redirect()->back()->with('success', 'SMTP Settings saved successfully!');
    }



    public function settings(Request $req ,$id=false){
        if($id){
           $settings =  $this->getSettings();
           if($req->is_ajax()){
            return $this->successResponse($settings);
           }
        }else{
           $settings =  $this->getAllSettings();
        }
        return view('admin.settings',compact('settings'));
    }

    public function createUpdateSetting(Request $req){
        $data =   $req->validate([
                        'option_key'   => 'required|string|max:255',
                        'option_value' => 'nullable|string'
                    ]);
        $data['option_key'] = str_replace(' ','-', $data['option_key']);   
        
        if(isset($req->id)){
            $updateid = $req->id;
            $this->updateSettings($data,$updateid);
        }else{
            $this->createSettings($data);
        }
        
       return redirect()->back()->with('success','Proccessed Successfully');
    }

    public function deleteSettings(Request $req, $key)
    {
        // direct delete logic yaha hi run kar do (simple version)
        if (ctype_digit((string)$key)) {
            Settings::where('id', $key)->delete();
        } else {
            Settings::where('option_key', trim($key))->delete();
        }

        return redirect()->back()->with('success','Processed Successfully');
    }

    public function stripeSettings(Request $req)
    {
        $page_title = "Stripe Credentials";
        
        // POST - Save settings
        if ($req->isMethod('post')) {
            $req->validate([
                'stripe_mode' => 'required|in:test,live',
                'stripe_publishable_key' => 'required|string|max:255',
                'stripe_secret_key' => 'required|string|max:255',
                'stripe_webhook_secret' => 'nullable|string|max:255',
            ]);

            $stripeSettings = [
                'stripe_mode' => $req->stripe_mode,
                'stripe_publishable_key' => $req->stripe_publishable_key,
                'stripe_secret_key' => $req->stripe_secret_key,
                'stripe_webhook_secret' => $req->stripe_webhook_secret ?? '',
            ];

            foreach ($stripeSettings as $name => $data) {
                WebsiteDetail::updateOrCreate(
                    ['name' => $name, 'type' => 'stripe'],
                    ['data' => $data]
                );
            }

            // Clear cache after updating
            StripeConfig::clearCache();

            return redirect()->back()->with('success', 'Stripe credentials saved successfully!');
        }
        
        // GET - Fetch settings
        $stripeData = WebsiteDetail::where('type', 'stripe')->pluck('data', 'name')->toArray();
        
        $settings = [
            'stripe_mode' => $stripeData['stripe_mode'] ?? '',
            'stripe_publishable_key' => $stripeData['stripe_publishable_key'] ?? '',
            'stripe_secret_key' => $stripeData['stripe_secret_key'] ?? '',
            'stripe_webhook_secret' => $stripeData['stripe_webhook_secret'] ?? '',
        ];
        
        return view('admin.stripe', compact('page_title', 'settings'));
    }

}