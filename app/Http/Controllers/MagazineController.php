<?php

namespace App\Http\Controllers;

use App\Models\Magazine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MagazineController extends Controller
{
    public function index()
    {
        $magazines = Magazine::all();
        return view('magazines.index', compact('magazines'));
    }

    public function create()
    {
        return view('magazines.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'edition' => 'required|string|max:255',
            'month_year' => 'required|string|max:255',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
            'file' => 'required|mimes:pdf|max:10000',
        ]);

        if ($request->hasFile('cover_image')) {
            $coverImage = $request->file('cover_image');
            $coverImageName = time() . '_' . $coverImage->getClientOriginalName();
            $coverImagePath = $coverImage->storeAs('covers', $coverImageName, 'public');
            $validated['cover_image'] = $coverImagePath;
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('magazines', $fileName, 'public');
            $validated['file'] = $filePath;
        }

        Magazine::create($validated);

        return redirect()->route('magazines.index')->with('success', 'Magazine created successfully.');
    }

    public function show(Magazine $magazine)
    {
        return view('magazines.show', compact('magazine'));
    }

    public function edit(Magazine $magazine)
    {
        return view('magazines.edit', compact('magazine'));
    }

    public function update(Request $request, Magazine $magazine)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'edition' => 'required|string|max:255',
            'month_year' => 'required|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
            'file' => 'nullable|mimes:pdf|max:10000',
        ]);

        if ($request->hasFile('cover_image')) {
            // Delete old cover image
            Storage::disk('public')->delete($magazine->cover_image);
            
            $coverImage = $request->file('cover_image');
            $coverImageName = time() . '_' . $coverImage->getClientOriginalName();
            $coverImagePath = $coverImage->storeAs('covers', $coverImageName, 'public');
            $validated['cover_image'] = $coverImagePath;
        }

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($magazine->file);
            
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('magazines', $fileName, 'public');
            $validated['file'] = $filePath;
        }

        $magazine->update($validated);

        return redirect()->route('magazines.index')->with('success', 'Magazine updated successfully.');
    }

    public function destroy(Magazine $magazine)
    {
        Storage::disk('public')->delete($magazine->cover_image);
        Storage::disk('public')->delete($magazine->file);
        
        $magazine->delete();

        return redirect()->route('magazines.index')->with('success', 'Magazine deleted successfully.');
    }

     public function download(Magazine $magazine)
    {
        $filePath = storage_path('app/public/' . $magazine->file);
        
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->download($filePath);
    }
}