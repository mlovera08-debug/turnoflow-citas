<?php

namespace App\Modules\Web\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function appointments(): View
    {
        return view('web.admin.appointments');
    }

    public function services(): View
    {
        return view('web.admin.services');
    }

    public function specialists(): View
    {
        return view('web.admin.specialists');
    }

    public function schedules(): View
    {
        return view('web.admin.schedules');
    }
}
