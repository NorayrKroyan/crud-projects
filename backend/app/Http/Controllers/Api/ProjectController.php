<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->query('q', ''));
        $perPage = (int)$request->query('per_page', 25);
        if ($perPage < 1) $perPage = 25;
        if ($perPage > 200) $perPage = 200;

        $qb = Project::query();

        if ($q !== '') {
            $qb->where(function ($w) use ($q) {
                $w->where('projectname', 'like', '%' . $q . '%')
                    ->orWhere('drive_url', 'like', '%' . $q . '%');
            });
        }

        $p = $qb->orderBy('orderby')->paginate($perPage);

        return response()->json([
            'data' => $p->items(),
            'meta' => [
                'current_page' => $p->currentPage(),
                'per_page' => $p->perPage(),
                'total' => $p->total(),
                'last_page' => $p->lastPage(),
                'from' => $p->firstItem() ?? 0,
                'to' => $p->lastItem() ?? 0,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'projectname' => ['required', 'string', 'max:45'],
            'drive_url' => ['nullable', 'string', 'max:255'],
            'defaultopen' => ['nullable', 'integer'],
        ]);

        $data['orderby'] = (Project::max('orderby') ?? 0) + 1;

        return Project::create($data);
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $data = $request->validate([
            'projectname' => ['required', 'string', 'max:45'],
            'drive_url' => ['nullable', 'string', 'max:255'],
            'defaultopen' => ['nullable', 'integer'],
        ]);

        $project->update($data);

        return $project;
    }

    public function destroy($id)
    {
        Project::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }

    public function reorder(Request $request)
    {
        // accept either: [ {id, orderby}, ... ] OR { items: [ ... ] }
        $items = $request->input('items', $request->all());

        $validated = validator($items, [
            '*.id' => 'required|integer',
            '*.orderby' => 'required|integer',
        ])->validate();

        DB::transaction(function () use ($validated) {
            foreach ($validated as $row) {
                Project::where('idprojects', $row['id'])
                    ->update(['orderby' => $row['orderby']]);
            }
        });

        return response()->json(['ok' => true]);
    }
}
