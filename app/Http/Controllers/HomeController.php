<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Inquiry;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        $services = [
            [
                'title' => 'Laser Cutting',
                'description' => 'Precision laser cutting services for various materials with high accuracy and clean edges.',
                'icon' => 'laser-icon',
                'route' => 'services.laser-cutting'
            ],
            [
                'title' => 'Fabrication',
                'description' => 'Custom metal fabrication services for industrial and commercial applications.',
                'icon' => 'fabrication-icon',
                'route' => 'services.fabrication'
            ],
            [
                'title' => 'Banding',
                'description' => 'Professional banding solutions for packaging and industrial applications.',
                'icon' => 'banding-icon',
                'route' => 'services.banding'
            ],
            [
                'title' => 'Machinery Development',
                'description' => 'Complete machinery development and manufacturing solutions.',
                'icon' => 'machinery-icon',
                'route' => 'services.machinery-development'
            ],
            [
                'title' => 'Garbage Machine Manufacturing',
                'description' => 'Specialized garbage processing and waste management machinery.',
                'icon' => 'garbage-icon',
                'route' => 'services.garbage-machines'
            ],
            [
                'title' => 'Elevator Parts Manufacturing',
                'description' => 'High-quality elevator components and parts manufacturing.',
                'icon' => 'elevator-icon',
                'route' => 'services.elevator-parts'
            ],
            [
                'title' => 'Camera Sales & Service',
                'description' => 'Professional camera equipment sales and comprehensive service solutions.',
                'icon' => 'camera-icon',
                'route' => 'services.camera-service'
            ],
            [
                'title' => 'Industrial Racks',
                'description' => 'Custom shoe racks and all types of industrial storage solutions.',
                'icon' => 'rack-icon',
                'route' => 'services.industrial-racks'
            ]
        ];

        return view('pages.services', compact('services'));
    }

    public function laserCutting() { return view('pages.services.laser-cutting'); }
    public function fabrication() { return view('pages.services.fabrication'); }
    public function banding() { return view('pages.services.banding'); }
    public function machineryDevelopment() { return view('pages.services.machinery-development'); }
    public function garbageMachines() { return view('pages.services.garbage-machines'); }
    public function elevatorParts() { return view('pages.services.elevator-parts'); }
    public function cameraService() { return view('pages.services.camera-service'); }
    public function industrialRacks() { return view('pages.services.industrial-racks'); }

    public function updateInquiryStatus(Request $request, $id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->status = $request->status;
        $inquiry->save();
        
        return back()->with('success', 'Status updated successfully!');
    }

    public function products()
    {
        return view('pages.products');
    }

    public function gallery()
    {
        return view('pages.gallery');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitInquiry(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'service' => 'required|string',
            'message' => 'required|string|max:1000'
        ]);

        Inquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'service' => $request->service,
            'message' => $request->message
        ]);

        return back()->with('success', 'Thank you for your inquiry. We will contact you soon!');
    }
}