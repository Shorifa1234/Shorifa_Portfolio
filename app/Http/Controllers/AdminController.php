<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Service;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ── AUTH ──────────────────────────────────────────────

    public function loginForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.index');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $adminEmail    = config('admin.email',    env('ADMIN_EMAIL',    'atsdatascraper@gmail.com'));
        $adminPassword = config('admin.password', env('ADMIN_PASSWORD', 'admin1234'));

        if ($request->email === $adminEmail && $request->password === $adminPassword) {
            session(['admin_logged_in' => true, 'admin_email' => $request->email]);
            return redirect()->route('admin.index');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_email']);
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    // ── CONTACTS ──────────────────────────────────────────

    public function index()
    {
        $contacts = Contact::latest()->paginate(15);
        $stats = [
            'total'   => Contact::count(),
            'new'     => Contact::where('status', 'new')->count(),
            'read'    => Contact::where('status', 'read')->count(),
            'replied' => Contact::where('status', 'replied')->count(),
        ];
        return view('admin.index', compact('contacts', 'stats'));
    }

    public function show(Contact $contact)
    {
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }
        return view('admin.show', compact('contact'));
    }

    public function updateStatus(Request $request, Contact $contact)
    {
        $request->validate(['status' => 'required|in:new,read,replied']);
        $contact->update(['status' => $request->status]);
        return back()->with('success', 'Status updated.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.index')->with('success', 'Message deleted.');
    }

    // ── SERVICES ──────────────────────────────────────────

    public function services()
    {
        $items = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('items'));
    }

    public function serviceCreate() { return view('admin.services.form', ['item' => new Service()]); }

    public function serviceStore(Request $request)
    {
        $data = $request->validate([
            'icon'        => 'required|string|max:60',
            'title'       => 'required|string|max:150',
            'description' => 'required|string',
            'sort_order'  => 'integer',
            'is_active'   => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        Service::create($data);
        return redirect()->route('admin.services')->with('success', 'Service added.');
    }

    public function serviceEdit(Service $service) { return view('admin.services.form', ['item' => $service]); }

    public function serviceUpdate(Request $request, Service $service)
    {
        $data = $request->validate([
            'icon'        => 'required|string|max:60',
            'title'       => 'required|string|max:150',
            'description' => 'required|string',
            'sort_order'  => 'integer',
            'is_active'   => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $service->update($data);
        return redirect()->route('admin.services')->with('success', 'Service updated.');
    }

    public function serviceDestroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services')->with('success', 'Service deleted.');
    }

    // ── PROJECTS ──────────────────────────────────────────

    public function projects()
    {
        $items = Project::orderBy('sort_order')->get();
        return view('admin.projects.index', compact('items'));
    }

    public function projectCreate() { return view('admin.projects.form', ['item' => new Project()]); }

    public function projectStore(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'required|string',
            'link'        => 'nullable|url',
            'tags'        => 'nullable|string|max:255',
            'sort_order'  => 'integer',
            'is_active'   => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        Project::create($data);
        return redirect()->route('admin.projects')->with('success', 'Project added.');
    }

    public function projectEdit(Project $project) { return view('admin.projects.form', ['item' => $project]); }

    public function projectUpdate(Request $request, Project $project)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'required|string',
            'link'        => 'nullable|url',
            'tags'        => 'nullable|string|max:255',
            'sort_order'  => 'integer',
            'is_active'   => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $project->update($data);
        return redirect()->route('admin.projects')->with('success', 'Project updated.');
    }

    public function projectDestroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects')->with('success', 'Project deleted.');
    }

    // ── SKILLS ────────────────────────────────────────────

    public function skills()
    {
        $items = Skill::orderBy('sort_order')->get();
        return view('admin.skills.index', compact('items'));
    }

    public function skillStore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100', 'sort_order' => 'integer']);
        Skill::create(['name' => $request->name, 'sort_order' => $request->sort_order ?? 0]);
        return redirect()->route('admin.skills')->with('success', 'Skill added.');
    }

    public function skillDestroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('admin.skills')->with('success', 'Skill deleted.');
    }
}
