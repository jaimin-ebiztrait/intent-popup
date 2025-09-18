<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PopupSubmission;
use DataTables;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PopupExport;
class PopupSubmissionController extends Controller
{
    public function index()
    {
        return view('admin.popup.index');
    }

   
public function list(Request $request)
    {
        if ($request->ajax()) {
            $query = DB::table('popup_submissions')
                ->select('id','name','email','phone','created_at');

            // 🔎 Filters
            if ($s = $request->get('filter_name'))  $query->where('name','like',"%$s%");
            if ($s = $request->get('filter_email')) $query->where('email','like',"%$s%");
            if ($s = $request->get('filter_phone')) $query->where('phone','like',"%$s%");

            // 📅 Period filter
            $period = $request->get('period','7'); // default last 7 days
            $now = Carbon::now();
            switch ($period) {
                case 'today':
                    $query->whereBetween('created_at', [$now->copy()->startOfDay(), $now->copy()->endOfDay()]);
                    break;
                case '7':
                    $query->whereBetween('created_at', [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()]);
                    break;
                case '30':
                    $query->whereBetween('created_at', [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()]);
                    break;
                case '90':
                    $query->whereBetween('created_at', [$now->copy()->subDays(89)->startOfDay(), $now->copy()->endOfDay()]);
                    break;
                case 'all':
                default:
                    // no filter
                    break;
            }

            return DataTables::of($query)->make(true);
        }
    }

    // Export to Excel (or CSV)
    public function export(Request $request)
    {
        return Excel::download(new PopupExport($request), 'popup_submissions.xlsx');
    }



    public function edit($id)
    {
        $submission = PopupSubmission::findOrFail($id);
        return view('admin.popup.edit', compact('submission'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $submission = PopupSubmission::findOrFail($id);
        $submission->update($request->only(['name','email','phone']));

        return redirect()->route('admin.popup.index')->with('success','Updated successfully');
    }

    public function destroy($id)
    {
        PopupSubmission::destroy($id);
        return response()->json(['success' => true, 'message' => 'Submission deleted successfully']);
    }
}

