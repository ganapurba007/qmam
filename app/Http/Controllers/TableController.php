<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::where('status', 1)->orderBy('table_number', 'asc')->get();

        return view('customer.home', compact('tables'));
    }
}
