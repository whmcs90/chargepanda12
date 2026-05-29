<?php

namespace App\Services;

use App\Repositories\RegistrationFieldRepository;

class RegistrationFieldService
{
    public function __construct(protected RegistrationFieldRepository $repository) {}

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getActive()
    {
        return $this->repository->getActive();
    }

    public function find($id)
    {
        return $this->repository->find($id);
    }

    public function create(array $data, ?string $optionsRaw)
    {
        $data['options'] = $this->parseOptions($optionsRaw);
        return $this->repository->create($data);
    }

    public function update(array $data, $id, ?string $optionsRaw)
    {
        $data['options'] = $this->parseOptions($optionsRaw);
        return $this->repository->update($data, $id);
    }

    public function delete($id): void
    {
        $this->repository->delete($id);
    }

    public function reorder(array $order): void
    {
        $this->repository->reorder($order);
    }

    public function parseOptions(?string $raw): ?array
    {
        if (empty($raw)) {
            return null;
        }

        $options = array_filter(
            array_map('trim', explode("\n", $raw)),
            fn($line) => $line !== ''
        );

        return array_values($options) ?: null;
    }
}
