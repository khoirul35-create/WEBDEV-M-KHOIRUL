<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use Illuminate\Support\Facades\Storage;

class TrainingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainings = Training::all();
        return view('trainings.index', compact('trainings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('trainings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $imagePath = $request->file('image')
                         ->store('trainings', 'public');

        Training::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath
    ]);

    return redirect('/');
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
         $training = Training::findOrFail($id);

        return view('trainings.edit', compact('training'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)

{
    $training = Training::findOrFail($id);

    $data = [
        'title' => $request->title,
        'description' => $request->description,
    ];

    if ($request->hasFile('image')) {

        Storage::disk('public')->delete($training->image);

        $data['image'] = $request->file('image')
                                 ->store('trainings', 'public');
    }

    $training->update($data);

    return redirect('/')
           ->with('success', 'Karya berhasil diperbarui');
}
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $training = Training::findOrFail($id);

        // Hapus gambar dari storage
        Storage::disk('public')->delete($training->image);

        // Hapus data dari database
        $training->delete();

        return redirect('/')
                ->with('success', 'Karya berhasil dihapus');
    }
}
