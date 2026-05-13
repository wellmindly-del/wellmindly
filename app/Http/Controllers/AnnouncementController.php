<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\UserDetail;
use App\Models\College;
use App\Models\User;
use App\Notifications\NewAnnouncementNotification;

class AnnouncementController extends Controller 
{
    public function index()
    {
        //$announcements = Announcement::latest()->paginate(10);
        $announcements = Announcement::all();;
        return view('admin.announcements.index', compact('announcements'));
    }
    
    public function create()
    {
        $users = UserDetail::select('id','full_name','university_id')
                    ->where('status',1)
                    ->get();
        $colleges = College::all(); 
        return view('admin.announcements.create', compact('users','colleges'));
		
    }
    
public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'users' => 'required|array',
        'image' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,mp4,mov,avi,pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
    ]);
    
    $data = [
        'title' => $request->title,
        'description' => $request->description,
        'user_detail_ids' => $request->users,
        'status' => 1,
    ];
    
	
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $name = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('announcements'), $name);
        $data['image'] = 'announcements/'.$name; 
    }
    

    
    // Selected users ko notify karo
    $announcement = Announcement::create($data);

    // Notify selected users
	// Selected UserDetail IDs
	$userDetailIds = $request->users;

	// Map to actual User IDs
		// ✅ Fetch UserDetail with related User
		$userDetails = UserDetail::whereIn('id', $request->users)->with('user')->get();

		foreach($userDetails as $ud) {
			if($ud->user) { 
			// make sure user exists
				$ud->user->notify(new NewAnnouncementNotification($announcement));
			}
		}


    
    return redirect()->route('announcements.index')
        ->with('success', 'Announcement Added Successfully');
}

    
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        
        // All active users
        $users = UserDetail::select('id','full_name','university_id')
                    ->where('status',1)
                    ->get();
        
        $colleges = College::all();
        
        // Check if all selected users belong to same college
        $selectedUserIds = $announcement->user_detail_ids ?? [];
        $selectedCollege = null;
        
        if(!empty($selectedUserIds)) {
            // Get first selected user's college
            $firstUser = UserDetail::whereIn('id', $selectedUserIds)->first();
            if($firstUser) {
                $firstCollegeId = $firstUser->university_id;
                
                // Check if ALL selected users have same college
                $allSameCollege = UserDetail::whereIn('id', $selectedUserIds)
                    ->where('university_id', $firstCollegeId)
                    ->count() == count($selectedUserIds);
                
                if($allSameCollege) {
                    $selectedCollege = College::find($firstCollegeId);
                }
            }
        }
        
        return view('admin.announcements.edit', compact('announcement','users','colleges','selectedCollege'));
    }
    
    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
 
        $request->validate([
            'title'  => 'required',
            'users'  => 'required|array',
            'image'  => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,mp4,mov,avi,pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
        ]);
        
        $announcement->title = $request->title;
        $announcement->description = $request->description;
        $announcement->user_detail_ids = $request->users;
        
        if ($request->hasFile('image')) {
            $announcement->image = $request->file('image')
                ->store('announcements','public');
        }
        
        $announcement->save();
        
        return redirect()->route('announcements.index')
            ->with('success','Announcement Updated Successfully'); 
    }
    
    public function destroy($id)
    {
        Announcement::findOrFail($id)->delete();
        return back()->with('success','Announcement Deleted Successfully');
    }
    
    public function getCollegeStudents($collegeId)
    {
        $students = UserDetail::where('university_id', $collegeId)
                    ->where('status', 1)
                    ->select('id', 'full_name')
                    ->get();
        return response()->json($students);
    }
	
	public function deleteFile(Request $request, $id)
{
    $announcement = Announcement::find($id);

    if (!$announcement) {
        return response()->json(['success'=>false, 'message'=>'Announcement not found']);
    }

    $filePath = public_path($announcement->image);

    // Try deleting file only if exists
    if (file_exists($filePath) && is_file($filePath)) {
        @unlink($filePath); // @ suppresses any warning
    }

    $announcement->image = null;
    $announcement->save();

    return response()->json(['success'=>true]);
}

}