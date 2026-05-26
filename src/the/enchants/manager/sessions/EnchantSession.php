<?php

namespace the\enchants\manager\sessions;

use pocketmine\item\Item;
use pocketmine\player\Player;
use pocketmine\world\Position;

class EnchantSession {

    private ?Item $result = null;

    public function __construct(
        private Player $player,
        private Position $position,
        private Item $main,
        private ?Item $lapis,
    ) {
    }

    public function getPlayer(): Player {
        return $this->player;
    }

    public function player_xp(): int {
        return $this->player->getXpManager()->getXpLevel();
    }

    public function player_seed(): int {
        return $this->player->getEnchantmentSeed();
    }

    public function main_item(): Item {
        return $this->main;
    }

    public function lapis_lazuli(): ?Item {
        return $this->lapis;
    }

    public function getPosition(): Position {
        return $this->position;
    }       

    public function setResult(Item $item): void {
        $this->result = clone $item;
    }

    public function getResult(): ?Item {
        return $this->result;
    }
}