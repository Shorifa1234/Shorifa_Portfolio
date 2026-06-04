<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use App\Models\Service;
use App\Models\Project;
use App\Models\Skill;
use App\Mail\NewContactMail;

class PortfolioController extends Controller
{
    public function index()
    {
        $data = [
            'name'    => 'Shorifa Akter',
            'title'   => 'AI Automation Specialist',
            'tagline' => 'I build intelligent automation systems that eliminate repetitive work and unlock real business growth.',
            'github'  => 'https://github.com/shorifa1234',
            'email'   => 'shorifaakter825@gmail.com',

            'services' => Service::active()->get(),
            'projects' => Project::active()->get(),
            'skills'   => Skill::active()->pluck('name'),

            'process' => [
                ['step' => '01', 'title' => 'Discovery & Audit',  'desc' => 'We map your current workflows, identify automation opportunities, and measure the potential ROI.'],
                ['step' => '02', 'title' => 'Build & Automate',   'desc' => 'I design and build the automation solution — from AI agents to data pipelines — tailored to your stack.'],
                ['step' => '03', 'title' => 'Deploy & Optimize',  'desc' => 'We go live, monitor performance, iterate fast, and ensure the system delivers measurable results.'],
            ],

            'stats' => [
                ['value' => '50+',  'label' => 'Automation Projects'],
                ['value' => '30+',  'label' => 'Happy Clients'],
                ['value' => '80%',  'label' => 'Time Saved Avg.'],
                ['value' => '100%', 'label' => 'Client Satisfaction'],
            ],
        ];

        return view('portfolio', $data);
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        $contact = Contact::create($validated);

        try {
            Mail::to(env('MAIL_TO', 'shorifaakter825@gmail.com'))
                ->send(new NewContactMail($contact));
        } catch (\Exception $e) {
            // Mail fail হলেও form submit হবে
        }

        return back()->with('success', 'Thank you! I will get back to you within 24 hours.');
    }
}
