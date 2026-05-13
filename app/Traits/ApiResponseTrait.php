<?php

namespace App\Traits;
use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Auth;

trait ApiResponseTrait
{
    
    /**
     * Handle validation errors.
     */
    protected function validationErrors(Request $request, Validator $validator)
    {
        // Convert to single string per field (instead of array)
        $errors = collect($validator->errors())->map(function ($error) {
            return $error[0];
        });

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'errors'  => $errors,
            ], 422);
        }

        // Normal web request → redirect back with errors
        throw new ValidationException($validator);
    }

    /**
     * Success response
     */
    protected function successResponse($data = [], $message = 'Success')
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], 200);
    }


    protected function checkuser($type){
        if(Auth::user()->role == $type){
            return true;
        }else{
            return false;
        }
    }
}
