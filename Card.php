<?php
class Card {
    public int $id;
    public bool $flipped = false;
    public bool $matched = false;

    public function __construct(int $id) {
        $this->id = $id;
    }
}
?>