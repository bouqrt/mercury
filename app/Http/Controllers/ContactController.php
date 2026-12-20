<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    private function mine()
    {
        return Contact::where('user_id', auth()->id());
    }

    private function groups()
    {
        return Group::where('user_id', auth()->id())->orderBy('name')->get();
    }

    private function owned(string $id)
    {
        return $this->mine()->with('group')->findOrFail($id);
    }

    public function index(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:100', 'group_id' => 'nullable|integer',
            'favorite' => 'nullable|boolean', 'sort' => 'nullable|in:recent,name,company']);
        $total = $this->mine()->count();
        $favorites = $this->mine()->where('favorite', true)->count();
        $groups = $this->groups();
        $query = $this->mine()->with('group');
        if ($request->filled('search')) {
            $term = '%'.$request->search.'%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term)
                ->orWhere('phone', 'like', $term)->orWhere('company', 'like', $term));
        }
        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }
        if ($request->boolean('favorite')) {
            $query->where('favorite', true);
        }
        if (in_array($request->sort, ['name', 'company'], true)) {
            $query->orderBy($request->sort);
        }
        $contacts = $query->orderByDesc('id')->paginate(12)->withQueryString();

        return view('contacts.index', compact('contacts', 'groups', 'total', 'favorites'));
    }

    public function create()
    {
        return view('contacts.create', ['contact' => new Contact, 'groups' => $this->groups()]);
    }

    public function edit(string $contact)
    {
        return view('contacts.create', ['contact' => $this->owned($contact), 'groups' => $this->groups()]);
    }

    public function show(string $contact)
    {
        $item = $this->owned($contact);
        $notes = DB::table('interactions')->where('contact_id', $contact)->latest()->orderByDesc('id')->paginate(10);

        return view('contacts.show', ['contact' => $item, 'notes' => $notes]);
    }

    private function fields(Request $request, ?Contact $item = null): array
    {
        $request->merge(['email' => is_string($request->email) ? strtolower($request->email) : null]);

        return $request->validate([
            'name' => 'required|string|max:150',
            'email' => ['required', 'email', 'max:255', Rule::unique('contacts')->where('user_id', auth()->id())->ignore($item?->id)],
            'phone' => ['nullable', 'string', 'regex:/^\+?[0-9 ().-]{5,30}$/'],
            'company' => 'nullable|string|max:150',
            'group_id' => ['nullable', 'integer', Rule::exists('groups', 'id')->where('user_id', auth()->id())],
        ]);
    }

    public function store(Request $request)
    {
        $item = Contact::create($this->fields($request) + ['user_id' => auth()->id()]);

        return redirect()->route('contacts.show', $item)->with('success', 'Contact ajouté.');
    }

    public function update(Request $request, string $contact)
    {
        $item = $this->owned($contact);
        $item->update($this->fields($request, $item));

        return redirect()->route('contacts.show', $item)->with('success', 'Fiche mise à jour.');
    }

    public function destroy(string $contact)
    {
        $this->owned($contact)->delete();

        return redirect()->route('contacts.index')->with('success', 'Contact supprimé.');
    }

    public function favorite(string $contact)
    {
        $item = $this->owned($contact);
        $item->update(['favorite' => ! $item->favorite]);

        return back();
    }

    public function note(Request $request, string $contact)
    {
        $item = $this->owned($contact);
        $fields = $request->validate(['kind' => 'required|in:Note,Appel,Entretien,Message', 'body' => 'required|string|max:3000']);
        DB::table('interactions')->insert($fields + ['contact_id' => $item->id, 'created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('contacts.show', $item)->with('success', 'Interaction enregistrée.');
    }

    public function export()
    {
        $items = $this->mine()->with('group')->orderBy('id');

        return response()->streamDownload(function () use ($items) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['name', 'email', 'phone', 'company', 'group'], ';', '"', '');
            foreach ($items->lazyById() as $item) {
                $row = [$item->name, $item->email, $item->phone, $item->company, $item->group?->name];
                $safe = array_map(fn ($cell) => preg_match('/^[\s]*[=+@-]/u', (string) $cell) ? "'".$cell : $cell, $row);
                fputcsv($out, $safe, ';', '"', '');
            }
            fclose($out);
        }, 'contacts.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store']);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|max:2048']);
        $stream = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($stream, 0, ';', '"', '');
        if ($header !== ['name', 'email', 'phone', 'company', 'group']) {
            return back()->withErrors(['file' => 'En-tête attendu : name;email;phone;company;group']);
        }
        $rows = [];
        while (($row = fgetcsv($stream, 0, ';', '"', '')) !== false) {
            if (count($row) !== 5 || count($rows) >= 500) {
                return back()->withErrors(['file' => 'Maximum 500 lignes et cinq colonnes par ligne.']);
            }
            [$name,$email,$phone,$company,$group] = array_map(fn ($v) => preg_replace("/^'(?=[=+@-])/u", '', trim($v)), $row);
            $rows[] = compact('name', 'email', 'phone', 'company', 'group');
        }
        fclose($stream);
        validator(['rows' => $rows], ['rows' => 'required|array', 'rows.*.name' => 'required|string|max:150',
            'rows.*.email' => 'required|email|max:255', 'rows.*.phone' => ['nullable', 'regex:/^\+?[0-9 ().-]{5,30}$/'],
            'rows.*.company' => 'nullable|string|max:150', 'rows.*.group' => 'nullable|string|max:150'])->validate();
        $added = DB::transaction(function () use ($rows) {
            $added = 0;
            $owner = ['user_id' => auth()->id()];
            foreach ($rows as $row) {
                $email = strtolower($row['email']);
                if ($this->mine()->where('email', $email)->exists()) {
                    continue;
                }
                $group = $row['group'] ? Group::firstOrCreate($owner + ['name' => $row['group']]) : null;
                Contact::create($owner + ['name' => $row['name'], 'email' => $email, 'company' => $row['company'], 'phone' => $row['phone'], 'group_id' => $group?->id]);
                $added++;
            }

            return $added;
        });

        return redirect()->route('contacts.index')->with('success',"$added contact(s) ajouté(s).");
    }
}
