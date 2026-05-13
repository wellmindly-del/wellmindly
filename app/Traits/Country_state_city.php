<?php

namespace App\Traits;

use App\Models\Country;
use App\Models\States;
use App\Models\Cities;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\Language;
use App\Models\Fms;

trait Country_state_city
{
    protected function getCountry($where=[]){

        if(!empty($where)){
            $country = Country::where($where)->get();
        }else{
            $country = Country::get();
        }

        return $country;
       
    }

    protected function getStates($where=[]){
        if(!empty($where)){
            $states = States::select('name','iso2')->where($where)->get();
        }else{
            $states = States::get();
        }

        return $states;
        
    }

    protected function getCity($where=[]){
        if(!empty($where)){
            $cities = Cities::select('name','state_code')->where($where)->get();
        }else{
            $cities = Cities::get();
        } 

         return $cities;
    }
	


    protected function getLanguage($where=[]){

        if(!empty($where)){
            $country = Language::where($where)->get();
        }else{
            $country = Language::get();
        }

        return $country;
       
    }

    protected function getFms($where=[]){

        if(!empty($where)){
            $country = Fms::where($where)->get();
        }else{
            $country = Fms::get();
        }

        return $country;
       
    }
    
}
