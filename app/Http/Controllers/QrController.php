<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;
use Illuminate\Validation\Rule;

class QrController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        return view('admin.qr.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.qr.create');
    }

    public function updateStatus(string $id)
    {
        $table = Table::findOrFail($id);
        $table->update([
            'status' => !$table->status
        ]);
        return redirect()->route('qr.index')
            ->with('success', 'Table status updated successfully');
    }

    public function edit(string $id)
    {
        $table = Table::find($id);
        return view('admin.qr.edit', compact('table'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tables', 'table_number')
                    ->whereNull('deleted_at'),
            ],
        ]);

        $validated['status'] = 1;
        Table::create($validated);
        return redirect()
            ->route('qr.index')
            ->with('success', 'Table created successfully');
    }

    public function update(Request $request, $id)
    {
        $table = Table::findOrFail($id);

        $validated = $request->validate([
            'table_number' => 'required|string|max:255|unique:tables,table_number,' . $id,
        ]);

        $table->update($validated);

        return redirect()
            ->route('qr.index')
            ->with('success', 'Table updated successfully');
    }

    public function destroy(string $id)
    {
        $table = Table::findOrFail($id);
        $table->delete();
        return redirect()->route('qr.index')
            ->with('success', 'Table deleted successfully');
    }

    public function print($id)
    {
        $table = Table::findOrFail($id);
        return view('admin.qr.print', compact('table'));
    }

    public function printAll()
    {
        $tables = Table::where('status', 1)
            ->orderBy('table_number')
            ->get();

        return view('admin.qr.print-all', compact('tables'));
    }
}
