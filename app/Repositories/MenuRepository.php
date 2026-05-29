<?php

namespace App\Repositories;

use App\Models\Menu;

class MenuRepository
{
    public function __construct(Menu $menu)
    {
        $this->model = $menu;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function store(array $data)
    {
        // Unassign existing menu if same location exists
        if (!empty($data['location'])) {
            $existingMenu = $this->model->where('location', $data['location'])->first();
            if ($existingMenu) {
                $existingMenu->update(['location' => null]);
            }
        }

        return $this->model->create($data);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function update(array $data, $id)
    {
        $menu = $this->model->findOrFail($id);

        if (!empty($data['location'])) {
            $existingMenu = $this->model
                ->where('location', $data['location'])
                ->where('id', '!=', $menu->id)
                ->first();

            if ($existingMenu) {
                $existingMenu->update(['location' => null]);
            }
        }

        $menu->update($data);

        return $menu;
    }

    public function delete($id)
    {
        $menu = $this->model->findOrFail($id);
        $menu->delete();

        return true;
    }

    public function deleteAll(array $ids)
    {
        $this->model->whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true
        ]);
    }
}
