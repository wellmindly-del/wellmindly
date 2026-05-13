<?php
use App\Models\Coupan;
use Illuminate\Support\Str;
use App\Models\Announcement;

if (!function_exists('createcoupon')) {

    function createcoupon($userId)
    {
        $alreadyExists = Coupan::where('user_id', $userId)->first();
        if ($alreadyExists) {
            return; // Coupon already exists for this user, do not create another
        }
        $code = 'WELCOME' . strtoupper(Str::random(3)) . $userId;
        $coupon = Coupan::create([
            'code'             => $code,
            'start_date'       => now(),
            'end_date'         => now()->addDays(90),
            'discount_percent' => 100,
            'usage_limit'      => 4,
            'status'           => 1,
            'user_id'          => $userId,
            // 'created_by'       => Auth::id(),
        ]);

        if($coupon){
            $userDetailID = \App\Models\UserDetail::where('user_id', $userId)->value('id');
            Announcement::create([
                'title' => 'New Coupon Generated 🎉 Special Offer Just for You!',
                'description' => "You have received a new coupon code: {$code} with 100% discount valid until " . now()->addDays(90)->format('M d, Y') . ". Use it on your next booking! You can use only 4 times.",
                'user_detail_ids' => [(string)$userDetailID],
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }

}

if(!function_exists('fetchUserCoupons')){

    function fetchUserCoupons($userId)
    {
        $coupon = Coupan::where('user_id', $userId)->latest()->first();
        if($coupon && $coupon->end_date < now()){
            return null; // Coupon expired
        }
        return $coupon;
    }

}