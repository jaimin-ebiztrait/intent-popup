<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;

class PopupExport implements FromCollection
{
    protected $request;
    public function __construct($request) { $this->request = $request; }

    public function collection()
    {
        $query = DB::table('popup_submissions')->select('id','name','email','phone','created_at');

        if ($s = $this->request->filter_name)  $query->where('name','like',"%$s%");
        if ($s = $this->request->filter_email) $query->where('email','like',"%$s%");
        if ($s = $this->request->filter_phone) $query->where('phone','like',"%$s%");

        $period = $this->request->period ?? '7';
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
                break;
        }

        return $query->get();
    }
}
