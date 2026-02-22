<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KaryaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $karyas = Karya::with('user')->where('status', 'approved')->latest()->paginate(9);
        return view('karya.index', compact('karyas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('karya.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $path = $request->file('cover_image')->store('karyas', 'public');

        Karya::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'cover_image' => $path,
        ]);

        return redirect()->route('dashboard')->with('success', 'Karya berhasil diunggah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Karya $karya)
    {
        // Only show if approved, OR if owner, OR if admin
        if ($karya->status !== 'approved') {
            if (!auth()->check() || (auth()->id() !== $karya->user_id && !auth()->user()->isAdmin())) {
                abort(404);
            }
        }

        return view('karya.show', compact('karya'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Karya $karya)
    {
        if ($karya->user_id !== auth()->id()) {
            abort(403);
        }
        return view('karya.edit', compact('karya'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karya $karya)
    {
        if ($karya->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'content' => $request->content,
        ];

        if ($request->hasFile('cover_image')) {
            // Delete old image
            Storage::disk('public')->delete($karya->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('karyas', 'public');
        }

        $karya->update($data);

        return redirect()->route('dashboard')->with('success', 'Karya berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Karya $karya)
    {
        if ($karya->user_id !== auth()->id()) {
            abort(403);
        }

        Storage::disk('public')->delete($karya->cover_image);
        $karya->delete();

        return redirect()->route('dashboard')->with('success', 'Karya berhasil dihapus!');
    }
}
