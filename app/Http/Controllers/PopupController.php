<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // ✅ Add this line
use Yajra\DataTables\Facades\DataTables; // <- important
class PopupController extends Controller
{
    //
    public function leadsindex()
    {
        return view('admin.leads.index');
    }

  public function getLeadsData(Request $request)
{
    $query = DB::table('popup_submissions');

    return DataTables::queryBuilder($query)
        ->addIndexColumn()
        ->addColumn('action', fn($row) =>
            '<button class="btn btn-sm btn-danger delete-btn" data-id="'.$row->id.'">Delete</button>'
        )
        ->rawColumns(['action'])
        ->toJson();
}


        public function show()
    {
                $popup = DB::table('popups')->first(); // fetch first record

        return view('admin.popup.edit', compact('popup'));
    }


         public function create()
    {
                                     $popup = DB::table('popups')->first(); // fetch first record

        // $popup = Popup::first(); // fetch first popup record
        return view('popupindex', compact('popup'));
    }

public function submit(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
    ]);

    if ($validator->fails()) {
        if ($request->ajax()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()->all()
            ]);
        }
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Save to database
    DB::table('popup_submissions')->insert([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    if ($request->ajax()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Your information has been submitted!'
        ]);
    }

    return redirect()->back()->with('success', 'Your information has been submitted!');
}

    /**
     * Show admin edit form
     */
    public function edit()
    {
        $popup = DB::table('popups')->first(); // fetch first record
        return view('admin.popup_edit', compact('popup'));
    }

    // Update or insert popup
  public function update(Request $request)
{
    $request->validate([
        'title'        => 'required|string',
        'subtext'      => 'nullable|string',
        'title2'       => 'nullable|string',
        'subtext2'     => 'nullable|string',
        'button_color' => 'nullable|string'
    ]);

    // Ensure the folder exists
    $folderPath = public_path('popups');
    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0755, true);
    }

    // Always use ID = 1
    $popup = DB::table('popups')->where('id', 1)->first();

    // Keep existing image path if no new image uploaded
    $imagePath = $popup?->background_image ?? null;

    // ✅ Only handle file upload if present
    if ($request->hasFile('background_image') && $request->file('background_image')->isValid()) {
        $file = $request->file('background_image');
        $filename = '1-' . time() . '-' . $file->getClientOriginalName();
        $file->move($folderPath, $filename);
        $imagePath = 'popups/' . $filename; // store relative path in DB
    }

    // Prepare data array
    $data = [
        'title'          => $request->title,
        'subtext'        => $request->subtext,
        'title2'         => $request->title2,
        'subtext2'       => $request->subtext2,
        'button_color'   => $request->button_color,
        'background_image' => $imagePath,
        'updated_at'     => now(),
    ];

    if ($popup) {
        DB::table('popups')->where('id', 1)->update($data);
    } else {
        $data['id'] = 1;
        $data['created_at'] = now();
        DB::table('popups')->insert($data);
    }

    return redirect()->back()->with('success', 'Popup saved successfully!');
}






}
