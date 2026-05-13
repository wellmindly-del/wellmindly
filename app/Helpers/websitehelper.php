<?php

use App\Models\WebsiteDetail;
use Illuminate\Support\Facades\Route;
use App\Models\TherapyBooking;
use App\Http\Controllers\ZoomController;
use App\Notifications\TherapyBookingMeeting;
use App\Notifications\TherapyBookingMeetingtherapist;
use App\Models\Currency;
use App\Models\SiteInfo;
use App\Models\MailNotification;

if (!function_exists('get_website_data')) {
    /**
     * Get website data by name and type
     *
     * @param string $name
     * @param string|null $type
     * @return mixed
     */
    function get_website_data($name, $type = null)
    {
        $query = WebsiteDetail::where('name', $name);

        if ($type !== null) {
            $query->where('type', $type);
        }

        return $query->first(); // returns the first matching record or null
    }
}

if (!function_exists('get_status_label')) {
    function get_status_label($status)
    {
// 0 => Inactive
// 1 => Active
// 2 => Accepted
// 3 => Requested
// 4 => Rejected
// --------------------------------------------------------------------------
        switch ($status) {
            case 0:
                return 'Inactive';
            case 1:
                return 'Active';
            case 2:
                return 'Accepted';
            case 3:
                return 'Requested';
            case 4:
                return 'Rejected';
            default:
                return 'Unknown';
        }
    }
}


if (!function_exists('status_dropdown')) {
    function status_dropdown($selected = null, $name = 'status', $class = 'form-control', $id = null)
    {
        $statuses = [
            2 => 'Accepted',
            3 => 'Requested',
            4 => 'Rejected',
        ];

        // Add small size class
        $class .= ' form-select-sm';

        $html = "<select name='{$name}' class='{$class}' style='height:30px; font-size:14px;padding-right: 1.5rem;border-radius: 65px;padding-top: 2px;border: none;background:#ffffff;cursor: pointer;'";

        if ($id) {
            $html .= " data-id='{$id}'";
        }

        $html .= ">";

        foreach ($statuses as $key => $label) {
            $isSelected = ($selected == $key) ? 'selected' : '';
            $html .= "<option value='{$key}' {$isSelected}>{$label}</option>";
        }

        $html .= "</select>";

        return $html;
    }
}




/**
 * Return notification URL based on its type and target_id.
 */
if (!function_exists('getNotificationUrl')) {
    function getNotificationUrl($type, $target_id)
    {
        switch ($type) {
            case 'App\Notifications\AdminNewCustomerNotification':
                return route('admin.customerform', $target_id);

            // 🧩 Add more cases as needed
            // case 'App\Notifications\NewOrderNotification':
            //     return route('admin.orders.show', $target_id);

            // case 'App\Notifications\SupportTicketReplyNotification':
            //     return route('admin.ticket.details', $target_id);

            default:
                return '#'; // fallback
        }
    }
}

if (!function_exists('parseTimeSlots')) {
    function parseTimeSlots($data) {
        // Split and clean
        $times = array_map('trim', explode('-', $data));
    
        if (empty($times)) {
            return [
                'start_time' => null,
                'end_time' => null,
                'total_time' => 0
            ];
        }
    
        // Get first and last time
        $startTime = reset($times);
        $endTime   = end($times);
    
        // Convert to timestamps
        $start = strtotime($startTime);
        $end   = strtotime($endTime);
    
        // Handle midnight crossover (e.g. 11:45 PM - 12:15 AM)
        if ($end < $start) {
            $end += 24 * 60 * 60;
        }
    
        // Calculate total time in minutes
        $totalMinutes = ($end - $start) / 60;
    
        return [
            'start_time' => $startTime,
            'end_time'   => $endTime,
            'total_time' => (int)$totalMinutes
        ];
    }
}
    /**
     * Encrypt an integer ID into a 20-character random-looking string.
     *
     * @param int|string $id
     * @return string
     */
if (!function_exists('encryptId')) {
    function encryptId($id)
    {
        $secretKey = env('APP_KEY'); // keep safe in .env
        $iv = substr(hash('sha256', 'your-fixed-iv'), 0, 16); // must be 16 bytes

        // Encrypt the ID
        $encrypted = openssl_encrypt((string) $id, 'AES-256-CBC', $secretKey, 0, $iv);

        // Encode to base64, remove padding, and limit to ~20 chars
        $encoded = rtrim(strtr(base64_encode($encrypted), '+/', '-_'), '=');

        // Ensure 20 chars (pad or trim if needed)
        return $encoded;
    }
}

    /**
     * Decrypt the 20-character string back to the original ID.
     *
     * @param string $encryptedId
     * @return string|null
     */
if (!function_exists('decryptId')) {   
    function decryptId($encryptedId)
    {
        $secretKey = env('APP_KEY');
        $iv = substr(hash('sha256', 'your-fixed-iv'), 0, 16);

        // Decode from base64-safe form
        $encryptedId = strtr($encryptedId, '-_', '+/');
        $decoded = base64_decode($encryptedId, true);

        if ($decoded === false) {
            return null; // invalid input
        }

        $decrypted = openssl_decrypt($decoded, 'AES-256-CBC', $secretKey, 0, $iv);

        return $decrypted !== false ? $decrypted : null;
    }

}

    function to24HourFormat($time)
    {
        return date("H:i", strtotime($time));
    }

    function getMinutesDiff($startTime, $endTime)
    {
        $start = strtotime($startTime);
        $end   = strtotime($endTime);

        // difference in seconds → convert to minutes
        return ($end - $start) / 60;
    }
    /**
     * Update Zoom meeting creation on meeting.
     *
     * @param string $encryptedId
     * @return string|null
     */
    if (!function_exists('updateMettingShoppingData')) {   
        function updateMettingShoppingData($meeting_id)
        {
            $therapydata =  TherapyBooking::with('therapist','zoommetting','therapistDetails','service','customer')->where('id',$meeting_id)->first();
            $timedata = explode('-',$therapydata->meeting_slot??'');

            $start = reset($timedata);     
            $end   = end($timedata); 
            $start24 = to24HourFormat($start);
            $end24   = to24HourFormat($end);

            $meetingtime = getMinutesDiff($start24,$end24);
            $customer  = $therapydata->customer->name??'customer';
            $therapist = $therapydata->therapist->name ?? 'Therapist';
            $service   = $therapydata->service->service_name??'service';
            
            $Messege = "Meeting scheduled for $customer with $therapist for service $service on $therapydata->meeting_date at $start";
            $date = $therapydata->meeting_date.' '.$start24;
            $formateddate = date("Y-m-d\TH:i", strtotime($date));

            $req_data['user_id'] = $therapydata->customer_id;
            $req_data['booking_id'] = $therapydata->id;
            $req_data['startTime'] = $start24;
            $req_data['duration'] = $meetingtime;
            $req_data['topic'] = $Messege;

            $zoomdata = new ZoomController();
            $finalmeeting = $zoomdata->createZoomMeetingwithParams($req_data);
            
            $booking = TherapyBooking::with('therapist','zoommetting','therapistDetails','service','customer')->where('id',$meeting_id)->first();
            $therapydata->customer->notify(new TherapyBookingMeeting($booking));
            $therapydata->therapist->notify(new TherapyBookingMeetingtherapist($booking));
  
        }
    }


if (!function_exists('get_currency_symbole')) {
    /**
     * Get currency symbol by code
     *
     * @param string $code
     * @return string|null
     */
    function get_currency_symbole($code)
    {
        return Currency::where('code', $code)->value('symbol');
    }
}

if (!function_exists('get_site_data_info')) {
    /**
     * Get website data by name and type
     *
     * @param string $name
     * @param string|null $type
     * @return mixed
     */
    function get_site_data_info($name)
    {
        $query = SiteInfo::where('data_key', $name);
        $data =  $query->first();
		return  $data->data_value??'';
    }
}


if (!function_exists('get_mail_for')) {
    /**
     * Get website data by name and type
     *
     * @param string $name
     * @param string|null $type
     * @return mixed
     */
    function get_mail_for($name,$dataarray,$requirement='message')
    {
        $query = MailNotification::where('slug', $name);
        $data =  $query->first();
		
		$message =   $data->$requirement??'';
		foreach ($dataarray as $key => $value) {
			$message = str_replace('{{' . $key . '}}', $value, $message);
		}
		
		
		return $message;
		

    }
}



