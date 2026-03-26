<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ninja;

class NinjaController extends Controller
{
  public function index()
{
    $ninjas = Ninja::all(); // fetch all ninjas from database
    return view('ninjas.index', [
        'ninjas' => $ninjas
    ]);
}
public function store(Request $request)
{
    Ninja::create([
        'name' => $request->name,
        'skill' => $request->skill,
        'age' => $request->age
    ]);

    return redirect('/ninjas');
}
    public function show($id)
    {
        $ninjas = [
            1 => ['name' => 'Ryu', 'skill' => 'Stealth'],
            2 => ['name' => 'Ken', 'skill' => 'Combat'],
            3 => ['name' => 'Shinobi', 'skill' => 'Weapons']
        ];

        if (!array_key_exists($id, $ninjas)) {
            abort(404);
        }

        return view('ninjas.show', [
            'ninja' => $ninjas[$id]
        ]);
    }

    public function create()
    {
        return view('ninjas.create');
    }
    public function edit($id)
{
    $ninja = Ninja::findOrFail($id); // get ninja from DB or fail
    return view('ninjas.edit', ['ninja' => $ninja]);
}
public function update(Request $request, $id)
{
    $ninja = Ninja::findOrFail($id);
    $ninja->update([
        'name' => $request->name,
        'skill' => $request->skill,
        'age' => $request->age
    ]);

    return redirect('/ninjas');
}
public function destroy($id)
{
    $ninja = Ninja::findOrFail($id);
    $ninja->delete();
    return redirect('/ninjas');
}
}
