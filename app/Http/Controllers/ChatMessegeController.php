<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ChatMessegesTrait;
use App\Traits\Country_state_city;
use App\Models\ChatMesseges;
use Illuminate\Support\Facades\Session;

class ChatMessegeController extends Controller
{
    use ChatMessegesTrait,Country_state_city;

    public function index(Request $req, $type)
    {
        $countries = $this->getCountry();
        $previd = 1;
        if ($type) {
            $chat_id = $this->getMessegestypeId(['question' => $type]);
            $previd = $chat_id->id ?? null;
            session(['main_id'=>$previd]);
            if (Session::has('previous_id')) {
              //  $previd = Session::get('previous_id');
            }
           
            $allchats = $this->getMesseges(['previous_id' => $previd]);
        } else {
            $allchats = $this->getMesseges();
        }
   
        return view('chat.index', compact('countries', 'allchats','previd'));
    }

    public function addMessege(Request $req, $id = null)
    {
        $questions = [];
        $type = 'add';
        $allchats = [];

        if ($req->isMethod('post')) {
            // Different validation rules for first node vs child nodes
            $rules = [
                'question' => 'required|string',
                'question_type' => 'required|string',
                'answer' => 'required|string',
                'name' => 'required',
                'condition_answer' => 'nullable|string',
                'note_messege' => 'nullable|string',
                'id' => 'nullable|integer|min:0'
            ];

            // Only require main_id and previous_id if they are provided (not first node)
            if ($req->filled('main_id') || $req->filled('previous_id')) {
                $rules['main_id'] = 'required';
                $rules['previous_id'] = 'required';
            } else {
                $rules['main_id'] = 'nullable';
                $rules['previous_id'] = 'nullable';
            }

            $data = $req->validate($rules);

            // Handle ID for update
            $updateId = null;
            if (isset($data['id']) && !empty($data['id'])) {
                $updateId = $data['id'];
                unset($data['id']);
            }

            // Sanitize name
            $data['name'] = strtolower(str_replace(' ', '-', $data['name']));

            // Handle null values for first node
            if (empty($data['main_id'])) {
                $data['main_id'] = null;
            }
            if (empty($data['previous_id'])) {
                $data['previous_id'] = null;
            }

            try {
                if ($updateId) {
                    $allchats = $this->updateMesseges($updateId, $data);
                    $message = 'Updated Successfully';
                } else {
                    $allchats = $this->saveMesseges($data);
                    $message = 'Saved Successfully';
                }

                if ($req->ajax()) {
                    return response()->json([
                        'status' => 'ok',
                        'message' => $message,
                        'data' => $allchats
                    ]);
                }

                return redirect()->route('chat.message.list')->with('success', $message);

            } catch (\Exception $e) {
                if ($req->ajax()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Error: ' . $e->getMessage()
                    ], 500);
                }

                return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
            }
        }

        // GET request handling
        if (is_int($id) && $id > 0) {
            $questions = $this->getMessegesSingle($id);
            $type = 'edit';
            return view('chat.form', compact('questions', 'type'));
        }

        // Load tree view
        $previd = null;
        $allchats = [];

        if ($id) {
            $chat_id = $this->getMessegestypeId(['question' => $id]);
            $previd = $chat_id->id ?? null;
        }

        if ($previd) {
            $allchats = $this->updated_view(['main_id' => $previd], $previd);
        }

        // Ensure $allchats is always an array
        if (empty($allchats) || !is_array($allchats)) {
            $allchats = [];
        }

        return view('chat.backupfom', compact('allchats', 'previd'));
    }
    
    public function getlist(Request $req){

        $allchats = $this->getMesseges();
		//dd($allchats);
        return view('chat.list',compact('allchats'));
    }
	
	
	public function toggleChatStatus(Request $request)
{
    try {
		

        $request->validate([
            'id'     => 'required|integer',
            'status' => 'required|integer'
        ]); 
        $chat = ChatMesseges::find($request->id);
		
		

        if (!$chat) {
            return response()->json(['success' => false, 'msg' => 'Chat Not Found']);
        }

        $chat->status = $request->status;
        $chat->save();
       
        return response()->json(['success' => true, 'msg' => 'Chat Status Updated']);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'msg'     => $e->getMessage()
        ]);
    }
}




    public function getCardRender(Request $req,$id)
    {
       // session(['previous_id'=>$id]);
        $valuereq = $req->value??''; 
        $main_id = Session::get('main_id');
        $previd = $id;
        $languages = $this->getLanguage();
        $countries = $this->getCountry();
        if($id){
            $allchats = $this->getMesseges(['previous_id'=>$id,'main_id'=>$main_id??1],$valuereq);
        }else{
            $allchats = $this->getMesseges();
        }

       if ($req->ajax()) {
            return view('chat.card', compact('allchats','countries','previd','languages'))->render();
        }
        
        return ;
    }

    public function getCardRenderprev(Request $req,$id)
    {
        session(['previous_id'=>$id]);
        $main_id = Session::get('main_id');
        $languages = $this->getLanguage();
        $previd = $id;
        $countries = $this->getCountry();
        if($id){
            $allchats = $this->getMesseges(['id'=>$id,'main_id'=> $main_id]);
        }else{
            $allchats = $this->getMesseges();
        }

       if ($req->ajax()) {
            return view('chat.card', compact('allchats','countries','previd','languages'))->render();
        }
        
        return ;
    }

    public function copyPrevious(Request $req){
       $id = $req->id;
       $previd = $req->previd;
       if(!$id || !$previd){
       echo json_encode(['status'=>'Sucess','messege'=>'thank you']);
       return true;
       }
       $this->copypreviousMessege($id,$previd);

        die("=====");

    }

}
