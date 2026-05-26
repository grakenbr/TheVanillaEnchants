<?php

namespace the\enchants\manager;

use pocketmine\block\BlockTypeIds;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\data\bedrock\EnchantmentIds;
use pocketmine\item\enchantment\EnchantingHelper;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\ItemFlags;
use pocketmine\item\enchantment\Rarity;
use pocketmine\item\enchantment\StringToEnchantmentParser;
use pocketmine\world\World;
use pocketmine\world\Position;
use the\enchants\manager\sessions\EnchantSession;

final class EnchantManager {

    public function __construct() {
        $this->init();
    }

    public function init(): Void {
        /**
         * @var array<int,Enchantment> $enchants
         */
        $enchants = [
            EnchantmentIds::LOOTING => new Enchantment("Looting", Rarity::MYTHIC, ItemFlags::SWORD, ItemFlags::AXE, 4),
        ];
        foreach ($enchants as $id => $enchant) {
            EnchantmentIdMap::getInstance()->register($id, $enchant);
            StringToEnchantmentParser::getInstance()->register($enchant->getName(), fn() => $enchant);
        }
    }
    public static function countBookshelves(Position $tablePos) : int{
		$bookshelfCount = 0;
		$world = $tablePos->getWorld();

		for($x = -2; $x <= 2; $x++){
			for($z = -2; $z <= 2; $z++){
				// We only check blocks at a distance of 2 blocks from the enchanting table
				if(abs($x) !== 2 && abs($z) !== 2){
					continue;
				}

				// Ensure the space between the bookshelf stack at this X/Z and the enchanting table is empty
				for($y = 0; $y <= 1; $y++){
					// Calculate the coordinates of the space between the bookshelf and the enchanting table
					$spaceX = max(min($x, 1), -1);
					$spaceZ = max(min($z, 1), -1);
					$spaceBlock = $world->getBlock($tablePos->add($spaceX, $y, $spaceZ));
					if($spaceBlock->getTypeId() !== BlockTypeIds::AIR){
						continue 2;
					}
				}

				// Finally, check the number of bookshelves at the current position
				for($y = 0; $y <= 1; $y++){
					$block = $world->getBlock($tablePos->add($x, $y, $z));
					if($block->getTypeId() === BlockTypeIds::BOOKSHELF){
						$bookshelfCount++;
						if($bookshelfCount === 15){
							return $bookshelfCount;
						}
					}
				}
			}
		}

		return $bookshelfCount;
	}

    public function enchant_options(EnchantSession $session): array {
        $itemMain = $session->main_item();
        $options = EnchantingHelper::generateOptions($session->getPosition(), $itemMain, $session->player_seed());

        $return = [];
        foreach ($options as $option) {
            foreach ($option->getEnchantments() as $enchantInstance) {
                $return[] = [
                    "enchant" => $enchantInstance,
                    "cost" => $option->getRequiredXpLevel()
                ];
            }
        }
        return $return;
    }
}