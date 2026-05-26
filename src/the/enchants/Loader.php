<?php

namespace the\enchants;

use pocketmine\event\Listener;
use pocketmine\plugin\PluginBase;
use the\enchants\manager\AnvilManager;
use the\enchants\manager\EnchantManager;

class Loader extends PluginBase implements Listener {

    private EnchantManager $enchantManager;
    private AnvilManager $anvilManager;

    protected function onEnable(): void {
        $this->enchantManager = new EnchantManager();
        $this->anvilManager = new AnvilManager();
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->getServer()->getLogger()->info("TheVanillaEnchants enabled! Plugin created by grakenbr.");
    }

    public function onDisable(): void {
        $this->getServer()->getLogger()->info("TheVanillaEnchants disabled!");
    }

    public function getEnchantManager(): EnchantManager {
        return $this->enchantManager;
    }

    public function getAnvilManager(): AnvilManager {
        return $this->anvilManager;
    }
}