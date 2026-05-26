<?php

namespace the\enchants\manager;

use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;

class AnvilManager {

    /**
     * Enchants incompatíveis
     *
     * @var array<string, string[]>
     */
    private array $incompatible = [];

    /**
     * Multiplicador vanilla-like
     *
     * @var array<string, int>
     */
    private array $rarityCost = [];

    public function __construct() {
        $this->init();
    }

    public function init(): void {

        /**
         * Incompatibilidades
         */
        $this->incompatible = [
            "sharpness" => ["smite", "bane_of_arthropods"],
            "smite" => ["sharpness", "bane_of_arthropods"],
            "bane_of_arthropods" => ["sharpness", "smite"],

            "fortune" => ["silk_touch"],
            "silk_touch" => ["fortune"]
        ];

        /**
         * Multiplicadores
         */
        $this->rarityCost = [
            "sharpness" => 1,
            "unbreaking" => 2,
            "efficiency" => 1,
            "mending" => 4,
            "looting" => 4,
            "fortune" => 4,
            "silk_touch" => 8
        ];
    }

    /**
     * Combina dois itens
     */
    public function combine(
        Item $base,
        Item $sacrifice,
        ?string $rename = null
    ): ?array {

        $result = clone $base;

        $cost = 0;

        /**
         * PRIOR WORK PENALTY
         */
        $basePenalty = $base->getNamedTag()->getInt("RepairCost", 0);
        $sacrificePenalty = $sacrifice->getNamedTag()->getInt("RepairCost", 0);

        $cost += $basePenalty + $sacrificePenalty;

        if ($base instanceof Durable &&
            $result instanceof Durable &&
            $sacrifice instanceof Durable
        ) {
            if(
                $base->getTypeId() === $sacrifice->getTypeId() &&
                $base->getDamage() > 0
            ) {

                $repairValue = intval($base->getMaxDurability() * 0.12);

                $newDamage = max(
                    0,
                    $base->getDamage() - (
                        ($base->getMaxDurability() - $sacrifice->getDamage())
                        + $repairValue
                    )
                );

                $result->setDamage($newDamage);

                $cost += 2;
            }
        }

        foreach($sacrifice->getEnchantments() as $enchantInstance){

            $enchant = $enchantInstance->getType();

            $name = strtolower($enchant->getName());

            $level = $enchantInstance->getLevel();

            /**
             * Verifica conflitos
             */
            $conflict = false;

            foreach($result->getEnchantments() as $existingEnchant){

                $existingName = strtolower(
                    $existingEnchant->getType()->getName()
                );

                if(!$this->isCompatible($name, $existingName)){
                    $conflict = true;
                    break;
                }
            }

            if($conflict){
                $cost++;
                continue;
            }

            /**
             * Enchant existente
             */
            $existing = $result->getEnchantment($enchant);

            $finalLevel = $level;

            if($existing !== null){

                $existingLevel = $existing->getLevel();

                /**
                 * Mesmo nível -> +1
                 */
                if($existingLevel === $level){

                    $finalLevel = min(
                        $level + 1,
                        $enchant->getMaxLevel()
                    );

                } else {

                    /**
                     * Mantém maior
                     */
                    $finalLevel = max($existingLevel, $level);
                }

                $result->removeEnchantment($enchant);
            }

            $result->addEnchantment(
                new EnchantmentInstance($enchant, $finalLevel)
            );

            /**
             * Custo vanilla-like
             */
            $multiplier = $this->rarityCost[$name] ?? 1;

            $cost += ($multiplier * $finalLevel);
        }

        /**
         * Rename
         */
        if($rename !== null){

            $result->setCustomName($rename);

            $cost += 1;
        }

        /**
         * Atualiza RepairCost
         */
        $newPenalty = ($basePenalty * 2) + 1;

        $result->getNamedTag()->setInt(
            "RepairCost",
            $newPenalty
        );

        /**
         * Too Expensive
         */
        if($cost >= 40){
            return null;
        }

        return [
            "result" => $result,
            "cost" => $cost
        ];
    }

    /**
     * Compatibilidade
     */
    private function isCompatible(
        string $first,
        string $second
    ): bool {

        return !in_array(
            $second,
            $this->incompatible[$first] ?? []
        );
    }
}