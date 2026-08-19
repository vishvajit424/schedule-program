<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Speaker;

class SpeakerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.speakers.speakers-list', ['title' => 'Speakers']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.speakers.speakers-create', ['title' => 'Speakers Form']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname'      => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone_no'      => 'nullable|string|max:30',
            'country'       => 'nullable|string|max:100',
            'speaker_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        // Upload image
        if ($request->hasFile('speaker_image')) {
            $validated['speaker_image'] = $request
                ->file('speaker_image')
                ->store('speakers', 'public');
        }

        Speaker::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Speaker added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
