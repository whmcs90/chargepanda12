<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserBulkDestroyRequest;
use App\Http\Requests\User\UserCreateRequest;
use App\Http\Requests\User\UserUpdateRequest;
use App\Models\Country;
use App\Models\Role;
use App\Models\State;
use App\Services\RegistrationFieldService;
use App\Services\UserService;
use Laracasts\Flash\Flash;

class AdminUserController extends Controller
{
    protected $data = [];

    public function __construct(
        private UserService $userService,
        private RegistrationFieldService $registrationFieldService,
    ) {
        $this->data['roles'] = Role::pluck('display_name', 'id');
    }

    public function index()
    {
        $this->data['title'] = 'Users';

        $searchTerm = \request('search');
        $verification_status = \request('verification_status');
        $role = \request('role');

        $this->data['users'] = $this->userService->getUsers($searchTerm, $verification_status, $role);

        return view('admin.user.index', $this->data);
    }

    public function create()
    {
        $this->data['title'] = 'Add new User';
        $this->data['states'] = [];
        $this->data['countries'] = Country::all()->pluck('name', 'id')->toArray();
        $this->data['registrationFields'] = $this->registrationFieldService->getAll();

        return view('admin.user.create', $this->data);
    }

    public function store(UserCreateRequest $request)
    {
        try {
            $user = $this->userService->create($request->all());
        } catch (\Exception $ex) {
            return redirect()->back()
                ->withInput()
                ->withErrors($ex->getMessage());
        }

        Flash::success('User added successfully.');

        return redirect()->route('ch-admin.user.edit', [$user->id]);
    }

    public function edit($id)
    {
        $this->data['title'] = 'Edit User';
        $this->data['user'] = $this->userService->find($id);
        $this->data['user']->load('meta');
        $this->data['registrationFields'] = $this->registrationFieldService->getAll();

        if ($this->data['user']->billingAddress && $this->data['user']->billingAddress->country_id) {
            $this->data['states'] = State::where('country_id', $this->data['user']->billingAddress->country_id)->pluck('name', 'id')->toArray();
        } else {
            $this->data['states'] = [];
        }

        $this->data['countries'] = Country::all()->pluck('name', 'id')->toArray();

        return view('admin.user.edit', $this->data);
    }

    public function update(UserUpdateRequest $request, $id)
    {
        try {
            $this->userService->update($request->all(), $id);
        } catch (\Exception $ex) {
            return redirect()->back()
                ->withInput()
                ->withErrors($ex->getMessage());
        }

        Flash::success('User updated successfully.');

        return redirect()->route('ch-admin.user.edit', [$id]);
    }

    public function destroy($id)
    {
        if ($this->userService->delete($id)) {
            Flash::message('User#' . $id . ' deleted successfully.');

            return redirect()->route('ch-admin.user.index');
        } else {
            return redirect()->back()->withErrors('Operation failed. Please try again.');
        }
    }

    public function bulkDestroy(UserBulkDestroyRequest $request)
    {
        $validateData = $request->validated();

        try {
            $this->userService->deleteUsers($validateData['user_ids']);
            Flash::success('Users deleted successfully.');
            return response()->json(['success' => true]);
        } catch (\Exception $ex) {
            Flash::error('Failed to delete users: ' . $ex->getMessage());
            return response()->json(['success' => false]);
        }
    }
}
