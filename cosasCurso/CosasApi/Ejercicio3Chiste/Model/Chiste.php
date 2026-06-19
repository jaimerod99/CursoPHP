<?php

class ChuckNorrisJoke {
    
    public function __construct(
        public array $categories,
        public string $createdAt,
        public string $iconUrl,
        public string $id,
        public string $updatedAt,
        public string $url,
        public string $value
    ) {}

    
    public static function fromArray(array $data): self {
        return new self(
            categories: $data['categories'] ?? [],
            createdAt:  $data['created_at'],
            iconUrl:    $data['icon_url'],
            id:         $data['id'],
            updatedAt:  $data['updated_at'],
            url:        $data['url'],
            value:      $data['value']
        );
    }
}

