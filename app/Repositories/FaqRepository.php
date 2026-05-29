<?php

namespace App\Repositories;

use App\Models\Faq;

/**
 * Description of AddonRepository
 *
 * @author rk
 */
class FaqRepository
{
    public function __construct(Faq $faq)
    {
        $this->model = $faq;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function findAllByProduct($id)
    {
        return $this->model->where('product_id', $id)->get();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function delete($id)
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function deleteAllWithProductId($productId)
    {
        return $this->model->where('product_id', $productId)->delete();
    }
}
