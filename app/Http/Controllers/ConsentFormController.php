<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConsentFormContent;
use Illuminate\Support\Facades\Auth;

class ConsentFormController extends Controller
{
    // =====================================================
    // ADMIN METHODS
    // =====================================================
    
    /**
     * Show admin consent form management page
     */
    public function index()
    {
        $contents = ConsentFormContent::orderBy('position', 'asc')->get();
        
        $stats = [
            'total' => ConsentFormContent::count(),
            'headings' => ConsentFormContent::where('content_type', 'heading')->count(),
            'text' => ConsentFormContent::where('content_type', 'text')->count(),
            'lists' => ConsentFormContent::where('content_type', 'list')->count(),
            'checkboxes' => ConsentFormContent::where('content_type', 'checkbox')->count(),
        ];
 
        return view('admin.consentform', compact('contents', 'stats'));
    }
    
    /**
     * Store new content section
     */
    public function store(Request $request)
    {
        $request->validate([
            'section_key' => 'required|unique:consent_form_contents',
            'section_label' => 'required',
            'content_type' => 'required|in:heading,text,list,checkbox,banner',
            'content_data' => 'required'
        ]);
        
        $maxPosition = ConsentFormContent::max('position');
        
        ConsentFormContent::create([
            'section_key' => $request->section_key,
            'section_label' => $request->section_label,
            'content_type' => $request->content_type,
            'content_data' => $request->content_data,
            'parent_section' => $request->parent_section,
            'position' => $maxPosition + 1,
            'is_active' => 1,
        ]);
        
        return back()->with('success', 'Content Added Successfully');
    }
    
    /**
     * Update existing content section
     */
    public function update(Request $request, $id)
    {
        $content = ConsentFormContent::findOrFail($id);
        
        $request->validate([
            'content_data' => 'required'
        ]);
        
        $content->update([
            'content_data' => $request->content_data
        ]);
        
        return back()->with('success', 'Content Updated Successfully');
    }
    
    /**
     * Toggle content status (active/inactive)
     */
    public function toggleStatus(Request $request)
    {
        $content = ConsentFormContent::findOrFail($request->id);
        
        $content->update([
            'is_active' => $request->is_active
        ]);
        
        return response()->json([
            'success' => true,
            'msg' => 'Status Updated'
        ]);
    }
    
    /**
     * Delete content section
     */
    public function destroy($id)
    {
        ConsentFormContent::findOrFail($id)->delete();
        
        return back()->with('success', 'Content Deleted Successfully');
    }

    // =====================================================
    // FRONTEND METHODS (User Side)
    // =====================================================
    
    /**
     * Show consent form to users
     */
    public function show()
    {
        // Get only active contents, ordered by position
        $contents = ConsentFormContent::where('is_active', 1)
                                       ->orderBy('position', 'asc')
                                       ->get();
        
        return view('onboarding.display-consent', compact('contents'));
    }
    
    /**  
     * Submit user consent
     */
    public function submit(Request $request)
    {
        // You can add logic here to save user consent to database
        // For example, create a user_consents table to track who consented
        
        /*
        UserConsent::create([
            'user_id' => Auth::id(),
            'consented_at' => now(),
            'ip_address' => $request->ip(),
        ]);
        */
        
        return response()->json([
            'success' => true,
            'message' => 'Consent recorded successfully',
            'redirect' => route('consent.confirm')
        ]);
    }
    
    /**
     * Show confirmation page
     */
    public function confirm()
    {
        return view('frontend.consent.confirm');
    }
}