<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Libro
 *
 * @author jaime.rodcas.3
 */
class Libro {

    //put your code here
    private string $serial;
    private string $title;
    private string $summary;
    private string $release_date;
    private string $dedication;
    private int $pages;
    private string $cover;
    private string $wiki;

    public function __construct(array $data) {
        $this->serial = $data['serial'] ?? [];
        $this->title = $data['title'] ?? '';
        $this->summary = $data['summary'] ?? '';
        $this->release_date = $data['release_date'] ?? '';
        $this->dedication = $data['dedication'] ?? '';
        $this->pages = $data['pages'] ?? '';
        $this->cover = $data['cover'] ?? '';
        $this->wiki = $data['wiki'] ?? '';
    }
    public function getSerial(): string {
        return $this->serial;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getSummary(): string {
        return $this->summary;
    }

    public function getRelease_date(): string {
        return $this->release_date;
    }

    public function getDedication(): string {
        return $this->dedication;
    }

    public function getPages(): int {
        return $this->pages;
    }

    public function getCover(): string {
        return $this->cover;
    }

    public function getWiki(): string {
        return $this->wiki;
    }


}
