<?php

namespace the\enchants\manager\sessions;

use pocketmine\item\Item;
use pocketmine\player\Player;

class AnvilSession {

    private ?Item $result = null;

    private int $cost = 0;

    private bool $completed = false;

    public function __construct(
        private Player $player,
        private Item $main,
        private Item $secondary
    ){}

    public function getPlayer(): Player {
        return $this->player;
    }

    public function getMainItem(): Item {
        return $this->main;
    }

    public function getSecondaryItem(): Item {
        return $this->secondary;
    }

    public function setResult(Item $item): void {
        $this->result = clone $item;
    }

    public function getResult(): ?Item {
        return $this->result;
    }

    public function setCost(int $cost): void {
        $this->cost = $cost;
    }

    public function getCost(): int {
        return $this->cost;
    }

    public function complete(): void {
        $this->completed = true;
    }

    public function isCompleted(): bool {
        return $this->completed;
    }
}