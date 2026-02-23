<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Rps\Domain\Hand;
use Rps\Domain\Player;

class PlayerTest extends TestCase
{
  public function test_playerの手を返す(): void
  {
    $player = new Player(Hand::PAPER);
    $this->assertSame(Hand::PAPER, $player->getHand());
  }
}