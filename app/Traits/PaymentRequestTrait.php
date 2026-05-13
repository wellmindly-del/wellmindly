<?php

namespace App\Traits;

use App\Models\WithdrawalRequest;


trait PaymentRequestTrait
{
    public function getAllPaymentRequest($where=[]){
        if(!$where){
            $payment = WithdrawalRequest::with('therapist','therapistdetail')->get();
        }else{
            $payment = WithdrawalRequest::with('therapist','therapistdetail')->where($where)->get();
        }
        return $payment;
        
    }

    public function getPaymentSingleData($where=[]){
        if(!$where){
            $payment = WithdrawalRequest::with('therapist','therapistdetail')->first();
        }else{
            $payment = WithdrawalRequest::with('therapist','therapistdetail')->where($where)->first();
        } 
        return $payment;
    }
    
    public function activatePaymentRequest($id){

        $payment = WithdrawalRequest::find($id);
        return $payment->activate();
    }

    public function deactivatePaymentRequest($id){

        $payment = WithdrawalRequest::find($id);
        return $payment->deactivate();

    }


    public function updateRequestInfo($id,$data){

        if(isset($data['payment_receipt']) && $data['payment_receipt']){
            $payment_receipt = $data['payment_receipt']->store('payment_receipt', 'public');
        }
        $payment = WithdrawalRequest::find($id);
        $payment->reject_reason = $data['reject_reason']??'Paid Successfully';
        $payment->reject_reason = $payment_receipt??'';

        return $payment->save();
        
    }


}
