<?php

namespace Helpdesk;

class Ticket
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $email,
        public readonly string $priority,
        public readonly string $status,
        public readonly string $createdAt
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            $row['title'],
            $row['email'],
            $row['priority'],
            $row['status'],
            $row['created_at']
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'email' => $this->email,
            'priority' => $this->priority,
            'status' => $this->status,
            'created_at' => $this->createdAt,
        ];
    }
}