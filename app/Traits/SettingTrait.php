<?php

namespace App\Traits;

use App\Models\Settings;

trait SettingTrait
{
    protected function getSettings($key=false){
        if(!$key){
            return ;
        }
        if(is_numeric($key)){
            $settings = Settings::where('id',$key)->first();
        }else{
            $settings = Settings::where('option_key',trim($key))->first();
        }
        
        return $settings;
    }

    protected function getAllSettings(){
        $settings = Settings::get();
        return $settings;
    }

    protected function createSettings($data)
    {
        try {
            $settings = Settings::create($data);
            return $settings;
        } catch (\Exception $e) {
            return [
                'error' => 'Unable to insert',
                'message' => $e->getMessage()
            ];
        }
    }
    
    
    public function updateSettings($data,$id=false)
    {
        try {
            if($id){
                $setting = Settings::where('id', $id)->first();
            }else{
                $setting = Settings::where('option_key', $data['option_key'])->first();
            }
    
            if (!$setting) {
                return ['error' => 'Setting not found'];
            }
           // $setting->option_key = $data['option_key'];
            $setting->option_value = $data['option_value'];
            $setting->save();
    
            return $setting;
    
        } catch (\Exception $e) {
            return [
                'error' => 'Unable to update',
                'message' => $e->getMessage()
            ];
        }
    }
    

    protected function deleteSettings($key)
    {
        if (empty($key)) {
            return ['error' => 'No key provided'];
        }
    
        try {
            if (ctype_digit((string)$key)) {
                $deleted = Settings::where('id', $key)->delete();
            } else {
                $deleted = Settings::where('option_key', trim($key))->delete();
            }
    
            return ['deleted' => $deleted];
    
        } catch (\Exception $e) {
            return [
                'error' => 'Unable to delete',
                'message' => $e->getMessage()
            ];
        }
    }
    

}
