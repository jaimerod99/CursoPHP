<?php

class ChuckNorrisJoke {
    private array $categories;
    private string $createdAt;
    private string $iconUrl;
    private string $id;
    private string $updatedAt;
    private string $url;
    private string $value;

    // El constructor recibe el array directamente
    public function __construct(array $data) {
        $this->categories = $data['categories'] ?? [];
        $this->createdAt  = $data['created_at'] ?? '';
        $this->iconUrl    = $data['icon_url']   ?? '';
        $this->id         = $data['id']         ?? '';
        $this->updatedAt  = $data['updated_at'] ?? '';
        $this->url        = $data['url']        ?? '';
        $this->value      = $data['value']      ?? '';
    }

    // --- GETTERS ---
    public function getCategories(): array { return $this->categories; }
    public function getCreatedAt(): string { return $this->createdAt; }
    public function getIconUrl(): string { return $this->iconUrl; }
    public function getId(): string { return $this->id; }
    public function getUpdatedAt(): string { return $this->updatedAt; }
    public function getUrl(): string { return $this->url; }
    public function getValue(): string { return $this->value; }

    // --- SETTERS ---

}

