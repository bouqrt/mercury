<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    private function owned(string $id)
    {
        return Group::where('user_id', auth()->id())->findOrFail($id);
    }

    public function index()
    {
        $groups = Group::where('user_id', auth()->id())->withCount('contacts')->orderBy('name')->paginate(20);

        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create', ['group' => new Group]);
    }

    public function edit(string $group)
    {
        return view('groups.create', ['group' => $this->owned($group)]);
    }

    public function store(Request $request)
    {
        Group::create($request->validate(['name' => 'required|string|max:150']) + ['user_id' => auth()->id()]);

        return redirect()->route('groups.index');
    }

    public function update(Request $request, string $group)
    {
        $this->owned($group)->update($request->validate(['name' => 'required|string|max:150']));

        return redirect()->route('groups.index');
    }

    public function destroy(string $group)
    {
        $this->owned($group)->delete();

        return redirect()->route('groups.index')->with('success', 'Groupe supprimé. Les contacts sont conservés.');
    }
}
