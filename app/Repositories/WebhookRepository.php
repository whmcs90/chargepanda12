<?php

namespace App\Repositories;

use App\Models\Webhook;

class WebhookRepository
{
    public function __construct(Webhook $webhook)
    {
        $this->model = $webhook;
    }

    public function paginate($perPage)
    {
        return $this->model->orderBy('id', 'desc')->paginate($perPage);
    }

    public function search($searchTerm, $events, $perPage)
    {
        $query = $this->model->query();

        if ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        if ($events) {
            $query->whereJsonContains('events', $events);
        }

        return $query->orderBy('id', 'desc')->paginate($perPage);
    }

    public function store(array $data)
    {
        return $this->model->create($data);
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function findByEvent($event)
    {
        return $this->model->whereJsonContains('events', $event)->get();
    }

    public function update(Webhook $webhook, array $data)
    {
        return $webhook->update($data);
    }

    public function destroy($id)
    {
        $webhook = $this->model->find($id);

        if ($webhook) {
            $webhook->delete();
            return true;
        }

        return false;
    }

    public function deleteWebhooks(array $data)
    {
        $webhooks = $this->model->whereIn('id', $data['item_ids'])->get();

        foreach ($webhooks as $webhook) {
            $webhook->delete();
        }

        return true;
    }
}
