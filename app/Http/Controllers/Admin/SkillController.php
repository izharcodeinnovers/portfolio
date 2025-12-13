<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::latest()->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.form', [
            'skill' => new Skill(),
        ]);
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.form', compact('skill'));
    }

    public function store(Request $request)
    {
        Skill::create($this->validatedData($request));

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill created successfully');
    }

    public function update(Request $request, Skill $skill)
    {
        $skill->update($this->validatedData($request));

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill updated successfully');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return back()->with('success', 'Skill deleted successfully');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'category' => 'required|string|max:255',
            'items' => 'nullable|string', // comma-separated
        ]);

        $data['items'] = array_filter(
            array_map('trim', explode(',', $request->items ?? ''))
        );

        return $data;
    }
}
