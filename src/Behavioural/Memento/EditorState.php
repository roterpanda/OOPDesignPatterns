<?php

declare(strict_types=1);

namespace roterpanda\Designpatterns\Behavioural\Memento;

/**
 * This class is a memento class. It stores the state of the editor.
 */
readonly class EditorState
{
    // State meta data
    private \DateTimeImmutable $createdAt;

    public function __construct(private string $title, private string $content)
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getName(): string
    {
        return $this->createdAt->format('Y-m-d H:i:s') . ' - ' . $this->title;
    }
}