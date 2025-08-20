<?php
namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Middleware untuk method admin
        $this->middleware(function ($request, $next) {
            if (Auth::user()->level !== 'SuperAdmin' && Auth::user()->level !== 'Admin') {
                Alert::error('Akses Ditolak', 'Anda tidak memiliki akses ke halaman ini');
                return redirect()->back();
            }
            return $next($request);
        })->only(['index', 'show', 'destroy']);
    }

    public function index()
    {
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
            abort(403, 'Unauthorized');
        }
        $banners = Banner::all();
        return view('admin.Banner.index', compact('banners'));
    }

    public function create()
    {
        if (!in_array(Auth::user()->level, ['Admin', 'SuperAdmin'])) {
        abort(403, 'Unauthorized');
        }

        return view('admin.Banner.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'anchor' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:5048',
        ]);

        $imagePath = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'anchor' => $request->anchor,
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Banner berhasil diunggah!');
    }

    public function destroy(Banner $banner)
    {
        if (file_exists(public_path('storage/' . $banner->image))) {
            unlink(public_path('storage/' . $banner->image));
        }

        $banner->delete();

        return redirect()->back()->with('success', 'Banner berhasil dihapus!');
    }

    public function edit(Banner $banner)
    {
        return view('admin.Banner.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'anchor' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5048',
        ]);

        $data = $request->only(['title', 'subtitle', 'description', 'anchor']);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('banners', 'public');
            $data['image'] = $imagePath;
        }
        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil diupdate!');
    }
}