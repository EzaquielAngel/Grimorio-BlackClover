<?php

namespace App\Http\Controllers;

use App\Models\Spell;
use Illuminate\Http\Request;

class SpellController extends Controller
{
    public function index()
    {
        $spells = auth()->user()->spells()->latest()->get();

        return view('spells.index', compact('spells'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|max:1000',
        ]);

        auth()->user()->spells()->create($data);

        return redirect()->route('spells.index');
    }

    public function update(Spell $spell)
    {
        abort_if($spell->user_id !== auth()->id(), 403);

        $spell->update(['completed' => ! $spell->completed]);

        return redirect()->route('spells.index');
    }

    public function destroy(Spell $spell)
    {
        abort_if($spell->user_id !== auth()->id(), 403);

        $spell->delete();

        return redirect()->route('spells.index');
    }
}