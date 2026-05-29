<?php
namespace App\Services;

use App\Repositories\PageRepository;

class PageService
{
    public function __construct(PageRepository $pageRepository) {
        $this->pageRepository = $pageRepository;
    }

    public function all()
    {
        return $this->pageRepository->all();
    }

    public function paginate($perPage)
    {
        return $this->pageRepository->paginate($perPage);
    }

    public function filter($searchTerm, $is_published, $perPage)
    {
        return $this->pageRepository->filter($searchTerm, $is_published, $perPage);
    }

    public function store(array $data)
    {
        return $this->pageRepository->store($data);
    }

    public function find($id)
    {
        return $this->pageRepository->find($id);
    }

    public function update(array $data, $id)
    {
        return $this->pageRepository->update($data, $id);
    }

    public function destroy($id)
    {
        return $this->pageRepository->destroy($id);
    }

    public function bulkDestroy(array $data)
    {
        return $this->pageRepository->bulkDestroy($data);
    }
}
