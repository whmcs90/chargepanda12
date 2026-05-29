<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationField\RegistrationFieldCreateRequest;
use App\Http\Requests\RegistrationField\RegistrationFieldUpdateRequest;
use App\Services\RegistrationFieldService;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;

class AdminRegistrationFieldController extends Controller
{
    public function __construct(protected RegistrationFieldService $service) {}

    public function index()
    {
        return view('admin.registration_fields.index', [
            'title'  => 'Registration Fields',
            'fields' => $this->service->getAll(),
        ]);
    }

    public function create()
    {
        return view('admin.registration_fields.create', [
            'title' => 'Add Registration Field',
        ]);
    }

    public function store(RegistrationFieldCreateRequest $request)
    {
        $this->service->create($request->validated(), $request->input('options_raw'));

        Flash::success('Field created successfully.');

        return redirect()->route('ch-admin.registration-fields.index');
    }

    public function edit($id)
    {
        return view('admin.registration_fields.edit', [
            'title' => 'Edit Registration Field',
            'field' => $this->service->find($id),
        ]);
    }

    public function update(RegistrationFieldUpdateRequest $request, $id)
    {
        $this->service->update($request->validated(), $id, $request->input('options_raw'));

        Flash::success('Field updated successfully.');

        return redirect()->route('ch-admin.registration-fields.index');
    }

    public function destroy($id)
    {
        $this->service->delete($id);

        Flash::success('Field deleted successfully.');

        return redirect()->route('ch-admin.registration-fields.index');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array']);

        $this->service->reorder($request->input('order'));

        return response()->json(['success' => true]);
    }
}
