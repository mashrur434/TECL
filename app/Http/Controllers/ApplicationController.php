<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Mail\ApplicationMail;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller
{
    public function create()
    {
        return view('apply');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'address' => 'required',
        'pdf_file' => 'required|mimes:pdf|max:10000',
    ]);

    $path = $request
        ->file('pdf_file')
        ->store('applications', 'public');

    $application = Application::create([
        'name' => $request->name,
        'email' => $request->email,
        'address' => $request->address,
        'pdf_file' => $path,
    ]);

    $setting = Setting::first();

        if ($setting && $setting->admin_email) {
            Mail::to($setting->admin_email)
                ->send(new ApplicationMail($application));
        }

    return redirect()
        ->back()
        ->with('success', 'Application submitted');
}
}