<?php

namespace App\Modules\Web\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class LookupAppointmentController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('web.lookup', [
            'initialCode' => (string) $request->query('code', ''),
            'initialEmail' => (string) $request->query('email', ''),
        ]);
    }
}
