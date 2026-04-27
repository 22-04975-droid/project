<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends \Illuminate\Routing\Controller
{
    /**
     * Home page
     */
    public function index()
    {
        $meta = [
            'title'       => 'LAD Enterprises OPC – Solar Power & Clean Energy Solutions',
            'description' => 'Full-service solar power systems, CCTV cameras, deep well drilling, and glass & aluminum installation in Batangas, Philippines.',
        ];

        $services = [
            [
                'icon'     => 'fa-solar-panel',
                'color'    => '#22c55e',
                'title'    => 'Solar Power Systems',
                'desc'     => 'Grid-tie, off-grid, and solar hybrid installations for any scale.',
                'features' => ['On-grid & Off-grid', 'Battery Storage', 'Monitoring System', 'After-Sales Support'],
                'route'    => 'services.solar',
            ],
            [
                'icon'     => 'fa-camera',
                'color'    => '#3b82f6',
                'title'    => 'CCTV & Security',
                'desc'     => 'HD IP cameras and remote monitoring for 24/7 protection.',
                'features' => ['HD & 4K Cameras', 'Night Vision', 'Remote Access', 'Cloud Storage'],
                'route'    => 'services.cctv',
            ],
            [
                'icon'     => 'fa-water',
                'color'    => '#06b6d4',
                'title'    => 'Deep Well Drilling',
                'desc'     => 'Professional artesian well drilling and pump installation.',
                'features' => ['Artesian Drilling', 'Pump Installation', 'Water Testing', 'System Design'],
                'route'    => 'services.drilling',
            ],
            [
                'icon'     => 'fa-window-maximize',
                'color'    => '#f59e0b',
                'title'    => 'Glass & Aluminum',
                'desc'     => 'High-grade aluminum doors, windows, and curtain walls.',
                'features' => ['Aluminum Frames', 'Tempered Glass', 'Custom Design', 'Professional Fit'],
                'route'    => 'services.glass',
            ],
        ];

        $stats = [
            ['num' => '14',   'unit' => '+',   'label' => 'Years in Operation',   'icon' => 'fa-calendar-check'],
            ['num' => '500',  'unit' => '+',   'label' => 'Projects Completed',   'icon' => 'fa-diagram-project'],
            ['num' => '1200', 'unit' => '+',   'label' => 'Happy Clients',        'icon' => 'fa-face-smile'],
            ['num' => '4',    'unit' => 'MW+', 'label' => 'Solar Installed',      'icon' => 'fa-bolt'],
        ];

        $testimonials = [
            ['name' => 'Maria Santos',   'location' => 'Batangas City', 'rating' => 5, 'text' => 'LAD Enterprises installed our 8kW solar system and the results are incredible. Our electricity bill dropped by 90%. Professional team, clean installation!'],
            ['name' => 'Ricardo Flores', 'location' => 'Lipa City',     'rating' => 5, 'text' => 'Their CCTV installation was seamless. The team was knowledgeable, punctual, and the system works flawlessly. Highly recommend!'],
            ['name' => 'Angelica Cruz',  'location' => 'Nasugbu',       'rating' => 5, 'text' => 'The deep well drilling team was exceptional. They handled everything professionally and our water supply has been consistent ever since.'],
            ['name' => 'Jose Reyes',     'location' => 'Bauan',         'rating' => 5, 'text' => 'Beautiful aluminum windows and glass doors for our renovation. Great craftsmanship, fair pricing, and delivered on time. 10/10!'],
        ];

        $videos = [
            ['id' => 'YOUTUBE_ID_1', 'title' => '12kW Solar Hybrid Power System', 'location' => 'Batangas City'],
            ['id' => 'YOUTUBE_ID_2', 'title' => '11kW Solar Grid-Tie System II',  'location' => 'Lipa City'],
            ['id' => 'YOUTUBE_ID_3', 'title' => 'Aerial View Installation',       'location' => 'Nasugbu, Batangas'],
        ];

        return view('home', compact('meta', 'services', 'stats', 'testimonials', 'videos'));
    }

    public function about()    { return view('about'); }
    public function projects() { return view('projects'); }
    public function products() { return view('products'); }
    public function contact()  { return view('contact'); }

    // Services
    public function solar()    { return view('services.solar'); }
    public function cctv()     { return view('services.cctv'); }
    public function drilling() { return view('services.drilling'); }
    public function glass()    { return view('services.glass'); }

    /**
     * Handle contact form
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'service' => 'required|string',
            'message' => 'required|string|max:2000',
        ]);

        // TODO: Send email via Mail::to('info@ladenterprises.ph')->send(new ContactMail($validated));

        return back()->with('success', 'Thank you! We\'ll get back to you within 24 hours.');
    }
}
