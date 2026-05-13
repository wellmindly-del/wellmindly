<?php

namespace App\Traits;

use App\Models\ServiceArea;
use App\Models\Service;
use App\Models\TherapistServices;
use Auth;

trait ServiceTrait
{
   public function getServiceListAll($all=false)
   {
    if($all){
        //$serviceList = Service::all();
     //    $serviceList = Service::where('status','active')->get();
           $serviceList = Service::get();

    }else{
        $serviceList = Service::with('serviceArea')->paginate(10);
    }
    return $serviceList;
   }

   public function getServiceAreaAll($all=false)
   {
    if($all){
        $serviceArea = ServiceArea::all();
    }else{
        $serviceArea = ServiceArea::paginate(10);
    }
    return $serviceArea;
   }

   public function getService($id)
   {
    $service = Service::find($id);
    return $service;
   }

   public function getServiceAreaSingle($id)
   {
    $serviceArea = ServiceArea::find($id);
    return $serviceArea;
   }

   public function createService($data)
   {
        $data['added_by'] = Auth::user()->id;

        if (!empty($data['service_image'])) {
          $data['service_image'] = $data['service_image']->store('service_image', 'public');
        }

        $service = Service::create($data);
        return $service;
   }
   
   public function updateService($data,$id)
   {
        $service = Service::find($id);
        if (!empty($data['service_image'])) {
          $data['service_image'] = $data['service_image']->store('service_image', 'public');
        }
        $service->update($data);
        return $service;
   }
   
   public function createServiceArea($data)
   {
        $data['added_by'] = Auth::user()->id;
        $serviceArea = ServiceArea::create($data);
        return $serviceArea;
   }
   
   public function updateServiceArea($data,$id)
   {
        $serviceArea = ServiceArea::find($id);
        $serviceArea->update($data);
        return $serviceArea;
   }
   public function deleteServicesingle($id)
   {
        $service = Service::find($id);
        $service->delete();
        return $service;
   }
   public function deleteServiceAreaSingle($id)
   {
        $serviceArea = ServiceArea::find($id);
        $serviceArea->delete();
        return $serviceArea;
   }

   public function getServiceListByTherapist($all=false)
   {
        $therapist_id = Auth::user()->id;
        if($all){
            $serviceList = Service::where('added_by',$therapist_id)->with('serviceArea')->get();
        }else{
            $serviceList = Service::where('added_by',$therapist_id)->with('serviceArea')->paginate(10);
        }
        return $serviceList;
      
   }

   public function createTherapistServices($data)
   {
        $data['therapist_id'] = Auth::user()->id;
        $service = TherapistServices::where($data)->first();
        if(!$service){
          $service = TherapistServices::create($data);
        }
        
        return $service;
   }
   
   public function updateTherapistServices($data,$id)
   {
        $service = TherapistServices::find($id);
        $service->update($data);
        return $service;
   }

   public function getTherapistServices($id)
   {
    $service = TherapistServices::where('therapist_id',Auth::user()->id)->with('serviceDetails')->get();
    return $service;
   }

   public function deleteTherapistServices($id)
   {
        $service = TherapistServices::find($id);
        $service->delete();
        return $service;
   }

   public function getTherapistServicesSingle($id)
   {
    $service = TherapistServices::find($id);
    return $service;
   }

   public function getTherapistByServiceid($serviceid){
     $service = TherapistServices::with('therapist')->where(['services_id' => $serviceid ])->get()->unique('therapist_id');
     return $service;
     
   }
   
   public function getTherapistById($therapistId, $serviceId)
	{
		return \App\Models\TherapistServices::with('therapist')
			->where('therapist_id', $therapistId)
			->where('services_id', $serviceId)
			->firstOrFail();
	}


}
