<?php
namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{
    private $userRepository;

    public function __construct(UserRepository $userRepository) {
        $this->userRepository = $userRepository;
    }

    public function getUsers($searchTerm = null, $verification_status = null, $role = null, $perPage = 10)
    {
        if ($searchTerm != null || $verification_status != null || $role != null) {
            return $this->userRepository->filter($searchTerm, $verification_status, $role, $perPage);
        }

        return $this->userRepository->getAll($perPage);
    }

    public function create(array $data)
    {
        return $this->userRepository->create($data);
    }

    public function find($id)
    {
        return $this->userRepository->find($id);
    }

    public function update($data, $id)
    {
        return $this->userRepository->update($data, $id);
    }

    public function delete($id)
    {
        return $this->userRepository->delete($id);
    }

    public function deleteUsers(array $userIds)
    {
        return $this->userRepository->deleteUsers($userIds);
    }
}
