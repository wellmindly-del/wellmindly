<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Traits\ServiceTrait;
use App\Http\Requests\ServiceRequest;
use App\Http\Requests\ServiceAreaRequest;
use Illuminate\Support\Str;
use App\Models\Service;
use App\Models\WebsiteDetail;
use App\Models\Currency;
use Illuminate\Support\Facades\DB;


class ServiceController extends Controller
{
    use ApiResponseTrait,ServiceTrait;

   public function getServiceList(Request $request,$id=null)
   {
      $services = $this->getServiceListAll(true);
      if ($request->ajax()) {
         $services = $this->getServiceListAll();
         return view('admin.service.table.table_t', compact('services'))->render();
      }
      return view('admin.service.index',compact('services'));
   
   }
   
   public function toggleServiceStatus(Request $request)
{
    try {
        $request->validate([
            'id' => 'required|integer',
            'status' => 'required|string'
        ]);

        // ID se service find karo
        $service = Service::find($request->id);

        if (!$service) {
            return response()->json(['success' => false, 'msg' => 'Service Not Found']);
        }

        // Status update
        $service->status = $request->status;
        $service->save();

        return response()->json([
            'success' => true, 
            'msg' => 'Service Status Updated Successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'msg' => $e->getMessage()
        ]);
    }
}

   
public function serviceForm(Request $request, $id = null) {
    $service = null;
    $serviceAreas = $this->getServiceAreaAll();
    $currencies = Currency::active()->get();
    $selectedCurrency = WebsiteDetail::where('name', 'currency')->first();
    $selectedCurrency = $selectedCurrency->data ?? 'INR';
    
    if ($id) {
        $service = $this->getService($id);
    }
    
    return view('admin.service.form', compact('service', 'serviceAreas', 'currencies', 'selectedCurrency'));
}

   public function serviceFormpost(ServiceRequest $request,$id=null)
   {
      if($request->post()){
         $validated = $request->validated();
         $data = $validated;
         if($id){
            $this->updateService($data,$id);
             $messege = "Service Updated Successfully";
         }else{
            $this->createService($data);
            $messege = "Service Added Successfully";
         }
      }
      return redirect()->route('admin.servicelist')->with('success',$messege);
   }

   public function deleteService(Request $request,$id)
   {
      $this->deleteServicesingle($id);
      return redirect()->route('admin.servicelist')->with('success','Service Deleted Successfully');
   }


   // Service Area
   public function getServiceArea(Request $request,$id=null)
   {
    $serviceAreas = $this->getServiceAreaAll(true);
    if ($request->ajax()) {
      $serviceAreas = $this->getServiceAreaAll();
      return view('admin.servicearea.table.table_t', compact('serviceAreas'))->render();
    }
    return view('admin.servicearea.index',compact('serviceAreas'));
   // return response()->json($serviceArea);
   }

   public function serviceAreaForm(Request $request,$id=null) {
      $serviceArea = [];
      if($id){
         $serviceArea = $this->getServiceAreaSingle($id);
         return view('admin.servicearea.form',compact('serviceArea'));
      }
      return view('admin.servicearea.form');
   }

   public function serviceAreaFormpost(ServiceAreaRequest $request,$id=null)
   {
      if($request->post()){
         $validated = $request->validated();
         $data = $validated;
         if($id){
            $this->updateServiceArea($data,$id);
            $messege = "Service Area Updated Successfully";
         }else{
            $this->createServiceArea($data);
            $messege = "Service Area Added Successfully";
         }
      }  
      return redirect()->route('admin.servicearea')->with('success',$messege);
   }

   public function deleteServiceArea(Request $request,$id)
   {
      $this->deleteServiceAreaSingle($id);
      return redirect()->route('admin.servicearea')->with('success','Service Area Deleted Successfully');
   }
   
    /**
     * Display all website details
     */
    public function getwebsitedetail()
    {
         $details = WebsiteDetail::orderBy('position', 'asc')->get();
        return view('admin.websitepage', compact('details'));
    }

    /**
     * Store plain text data
     */
    public function storeText(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'data' => 'required|string',
        ]);

        WebsiteDetail::create([
            'name' => $request->name,
            'data' => $request->data,
            'type' => 'text',
        ]);

        return redirect()->back()->with('success', 'Text data added successfully.');
    }

    /**
     * Store an image
     */
    public function storeImage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('website_images', 'public');

        WebsiteDetail::create([
            'name' => $request->name,
            'data' => $path,
            'type' => 'image',
        ]);

        return redirect()->back()->with('success', 'Image uploaded successfully.');
    }

    /**
     * Store JSON data
     */
    public function storeJson(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'data' => 'required|array',
        ]);

        WebsiteDetail::create([
            'name' => $request->name,
            'data' => json_encode($request->data),
            'type' => 'json',
        ]);

        return redirect()->back()->with('success', 'JSON data stored successfully.');
    }
	
public function updatedata(Request $request, $id)
{ 
    $detail = WebsiteDetail::findOrFail($id);

    if ($detail->type === 'image' && $request->hasFile('dataupdate')) {
        $file = $request->file('dataupdate');
        $path = $file->store('website_images', 'public');
        $detail->data = $path;
    } elseif ($detail->type === 'json') {
        $detail->data = json_encode($request->input('dataupdate')); // encode array/string safely
    }
    elseif($detail->type == 'currency'){
        $detail->data = $request->input('currency');
        $this->updateCurrencyLog($request->input('currency'));
    } else {
        $detail->data = $request->input('dataupdate');
    }
	//dd($request->all());
	//die("==");
    $detail->save();

    return redirect()->back()->with('success', 'Detail updated successfully!');
}

private function updateCurrencyLog($code)
{
    DB::table('currency_update_logs')->insert([
        'code'       => $code,
        'changed_by'=> auth()->id(),
        'created_at'=> now(),
    ]);
}





}
