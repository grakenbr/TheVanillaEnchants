<?php

namespace the\enchants;

use pocketmine\event\Listener;
use pocketmine\plugin\PluginBase;

class Loader extends PluginBase implements Listener {

    protected function onEnable(): void {
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->getServer()->getLogger()->info("TheVanillaEnchants enabled! Plugin created by grakenbr.");
    }

    public function onDisable(): void {
        $this->getServer()->getLogger()->info("TheVanillaEnchants disabled!");
    }
}