<?php

namespace App\Http\Controllers\Admin\Fees;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Fees\FeesStructure;

class FeesStructureController extends Controller
{

        public function index(Request $request)
    {
        $perPage = session('fees_structure_entries', 10);
        $currentPage = $request->input('page', session('fees_structure_current_page', 1));

        $query = FeesStructure::orderBy('id', 'desc');

        $feesStructures = $query->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($feesStructures->isEmpty() && $currentPage > 1) {
            $lastPage = $feesStructures->lastPage();
            return redirect()->route('fees-structure.index', ['page' => $lastPage]);
        }

        // Store the current page in the session
        session(['fees_structure_current_page' => $feesStructures->currentPage()]);

        return view('admin.principal.fees.fees-structure.index', compact('feesStructures', 'perPage'));
    }

     public function filter(Request $request)
    {
        session([
            'fees_structure_entries' => $request->entries,
        ]);

        return response()->json(['success' => true]);
    }

    
    public function create()
    {
        
        return view('admin.principal.fees.fees-structure.create');
    }

     public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'class_type' => 'required|max:255',
            'stud_type' => 'required|max:255',
            'duration' => 'required|max:255',
            'm_usd' => 'required|numeric',
            'm_inr' => 'required|numeric',
        ]);

        FeesStructure::create([
            'class_type' => $request->class_type,
            'stud_type' => $request->stud_type,
            'duration' => $request->duration,
            'm_usd' => $request->m_usd,
            'm_inr' => $request->m_inr,
        ]);


        return redirect()->route('fees-structure.index')->with('success', 'Fees Structure Added Successfully!');
    }

     public function edit(FeesStructure $feesStructure)
    {
       
        return view('admin.principal.fees.fees-structure.edit', compact('feesStructure'));
    }

    public function update(Request $request, FeesStructure $feesStructure)
    {
        $request->validate([
            'class_type' => 'required|max:255',
            'stud_type' => 'required|max:255',
            'duration' => 'required|max:255',
            'm_usd' => 'required|numeric',
            'm_inr' => 'required|numeric',
        ]);


        // Update fields
        $feesStructure->update([
            'class_type' => $request->class_type,
            'stud_type' => $request->stud_type,
            'duration' => $request->duration,
            'm_usd' => $request->m_usd,
            'm_inr' => $request->m_inr,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'fees_structure_current_page' => request()->input('page', session('fees_structure_current_page', 1)),
            'fees_structure_updated_record_id' => $feesStructure->id
        ]);

        return redirect()->route('fees-structure.index', ['page' => session('fees_structure_current_page')])
            ->with('success', 'Fees Structure Updated Successfully!');
    }

     public function destroy(FeesStructure $FeesStructure)
    {
        $FeesStructure->delete();

        $message = 'Fees Structure Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }

    
}
