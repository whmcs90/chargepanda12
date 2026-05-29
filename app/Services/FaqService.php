<?php
namespace App\Services;

use App\Repositories\FaqRepository;

class FaqService
{
    private $faqRepository;

    public function __construct(FaqRepository $faqRepository) {
        $this->faqRepository = $faqRepository;
    }

    public function all()
    {
        return $this->faqRepository->all();
    }

    public function paginate($perPage)
    {
        return $this->faqRepository->paginate($perPage);
    }

    public function create(array $data)
    {
        return $this->faqRepository->create($data);
    }

    public function findAllByProduct($id)
    {
        return $this->faqRepository->findAllByProduct($id);
    }

    public function find($id)
    {
        return $this->faqRepository->find($id);
    }

    public function delete($id)
    {
        return $this->faqRepository->delete($id);
    }

    public function deleteAllWithProductId($productId)
    {
        return $this->faqRepository->deleteAllWithProductId($productId);
    }
}
