<?php

namespace App\Http\Controllers;

use App\Models\Engineer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EngineerController extends Controller
{
    public function AllEngineer(Request $request)
    {
        $level = in_array($request->level, Engineer::LEVELS, true) ? $request->level : null;
        $engineers = Engineer::with('warehouses')->when($level, fn ($q) => $q->where('level', $level))->latest()->get();
        return view('admin.engineer.all_engineer', compact('engineers', 'level'));
    } //End Method

    public function AddEngineer(Request $request)
    {
        $level = in_array($request->level, Engineer::LEVELS, true) ? $request->level : null;
        $warehouses = $this->warehouses();
        return view('admin.engineer.add_engineer', compact('level', 'warehouses'));
    } //End Method

    public function StoreEngineer(Request $request)
    {
        $engineer = Engineer::create($this->validated($request));
        $engineer->warehouses()->sync($request->warehouse_ids);

        return redirect()->route('all.engineer', ['level' => $engineer->level])->with([
            'message' => 'Engineer Added Successfully',
            'alert-type' => 'success',
        ]);
    } //End Method

    public function EditEngineer($id)
    {
        $engineer = Engineer::with('warehouses')->findOrFail($id);
        $warehouses = $this->warehouses();
        return view('admin.engineer.edit_engineer', compact('engineer', 'warehouses'));
    } //End Method

    public function UpdateEngineer(Request $request, $id)
    {
        $engineer = Engineer::findOrFail($id);
        $engineer->update($this->validated($request, $engineer->id));
        $engineer->warehouses()->sync($request->warehouse_ids);

        return redirect()->route('all.engineer', ['level' => $engineer->level])->with([
            'message' => 'Engineer Updated Successfully',
            'alert-type' => 'success',
        ]);
    } //End Method

    public function DeleteEngineer($id)
    {
        $engineer = Engineer::findOrFail($id);
        $engineer->warehouses()->detach();
        $engineer->delete();

        return redirect()->back()->with([
            'message' => 'Engineer Deleted Successfully',
            'alert-type' => 'success',
        ]);
    } //End Method

    private function warehouses()
    {
        return User::role('WarehouseManager')->orderBy('username')->get(['users.id', 'users.username']);
    }

    private function validated(Request $request, $ignoreId = null): array
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('engineers', 'email')->ignore($ignoreId)],
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'level' => ['required', Rule::in(Engineer::LEVELS)],
            'warehouse_ids' => 'required|array|min:1',
            'warehouse_ids.*' => 'integer|exists:users,id',
        ], [
            'phone.regex' => 'Enter a valid 10 digit mobile number.',
            'email.unique' => 'This email is already added.',
            'warehouse_ids.required' => 'Select at least one warehouse.',
        ]);
        unset($data['warehouse_ids']);
        return $data;
    }
}
